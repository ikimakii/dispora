<?php

namespace App\Http\Controllers\Youth;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\District;
use App\Models\EducationLevel;
use App\Models\Interest;
use App\Models\Membership;
use App\Models\Organization;
use App\Models\Participation;
use App\Models\Submission;
use App\Models\Village;
use App\Models\Youth;
use App\Models\YouthAchievement;
use App\Services\AgeService;
use App\Services\DocumentService;
use App\Services\SubmissionWorkflow;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * YouthManageController — Pengelolaan profil pemuda pasca pengajuan awal.
 *
 * Memisahkan secara tegas antara Formulir Profil Pemuda awal (hanya 1x) dengan:
 * 1. Edit Profil (identitas, wilayah, dokumen, pendidikan & minat)
 * 2. Edit Prestasi (tambah, ubah, hapus)
 * 3. Edit Organisasi & Kegiatan (tambah, ubah, hapus)
 * 4. Perbaiki Pengajuan (ketika status Dikembalikan / Ditolak, dengan preservasi riwayat)
 */
class YouthManageController extends Controller
{
    public function __construct(
        private DocumentService $documentService,
        private SubmissionWorkflow $workflow,
        private AgeService $ageService,
    ) {
    }

    /**
     * Ambil profil Youth milik user login (selalu 1 profil utama per akun).
     */
    private function resolveYouthOrRedirect(): Youth|RedirectResponse
    {
        $youth = Auth::user()?->youth()->first();
        if (!$youth) {
            return redirect()->route('youth.profile.step', ['step' => 1]);
        }

        return $youth;
    }

    // =========================================================================
    // 1. EDIT PROFIL (Identitas, Wilayah, Dokumen, Pendidikan & Minat)
    // =========================================================================

    public function editProfile(): View|RedirectResponse
    {
        $youth = $this->resolveYouthOrRedirect();
        if ($youth instanceof RedirectResponse) {
            return $youth;
        }

        $youth->load(['identityVillage.district', 'domicileVillage.district', 'educationLevel', 'interests', 'documents']);

        $districts = District::where('is_active', true)->orderBy('name')->get();

        $identityDistrictId = old('identity_district_id', $youth->identityVillage?->district_id);
        $villages = $identityDistrictId
            ? Village::where('district_id', $identityDistrictId)->where('is_active', true)->orderBy('name')->get()
            : collect();

        $domicileDistrictId = old('domicile_district_id', $youth->domicileVillage?->district_id);
        $domicileVillages = $domicileDistrictId
            ? Village::where('district_id', $domicileDistrictId)->where('is_active', true)->orderBy('name')->get()
            : collect();

        return view('youth.manage.profile', [
            'youth'              => $youth,
            'districts'          => $districts,
            'villages'           => $villages,
            'domicile_villages'  => $domicileVillages,
            'education_levels'   => EducationLevel::where('is_active', true)->orderBy('sort_order')->get(),
            'interests'          => Interest::where('is_active', true)->orderBy('name')->get(),
            'selected_interests' => $youth->interests->pluck('id'),
            'completeness'       => $youth->calculateProfileCompleteness(),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $youth = $this->resolveYouthOrRedirect();
        if ($youth instanceof RedirectResponse) {
            return $youth;
        }

        $this->validateAndPersistProfileData($request, $youth);

        return redirect()->route('youth.manage.profile')
            ->with('success', 'Perubahan profil pemuda berhasil disimpan.');
    }

    // =========================================================================
    // 2. EDIT PRESTASI (Tambah, Ubah, Hapus)
    // =========================================================================

    public function editAchievements(): View|RedirectResponse
    {
        $youth = $this->resolveYouthOrRedirect();
        if ($youth instanceof RedirectResponse) {
            return $youth;
        }

        return view('youth.manage.achievements', [
            'youth'        => $youth,
            'achievements' => $youth->achievements()->latest('year')->latest('id')->get(),
        ]);
    }

    public function storeAchievement(Request $request): RedirectResponse
    {
        $youth = $this->resolveYouthOrRedirect();
        if ($youth instanceof RedirectResponse) {
            return $youth;
        }

        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:200'],
            'level'       => ['required', 'in:desa,kecamatan,kabupaten,provinsi,nasional,internasional'],
            'year'        => ['required', 'integer', 'min:2000', 'max:' . date('Y')],
            'description' => ['nullable', 'string', 'max:500'],
        ], [
            'title.required' => 'Nama / judul prestasi wajib diisi.',
            'level.required' => 'Tingkat kejuaraan wajib dipilih.',
            'year.required'  => 'Tahun perolehan wajib diisi.',
        ]);

        $youth->achievements()->create($validated);

        return redirect()->route('youth.manage.achievements')
            ->with('success', 'Data prestasi baru berhasil ditambahkan.');
    }

    public function updateAchievement(Request $request, YouthAchievement $achievement): RedirectResponse
    {
        $youth = $this->resolveYouthOrRedirect();
        if ($youth instanceof RedirectResponse) {
            return $youth;
        }

        if ($achievement->youth_id !== $youth->id) {
            abort(403, 'Anda tidak berwenang mengubah data prestasi ini.');
        }

        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:200'],
            'level'       => ['required', 'in:desa,kecamatan,kabupaten,provinsi,nasional,internasional'],
            'year'        => ['required', 'integer', 'min:2000', 'max:' . date('Y')],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $achievement->update($validated);

        return redirect()->route('youth.manage.achievements')
            ->with('success', 'Data prestasi berhasil diperbarui.');
    }

    public function destroyAchievement(YouthAchievement $achievement): RedirectResponse
    {
        $youth = $this->resolveYouthOrRedirect();
        if ($youth instanceof RedirectResponse) {
            return $youth;
        }

        if ($achievement->youth_id !== $youth->id) {
            abort(403, 'Anda tidak berwenang menghapus data prestasi ini.');
        }

        $achievement->delete();

        return redirect()->route('youth.manage.achievements')
            ->with('success', 'Data prestasi berhasil dihapus.');
    }

    // =========================================================================
    // 3. EDIT ORGANISASI & KEGIATAN (Tambah, Ubah, Hapus)
    // =========================================================================

    public function editOrgActivities(): View|RedirectResponse
    {
        $youth = $this->resolveYouthOrRedirect();
        if ($youth instanceof RedirectResponse) {
            return $youth;
        }

        return view('youth.manage.org-activities', [
            'youth'          => $youth,
            'memberships'    => $youth->memberships()->with('organization.localVillage.district')->latest('start_year')->latest('id')->get(),
            'participations' => $youth->participations()->with('activity')->latest('id')->get(),
            'organizations'  => Organization::with('localVillage.district')
                ->whereNotIn('verification_status', ['rejected'])
                ->orderByRaw("CASE WHEN verification_status = 'approved' THEN 0 ELSE 1 END")
                ->orderBy('name')
                ->get(),
            'activities'     => Activity::notCancelled()
                ->where(function ($q) {
                    $q->whereIn('activity_status', [Activity::STATUS_OFFICIAL, Activity::STATUS_VERIFIED])
                      ->orWhere('verification_status', 'approved');
                })
                ->orderByDesc('start_date')
                ->get(),
        ]);
    }

    public function storeMembership(Request $request): RedirectResponse
    {
        $youth = $this->resolveYouthOrRedirect();
        if ($youth instanceof RedirectResponse) {
            return $youth;
        }

        $currentYear = (int) date('Y');
        $validated = $request->validate([
            'org_source'           => ['required', 'in:registered,manual'],
            'organization_id'      => ['nullable', 'required_if:org_source,registered', 'exists:organizations,id'],
            'proposed_org_name'    => ['nullable', 'required_if:org_source,manual', 'string', 'max:200'],
            'participation_status' => ['required', 'in:active,past'],
            'position'             => ['nullable', 'string', 'max:100'],
            'start_year'           => ['required', 'integer', 'min:1995', 'max:' . $currentYear],
            'end_year'             => ['nullable', 'integer', 'min:1995', 'max:' . $currentYear, 'gte:start_year'],
        ], [
            'organization_id.required_if'   => 'Silakan pilih organisasi dari daftar Dispora atau gunakan input manual.',
            'proposed_org_name.required_if' => 'Nama organisasi manual wajib diisi.',
            'end_year.gte'                  => 'Tahun selesai tidak boleh lebih awal dari tahun mulai.',
        ]);

        $isCurrent = $validated['participation_status'] === 'active';
        $position  = trim((string) ($validated['position'] ?? '')) ?: 'Anggota';
        $endYear   = $isCurrent ? null : ($validated['end_year'] ?? null);

        if ($validated['org_source'] === 'registered') {
            $orgId = (int) $validated['organization_id'];
            $exists = Membership::where('youth_id', $youth->id)
                ->where('organization_id', $orgId)
                ->where('start_year', $validated['start_year'])
                ->where('position', $position)
                ->exists();

            if ($exists) {
                return back()->withInput()->withErrors([
                    'organization_id' => 'Riwayat organisasi dengan jabatan dan tahun mulai yang sama sudah tercatat.',
                ]);
            }

            $youth->memberships()->create([
                'organization_id'     => $orgId,
                'proposed_org_name'   => null,
                'position'            => $position,
                'start_year'          => $validated['start_year'],
                'end_year'            => $endYear,
                'is_current'          => $isCurrent,
                'verification_status' => 'submitted',
            ]);
        } else {
            $customName = trim((string) $validated['proposed_org_name']);
            $youth->memberships()->create([
                'organization_id'     => null,
                'proposed_org_name'   => $customName,
                'position'            => $position,
                'start_year'          => $validated['start_year'],
                'end_year'            => $endYear,
                'is_current'          => $isCurrent,
                'verification_status' => 'draft',
            ]);
        }

        return redirect()->route('youth.manage.org_activities')
            ->with('success', 'Riwayat organisasi berhasil ditambahkan.');
    }

    public function updateMembership(Request $request, Membership $membership): RedirectResponse
    {
        $youth = $this->resolveYouthOrRedirect();
        if ($youth instanceof RedirectResponse) {
            return $youth;
        }

        if ($membership->youth_id !== $youth->id) {
            abort(403, 'Anda tidak berwenang mengubah riwayat organisasi ini.');
        }

        $currentYear = (int) date('Y');
        $validated = $request->validate([
            'proposed_org_name'    => ['nullable', 'string', 'max:200'],
            'participation_status' => ['required', 'in:active,past'],
            'position'             => ['nullable', 'string', 'max:100'],
            'start_year'           => ['required', 'integer', 'min:1995', 'max:' . $currentYear],
            'end_year'             => ['nullable', 'integer', 'min:1995', 'max:' . $currentYear, 'gte:start_year'],
        ]);

        $isCurrent = $validated['participation_status'] === 'active';
        $payload = [
            'position'   => trim((string) ($validated['position'] ?? '')) ?: 'Anggota',
            'start_year' => (int) $validated['start_year'],
            'end_year'   => $isCurrent ? null : ($validated['end_year'] ?? null),
            'is_current' => $isCurrent,
        ];

        if (is_null($membership->organization_id) && !empty(trim((string) ($validated['proposed_org_name'] ?? '')))) {
            $payload['proposed_org_name'] = trim((string) $validated['proposed_org_name']);
        }

        $membership->update($payload);

        return redirect()->route('youth.manage.org_activities')
            ->with('success', 'Riwayat organisasi berhasil diperbarui.');
    }

    public function destroyMembership(Membership $membership): RedirectResponse
    {
        $youth = $this->resolveYouthOrRedirect();
        if ($youth instanceof RedirectResponse) {
            return $youth;
        }

        if ($membership->youth_id !== $youth->id) {
            abort(403, 'Anda tidak berwenang menghapus riwayat organisasi ini.');
        }

        $membership->delete();

        return redirect()->route('youth.manage.org_activities')
            ->with('success', 'Riwayat organisasi berhasil dihapus.');
    }

    public function storeParticipation(Request $request): RedirectResponse
    {
        $youth = $this->resolveYouthOrRedirect();
        if ($youth instanceof RedirectResponse) {
            return $youth;
        }

        $currentYear = (int) date('Y');
        $validated = $request->validate([
            'activity_source'               => ['required', 'in:registered,manual'],
            'activity_id'                   => ['nullable', 'required_if:activity_source,registered', 'exists:activities,id'],
            'custom_activity_name'          => ['nullable', 'required_if:activity_source,manual', 'string', 'max:200'],
            'custom_organizer'              => ['nullable', 'string', 'max:150'],
            'activity_year'                 => ['nullable', 'integer', 'min:1995', 'max:' . $currentYear],
            'activity_participation_status' => ['required', 'in:sedang_mengikuti,pernah_mengikuti'],
        ]);

        if ($validated['activity_source'] === 'registered') {
            $activityId = (int) $validated['activity_id'];
            if (Participation::where('youth_id', $youth->id)->where('activity_id', $activityId)->exists()) {
                return back()->withInput()->withErrors([
                    'activity_id' => 'Anda sudah mencatat keikutsertaan pada kegiatan ini.',
                ]);
            }

            $youth->participations()->create([
                'activity_id'          => $activityId,
                'custom_activity_name' => null,
                'custom_organizer'     => null,
                'activity_year'        => $validated['activity_year'] ?? null,
                'participation_status' => $validated['activity_participation_status'],
                'status'               => 'pending',
            ]);
        } else {
            $youth->participations()->create([
                'activity_id'          => null,
                'custom_activity_name' => trim((string) $validated['custom_activity_name']),
                'custom_organizer'     => trim((string) ($validated['custom_organizer'] ?? '')) ?: null,
                'activity_year'        => $validated['activity_year'] ?? $currentYear,
                'participation_status' => $validated['activity_participation_status'],
                'status'               => 'pending',
            ]);
        }

        return redirect()->route('youth.manage.org_activities')
            ->with('success', 'Riwayat kegiatan berhasil ditambahkan.');
    }

    public function updateParticipation(Request $request, Participation $participation): RedirectResponse
    {
        $youth = $this->resolveYouthOrRedirect();
        if ($youth instanceof RedirectResponse) {
            return $youth;
        }

        if ($participation->youth_id !== $youth->id) {
            abort(403, 'Anda tidak berwenang mengubah riwayat kegiatan ini.');
        }

        $currentYear = (int) date('Y');
        $validated = $request->validate([
            'custom_activity_name'          => ['nullable', 'string', 'max:200'],
            'custom_organizer'              => ['nullable', 'string', 'max:150'],
            'activity_year'                 => ['nullable', 'integer', 'min:1995', 'max:' . $currentYear],
            'activity_participation_status' => ['required', 'in:sedang_mengikuti,pernah_mengikuti'],
        ]);

        $payload = [
            'participation_status' => $validated['activity_participation_status'],
        ];

        if (is_null($participation->activity_id)) {
            if (!empty(trim((string) ($validated['custom_activity_name'] ?? '')))) {
                $payload['custom_activity_name'] = trim((string) $validated['custom_activity_name']);
            }
            $payload['custom_organizer'] = trim((string) ($validated['custom_organizer'] ?? '')) ?: null;
            $payload['activity_year']    = $validated['activity_year'] ?? $participation->activity_year;
        }

        $participation->update($payload);

        return redirect()->route('youth.manage.org_activities')
            ->with('success', 'Riwayat kegiatan berhasil diperbarui.');
    }

    public function destroyParticipation(Participation $participation): RedirectResponse
    {
        $youth = $this->resolveYouthOrRedirect();
        if ($youth instanceof RedirectResponse) {
            return $youth;
        }

        if ($participation->youth_id !== $youth->id) {
            abort(403, 'Anda tidak berwenang menghapus riwayat kegiatan ini.');
        }

        $participation->delete();

        return redirect()->route('youth.manage.org_activities')
            ->with('success', 'Riwayat kegiatan berhasil dihapus.');
    }

    // =========================================================================
    // 4. PERBAIKI PENGAJUAN (Dikembalikan / Ditolak) & AJUKAN KEMBALI
    // =========================================================================

    public function showRevision(): View|RedirectResponse
    {
        $youth = $this->resolveYouthOrRedirect();
        if ($youth instanceof RedirectResponse) {
            return $youth;
        }

        if (!in_array($youth->submission_status, ['needs_revision', 'rejected'])) {
            return redirect()->route('youth.dashboard')
                ->with('info', 'Saat ini pengajuan Anda tidak memerlukan perbaikan. Gunakan halaman Edit untuk memperbarui data.');
        }

        $youth->load(['identityVillage.district', 'domicileVillage.district', 'educationLevel', 'interests', 'documents']);

        $allSubmissions = Submission::where('subject_type', Youth::class)
            ->where('subject_id', $youth->id)
            ->with(['verificationActions.actor'])
            ->latest('id')
            ->get();

        $latestSubmission = $allSubmissions->first();
        $latestFeedbackAction = $allSubmissions
            ->flatMap(fn ($s) => $s->verificationActions)
            ->whereIn('action', ['return', 'reject'])
            ->sortByDesc('acted_at')
            ->first();

        $districts = District::where('is_active', true)->orderBy('name')->get();
        $identityDistrictId = old('identity_district_id', $youth->identityVillage?->district_id);
        $villages = $identityDistrictId
            ? Village::where('district_id', $identityDistrictId)->where('is_active', true)->orderBy('name')->get()
            : collect();

        $domicileDistrictId = old('domicile_district_id', $youth->domicileVillage?->district_id);
        $domicileVillages = $domicileDistrictId
            ? Village::where('district_id', $domicileDistrictId)->where('is_active', true)->orderBy('name')->get()
            : collect();

        return view('youth.manage.revision', [
            'youth'                => $youth,
            'latestSubmission'     => $latestSubmission,
            'allSubmissions'       => $allSubmissions,
            'latestFeedbackAction' => $latestFeedbackAction,
            'districts'            => $districts,
            'villages'             => $villages,
            'domicile_villages'    => $domicileVillages,
            'education_levels'     => EducationLevel::where('is_active', true)->orderBy('sort_order')->get(),
            'interests'            => Interest::where('is_active', true)->orderBy('name')->get(),
            'selected_interests'   => $youth->interests->pluck('id'),
            'completeness'         => $youth->calculateProfileCompleteness(),
        ]);
    }

    public function resubmit(Request $request): RedirectResponse
    {
        $youth = $this->resolveYouthOrRedirect();
        if ($youth instanceof RedirectResponse) {
            return $youth;
        }

        if (!in_array($youth->submission_status, ['needs_revision', 'rejected'])) {
            return redirect()->route('youth.dashboard')
                ->with('info', 'Pengajuan Anda saat ini tidak berstatus Dikembalikan atau Ditolak.');
        }

        $resubmissionNote = trim((string) $request->input('resubmission_note', ''));

        // 1. Simpan perbaikan data pada profil utama yang sama (tanpa menghapus data lama)
        $this->validateAndPersistProfileData($request, $youth);
        $youth->refresh();

        // 2. Pastikan seluruh data wajib masih lengkap & usia masih memenuhi syarat (BR-01)
        $completeness = $youth->calculateProfileCompleteness();
        if (!empty($completeness['missing'])) {
            return back()->withInput()->withErrors([
                'submit' => 'Lengkapi bagian wajib berikut sebelum mengajukan kembali: ' . implode(', ', $completeness['missing']) . '.',
            ]);
        }

        $ageCheck = $this->ageService->validateForRegistration($youth->birth_date);
        if (!$ageCheck['valid']) {
            return back()->withInput()->withErrors(['submit' => $ageCheck['message']]);
        }

        // 3. Jalankan alur pengajuan ulang sambil melestarikan seluruh riwayat pengajuan sebelumnya
        $latestSubmission = Submission::where('subject_type', Youth::class)
            ->where('subject_id', $youth->id)
            ->latest('id')
            ->first();

        DB::transaction(function () use ($latestSubmission, $youth, $resubmissionNote) {
            if ($latestSubmission && in_array($latestSubmission->status, ['needs_revision', 'rejected'])) {
                $this->workflow->resubmit($latestSubmission, Auth::user(), $resubmissionNote ?: null);
            } else {
                // Fallback jika pengajuan lama dibuat tanpa baris submission
                $newSub = Submission::create([
                    'subject_type'    => Youth::class,
                    'subject_id'      => $youth->id,
                    'submission_type' => 'registration_youth',
                    'submitted_by'    => Auth::id(),
                    'payload_summary' => ['fields' => ['name', 'birth_date', 'gender', 'village', 'education']],
                    'status'          => Submission::STATUS_DRAFT,
                    'version'         => ($latestSubmission ? (int) $latestSubmission->version + 1 : 1),
                    'parent_submission_id' => $latestSubmission?->id,
                    'is_active'       => true,
                ]);
                $this->workflow->submit($newSub, Auth::user(), $resubmissionNote ?: 'Pengajuan ulang setelah perbaikan data.');
            }
        });

        return redirect()->route('youth.dashboard')
            ->with('success', 'Perbaikan berhasil disimpan dan pengajuan Anda telah dikirim kembali untuk diverifikasi pihak Operator Kelurahan/Desa.');
    }

    // =========================================================================
    // Helper Validasi & Penyimpanan Data Profil Utama (Dipakai Edit Profil & Revisi)
    // =========================================================================

    private function validateAndPersistProfileData(Request $request, Youth $youth): void
    {
        $validated = $request->validate([
            'birth_place'          => ['nullable', 'string', 'max:100'],
            'phone'                => ['nullable', 'string', 'max:20'],
            'email'                => ['nullable', 'email', 'max:150'],
            'identity_district_id' => ['nullable', 'exists:regions_districts,id'],
            'identity_village_id'  => ['required', 'exists:regions_villages,id'],
            'identity_address'     => ['nullable', 'string', 'max:500'],
            'domicile_district_id' => ['nullable', 'exists:regions_districts,id'],
            'domicile_village_id'  => ['nullable', 'exists:regions_villages,id'],
            'domicile_address'     => ['nullable', 'string', 'max:500'],
            'education_level_id'   => ['required', 'exists:education_levels,id'],
            'school_name'          => ['nullable', 'string', 'max:200'],
            'student_status'       => ['nullable', 'in:sekolah,kuliah,tidak'],
            'employment_status'    => ['nullable', 'in:bekerja,wirausaha,tidak_bekerja,pelajar'],
            'interests'            => ['nullable', 'array'],
            'interests.*'          => ['exists:interests,id'],
            'identity_document'    => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:3072'],
            'document_type'        => ['nullable', 'required_with:identity_document', 'in:ktp,kk,kia,kartu_pelajar'],
        ], [
            'identity_village_id.required' => 'Desa / Kelurahan sesuai KTP wajib dipilih.',
            'education_level_id.required'  => 'Pendidikan terakhir wajib dipilih.',
            'identity_document.mimes'      => 'Format berkas tidak didukung. Gunakan JPEG, PNG, atau PDF.',
            'identity_document.max'        => 'Ukuran berkas maksimal 3 MB.',
            'document_type.required_with'  => 'Pilih jenis dokumen identitas saat mengunggah berkas baru.',
        ]);

        $docType   = $validated['document_type'] ?? null;
        $interests = array_map('intval', $validated['interests'] ?? []);

        unset(
            $validated['identity_district_id'],
            $validated['domicile_district_id'],
            $validated['interests'],
            $validated['identity_document'],
            $validated['document_type']
        );

        // Sinkronkan reporting_village_id (domisili jika diisi, selain itu KTP)
        $validated['reporting_village_id'] = !empty($validated['domicile_village_id'])
            ? (int) $validated['domicile_village_id']
            : (int) $validated['identity_village_id'];
        $validated['data_year']         = now()->year;
        $validated['last_confirmed_at'] = now();

        $youth->update($validated);
        $youth->interests()->sync($interests);

        if ($request->hasFile('identity_document') && $docType) {
            try {
                $this->documentService->upload(
                    $request->file('identity_document'),
                    Youth::class,
                    $youth->id,
                    $docType,
                    Auth::user()
                );
            } catch (\InvalidArgumentException $e) {
                throw ValidationException::withMessages([
                    'identity_document' => $e->getMessage(),
                ]);
            }
        }
    }
}

