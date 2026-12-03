<?php

namespace App\Services;

use App\Models\Youth;
use App\Models\Submission;
use App\Models\VerificationAction;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * SubmissionWorkflow — mengelola alur verifikasi sesuai §8.
 *
 * Alur Pemuda: draft → pending_desa → pending_kecamatan → pending_dispora → approved
 * Alur OKP: draft → pending_dispora → approved
 *
 * ATURAN:
 * - Tidak bisa skip level (AT-06)
 * - Tidak bisa self-approve (AT-07, §8.2)
 * - Return wajib beralasan (FR-08)
 * - Kirim ulang mulai dari level awal (§8.1)
 */
class SubmissionWorkflow
{
    private ScopeResolver $scopeResolver;

    public function __construct(ScopeResolver $scopeResolver)
    {
        $this->scopeResolver = $scopeResolver;
    }

    /**
     * Ajukan pengajuan (dari draft menjadi pending stage pertama).
     */
    public function submit(Submission $submission, User $submitter, ?string $note = null): Submission
    {
        return DB::transaction(function () use ($submission, $submitter, $note) {
            $firstStage = $this->getFirstStage($submission);
            $isRevisionResubmit = $submission->status === 'needs_revision';
            $isResubmission = $isRevisionResubmit || $submission->parent_submission_id !== null;
            $nextVersion = $isRevisionResubmit
                ? ((int) $submission->version + 1)
                : max(1, (int) $submission->version);

            $payload = is_array($submission->payload_summary) ? $submission->payload_summary : [];
            $history = is_array($payload['submission_history'] ?? null) ? $payload['submission_history'] : [];
            $history[] = [
                'version'      => $nextVersion,
                'submitted_at' => now()->toIso8601String(),
                'note'         => $note ? trim($note) : ($isResubmission ? 'Pengajuan ulang setelah perbaikan data.' : 'Pengajuan awal formulir profil pemuda.'),
                'is_resubmit'  => $isResubmission,
            ];
            $payload['submission_history'] = $history;

            $submission->update([
                'status'          => $firstStage['status'],
                'current_stage'   => $firstStage['stage'],
                'submitted_by'    => $submitter->id,
                'submitted_at'    => now(),
                'is_active'       => true,
                'version'         => $nextVersion,
                'payload_summary' => $payload,
            ]);

            // Sinkronkan status ke subject dan bersihkan catatan revisi aktif saat masuk antrean lagi
            $subject = $submission->subject;
            if ($subject && method_exists($subject, 'update')) {
                $subject->update([
                    'submission_status' => $submission->status,
                    'revision_reason'   => null,
                ]);
            }

            AuditLog::record('submit', $submitter->id, $submission->subject_type, $submission->subject_id, [
                'submission_id' => $submission->id,
                'to_stage'      => $firstStage['stage'],
                'version'       => $submission->version,
            ]);

            return $submission->fresh();
        });
    }

    /**
     * Setujui pengajuan (promote ke stage berikutnya atau approve final).
     * Anti self-approval: submitter tidak bisa menyetujui sendiri (AT-07).
     */
    public function approve(Submission $submission, User $actor, string $notes = ''): Submission
    {
        return DB::transaction(function () use ($submission, $actor, $notes) {
            // Cek anti self-approval
            if ($submission->submitted_by === $actor->id) {
                throw new \DomainException('Anda tidak dapat menyetujui pengajuan yang Anda buat sendiri (AT-07).');
            }

            // Cek kewenangan pada stage ini
            if (!$this->scopeResolver->canVerifyAtStage($actor, $submission->current_stage, $submission->submitted_by)) {
                throw new \DomainException('Anda tidak memiliki kewenangan untuk verifikasi pada tahap ini.');
            }

            // Catat aksi
            VerificationAction::create([
                'submission_id' => $submission->id,
                'stage'         => $submission->current_stage,
                'action'        => 'approve',
                'reason'        => $notes ?: null,
                'actor_id'      => $actor->id,
                'acted_at'      => now(),
            ]);

            // Tentukan status berikutnya
            $nextStage = $this->getNextStage($submission);

            $submission->update([
                'status'        => $nextStage['status'],
                'current_stage' => $nextStage['stage'] ?? null,
            ]);

            // Jika approved final, promote revision
            if ($nextStage['status'] === 'approved') {
                $this->promoteToApproved($submission, $actor);
            }

            $this->syncSubjectStatus($submission);

            AuditLog::record('approve', $actor->id, $submission->subject_type, $submission->subject_id, [
                'submission_id' => $submission->id,
                'from_stage'    => $submission->current_stage,
                'to_status'     => $nextStage['status'],
            ]);

            return $submission->fresh();
        });
    }

    /**
     * Kembalikan dengan alasan (return/revisi).
     * Alasan WAJIB ada (FR-08). Kirim ulang mulai dari level awal (§8.1).
     */
    public function returnForRevision(Submission $submission, User $actor, string $reason): Submission
    {
        if (empty(trim($reason))) {
            throw new \DomainException('Alasan pengembalian wajib diisi (FR-08).');
        }

        return DB::transaction(function () use ($submission, $actor, $reason) {
            VerificationAction::create([
                'submission_id' => $submission->id,
                'stage'         => $submission->current_stage,
                'action'        => 'return',
                'reason'        => $reason,
                'actor_id'      => $actor->id,
                'acted_at'      => now(),
            ]);

            $submission->update([
                'status'        => 'needs_revision',
                'current_stage' => null,
            ]);

            // Update subject revision_reason
            $subject = $submission->subject;
            if ($subject && method_exists($subject, 'update')) {
                $subject->update([
                    'submission_status' => 'needs_revision',
                    'revision_reason'   => $reason,
                ]);
            }

            AuditLog::record('return_for_revision', $actor->id, $submission->subject_type, $submission->subject_id, [
                'submission_id' => $submission->id,
                'stage'         => $submission->current_stage,
                // 'reason' tidak dilog karena bisa berisi info pribadi
            ]);

            return $submission->fresh();
        });
    }

    /**
     * Tolak pengajuan (reject).
     * Alasan WAJIB ada (FR-08).
     */
    public function reject(Submission $submission, User $actor, string $reason): Submission
    {
        if (empty(trim($reason))) {
            throw new \DomainException('Alasan penolakan wajib diisi (FR-08).');
        }

        return DB::transaction(function () use ($submission, $actor, $reason) {
            VerificationAction::create([
                'submission_id' => $submission->id,
                'stage'         => $submission->current_stage,
                'action'        => 'reject',
                'reason'        => $reason,
                'actor_id'      => $actor->id,
                'acted_at'      => now(),
            ]);

            $submission->update([
                'status'        => 'rejected',
                'current_stage' => null,
                'is_active'     => false,
            ]);

            $subject = $submission->subject;
            if ($subject && method_exists($subject, 'update')) {
                $subject->update([
                    'submission_status' => 'rejected',
                    'revision_reason'   => $reason,
                ]);
            }

            AuditLog::record('reject', $actor->id, $submission->subject_type, $submission->subject_id, [
                'submission_id' => $submission->id,
            ]);

            return $submission->fresh();
        });
    }

    /**
     * Kirim ulang setelah revisi atau penolakan — mulai dari level AWAL (§8.1)
     * sambil tetap mempertahankan seluruh riwayat pengajuan & catatan admin sebelumnya.
     */
    public function resubmit(Submission $submission, User $submitter, ?string $note = null): Submission
    {
        if (!in_array($submission->status, ['needs_revision', 'rejected'])) {
            throw new \DomainException('Hanya pengajuan dengan status "Dikembalikan" atau "Ditolak" yang dapat diajukan kembali.');
        }

        // Jika pengajuan sebelumnya berstatus Ditolak, arsipkan pengajuan lama (is_active=false)
        // lalu buat versi pengajuan baru yang tertaut lewat parent_submission_id agar riwayat lama tetap utuh.
        if ($submission->status === 'rejected') {
            return DB::transaction(function () use ($submission, $submitter, $note) {
                $submission->update(['is_active' => false]);

                $newSubmission = Submission::create([
                    'subject_type'         => $submission->subject_type,
                    'subject_id'           => $submission->subject_id,
                    'submission_type'      => $submission->submission_type,
                    'version'              => (int) $submission->version + 1,
                    'payload_summary'      => $submission->payload_summary,
                    'status'               => 'draft',
                    'submitted_by'         => $submitter->id,
                    'parent_submission_id' => $submission->id,
                    'is_active'            => true,
                ]);

                return $this->submit($newSubmission, $submitter, $note);
            });
        }

        return $this->submit($submission, $submitter, $note);
    }

    // -------------------------------------------------------------------------
    // Internal Helpers
    // -------------------------------------------------------------------------

    private function getFirstStage(Submission $submission): array
    {
        if ($submission->subject_type === Youth::class || in_array($submission->submission_type, ['registration_youth', 'update_youth', 'registration'])) {
            return [
                'status' => 'pending_desa',
                'stage'  => 'desa',
            ];
        }

        return match ($submission->submission_type) {
            'registration_okp', 'update_okp', 'membership', 'activity' => [
                'status' => 'pending_dispora',
                'stage'  => 'dispora',
            ],
            default => [
                'status' => 'pending_dispora',
                'stage'  => 'dispora',
            ],
        };
    }

    private function getNextStage(Submission $submission): array
    {
        return match ($submission->current_stage) {
            'desa'      => ['status' => 'pending_kecamatan', 'stage' => 'kecamatan'],
            'kecamatan' => ['status' => 'pending_dispora',   'stage' => 'dispora'],
            'dispora'   => ['status' => 'approved',          'stage' => null],
            default     => ['status' => 'approved',          'stage' => null],
        };
    }

    private function syncSubjectStatus(Submission $submission): void
    {
        $subject = $submission->subject;
        if ($subject && method_exists($subject, 'update')) {
            $subject->update(['submission_status' => $submission->status]);
        }
    }

    /**
     * Promosikan revision ke approved secara atomik (§8.5, AT-07).
     */
    private function promoteToApproved(Submission $submission, User $actor): void
    {
        $subject = $submission->subject;
        if (!$subject) return;

        $updateData = [
            'submission_status' => 'approved',
            'approved_at'       => now(),
            'approved_by'       => $actor->id,
        ];

        // Terapkan revision payload jika ada (§8.5)
        foreach ($submission->revisions ?? [] as $revision) {
            if ($revision->status === 'pending') {
                // Tidak langsung set field dari payload karena bisa berisi data sensitif
                // Revision approval harus melalui mekanisme tersendiri
                $revision->update(['status' => 'approved']);
            }
        }

        $subject->update($updateData);
    }
}
