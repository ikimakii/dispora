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
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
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

        $allSubmissions = Submission::where('subject_type', Youth::class)
            ->where('subject_id', $youth->id)
            ->with(['verificationActions.actor'])
            ->latest('id')
            ->get();

        $submission = $allSubmissions->firstWhere('is_active', true) ?? $allSubmissions->first();

        // Gabungkan seluruh riwayat verifikasi dari semua versi pengajuan secara kronologis
        $timeline = $allSubmissions
            ->flatMap(fn ($sub) => $sub->verificationActions)
            ->sortBy('acted_at')
            ->values();

        return view('youth.status', [
            'youth'          => $youth,
            'submission'     => $submission,
            'allSubmissions' => $allSubmissions,
            'timeline'       => $timeline,
        ]);
    }

    /**
     * Tampilkan langkah wizard pendaftaran awal (hanya diisi 1 kali sebelum pengajuan pertama).
     */
    public function step(int $step)
    {
        $user  = Auth::user();
        $youth = $user->youth;

        if ($youth && $youth->hasCompletedInitialSubmission()) {
            return redirect()->route('youth.dashboard')
                ->with('info', 'Formulir Profil Pemuda hanya diisi satu kali. Gunakan menu Edit Profil, Edit Prestasi, Edit Organisasi & Kegiatan, atau tombol Perbaiki Pengajuan di Dashboard.');
        }

        if ($step < 1 || $step > 6) {
            return redirect()->route('youth.profile.step', ['step' => 1]);
        }

        $staged = $youth ? $this->getStagedData($youth) : [];

        $data = [
            'step'            => $step,
            'youth'           => $youth,
            'staged'          => $staged,
            'revision_reason' => $youth?->revision_reason,
        ];

        switch ($step) {
            case 1:
                break;
            case 2:
                $data['districts'] = District::where('is_active', true)->orderBy('name')->get();
                $stagedIdentityVillageId = $staged['identity_village_id'] ?? $youth?->identity_village_id;
                $stagedIdentityDistrictId = $staged['identity_district_id']
                    ?? ($stagedIdentityVillageId ? Village::find($stagedIdentityVillageId)?->district_id : $youth?->identityVillage?->district_id);
                $identityDistrictId = old('identity_district_id', $stagedIdentityDistrictId);

                $data['selected_identity_district_id'] = $identityDistrictId;
                $data['selected_identity_village_id']  = old('identity_village_id', $stagedIdentityVillageId);
                $data['villages'] = $identityDistrictId
                    ? Village::where('district_id', $identityDistrictId)->where('is_active', true)->orderBy('name')->get()
                    : collect();

                $stagedDomicileVillageId = array_key_exists('domicile_village_id', $staged)
                    ? $staged['domicile_village_id']
                    : $youth?->domicile_village_id;
                $stagedDomicileDistrictId = array_key_exists('domicile_district_id', $staged)
                    ? $staged['domicile_district_id']
                    : ($stagedDomicileVillageId ? Village::find($stagedDomicileVillageId)?->district_id : $youth?->domicileVillage?->district_id);
                $domicileDistrictId = old('domicile_district_id', $stagedDomicileDistrictId);

                $data['selected_domicile_district_id'] = $domicileDistrictId;
                $data['selected_domicile_village_id']  = old('domicile_village_id', $stagedDomicileVillageId);
                $data['domicile_villages'] = $domicileDistrictId
                    ? Village::where('district_id', $domicileDistrictId)->where('is_active', true)->orderBy('name')->get()
                    : collect();

                $data['documents']       = $youth?->documents ?? collect();
                $data['staged_document'] = $staged['staged_document'] ?? null;
                break;
            case 3:
                $data['education_levels']   = EducationLevel::where('is_active', true)->orderBy('sort_order')->get();
                $data['interests']          = Interest::where('is_active', true)->orderBy('name')->get();
                $data['selected_interests'] = array_key_exists('interests', $staged)
                    ? collect($staged['interests'])
                    : ($youth?->interests->pluck('id') ?? collect());
                break;
            case 4:
                // Langkah 4 khusus Prestasi & Penghargaan (data DB + data sementara session)
                $data['achievements']        = $youth?->achievements()->latest('year')->get() ?? collect();
                $data['staged_achievements'] = $staged['staged_achievements'] ?? [];
                break;
            case 5:
                // Langkah 5 khusus Organisasi & Kegiatan — tarik seluruh organisasi terdaftar dari tabel organizations
                $data['memberships']           = $youth?->memberships()->with('organization.localVillage.district')->latest('start_year')->get() ?? collect();
                $data['participations']        = $youth?->participations()->with('activity')->latest('id')->get() ?? collect();
                $data['staged_memberships']    = $staged['staged_memberships'] ?? [];
                $data['staged_participations'] = $staged['staged_participations'] ?? [];
                $data['organizations']         = Organization::with('localVillage.district')
                    ->whereNotIn('verification_status', ['rejected'])
                    ->orderByRaw("CASE WHEN verification_status = 'approved' THEN 0 ELSE 1 END")
                    ->orderBy('name')
                    ->get();
                $data['activities']            = Activity::notCancelled()
                    ->where(function ($q) {
                        $q->whereIn('activity_status', [Activity::STATUS_OFFICIAL, Activity::STATUS_VERIFIED])
                          ->orWhere('verification_status', 'approved');
                    })
                    ->orderByDesc('start_date')
                    ->get();
                break;
            case 6:
                // Review & Kirim: tampilkan seluruh isian (gabungan data DB + data sementara langkah 1-5)
                $data['review']             = $this->buildReviewSummary($youth, $staged);
                $data['completeness']       = $this->checkCompleteness($youth, $staged);
                $data['has_staged_changes'] = !empty($staged);
                break;
        }

        return view("youth.wizard.step{$step}", $data);
    }

    /**
     * Proses navigasi langkah 1-5 (staging di session) dan penyimpanan akhir pada langkah 6 (Review & Kirim).
     */
    public function saveStep(Request $request, int $step)
    {
        $user  = Auth::user();
        $youth = $user->youth;

        if ($youth && $youth->hasCompletedInitialSubmission()) {
            return redirect()->route('youth.dashboard')
                ->with('info', 'Formulir Profil Pemuda awal sudah pernah diajukan. Silakan kelola data melalui halaman Edit atau Perbaiki Pengajuan.');
        }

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
                return $this->finalizeStep6($request, $user, $youth);
        }

        // Kompatibilitas bila request secara eksplisit meminta simpan draft langsung (mis. pengujian)
        if ($request->boolean('draft_only')) {
            if ($youth) {
                $this->commitStagedData($youth, $user);
            }
            return redirect()->route('youth.profile.step', ['step' => $step])
                ->with('draft_saved', 'Draft tersimpan pukul ' . now()->format('H.i') . '.');
        }

        $targetStep = min($step + 1, 6);
        return redirect()->route('youth.profile.step', ['step' => $targetStep]);
    }

    private function saveStep1(Request $request, $user, ?Youth $youth): Youth
    {
        // Step 1: Identitas dasar & kontak (disiapkan di session; disimpan permanen di Langkah 6)
        $validated = $request->validate([
            'birth_place' => ['nullable', 'string', 'max:100'],
            'phone'       => ['nullable', 'string', 'max:20'],
            'email'       => ['nullable', 'email', 'max:150'],
        ]);

        if (!$youth) {
            abort(400, 'Profil pemuda belum ditemukan. Hubungi administrator.');
        }

        $this->mergeStagedData($youth, $validated);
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

        $docType = $validated['document_type'] ?? null;
        unset($validated['identity_document'], $validated['document_type']);

        // Jangan menimpa phone/email dari Step 1 bila tidak dikirim di form Step 2
        if (!$request->has('phone')) {
            unset($validated['phone']);
        }
        if (!$request->has('email')) {
            unset($validated['email']);
        }

        // Tahap staging berkas dokumen identitas (akan diproses via DocumentService saat simpan akhir di Langkah 6)
        if ($request->hasFile('identity_document') && $docType) {
            $file = $request->file('identity_document');
            $ext = $file->extension() ?: $file->getClientOriginalExtension() ?: 'bin';
            $tempPath = 'documents/staging/' . $youth->id . '_' . Str::uuid() . '.' . $ext;
            Storage::disk('private')->put($tempPath, file_get_contents($file->getRealPath()));

            // Bersihkan file staging sebelumnya bila ada
            $prevStaged = $this->getStagedData($youth)['staged_document']['temp_path'] ?? null;
            if ($prevStaged && Storage::disk('private')->exists($prevStaged)) {
                Storage::disk('private')->delete($prevStaged);
            }

            $validated['staged_document'] = [
                'temp_path'     => $tempPath,
                'original_name' => $file->getClientOriginalName(),
                'document_type' => $docType,
                'mime_type'     => $file->getMimeType(),
            ];
        }

        $this->mergeStagedData($youth, $validated);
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

        $validated['interests'] = array_map('intval', $validated['interests'] ?? []);
        $this->mergeStagedData($youth, $validated);
    }

    private function saveStep4(Request $request, Youth $youth): void
    {
        $currentYear = (int) date('Y');
        $rawItems = $request->input('achievements', []);
        if (!is_array($rawItems)) {
            $rawItems = [];
        }

        // Saring hanya baris yang benar-benar diisi oleh pengguna (baris kosong diabaikan karena opsional)
        $nonEmpty = [];
        foreach ($rawItems as $idx => $item) {
            if (!is_array($item)) {
                continue;
            }
            $title = trim((string) ($item['title'] ?? ''));
            $level = trim((string) ($item['level'] ?? ''));
            $desc  = trim((string) ($item['description'] ?? ''));
            if ($title === '' && $level === '' && $desc === '') {
                continue;
            }
            $nonEmpty[] = [
                'title'       => $title,
                'level'       => $level,
                'year'        => $item['year'] ?? $currentYear,
                'description' => $desc !== '' ? $desc : null,
            ];
        }

        if (!empty($nonEmpty)) {
            $validator = \Illuminate\Support\Facades\Validator::make(
                ['achievements' => $nonEmpty],
                [
                    'achievements.*.title'       => ['required', 'string', 'max:200'],
                    'achievements.*.level'       => ['required', 'in:desa,kecamatan,kabupaten,provinsi,nasional,internasional'],
                    'achievements.*.year'        => ['required', 'integer', 'min:2000', 'max:' . $currentYear],
                    'achievements.*.description' => ['nullable', 'string', 'max:500'],
                ],
                [
                    'achievements.*.title.required' => 'Nama / judul prestasi wajib diisi pada baris yang terisi.',
                    'achievements.*.level.required' => 'Tingkat kejuaraan prestasi wajib dipilih.',
                    'achievements.*.year.required'  => 'Tahun perolehan prestasi wajib diisi.',
                ]
            );
            $validator->validate();
        }

        $this->mergeStagedData($youth, ['staged_achievements' => $nonEmpty]);
    }

    private function saveStep5(Request $request, Youth $youth): void
    {
        $currentYear = (int) date('Y');

        // 1. Proses daftar organisasi (bisa lebih dari satu; baris kosong diabaikan)
        $rawOrgs = $request->input('organizations', []);
        if (!is_array($rawOrgs)) {
            $rawOrgs = [];
        }

        $stagedMemberships = [];
        foreach ($rawOrgs as $item) {
            if (!is_array($item)) {
                continue;
            }
            $source    = ($item['org_source'] ?? 'registered') === 'manual' ? 'manual' : 'registered';
            $orgId     = !empty($item['organization_id']) ? (int) $item['organization_id'] : null;
            $customOrg = trim((string) ($item['proposed_org_name'] ?? ''));
            $typedText = trim((string) ($item['search_query'] ?? ''));

            // Fallback cerdas bila pengguna mengetik nama organisasi di kotak cari tanpa klik opsi manual
            if ($source === 'registered' && !$orgId && $typedText !== '') {
                $matched = Organization::whereRaw('LOWER(name) = ?', [mb_strtolower($typedText)])->first();
                if ($matched) {
                    $orgId = $matched->id;
                } else {
                    $source    = 'manual';
                    $customOrg = $typedText;
                }
            }

            if ($source === 'registered' && !$orgId) {
                continue;
            }
            if ($source === 'manual' && $customOrg === '') {
                continue;
            }

            $status   = ($item['participation_status'] ?? 'active') === 'past' ? 'past' : 'active';
            $position = trim((string) ($item['position'] ?? '')) ?: 'Anggota';
            $startYr  = !empty($item['start_year']) ? (int) $item['start_year'] : $currentYear;
            $endYr    = ($status === 'past' && !empty($item['end_year'])) ? (int) $item['end_year'] : null;

            $stagedMemberships[] = [
                'org_source'           => $source,
                'organization_id'      => $source === 'registered' ? $orgId : null,
                'proposed_org_name'    => $source === 'manual' ? $customOrg : null,
                'participation_status' => $status,
                'is_current'           => $status === 'active',
                'position'             => $position,
                'start_year'           => $startYr,
                'end_year'             => $endYr,
            ];
        }

        if (!empty($stagedMemberships)) {
            \Illuminate\Support\Facades\Validator::make(
                ['organizations' => $stagedMemberships],
                [
                    'organizations.*.organization_id'   => ['nullable', 'exists:organizations,id'],
                    'organizations.*.proposed_org_name' => ['nullable', 'string', 'max:200'],
                    'organizations.*.position'          => ['nullable', 'string', 'max:100'],
                    'organizations.*.start_year'        => ['required', 'integer', 'min:1995', 'max:' . $currentYear],
                    'organizations.*.end_year'          => ['nullable', 'integer', 'min:1995', 'max:' . $currentYear, 'gte:organizations.*.start_year'],
                ],
                [
                    'organizations.*.end_year.gte' => 'Tahun selesai organisasi tidak boleh lebih awal dari tahun mulai.',
                ]
            )->validate();
        }

        // 2. Proses daftar kegiatan (bisa lebih dari satu; baris kosong diabaikan)
        $rawActs = $request->input('activities', []);
        if (!is_array($rawActs)) {
            $rawActs = [];
        }

        $stagedParticipations = [];
        foreach ($rawActs as $item) {
            if (!is_array($item)) {
                continue;
            }
            $source    = ($item['activity_source'] ?? 'registered') === 'manual' ? 'manual' : 'registered';
            $actId     = !empty($item['activity_id']) ? (int) $item['activity_id'] : null;
            $customAct = trim((string) ($item['custom_activity_name'] ?? ''));
            $typedText = trim((string) ($item['search_query'] ?? ''));

            if ($source === 'registered' && !$actId && $typedText !== '') {
                $matched = Activity::whereRaw('LOWER(name) = ?', [mb_strtolower($typedText)])->first();
                if ($matched) {
                    $actId = $matched->id;
                } else {
                    $source    = 'manual';
                    $customAct = $typedText;
                }
            }

            if ($source === 'registered' && !$actId) {
                continue;
            }
            if ($source === 'manual' && $customAct === '') {
                continue;
            }

            $actStatus = ($item['activity_participation_status'] ?? 'pernah_mengikuti') === 'sedang_mengikuti'
                ? 'sedang_mengikuti'
                : 'pernah_mengikuti';

            $stagedParticipations[] = [
                'activity_source'      => $source,
                'activity_id'          => $source === 'registered' ? $actId : null,
                'custom_activity_name' => $source === 'manual' ? $customAct : null,
                'custom_organizer'     => $source === 'manual' ? (trim((string) ($item['custom_organizer'] ?? '')) ?: null) : null,
                'activity_year'        => !empty($item['activity_year']) ? (int) $item['activity_year'] : $currentYear,
                'participation_status' => $actStatus,
            ];
        }

        if (!empty($stagedParticipations)) {
            \Illuminate\Support\Facades\Validator::make(
                ['activities' => $stagedParticipations],
                [
                    'activities.*.activity_id'          => ['nullable', 'exists:activities,id'],
                    'activities.*.custom_activity_name' => ['nullable', 'string', 'max:200'],
                    'activities.*.custom_organizer'     => ['nullable', 'string', 'max:150'],
                    'activities.*.activity_year'        => ['nullable', 'integer', 'min:1995', 'max:' . $currentYear],
                ]
            )->validate();
        }

        $this->mergeStagedData($youth, [
            'staged_memberships'    => $stagedMemberships,
            'staged_participations' => $stagedParticipations,
        ]);
    }

    /**
     * Penyimpanan akhir & pengiriman pengajuan di Langkah 6 (Review & Kirim).
     */
    private function finalizeStep6(Request $request, $user, Youth $youth)
    {
        $actionMode = $request->input('action_mode', 'submit');

        // Simpan seluruh perubahan sementara dari Langkah 1-3 ke database
        $this->commitStagedData($youth, $user);
        $youth->refresh();

        if ($actionMode === 'save_draft') {
            return redirect()->route('youth.profile.step', ['step' => 6])
                ->with('draft_saved', 'Seluruh data profil pemuda berhasil disimpan pada pukul ' . now()->format('H.i') . '.');
        }

        return $this->submitProfile($request, $youth);
    }

    /**
     * Ambil data sementara wizard dari session.
     */
    private function getStagedData(Youth $youth): array
    {
        return session('youth_wizard_stage.' . $youth->id, []);
    }

    /**
     * Gabungkan input langkah ke session staging wizard.
     */
    private function mergeStagedData(Youth $youth, array $fields): void
    {
        $key = 'youth_wizard_stage.' . $youth->id;
        $current = session($key, []);
        session([$key => array_merge($current, $fields)]);
    }

    /**
     * Simpan permanen seluruh data staging (Langkah 1-3 + dokumen) ke database.
     */
    private function commitStagedData(Youth $youth, $user): void
    {
        $staged = $this->getStagedData($youth);
        if (empty($staged)) {
            return;
        }

        $fillableFields = [
            'birth_place', 'phone', 'email',
            'identity_village_id', 'identity_address',
            'domicile_village_id', 'domicile_address',
            'education_level_id', 'school_name', 'student_status', 'employment_status',
        ];

        $updatePayload = [];
        foreach ($fillableFields as $field) {
            if (array_key_exists($field, $staged)) {
                $updatePayload[$field] = $staged[$field];
            }
        }

        // Sinkronkan reporting_village_id bila desa KTP/domisili diperbarui
        $effectiveDomicile = array_key_exists('domicile_village_id', $updatePayload)
            ? $updatePayload['domicile_village_id']
            : $youth->domicile_village_id;
        $effectiveIdentity = array_key_exists('identity_village_id', $updatePayload)
            ? $updatePayload['identity_village_id']
            : $youth->identity_village_id;
        $reportingVillageId = $effectiveDomicile ?: $effectiveIdentity ?: $youth->reporting_village_id;
        if ($reportingVillageId) {
            $updatePayload['reporting_village_id'] = $reportingVillageId;
        }

        if (!empty($updatePayload)) {
            $youth->update($updatePayload);
        }

        if (array_key_exists('interests', $staged) && is_array($staged['interests'])) {
            $youth->interests()->sync($staged['interests']);
        }

        // Simpan seluruh Prestasi dari Langkah 4 yang masih di-stage di session
        foreach ($staged['staged_achievements'] ?? [] as $ach) {
            if (empty($ach['title']) || empty($ach['level']) || empty($ach['year'])) {
                continue;
            }
            $exists = $youth->achievements()
                ->where('title', $ach['title'])
                ->where('level', $ach['level'])
                ->where('year', (int) $ach['year'])
                ->exists();
            if (!$exists) {
                $youth->achievements()->create([
                    'title'       => $ach['title'],
                    'level'       => $ach['level'],
                    'year'        => (int) $ach['year'],
                    'description' => $ach['description'] ?? null,
                ]);
            }
        }

        // Simpan seluruh Organisasi dari Langkah 5 yang masih di-stage di session
        foreach ($staged['staged_memberships'] ?? [] as $m) {
            $isCurrent = (bool) ($m['is_current'] ?? true);
            $position  = trim((string) ($m['position'] ?? '')) ?: 'Anggota';
            $startYear = (int) ($m['start_year'] ?? date('Y'));
            $endYear   = $isCurrent ? null : (!empty($m['end_year']) ? (int) $m['end_year'] : null);

            if (!empty($m['organization_id'])) {
                $exists = Membership::where('youth_id', $youth->id)
                    ->where('organization_id', (int) $m['organization_id'])
                    ->where('start_year', $startYear)
                    ->where('position', $position)
                    ->exists();
                if (!$exists) {
                    $youth->memberships()->create([
                        'organization_id'     => (int) $m['organization_id'],
                        'proposed_org_name'   => null,
                        'position'            => $position,
                        'start_year'          => $startYear,
                        'end_year'            => $endYear,
                        'is_current'          => $isCurrent,
                        'verification_status' => 'submitted',
                    ]);
                }
            } elseif (!empty($m['proposed_org_name'])) {
                $customName = trim((string) $m['proposed_org_name']);
                $exists = Membership::where('youth_id', $youth->id)
                    ->whereNull('organization_id')
                    ->whereRaw('LOWER(proposed_org_name) = ?', [mb_strtolower($customName)])
                    ->where('start_year', $startYear)
                    ->where('position', $position)
                    ->exists();
                if (!$exists) {
                    $youth->memberships()->create([
                        'organization_id'     => null,
                        'proposed_org_name'   => $customName,
                        'position'            => $position,
                        'start_year'          => $startYear,
                        'end_year'            => $endYear,
                        'is_current'          => $isCurrent,
                        'verification_status' => 'draft',
                    ]);
                }
            }
        }

        // Simpan seluruh Kegiatan dari Langkah 5 yang masih di-stage di session
        foreach ($staged['staged_participations'] ?? [] as $p) {
            $partStatus = ($p['participation_status'] ?? 'pernah_mengikuti') === 'sedang_mengikuti'
                ? 'sedang_mengikuti'
                : 'pernah_mengikuti';

            if (!empty($p['activity_id'])) {
                $exists = Participation::where('youth_id', $youth->id)
                    ->where('activity_id', (int) $p['activity_id'])
                    ->exists();
                if (!$exists) {
                    $youth->participations()->create([
                        'activity_id'          => (int) $p['activity_id'],
                        'custom_activity_name' => null,
                        'custom_organizer'     => null,
                        'activity_year'        => $p['activity_year'] ?? null,
                        'participation_status' => $partStatus,
                        'status'               => 'pending',
                    ]);
                }
            } elseif (!empty($p['custom_activity_name'])) {
                $customAct = trim((string) $p['custom_activity_name']);
                $exists = Participation::where('youth_id', $youth->id)
                    ->whereNull('activity_id')
                    ->whereRaw('LOWER(custom_activity_name) = ?', [mb_strtolower($customAct)])
                    ->exists();
                if (!$exists) {
                    $youth->participations()->create([
                        'activity_id'          => null,
                        'custom_activity_name' => $customAct,
                        'custom_organizer'     => $p['custom_organizer'] ?? null,
                        'activity_year'        => $p['activity_year'] ?? (int) date('Y'),
                        'participation_status' => $partStatus,
                        'status'               => 'pending',
                    ]);
                }
            }
        }

        // Proses unggahan dokumen identitas dari staging via DocumentService (FR-03, §12.3)
        $stagedDoc = $staged['staged_document'] ?? null;
        if ($stagedDoc && !empty($stagedDoc['temp_path']) && Storage::disk('private')->exists($stagedDoc['temp_path'])) {
            $absoluteTempPath = Storage::disk('private')->path($stagedDoc['temp_path']);
            $uploadedFile = new UploadedFile(
                $absoluteTempPath,
                $stagedDoc['original_name'] ?? basename($absoluteTempPath),
                $stagedDoc['mime_type'] ?? null,
                null,
                true
            );

            try {
                $this->documentService->upload(
                    $uploadedFile,
                    Youth::class,
                    $youth->id,
                    $stagedDoc['document_type'],
                    $user
                );
                Storage::disk('private')->delete($stagedDoc['temp_path']);
            } catch (\InvalidArgumentException $e) {
                Storage::disk('private')->delete($stagedDoc['temp_path']);
                unset($staged['staged_document']);
                session(['youth_wizard_stage.' . $youth->id => $staged]);
                throw ValidationException::withMessages([
                    'identity_document' => $e->getMessage(),
                ]);
            }
        }

        session()->forget('youth_wizard_stage.' . $youth->id);
    }

    /**
     * Susun data tampilan Review Langkah 6 dengan menggabungkan data DB dan data sementara di session.
     */
    private function buildReviewSummary(?Youth $youth, array $staged): array
    {
        $identityVillageId = $staged['identity_village_id'] ?? $youth?->identity_village_id;
        $identityVillage   = $identityVillageId ? Village::with('district')->find($identityVillageId) : null;

        $domicileVillageId = array_key_exists('domicile_village_id', $staged)
            ? $staged['domicile_village_id']
            : $youth?->domicile_village_id;
        $domicileVillage   = $domicileVillageId ? Village::with('district')->find($domicileVillageId) : null;

        $educationId = array_key_exists('education_level_id', $staged)
            ? $staged['education_level_id']
            : $youth?->education_level_id;
        $education = $educationId ? EducationLevel::find($educationId) : null;

        $hasDbDoc = (bool) $youth?->documents()?->whereIn('document_type', ['ktp', 'kk', 'kia', 'kartu_pelajar'])?->exists();
        $stagedDoc = $staged['staged_document'] ?? null;

        // Resolve nama organisasi & kegiatan yang di-stage di Langkah 5 agar tampil lengkap di Review Langkah 6
        $orgMap = Organization::whereIn('id', collect($staged['staged_memberships'] ?? [])->pluck('organization_id')->filter())->pluck('name', 'id');
        $actMap = Activity::whereIn('id', collect($staged['staged_participations'] ?? [])->pluck('activity_id')->filter())->pluck('name', 'id');

        $stagedMembershipsPreview = collect($staged['staged_memberships'] ?? [])->map(fn ($m) => [
            'name'       => !empty($m['organization_id']) ? ($orgMap[$m['organization_id']] ?? 'Organisasi Dispora') : ($m['proposed_org_name'] ?? 'Organisasi Manual'),
            'is_manual'  => empty($m['organization_id']),
            'is_current' => (bool) ($m['is_current'] ?? true),
            'position'   => $m['position'] ?? 'Anggota',
            'start_year' => $m['start_year'] ?? '',
            'end_year'   => $m['end_year'] ?? null,
        ])->values()->all();

        $stagedParticipationsPreview = collect($staged['staged_participations'] ?? [])->map(fn ($p) => [
            'name'         => !empty($p['activity_id']) ? ($actMap[$p['activity_id']] ?? 'Kegiatan Dispora') : ($p['custom_activity_name'] ?? 'Kegiatan Manual'),
            'is_manual'    => empty($p['activity_id']),
            'status_label' => Participation::PARTICIPATION_STATUSES[$p['participation_status'] ?? 'pernah_mengikuti'] ?? 'Pernah Mengikuti',
            'year'         => $p['activity_year'] ?? null,
            'organizer'    => $p['custom_organizer'] ?? null,
        ])->values()->all();

        return [
            'name'                  => $youth?->name ?? '—',
            'birth_date'            => $youth?->birth_date?->translatedFormat('j F Y') ?? '—',
            'gender'                => $youth?->gender === 'L' ? 'Laki-laki' : ($youth?->gender === 'P' ? 'Perempuan' : '—'),
            'birth_place'           => $staged['birth_place'] ?? $youth?->birth_place ?? '—',
            'phone'                 => $staged['phone'] ?? $youth?->phone ?? '—',
            'email'                 => $staged['email'] ?? $youth?->email ?? '—',
            'identity_district'     => $identityVillage?->district?->name ?? '—',
            'identity_village'      => $identityVillage ? (($identityVillage->type === 'kelurahan' ? 'Kel. ' : 'Desa ') . $identityVillage->name) : '—',
            'domicile_village'      => $domicileVillage ? (($domicileVillage->type === 'kelurahan' ? 'Kel. ' : 'Desa ') . $domicileVillage->name) : null,
            'has_document'          => $hasDbDoc || !empty($stagedDoc),
            'staged_document_name'  => $stagedDoc['original_name'] ?? null,
            'education_name'        => $education?->name ?? '—',
            'school_name'           => $staged['school_name'] ?? $youth?->school_name ?? '—',
            'student_status'        => $staged['student_status'] ?? $youth?->student_status,
            'employment_status'     => $staged['employment_status'] ?? $youth?->employment_status,
            'staged_achievements'   => $staged['staged_achievements'] ?? [],
            'staged_memberships'    => $stagedMembershipsPreview,
            'staged_participations' => $stagedParticipationsPreview,
        ];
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
            // Gunakan pengajuan draft yang ada atau buat pengajuan versi 1
            $submission = Submission::where('subject_type', Youth::class)
                ->where('subject_id', $youth->id)
                ->where('status', Submission::STATUS_DRAFT)
                ->latest('id')
                ->first();

            if (!$submission) {
                $submission = Submission::create([
                    'subject_type'    => Youth::class,
                    'subject_id'      => $youth->id,
                    'submission_type' => 'registration_youth',
                    'submitted_by'    => auth()->id(),
                    'payload_summary' => ['fields' => ['name', 'birth_date', 'gender', 'village', 'education']],
                    'status'          => Submission::STATUS_DRAFT,
                    'version'         => 1,
                    'is_active'       => true,
                ]);
            }

            // Jalankan state machine pengajuan awal
            $this->workflow->submit($submission, auth()->user());

            // Catat tahun data & konfirmasi awal
            $youth->update([
                'data_year'         => now()->year,
                'last_confirmed_at' => now(),
            ]);

            return redirect()->route('youth.dashboard')
                ->with('success', 'Formulir Profil Pemuda berhasil diajukan! Pengajuan Anda kini menunggu pemeriksaan pihak Operator Kelurahan/Desa.');
        });
    }

    /**
     * Cek kelengkapan profil sebelum submit (FR-03).
     */
    private function checkCompleteness(?Youth $youth, array $staged = []): array
    {
        if (!$youth) {
            return ['can_submit' => false, 'missing' => ['Profil belum dibuat']];
        }

        $missing = [];

        // Kolom wajib (BR-05) — mempertimbangkan data tersimpan maupun data staging langkah 1-3
        $identityVillageId = $staged['identity_village_id'] ?? $youth->identity_village_id;
        $educationLevelId  = array_key_exists('education_level_id', $staged) ? $staged['education_level_id'] : $youth->education_level_id;

        if (!$youth->name) $missing[] = 'Nama lengkap';
        if (!$youth->birth_date) $missing[] = 'Tanggal lahir';
        if (!$youth->gender) $missing[] = 'Jenis kelamin';
        if (!$identityVillageId) $missing[] = 'Kecamatan dan Desa/Kelurahan';
        if (!$educationLevelId) $missing[] = 'Pendidikan terakhir';

        // Dokumen identitas wajib sebelum submit (FR-03, BR-04)
        $hasIdentityDoc = $youth->documents()
            ->whereIn('document_type', ['ktp', 'kk', 'kia', 'kartu_pelajar'])
            ->exists() || !empty($staged['staged_document']['temp_path']);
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
