<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use App\Models\Youth;
use App\Models\Organization;
use App\Services\SubmissionWorkflow;
use App\Services\ScopeResolver;
use App\Services\AgeService;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Controller antrean dan aksi verifikasi (FR-08).
 *
 * ATURAN:
 * - Tidak bisa skip level (AT-06)
 * - Tidak bisa self-approve (AT-07)
 * - Alasan wajib untuk return dan reject (FR-08)
 * - Scope server-side selalu diterapkan (AT-04)
 */
class VerificationController extends Controller
{
    public function __construct(
        private SubmissionWorkflow $workflow,
        private ScopeResolver $scopeResolver,
        private AgeService $ageService,
    ) {
    }

    /**
     * Antrean verifikasi sesuai scope user yang login.
     */
    public function queue(Request $request)
    {
        $user = Auth::user();

        // Stage yang bisa diperiksa user ini
        $stage = match ($user->user_type) {
            'operator_desa'      => 'desa',
            'operator_kecamatan' => 'kecamatan',
            'admin_dispora', 'verifikator_dispora' => 'dispora',
            default => null,
        };

        if (!$stage) {
            abort(403, 'Anda tidak memiliki akses ke antrean verifikasi.');
        }

        $query = Submission::with(['subject', 'submitter'])
            ->where('current_stage', $stage)
            ->where('status', "pending_{$stage}")
            ->where('is_active', true);

        // Terapkan scope wilayah (AT-04)
        if ($stage === 'desa') {
            $query->whereHasMorph('subject', [Youth::class], fn($q) => $q->where('reporting_village_id', $user->village_id));
        } elseif ($stage === 'kecamatan') {
            $query->whereHasMorph('subject', [Youth::class], fn($q) => $q->whereHas(
                'reportingVillage', fn($vq) => $vq->where('district_id', $user->district_id)
            ));
        }

        $queue = $query->orderBy('submitted_at', 'asc')->paginate(25);

        return view('verification.queue', [
            'queue' => $queue,
            'stage' => $stage,
        ]);
    }

    /**
     * Detail pengajuan untuk diperiksa.
     */
    public function show(Submission $submission)
    {
        $user = Auth::user();

        // Pastikan user berwenang di stage ini
        if (!$this->scopeResolver->canVerifyAtStage($user, $submission->current_stage, $submission->submitted_by)) {
            abort(403, 'Anda tidak memiliki akses ke pengajuan ini.');
        }

        $subject = $submission->subject;

        // Scope check tambahan untuk objek subject
        if ($subject instanceof Youth && !$this->scopeResolver->canAccessYouth($user, $subject)) {
            abort(403, 'Anda tidak memiliki akses ke data pemuda ini.');
        }

        if ($subject instanceof Youth) {
            $subject->load(['identityVillage.district', 'domicileVillage.district', 'educationLevel']);
        }

        // Ambil riwayat pengajuan sebelumnya (termasuk versi ditolak/diarsipkan) agar admin melihat riwayat lengkap
        $previousSubmissions = Submission::where('subject_type', $submission->subject_type)
            ->where('subject_id', $submission->subject_id)
            ->where('id', '!=', $submission->id)
            ->with(['verificationActions.actor', 'submitter'])
            ->latest('id')
            ->get();

        return view('verification.show', [
            'submission'          => $submission->load(['verificationActions.actor', 'submitter']),
            'subject'             => $subject,
            'previousSubmissions' => $previousSubmissions,
            'canApprove'          => $this->scopeResolver->canVerifyAtStage($user, $submission->current_stage, $submission->submitted_by),
        ]);
    }

    /**
     * Setujui pengajuan.
     */
    public function approve(Request $request, Submission $submission)
    {
        $user = Auth::user();

        // Cek usia ulang saat approval jika subject adalah Youth (BR-01)
        $subject = $submission->subject;
        if ($subject instanceof Youth) {
            if (!$this->ageService->isEligibleAtApproval($subject->birth_date)) {
                return back()->withErrors(['approve' => 'Pemuda sudah melewati batas usia saat persetujuan (BR-01). Tidak dapat disetujui.']);
            }
        }

        try {
            $this->workflow->approve($submission, $user, $request->notes ?? '');
            return redirect()->route('verification.queue')
                ->with('success', 'Pengajuan berhasil disetujui dan diteruskan ke tahap berikutnya.');
        } catch (\DomainException $e) {
            return back()->withErrors(['approve' => $e->getMessage()]);
        }
    }

    /**
     * Kembalikan pengajuan dengan alasan (return).
     */
    public function returnForRevision(Request $request, Submission $submission)
    {
        $request->validate([
            'reason' => ['required', 'string', 'min:10', 'max:1000'],
        ], [
            'reason.required' => 'Alasan pengembalian wajib diisi (FR-08).',
            'reason.min'      => 'Alasan minimal 10 karakter.',
        ]);

        try {
            $this->workflow->returnForRevision($submission, Auth::user(), $request->reason);
            return redirect()->route('verification.queue')
                ->with('success', 'Pengajuan dikembalikan ke pemohon untuk perbaikan.');
        } catch (\DomainException $e) {
            return back()->withErrors(['reason' => $e->getMessage()]);
        }
    }

    /**
     * Tolak pengajuan.
     */
    public function reject(Request $request, Submission $submission)
    {
        $request->validate([
            'reason' => ['required', 'string', 'min:10', 'max:1000'],
        ], [
            'reason.required' => 'Alasan penolakan wajib diisi (FR-08).',
        ]);

        try {
            $this->workflow->reject($submission, Auth::user(), $request->reason);
            return redirect()->route('verification.queue')
                ->with('success', 'Pengajuan berhasil ditolak.');
        } catch (\DomainException $e) {
            return back()->withErrors(['reason' => $e->getMessage()]);
        }
    }
}
