<?php

namespace App\Http\Controllers\Youth;

use App\Http\Controllers\Controller;
use App\Models\Youth;
use App\Models\YouthAchievement;
use App\Models\Membership;
use App\Models\Participation;
use App\Models\Organization;
use App\Models\Activity;
use App\Models\Village;
use App\Models\District;
use App\Models\EducationLevel;
use App\Models\Interest;
use App\Models\Submission;
use App\Services\NikService;
use App\Services\AgeService;
use App\Services\SubmissionWorkflow;
use App\Services\DocumentService;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

/**
 * Controller wizard profil pemuda (FR-03).
 * 5 langkah: Identitas → Wilayah & Dokumen → Pendidikan & Minat → Organisasi & Kegiatan → Review & Kirim
 *
 * ATURAN:
 * - Simpan draft tanpa validasi penuh (KECUALI dokumen wajib)
 * - Dokumen wajib HANYA divalidasi saat Kirim (FR-03, §7.2)
 * - Validasi usia dilakukan ulang saat submit (BR-01)
 */
class YouthProfileController extends Controller
{
    public function __construct(
        private NikService $nikService,
        private AgeService $ageService,
        private SubmissionWorkflow $workflow,
        private DocumentService $documentService,
    ) {
    }

    /**
     * Halaman status pengajuan (untuk pemuda pending — halaman terbatas FR-01).
     */
    public function status()
    {
        $user = Auth::user();
        $youth = $user->youth;

        if (!$youth) {
            return redirect()->route('youth.profile.step', ['step' => 1]);
        }

        $submission = Submission::where('subject_type', Youth::class)
            ->where('subject_id', $youth->id)
            ->where('is_active', true)
            ->with(['verificationActions.actor'])
            ->latest()
            ->first();

        return view('youth.status', [
            'youth'      => $youth,
            'submission' => $submission,
            'timeline'   => $submission?->verificationActions ?? collect(),
        ]);
    }

    /**
     * Tampilkan langkah wizard.
     */
    public function step(int $step)
    {
        $user  = Auth::user();
        $youth = $user->youth;

        if ($step < 1 || $step > 6) {
            return redirect()->route('youth.profile.step', ['step' => 1]);
        }

        $data = [
            'step'            => $step,
            'youth'           => $youth,
            'revision_reason' => $youth?->revision_reason,
        ];

        switch ($step) {
            case 1:
                break;
            case 2:
                $data['districts'] = District::where('is_active', true)->orderBy('name')->get();
                $identityDistrictId = old('identity_district_id', $youth?->identityVillage?->district_id);
                $data['villages'] = $identityDistrictId
                    ? Village::where('district_id', $identityDistrictId)->where('is_active', true)->orderBy('name')->get()
                    : collect();
                $domicileDistrictId = old('domicile_district_id', $youth?->domicileVillage?->district_id);
                $data['domicile_villages'] = $domicileDistrictId
                    ? Village::where('district_id', $domicileDistrictId)->where('is_active', true)->orderBy('name')->get()
                    : collect();
                $data['documents'] = $youth?->documents ?? collect();
                break;
            case 3:
                $data['education_levels']   = EducationLevel::where('is_active', true)->orderBy('sort_order')->get();
                $data['interests']          = Interest::where('is_active', true)->orderBy('name')->get();
                $data['selected_interests'] = $youth?->interests->pluck('id') ?? collect();
                break;
            case 4:
                // Langkah 4 khusus Prestasi & Penghargaan
                $data['achievements'] = $youth?->achievements()->latest('year')->get() ?? collect();
                break;
            case 5:
                // Langkah 5 khusus Organisasi & Kegiatan
                $data['memberships']    = $youth?->memberships()->with('organization.localVillage.district')->latest('start_year')->get() ?? collect();
                $data['participations'] = $youth?->participations()->with('activity')->latest('id')->get() ?? collect();
                $data['organizations']  = Organization::with('localVillage.district')
                    ->where('verification_status', 'approved')
                    ->orderBy('name')
                    ->get();
                $data['activities']     = Activity::notCancelled()
                    ->where(function ($q) {
                        $q->whereIn('activity_status', [Activity::STATUS_OFFICIAL, Activity::STATUS_VERIFIED])
                          ->orWhere('verification_status', 'approved');
                    })
                    ->orderByDesc('start_date')
                    ->get();
                break;
            case 6:
                // Review & Kirim: tampilkan semua isian, cek kelengkapan
                $data['completeness'] = $this->checkCompleteness($youth);
                break;
        }

        return view("youth.wizard.step{$step}", $data);
    }

    /**
     * Simpan langkah wizard (draft — tanpa validasi dokumen).
     */
    public function saveStep(Request $request, int $step)
    {
        $user  = Auth::user();
        $youth = $user->youth;

        switch ($step) {
            case 1:
                $this->saveStep1($request, $user, $youth);
                break;
            case 2:
                $this->saveStep2($request, $youth);
                break;
            case 3:
                $this->saveStep3($request, $youth);
                break;
            case 4:
                $this->saveStep4($request, $youth);
                break;
            case 5:
                $this->saveStep5($request, $youth);
                break;
            case 6:
                return $this->submitProfile($request, $youth);
        }

        $targetStep = $request->boolean('draft_only') ? $step : min($step + 1, 6);
        return redirect()->route('youth.profile.step', ['step' => $targetStep])
            ->with('draft_saved', 'Draft tersimpan pukul ' . now()->format('H.i') . '.');
    }

    private function saveStep1(Request $request, $user, ?Youth $youth): Youth
    {
        // Step 1: Nama & identitas dasar (NIK sudah disimpan saat registrasi)
        $validated = $request->validate([
            'birth_place' => ['nullable', 'string', 'max:100'],
        ]);

        if (!$youth) {
            // Seharusnya tidak terjadi jika register sudah benar
            abort(400, 'Profil pemuda belum ditemukan. Hubungi administrator.');
        }

        $youth->update($validated);
        return $youth;
    }

    private function saveStep2(Request $request, Youth $youth): void
    {
        $validated = $request->validate([
            'identity_district_id'  => ['nullable', 'exists:regions_districts,id'],
            'identity_village_id'   => ['nullable', 'exists:regions_villages,id'],
            'identity_address'      => ['nullable', 'string', 'max:500'],
            'domicile_district_id'  => ['nullable', 'exists:regions_districts,id'],
            'domicile_village_id'   => ['nullable', 'exists:regions_villages,id'],
            'domicile_address'      => ['nullable', 'string', 'max:500'],
            'phone'                 => ['nullable', 'string', 'max:20'],
            'email'                 => ['nullable', 'email', 'max:150'],
            'identity_document'     => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:3072'],
            'document_type'         => ['nullable', 'required_with:identity_document', 'in:ktp,kk,kia,kartu_pelajar'],
        ], [
            'identity_document.mimes'     => 'Format berkas tidak didukung. Gunakan JPEG, PNG, atau PDF.',
            'identity_document.max'       => 'Ukuran berkas maksimal 3 MB.',
            'document_type.required_with' => 'Pilih jenis dokumen identitas saat mengunggah berkas.',
        ]);

        // Unset field bantu yang bukan kolom tabel youths
        $docType = $validated['document_type'] ?? null;
        unset($validated['identity_district_id'], $validated['domicile_district_id'], $validated['identity_document'], $validated['document_type']);

        // Sinkronkan reporting_village_id (domisili jika ada, selain itu desa KTP)
        $reportingVillageId = $validated['domicile_village_id']
            ?? $validated['identity_village_id']
            ?? $youth->reporting_village_id;
        if ($reportingVillageId) {
            $validated['reporting_village_id'] = $reportingVillageId;
        }

        $youth->update($validated);

        // Simpan unggahan dokumen identitas jika ada (FR-03, §12.3)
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

    private function saveStep3(Request $request, Youth $youth): void
    {
        $validated = $request->validate([
            'education_level_id' => ['nullable', 'exists:education_levels,id'],
            'school_name'        => ['nullable', 'string', 'max:200'],
            'student_status'     => ['nullable', 'in:sekolah,kuliah,tidak'],
            'employment_status'  => ['nullable', 'in:bekerja,wirausaha,tidak_bekerja,pelajar'],
            'interests'          => ['nullable', 'array'],
            'interests.*'        => ['exists:interests,id'],
        ]);

        $interests = $validated['interests'] ?? [];
        unset($validated['interests']);

        $youth->update($validated);
        $youth->interests()->sync($interests);
    }

    private function saveStep4(Request $request, Youth $youth): void
    {
        // Prestasi dikelola via storeAchievement/destroyAchievement; step ini checkpoint
    }

    private function saveStep5(Request $request, Youth $youth): void
    {
        // Organisasi & kegiatan dikelola via storeMembership/storeParticipation; step ini checkpoint
    }

    /**
     * Submit pengajuan (langkah 6).
     * Validasi dokumen DILAKUKAN DI SINI (FR-03, §7.2).
     * Validasi usia DILAKUKAN ULANG di sini (BR-01).
     */
    private function submitProfile(Request $request, Youth $youth)
    {
        // Validasi kelengkapan sebelum submit
        $completeness = $this->checkCompleteness($youth);

        if (!$completeness['can_submit']) {
            return redirect()->route('youth.profile.step', ['step' => 6])
                ->withErrors(['submit' => 'Lengkapi semua isian wajib sebelum mengirim.']);
        }

        // Validasi usia ulang saat submit (BR-01)
        $ageCheck = $this->ageService->validateForRegistration($youth->birth_date);
        if (!$ageCheck['valid']) {
            return redirect()->route('youth.profile.step', ['step' => 6])
                ->withErrors(['submit' => $ageCheck['message']]);
        }

        return DB::transaction(function () use ($youth) {
            // Buat atau reaktifkan submission
            $submission = Submission::firstOrCreate(
                [
                    'subject_type'    => Youth::class,
                    'subject_id'      => $youth->id,
                    'submission_type' => 'registration_youth',
                    'is_active'       => false,
                ],
                [
                    'submitted_by'    => auth()->id(),
                    'payload_summary' => ['fields' => ['name', 'birth_date', 'gender', 'village', 'education']],
                    'version'         => 1,
                ]
            );

            $submission->update(['is_active' => true]);

            // Jalankan state machine
            $this->workflow->submit($submission, auth()->user());

            return redirect()->route('youth.status')
                ->with('success', 'Pengajuan berhasil dikirim. Tunggu pemeriksaan petugas desa.');
        });
    }

    /**
     * Cek kelengkapan profil sebelum submit (FR-03).
     */
    private function checkCompleteness(?Youth $youth): array
    {
        if (!$youth) {
            return ['can_submit' => false, 'missing' => ['Profil belum dibuat']];
        }

        $missing = [];

        // Kolom wajib (BR-05)
        if (!$youth->name) $missing[] = 'Nama lengkap';
        if (!$youth->birth_date) $missing[] = 'Tanggal lahir';
        if (!$youth->gender) $missing[] = 'Jenis kelamin';
        if (!$youth->identity_village_id) $missing[] = 'Kecamatan dan Desa/Kelurahan';
        if (!$youth->education_level_id) $missing[] = 'Pendidikan terakhir';

        // Dokumen identitas wajib sebelum submit (FR-03, BR-04)
        $hasIdentityDoc = $youth->documents()
            ->whereIn('document_type', ['ktp', 'kk', 'kia', 'kartu_pelajar'])
            ->exists();
        if (!$hasIdentityDoc) $missing[] = 'Bukti identitas (KTP, KK, KIA, atau Kartu Pelajar)';

        return [
            'can_submit' => empty($missing),
            'missing'    => $missing,
        ];
    }

    /**
     * Tambah data prestasi pemuda (FR-03, BR-05, BR-12).
     */
    public function storeAchievement(Request $request)
    {
        $user  = Auth::user();
        $youth = $user->youth;

        if (!$youth) {
            abort(403, 'Profil pemuda belum ditemukan.');
        }

        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:200'],
            'level'       => ['required', 'in:desa,kecamatan,kabupaten,provinsi,nasional,internasional'],
            'year'        => ['required', 'integer', 'min:2000', 'max:' . date('Y')],
            'description' => ['nullable', 'string', 'max:500'],
        ], [
            'title.required' => 'Judul atau nama prestasi wajib diisi.',
            'level.required' => 'Tingkat kejuaraan/prestasi wajib dipilih.',
            'level.in'       => 'Tingkat kejuaraan tidak valid.',
            'year.required'  => 'Tahun perolehan wajib diisi.',
            'year.max'       => 'Tahun tidak boleh melebihi tahun saat ini (' . date('Y') . ').',
        ]);

        $youth->achievements()->create($validated);

        return back()->with('achievement_success', 'Prestasi pemuda berhasil disimpan.');
    }

    /**
     * Hapus data prestasi pemuda.
     */
    public function destroyAchievement(YouthAchievement $achievement)
    {
        $user  = Auth::user();
        $youth = $user->youth;

        if (!$youth || $achievement->youth_id !== $youth->id) {
            abort(403, 'Aksi tidak diizinkan.');
        }

        $achievement->delete();

        return back()->with('achievement_success', 'Prestasi berhasil dihapus.');
    }

    /**
     * Tambah riwayat keanggotaan organisasi (Langkah 5: Organisasi & Kegiatan).
     * Mendukung organisasi terdaftar Dispora maupun input manual (custom input).
     */
    public function storeMembership(Request $request)
    {
        $user  = Auth::user();
        $youth = $user->youth;

        if (!$youth) {
            abort(403, 'Profil pemuda belum ditemukan.');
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
            'organization_id.required_if'   => 'Silakan pilih organisasi dari daftar Dispora atau gunakan opsi input manual.',
            'proposed_org_name.required_if' => 'Nama organisasi manual wajib diisi.',
            'participation_status.required' => 'Pilih status keikutsertaan organisasi.',
            'start_year.required'           => 'Tahun mulai bergabung wajib diisi.',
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
                    'organization_id' => 'Data keanggotaan pada organisasi, jabatan, dan tahun mulai tersebut sudah tercatat.',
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
            $exists = Membership::where('youth_id', $youth->id)
                ->whereNull('organization_id')
                ->whereRaw('LOWER(proposed_org_name) = ?', [mb_strtolower($customName)])
                ->where('start_year', $validated['start_year'])
                ->where('position', $position)
                ->exists();

            if ($exists) {
                return back()->withInput()->withErrors([
                    'proposed_org_name' => 'Data organisasi manual dengan nama, jabatan, dan tahun mulai yang sama sudah tercatat.',
                ]);
            }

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

        return redirect()->route('youth.profile.step', ['step' => 5])
            ->with('org_success', 'Riwayat organisasi berhasil ditambahkan.');
    }

    /**
     * Hapus riwayat keanggotaan organisasi milik pemuda.
     */
    public function destroyMembership(Membership $membership)
    {
        $user  = Auth::user();
        $youth = $user->youth;

        if (!$youth || $membership->youth_id !== $youth->id) {
            abort(403, 'Aksi tidak diizinkan.');
        }

        $membership->delete();

        return redirect()->route('youth.profile.step', ['step' => 5])
            ->with('org_success', 'Riwayat organisasi berhasil dihapus.');
    }

    /**
     * Tambah riwayat keikutsertaan kegiatan (Langkah 5: Organisasi & Kegiatan).
     * Mendukung kegiatan terdaftar Dispora maupun input manual (custom input).
     */
    public function storeParticipation(Request $request)
    {
        $user  = Auth::user();
        $youth = $user->youth;

        if (!$youth) {
            abort(403, 'Profil pemuda belum ditemukan.');
        }

        $currentYear = (int) date('Y');
        $validated = $request->validate([
            'activity_source'               => ['required', 'in:registered,manual'],
            'activity_id'                   => ['nullable', 'required_if:activity_source,registered', 'exists:activities,id'],
            'custom_activity_name'          => ['nullable', 'required_if:activity_source,manual', 'string', 'max:200'],
            'custom_organizer'              => ['nullable', 'string', 'max:150'],
            'activity_year'                 => ['nullable', 'integer', 'min:1995', 'max:' . $currentYear],
            'activity_participation_status' => ['required', 'in:sedang_mengikuti,pernah_mengikuti'],
        ], [
            'activity_id.required_if'                => 'Silakan pilih kegiatan dari daftar Dispora atau gunakan opsi input manual.',
            'custom_activity_name.required_if'       => 'Nama kegiatan manual wajib diisi.',
            'activity_participation_status.required' => 'Pilih status keikutsertaan kegiatan.',
        ]);

        if ($validated['activity_source'] === 'registered') {
            $activityId = (int) $validated['activity_id'];
            $exists = Participation::where('youth_id', $youth->id)
                ->where('activity_id', $activityId)
                ->exists();

            if ($exists) {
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
            $customName = trim((string) $validated['custom_activity_name']);
            $youth->participations()->create([
                'activity_id'          => null,
                'custom_activity_name' => $customName,
                'custom_organizer'     => trim((string) ($validated['custom_organizer'] ?? '')) ?: null,
                'activity_year'        => $validated['activity_year'] ?? $currentYear,
                'participation_status' => $validated['activity_participation_status'],
                'status'               => 'pending',
            ]);
        }

        return redirect()->route('youth.profile.step', ['step' => 5])
            ->with('activity_success', 'Riwayat kegiatan berhasil ditambahkan.');
    }

    /**
     * Hapus riwayat keikutsertaan kegiatan milik pemuda.
     */
    public function destroyParticipation(Participation $participation)
    {
        $user  = Auth::user();
        $youth = $user->youth;

        if (!$youth || $participation->youth_id !== $youth->id) {
            abort(403, 'Aksi tidak diizinkan.');
        }

        $participation->delete();

        return redirect()->route('youth.profile.step', ['step' => 5])
            ->with('activity_success', 'Riwayat kegiatan berhasil dihapus.');
    }
}
