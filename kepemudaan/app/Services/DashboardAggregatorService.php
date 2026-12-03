<?php

namespace App\Services;

use App\Models\Organization;
use App\Models\Submission;
use App\Models\User;
use App\Models\Youth;
use App\Models\YouthAchievement;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * DashboardAggregatorService — Agregasi data dashboard per role (§10).
 *
 * PRINSIP:
 * - Semua query melewati ScopeResolver (AT-04)
 * - Jika tidak ada data → return 0 / array kosong, BUKAN dummy data
 * - Agregat berat di-cache dengan TTL 5 menit
 * - Cache diinvalidasi saat ada approval baru
 */
class DashboardAggregatorService
{
    private const CACHE_TTL_SECONDS = 300; // 5 menit

    public function __construct(
        private readonly ScopeResolver $scopeResolver,
    ) {}

    // -------------------------------------------------------------------------
    // Core aggregates (melewati scope array)
    // -------------------------------------------------------------------------

    /**
     * Total pemuda unik yang approved + verified_local + usia eligible.
     *
     * @param  array{type: string, id: int|null} $scope
     */
    public function getTotalApprovedYouth(array $scope): int
    {
        return (int) Cache::remember(
            $this->cacheKey('total_approved', $scope),
            self::CACHE_TTL_SECONDS,
            fn () => $this->baseYouthQuery($scope)
                ->approved()
                ->verifiedLocal()
                ->ageEligible()
                ->count()
        );
    }

    /**
     * Breakdown gender pemuda approved + usia eligible.
     *
     * @param  array{type: string, id: int|null} $scope
     * @return array{L: int, P: int, total: int}
     */
    public function getGenderBreakdown(array $scope): array
    {
        $rows = Cache::remember(
            $this->cacheKey('gender_breakdown', $scope),
            self::CACHE_TTL_SECONDS,
            fn () => $this->baseYouthQuery($scope)
                ->approved()
                ->ageEligible()
                ->select('gender', DB::raw('COUNT(*) as total'))
                ->groupBy('gender')
                ->pluck('total', 'gender')
                ->toArray()
        );

        $l     = (int) ($rows['L'] ?? 0);
        $p     = (int) ($rows['P'] ?? 0);

        return ['L' => $l, 'P' => $p, 'total' => $l + $p];
    }

    /**
     * Distribusi usia dalam bin 5 tahun (16–20, 21–25, 26–30).
     *
     * @param  array{type: string, id: int|null} $scope
     * @return array<string, int>  key: '16-20' | '21-25' | '26-30'
     */
    public function getAgeDistribution(array $scope): array
    {
        return Cache::remember(
            $this->cacheKey('age_distribution', $scope),
            self::CACHE_TTL_SECONDS,
            function () use ($scope) {
                $today = now()->format('Y-m-d');
                $isSqlite = DB::getDriverName() === 'sqlite';

                if ($isSqlite) {
                    $ageSql = "(CAST(strftime('%Y', '{$today}') AS INTEGER) - CAST(strftime('%Y', birth_date) AS INTEGER) - (CASE WHEN strftime('%m-%d', '{$today}') < strftime('%m-%d', birth_date) THEN 1 ELSE 0 END))";
                } else {
                    $ageSql = "TIMESTAMPDIFF(YEAR, birth_date, '{$today}')";
                }

                $rows = $this->baseYouthQuery($scope)
                    ->approved()
                    ->ageEligible()
                    ->select(DB::raw("
                        CASE
                            WHEN {$ageSql} BETWEEN 16 AND 20 THEN '16-20'
                            WHEN {$ageSql} BETWEEN 21 AND 25 THEN '21-25'
                            WHEN {$ageSql} BETWEEN 26 AND 30 THEN '26-30'
                            ELSE 'lainnya'
                        END AS age_bin,
                        COUNT(*) as total
                    "))
                    ->groupBy('age_bin')
                    ->pluck('total', 'age_bin')
                    ->toArray();

                return [
                    '16-20' => (int) ($rows['16-20'] ?? 0),
                    '21-25' => (int) ($rows['21-25'] ?? 0),
                    '26-30' => (int) ($rows['26-30'] ?? 0),
                ];
            }
        );
    }

    /**
     * Breakdown status residensi.
     *
     * @param  array{type: string, id: int|null} $scope
     * @return array{verified_local: int, claimed_local: int, pending_review: int, outside_region: int}
     */
    public function getResidencyBreakdown(array $scope): array
    {
        return Cache::remember(
            $this->cacheKey('residency_breakdown', $scope),
            self::CACHE_TTL_SECONDS,
            function () use ($scope) {
                $base = $this->baseYouthQuery($scope)->ageEligible();

                return [
                    // Sudah approved dan reporting_village_id sesuai scope
                    'verified_local'  => (int) (clone $base)
                        ->where('submission_status', 'approved')
                        ->whereNotNull('reporting_village_id')
                        ->count(),

                    // Sudah ada user_id (klaim sendiri) tapi belum approved
                    'claimed_local'   => (int) (clone $base)
                        ->whereNotNull('user_id')
                        ->whereNotIn('submission_status', ['approved'])
                        ->count(),

                    // Sedang menunggu review (pending_*)
                    'pending_review'  => (int) (clone $base)
                        ->whereIn('submission_status', [
                            'pending_desa', 'pending_kecamatan', 'pending_dispora',
                        ])
                        ->count(),

                    // Domisili di luar wilayah scope (identity_village_id tidak match)
                    'outside_region'  => (int) (clone $base)
                        ->where('submission_status', 'approved')
                        ->whereNull('reporting_village_id')
                        ->count(),
                ];
            }
        );
    }

    /**
     * Jumlah antrian pending yang perlu diproses user tertentu.
     */
    public function getPendingQueueCount(User $user): int
    {
        $stage = match ($user->user_type) {
            'operator_desa'                            => 'pending_desa',
            'operator_kecamatan'                       => 'pending_kecamatan',
            'admin_dispora', 'verifikator_dispora'     => 'pending_dispora',
            default                                    => null,
        };

        if ($stage === null) {
            return 0;
        }

        $query = Youth::where('submission_status', $stage);
        $query = $this->scopeResolver->applyYouthScope($query, $user);

        return $query->count();
    }

    // -------------------------------------------------------------------------
    // Role-specific dashboard widgets
    // -------------------------------------------------------------------------

    /**
     * Widget data untuk dashboard PEMUDA.
     */
    public function getYouthDashboardData(Youth $youth): array
    {
        if ($youth === null) {
            return [];
        }

        // Hitung persentase kelengkapan aktual dari kolom wajib di database (tidak terpengaruh status verifikasi)
        $completeness        = $youth->calculateProfileCompleteness();
        $profileCompleteness = $completeness['percentage'];
        $hasSubmitted        = $youth->hasCompletedInitialSubmission();

        // Ambil seluruh riwayat pengajuan (termasuk versi lama / ditolak yang diarsipkan)
        $allSubmissions = Submission::where('subject_type', Youth::class)
            ->where('subject_id', $youth->id)
            ->with(['verificationActions.actor'])
            ->latest('id')
            ->get();

        $latestSubmission = $allSubmissions->first();

        // Catatan / alasan perbaikan atau penolakan terbaru
        $latestFeedbackReason = $youth->revision_reason;
        if (empty($latestFeedbackReason)) {
            $feedbackAction = $allSubmissions
                ->flatMap(fn ($s) => $s->verificationActions)
                ->whereIn('action', ['return', 'return_revision', 'reject'])
                ->sortByDesc('id')
                ->first();
            $latestFeedbackReason = $feedbackAction?->reason;
        }

        // Timeline aktual dari seluruh pengajuan & aksi verifikasi
        $events = [];
        if ($youth->created_at) {
            $events[] = [
                'ts'     => $youth->created_at->timestamp,
                'label'  => 'Pendaftaran Akun & Inisialisasi Profil',
                'date'   => $youth->created_at->translatedFormat('d M Y, H:i') . ' WIB',
                'reason' => null,
                'action' => 'init',
            ];
        }

        foreach ($allSubmissions->sortBy('id') as $sub) {
            $historyEntries = is_array($sub->payload_summary['submission_history'] ?? null)
                ? $sub->payload_summary['submission_history']
                : [];

            if (!empty($historyEntries)) {
                foreach ($historyEntries as $h) {
                    $tsCarbon = !empty($h['submitted_at']) ? \Carbon\Carbon::parse($h['submitted_at']) : $sub->submitted_at;
                    $events[] = [
                        'ts'     => $tsCarbon?->timestamp ?? ($sub->created_at?->timestamp ?? 0),
                        'label'  => !empty($h['is_resubmit'])
                            ? 'Pengajuan Ulang Dikirim (Versi #' . ($h['version'] ?? $sub->version ?? 1) . ')'
                            : 'Pengajuan Awal Dikirim (Versi #' . ($h['version'] ?? $sub->version ?? 1) . ')',
                        'date'   => $tsCarbon ? $tsCarbon->translatedFormat('d M Y, H:i') . ' WIB' : '',
                        'reason' => $h['note'] ?? null,
                        'action' => 'submit',
                    ];
                }
            } elseif ($sub->submitted_at) {
                $events[] = [
                    'ts'     => $sub->submitted_at->timestamp,
                    'label'  => 'Pengajuan Dikirim (Versi #' . ($sub->version ?? 1) . ')',
                    'date'   => $sub->submitted_at->translatedFormat('d M Y, H:i') . ' WIB',
                    'reason' => null,
                    'action' => 'submit',
                ];
            }

            foreach ($sub->verificationActions->sortBy('id') as $act) {
                $stageLabel = match ($act->stage) {
                    'desa'      => 'Operator Kelurahan/Desa',
                    'kecamatan' => 'Operator Kecamatan',
                    'dispora'   => 'Verifikator Dispora',
                    'okp'       => 'Pengurus OKP',
                    default     => ucfirst((string) $act->stage),
                };
                $actionTitle = match ($act->action) {
                    'approve'                   => 'Disetujui oleh ' . $stageLabel,
                    'return', 'return_revision' => 'Dikembalikan untuk Perbaikan oleh ' . $stageLabel,
                    'reject'                    => 'Ditolak oleh ' . $stageLabel,
                    default                     => ucfirst((string) $act->action) . ' (' . $stageLabel . ')',
                };
                $events[] = [
                    'ts'     => $act->acted_at?->timestamp ?? ($act->created_at?->timestamp ?? 0),
                    'label'  => $actionTitle,
                    'date'   => ($act->acted_at ?? $act->created_at)?->translatedFormat('d M Y, H:i') . ' WIB',
                    'reason' => $act->reason,
                    'action' => $act->action === 'return' ? 'return_revision' : $act->action,
                ];
            }
        }

        usort($events, fn ($a, $b) => $a['ts'] <=> $b['ts']);
        $timeline = array_map(fn ($e) => [
            'label'  => $e['label'],
            'date'   => $e['date'],
            'reason' => $e['reason'],
            'action' => $e['action'],
        ], $events);

        // Partisipasi kegiatan
        $activities = $youth->participations()
            ->with('activity')
            ->get()
            ->map(fn($p) => [
                'name'   => $p->activity_display_name,
                'date'   => $p->activity?->start_date?->format('d M Y') ?? ($p->activity_year ? 'Tahun ' . $p->activity_year : ''),
                'status' => $p->participation_status_label,
            ])
            ->toArray();

        // Keanggotaan organisasi
        $memberships = $youth->memberships()
            ->with('organization')
            ->get()
            ->map(fn($m) => [
                'org_name'   => $m->org_display_name,
                'position'   => $m->position ?? 'Anggota',
                'start_year' => $m->start_year ?? '',
                'end_year'   => $m->end_year ?? '',
                'is_current' => (bool) $m->is_current,
            ])
            ->toArray();

        return [
            'submission_status'            => $youth->submission_status,
            'has_submitted'                => $hasSubmitted,
            'can_resubmit'                 => in_array($youth->submission_status, ['needs_revision', 'rejected'], true),
            'revision_reason'              => $latestFeedbackReason,
            'submission_version'           => $latestSubmission?->version ?? 0,
            'submission_history_count'     => $allSubmissions->count(),
            'latest_submission_updated_at' => $latestSubmission?->updated_at?->translatedFormat('j M Y, H.i'),
            'age_status'                   => $youth->age_status,
            'is_age_eligible'              => $youth->isAgeEligibleOn(),
            'data_year'                    => $youth->data_year,
            'needs_update'                 => $youth->needsUpdate(),
            'last_confirmed_at'            => $youth->last_confirmed_at?->toDateString(),
            'membership_count'             => $youth->memberships()->count(),
            'participation_count'          => $youth->participations()->count(),
            'achievement_count'            => $youth->achievements()->count(),
            'achievements'                 => $youth->achievements()->latest('year')->get(),
            'profile_completeness'         => $profileCompleteness,
            'completeness_detail'          => $completeness,
            'timeline'                     => $timeline,
            'activities'                   => $activities,
            'memberships'                  => $memberships,
        ];
    }

    /**
     * Statistik agregat prestasi pemuda terverifikasi lokal tingkat kabupaten (FR-18.1 Dispora, AT-24).
     *
     * Catatan arsitektur:
     * - Hanya data skalar (total, by_level) yang disimpan ke cache.
     * - Daftar 5 prestasi terbaru diambil live untuk menghindari isu deserialisasi
     *   objek Eloquent Collection pada driver cache.
     */
    public function getAchievementStats(array $scope = []): array
    {
        $scopeType = $scope['type'] ?? 'kabupaten';
        $scopeId = $scope['id'] ?? 'all';

        $applyYouthScope = function ($q) use ($scopeType, $scopeId) {
            $q->where('submission_status', 'approved')
              ->where('residency_status', 'verified_local');
            if ($scopeType === 'village' && $scopeId) {
                $q->where('reporting_village_id', (int) $scopeId);
            } elseif ($scopeType === 'district' && $scopeId) {
                $q->whereHas('reportingVillage', fn($vq) => $vq->where('district_id', (int) $scopeId));
            }
        };

        $cachedAggregates = Cache::remember(
            "dashboard_achievements_{$scopeType}_{$scopeId}",
            self::CACHE_TTL_SECONDS,
            function () use ($applyYouthScope) {
                $base = YouthAchievement::query()->whereHas('youth', $applyYouthScope);

                $total = (clone $base)->count();

                $levels = ['internasional', 'nasional', 'provinsi', 'kabupaten', 'kecamatan', 'desa'];
                $byLevel = [];
                foreach ($levels as $lvl) {
                    $byLevel[$lvl] = (clone $base)->where('level', $lvl)->count();
                }

                return [
                    'total'    => $total,
                    'by_level' => $byLevel,
                ];
            }
        );

        $recent = YouthAchievement::query()
            ->whereHas('youth', $applyYouthScope)
            ->with(['youth.identityVillage.district'])
            ->latest('id')
            ->take(5)
            ->get();

        return [
            'total'    => $cachedAggregates['total'] ?? 0,
            'by_level' => $cachedAggregates['by_level'] ?? [],
            'recent'   => $recent,
        ];
    }

    /**
     * Widget data untuk dashboard OKP.
     */
    public function getOkpDashboardData(Organization $org): array
    {
        if ($org === null) {
            return [];
        }

        $activePeriod = $org->activePeriod;

        return [
            'organization_name'     => $org->name,
            'verification_status'   => $org->verification_status,
            'is_operationally_active' => $org->is_operationally_active,
            'active_period'         => $activePeriod ? [
                'start_year' => $activePeriod->start_year ?? null,
                'end_year'   => $activePeriod->end_year ?? null,
                'status'     => $activePeriod->status ?? null,
            ] : null,
            'member_count'          => $org->memberships()
                ->where('verification_status', 'approved')
                ->count(),
        ];
    }

    /**
     * Widget data untuk dashboard OPERATOR (desa/kecamatan), mendukung filter kelurahan/desa bagi operator kecamatan.
     */
    public function getOperatorDashboardData(User $user, ?array $overrideScope = null): array
    {
        $scope = $overrideScope ?? $this->scopeFromUser($user);

        $pendingStage = $user->user_type === 'operator_desa' ? 'pending_desa' : 'pending_kecamatan';
        $pendingCount = $this->baseYouthQuery($scope)->where('submission_status', $pendingStage)->count();

        return [
            'total_approved'        => $this->getTotalApprovedYouth($scope),
            'pending_queue'         => $pendingCount,
            'gender_breakdown'      => $this->getGenderBreakdown($scope),
            'age_distribution'      => $this->getAgeDistribution($scope),
            'residency_breakdown'   => $this->getResidencyBreakdown($scope),
        ];
    }

    /**
     * Widget data untuk dashboard ADMIN_DISPORA / VERIFIKATOR (mendukung filter kecamatan & kelurahan/desa).
     */
    public function getDisporaDashboardData(?array $overrideScope = null): array
    {
        $scope = $overrideScope ?? ['type' => 'kabupaten', 'id' => null];

        $pendingDisporaYouth = $this->baseYouthQuery($scope)->where('submission_status', 'pending_dispora')->count();

        $orgQuery = Organization::query();
        if ($scope['type'] === 'village' && $scope['id']) {
            $orgQuery->where('local_village_id', (int) $scope['id']);
        } elseif ($scope['type'] === 'district' && $scope['id']) {
            $orgQuery->whereHas('localVillage', fn($vq) => $vq->where('district_id', (int) $scope['id']));
        }
        $approvedOkpCount = (clone $orgQuery)->where('verification_status', 'approved')->count();
        $pendingOkp = (clone $orgQuery)->where('verification_status', 'pending_dispora')->count();

        return [
            'total_approved'        => $this->getTotalApprovedYouth($scope),
            'pending_queue_dispora' => $pendingDisporaYouth,
            'pending_youth_dispora' => $pendingDisporaYouth,
            'approved_okp_count'    => $approvedOkpCount,
            'pending_okp'           => $pendingOkp,
            'pending_history'       => 0,
            'pending_activity'      => 0,
            'gender_breakdown'      => $this->getGenderBreakdown($scope),
            'age_distribution'      => $this->getAgeDistribution($scope),
            'residency_breakdown'   => $this->getResidencyBreakdown($scope),
            'achievement_stats'     => $this->getAchievementStats($scope),
        ];
    }

    /**
     * Widget data untuk dashboard PIMPINAN (mendukung filter kecamatan & kelurahan/desa).
     */
    public function getPimpinanDashboardData(?array $overrideScope = null): array
    {
        $scope = $overrideScope ?? ['type' => 'kabupaten', 'id' => null];

        return [
            'total_approved'      => $this->getTotalApprovedYouth($scope),
            'gender_breakdown'    => $this->getGenderBreakdown($scope),
            'age_distribution'    => $this->getAgeDistribution($scope),
            'residency_breakdown' => $this->getResidencyBreakdown($scope),
            'achievement_stats'   => $this->getAchievementStats($scope),
        ];
    }

    // -------------------------------------------------------------------------
    // Cache invalidation
    // -------------------------------------------------------------------------

    /**
     * Invalidasi cache agregat yang terdampak saat ada approval baru.
     * Dipanggil dari SubmissionWorkflow atau observer saat status berubah ke approved.
     */
    public function invalidateForYouth(Youth $youth): void
    {
        $scopes = [
            ['type' => 'kabupaten', 'id' => null],
        ];

        if ($youth->reportingVillage) {
            $scopes[] = ['type' => 'village',   'id' => $youth->reporting_village_id];
            $scopes[] = ['type' => 'district',  'id' => $youth->reportingVillage->district_id];
        }

        $keys = ['total_approved', 'gender_breakdown', 'age_distribution', 'residency_breakdown'];

        foreach ($scopes as $scope) {
            foreach ($keys as $key) {
                Cache::forget($this->cacheKey($key, $scope));
            }
        }
        Cache::forget('dashboard_achievements_kabupaten');
    }

    // -------------------------------------------------------------------------
    // Internal helpers
    // -------------------------------------------------------------------------

    /**
     * Query dasar Youth yang sudah dibatasi scope wilayah.
     *
     * @param  array{type: string, id: int|null} $scope
     */
    private function baseYouthQuery(array $scope): \Illuminate\Database\Eloquent\Builder
    {
        $query = Youth::query();

        return match ($scope['type']) {
            'village'    => $query->inVillage((int) $scope['id']),
            'district'   => $query->inDistrict((int) $scope['id']),
            'kabupaten'  => $query, // seluruh kabupaten
            default      => $query->whereRaw('1 = 0'), // deny unknown scope
        };
    }

    /**
     * Buat cache key yang deterministik dari nama metrik + scope.
     */
    private function cacheKey(string $metric, array $scope): string
    {
        return sprintf(
            'dashboard:%s:%s:%s',
            $metric,
            $scope['type'],
            $scope['id'] ?? 'all'
        );
    }

    /**
     * Konversi user ke scope array berdasarkan user_type.
     *
     * @return array{type: string, id: int|null}
     */
    private function scopeFromUser(User $user): array
    {
        return match ($user->user_type) {
            'operator_desa'      => ['type' => 'village',  'id' => $user->village_id],
            'operator_kecamatan' => ['type' => 'district', 'id' => $user->district_id],
            default              => ['type' => 'kabupaten','id' => null],
        };
    }
}
