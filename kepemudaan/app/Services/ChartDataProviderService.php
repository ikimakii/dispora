<?php

namespace App\Services;

use App\Models\Youth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * ChartDataProviderService — Menyiapkan data grafik untuk dashboard (§10, FR-11).
 *
 * ATURAN:
 * - Semua data dari DB (GROUP BY), BUKAN dari client atau kalkulasi PHP
 * - Denominator selalu disertakan di summary
 * - Kategori "belum diisi" / "belum terverifikasi" WAJIB ditampilkan
 * - Data historis WAJIB dari annual_snapshots, bukan data live
 * - table_data disertakan untuk aksesibilitas (alternatif tabel)
 */
class ChartDataProviderService
{
    private const CACHE_TTL_SECONDS = 300; // 5 menit

    public function __construct(
        private readonly DashboardAggregatorService $aggregator,
    ) {}

    // -------------------------------------------------------------------------
    // Gender chart
    // -------------------------------------------------------------------------

    /**
     * Data untuk donut/bar chart gender.
     *
     * @param  array{type: string, id: int|null} $scope
     */
    public function getGenderChartData(array $scope): array
    {
        return Cache::remember(
            $this->cacheKey('chart_gender', $scope),
            self::CACHE_TTL_SECONDS,
            function () use ($scope) {
                $breakdown = $this->aggregator->getGenderBreakdown($scope);
                $total     = $breakdown['total'];

                // Hitung yang gender-nya tidak diisi (tidak mungkin di tabel enum, tapi defensif)
                $unfilled = max(0, $this->aggregator->getTotalApprovedYouth($scope) - $total);

                $labels   = ['Laki-laki', 'Perempuan'];
                $datasets = [[$breakdown['L'], $breakdown['P']]];

                if ($unfilled > 0) {
                    $labels[]    = 'Belum diisi';
                    $datasets[0][] = $unfilled;
                }

                return [
                    'labels'   => $labels,
                    'datasets' => [
                        [
                            'label' => 'Jumlah Pemuda',
                            'data'  => $datasets[0],
                        ],
                    ],
                    'summary'  => [
                        'total'          => $total,
                        'reference_date' => now()->toDateString(),
                        'denominator'    => $total + $unfilled,
                    ],
                    'table_data' => [
                        ['label' => 'Laki-laki',   'value' => $breakdown['L'], 'pct' => $this->pct($breakdown['L'], $total)],
                        ['label' => 'Perempuan',   'value' => $breakdown['P'], 'pct' => $this->pct($breakdown['P'], $total)],
                    ],
                ];
            }
        );
    }

    // -------------------------------------------------------------------------
    // Age distribution chart
    // -------------------------------------------------------------------------

    /**
     * Data untuk bar chart distribusi usia (bin 5 tahun).
     *
     * @param  array{type: string, id: int|null} $scope
     */
    public function getAgeDistributionChartData(array $scope): array
    {
        return Cache::remember(
            $this->cacheKey('chart_age_dist', $scope),
            self::CACHE_TTL_SECONDS,
            function () use ($scope) {
                $dist  = $this->aggregator->getAgeDistribution($scope);
                $total = array_sum($dist);

                $labels = ['16–20 Tahun', '21–25 Tahun', '26–30 Tahun'];
                $data   = [$dist['16-20'], $dist['21-25'], $dist['26-30']];

                return [
                    'labels'   => $labels,
                    'datasets' => [
                        [
                            'label' => 'Jumlah Pemuda',
                            'data'  => $data,
                        ],
                    ],
                    'summary'  => [
                        'total'          => $total,
                        'reference_date' => now()->toDateString(),
                        'denominator'    => $total,
                    ],
                    'table_data' => array_map(
                        fn ($label, $value) => [
                            'label' => $label,
                            'value' => $value,
                            'pct'   => $this->pct($value, $total),
                        ],
                        $labels,
                        $data
                    ),
                ];
            }
        );
    }

    // -------------------------------------------------------------------------
    // District distribution chart
    // -------------------------------------------------------------------------

    /**
     * Data untuk bar horizontal sebaran pemuda per kecamatan (kabupaten-wide).
     */
    public function getDistrictChartData(): array
    {
        return Cache::remember(
            'chart_district_dist',
            self::CACHE_TTL_SECONDS,
            function () {
                $rows = Youth::approved()
                    ->ageEligible()
                    ->join('regions_villages as rv', 'youths.reporting_village_id', '=', 'rv.id')
                    ->join('regions_districts as rd', 'rv.district_id', '=', 'rd.id')
                    ->select('rd.name as district_name', DB::raw('COUNT(youths.id) as total'))
                    ->groupBy('rd.id', 'rd.name')
                    ->orderByDesc('total')
                    ->get();

                $total = $rows->sum('total');

                return [
                    'labels'   => $rows->pluck('district_name')->toArray(),
                    'datasets' => [
                        [
                            'label' => 'Jumlah Pemuda',
                            'data'  => $rows->pluck('total')->toArray(),
                        ],
                    ],
                    'summary'  => [
                        'total'          => $total,
                        'reference_date' => now()->toDateString(),
                        'denominator'    => $total,
                    ],
                    'table_data' => $rows->map(fn ($r) => [
                        'label' => $r->district_name,
                        'value' => $r->total,
                        'pct'   => $this->pct($r->total, $total),
                    ])->toArray(),
                ];
            }
        );
    }

    // -------------------------------------------------------------------------
    // Monthly trend chart (dari annual_snapshots)
    // -------------------------------------------------------------------------

    /**
     * Data untuk line chart tren pendaftaran bulanan dalam satu tahun.
     * Data historis WAJIB dari annual_snapshots — bukan data live.
     *
     * @param  array{type: string, id: int|null} $scope
     * @param  int $year  Tahun yang diminta
     */
    public function getMonthlyTrendData(array $scope, int $year): array
    {
        return Cache::remember(
            $this->cacheKey("chart_monthly_{$year}", $scope),
            self::CACHE_TTL_SECONDS,
            function () use ($scope, $year) {
                // Ambil snapshot untuk tahun/scope ini
                $snapshot = \App\Models\AnnualSnapshot::where('year', $year)
                    ->where('scope_type', $scope['type'])
                    ->where('scope_id', $scope['id'])
                    ->orderByDesc('cutoff_at')
                    ->first();

                if (!$snapshot) {
                    return [
                        'labels'     => [],
                        'datasets'   => [],
                        'summary'    => ['total' => 0, 'reference_date' => null, 'denominator' => 0],
                        'table_data' => [],
                    ];
                }

                $aggregates = $snapshot->aggregates ?? [];
                $monthly    = $aggregates['monthly_trend'] ?? [];

                $labels = array_keys($monthly);
                $data   = array_values($monthly);
                $total  = array_sum($data);

                return [
                    'labels'   => $labels,
                    'datasets' => [
                        [
                            'label' => "Tren Bulanan {$year}",
                            'data'  => $data,
                        ],
                    ],
                    'summary'  => [
                        'total'          => $total,
                        'reference_date' => $snapshot->cutoff_at?->toDateString(),
                        'denominator'    => $total,
                    ],
                    'table_data' => array_map(
                        fn ($label, $value) => ['label' => $label, 'value' => $value],
                        $labels,
                        $data
                    ),
                ];
            }
        );
    }

    // -------------------------------------------------------------------------
    // Education chart
    // -------------------------------------------------------------------------

    /**
     * Data untuk bar chart distribusi pendidikan.
     * Kategori "belum diisi" WAJIB ditampilkan.
     *
     * @param  array{type: string, id: int|null} $scope
     */
    public function getEducationChartData(array $scope): array
    {
        return Cache::remember(
            $this->cacheKey('chart_education', $scope),
            self::CACHE_TTL_SECONDS,
            function () use ($scope) {
                $baseQuery = $this->scopedApprovedEligibleYouth($scope);

                $rows = (clone $baseQuery)
                    ->leftJoin('education_levels as el', 'youths.education_level_id', '=', 'el.id')
                    ->select(
                        DB::raw('COALESCE(el.name, \'Belum diisi\') as level_name'),
                        DB::raw('COUNT(youths.id) as total')
                    )
                    ->groupBy('el.id', 'el.name')
                    ->orderBy('el.sort_order')
                    ->get();

                $total = $rows->sum('total');

                return [
                    'labels'   => $rows->pluck('level_name')->toArray(),
                    'datasets' => [
                        [
                            'label' => 'Jumlah Pemuda',
                            'data'  => $rows->pluck('total')->toArray(),
                        ],
                    ],
                    'summary'  => [
                        'total'          => $total,
                        'reference_date' => now()->toDateString(),
                        'denominator'    => $total,
                    ],
                    'table_data' => $rows->map(fn ($r) => [
                        'label' => $r->level_name,
                        'value' => $r->total,
                        'pct'   => $this->pct($r->total, $total),
                    ])->toArray(),
                ];
            }
        );
    }

    // -------------------------------------------------------------------------
    // Verification status chart
    // -------------------------------------------------------------------------

    /**
     * Data untuk stacked bar chart status verifikasi.
     * Semua status WAJIB ditampilkan, termasuk "belum terverifikasi".
     *
     * @param  array{type: string, id: int|null} $scope
     */
    public function getVerificationStatusChartData(array $scope): array
    {
        return Cache::remember(
            $this->cacheKey('chart_verification', $scope),
            self::CACHE_TTL_SECONDS,
            function () use ($scope) {
                $rows = $this->scopedAgeEligibleYouth($scope)
                    ->select('submission_status', DB::raw('COUNT(*) as total'))
                    ->groupBy('submission_status')
                    ->pluck('total', 'submission_status')
                    ->toArray();

                // Label semua kemungkinan status (termasuk yang 0)
                $statuses = [
                    'draft'               => 'Draft',
                    'pending_desa'        => 'Menunggu Desa',
                    'pending_kecamatan'   => 'Menunggu Kecamatan',
                    'pending_dispora'     => 'Menunggu Dispora',
                    'needs_revision'      => 'Perlu Revisi',
                    'rejected'            => 'Ditolak',
                    'approved'            => 'Disetujui',
                ];

                $labels = array_values($statuses);
                $data   = array_map(fn ($k) => (int) ($rows[$k] ?? 0), array_keys($statuses));
                $total  = array_sum($data);

                return [
                    'labels'   => $labels,
                    'datasets' => [
                        [
                            'label' => 'Jumlah Pemuda',
                            'data'  => $data,
                        ],
                    ],
                    'summary'  => [
                        'total'          => $total,
                        'reference_date' => now()->toDateString(),
                        'denominator'    => $total,
                    ],
                    'table_data' => array_map(
                        fn ($label, $value) => [
                            'label' => $label,
                            'value' => $value,
                            'pct'   => $this->pct($value, $total),
                        ],
                        $labels,
                        $data
                    ),
                ];
            }
        );
    }

    // -------------------------------------------------------------------------
    // Internal helpers
    // -------------------------------------------------------------------------

    /**
     * Query Youth approved + ageEligible yang sudah dibatasi scope.
     */
    private function scopedApprovedEligibleYouth(array $scope): \Illuminate\Database\Eloquent\Builder
    {
        return $this->scopedAgeEligibleYouth($scope)->approved();
    }

    /**
     * Query Youth ageEligible yang sudah dibatasi scope.
     */
    private function scopedAgeEligibleYouth(array $scope): \Illuminate\Database\Eloquent\Builder
    {
        $query = Youth::query()->ageEligible();

        return match ($scope['type']) {
            'village'   => $query->inVillage((int) $scope['id']),
            'district'  => $query->inDistrict((int) $scope['id']),
            'kabupaten' => $query,
            default     => $query->whereRaw('1 = 0'),
        };
    }

    /**
     * Hitung persentase dengan safe division.
     */
    private function pct(int $value, int $total): string
    {
        if ($total === 0) {
            return '0%';
        }
        return round(($value / $total) * 100, 1) . '%';
    }

    /**
     * Cache key deterministik.
     */
    private function cacheKey(string $metric, array $scope): string
    {
        return sprintf(
            '%s:%s:%s',
            $metric,
            $scope['type'],
            $scope['id'] ?? 'all'
        );
    }
}
