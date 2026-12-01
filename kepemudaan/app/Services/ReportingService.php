<?php

namespace App\Services;

use App\Models\Youth;
use App\Models\Organization;
use App\Models\District;
use App\Models\Village;
use Carbon\Carbon;
use Illuminate\Support\Collection;

/**
 * ReportingService — statistik dan agregat untuk dashboard (FR-10, §10).
 *
 * ATURAN:
 * - Setiap statistik WAJIB menyertakan denominator, tanggal acuan, dan cakupan scope (§10)
 * - Denominator nol → "belum ada data", BUKAN pembagian nol (AT-13)
 * - Tidak ada angka IPP rekaan (AT-13, §4.1)
 * - Jumlah anggota agregat OKP ≠ jumlah individu unik (BR-09)
 * - Rekap kabupaten TIDAK menjumlahkan anggota berbagai organisasi (§10)
 */
class ReportingService
{
    private AgeService $ageService;

    public function __construct(AgeService $ageService)
    {
        $this->ageService = $ageService;
    }

    /**
     * Statistik dashboard utama untuk scope tertentu.
     * Return array dengan denominator dan tanggal acuan di setiap metrik.
     */
    public function getDashboardStats(array $scope, ?Carbon $referenceDate = null): array
    {
        $referenceDate = $referenceDate ?? now();
        $dateRange = $this->ageService->getEligibleBirthDateRange($referenceDate);

        // Base query: pemuda approved + memenuhi usia + sesuai scope
        $baseQuery = fn() => Youth::query()
            ->approved()
            ->whereBetween('birth_date', [$dateRange['min'], $dateRange['max']])
            ->when(isset($scope['village_id']), fn($q) => $q->where('reporting_village_id', $scope['village_id']))
            ->when(isset($scope['district_id']), fn($q) => $q->whereHas(
                'reportingVillage',
                fn($vq) => $vq->where('district_id', $scope['district_id'])
            ));

        $total = $baseQuery()->count();

        // Jika tidak ada data, kembalikan "belum ada data" (AT-13)
        if ($total === 0) {
            return $this->emptyStats($referenceDate, $scope);
        }

        // Gender distribution
        $genderCounts = $baseQuery()
            ->selectRaw('gender, COUNT(*) as count')
            ->groupBy('gender')
            ->pluck('count', 'gender');

        // Distribusi usia (kelompok)
        $ageBrackets = $this->getAgeBrackets($baseQuery(), $referenceDate);

        // Distribusi pendidikan
        $educationDist = $baseQuery()
            ->with('educationLevel')
            ->selectRaw('education_level_id, COUNT(*) as count')
            ->groupBy('education_level_id')
            ->get()
            ->mapWithKeys(fn($row) => [
                $row->educationLevel?->name ?? 'Tidak diketahui' => $row->count
            ]);

        // OKP aktif (dalam scope)
        $activeOkpCount = Organization::query()
            ->where('verification_status', 'approved')
            ->where('is_operationally_active', true)
            ->when(isset($scope['village_id']), fn($q) => $q->where('local_village_id', $scope['village_id']))
            ->count();

        // Antrean verifikasi (BUKAN statistik populasi, hanya antrian)
        $pendingQueue = Youth::query()
            ->whereIn('submission_status', ['pending_desa', 'pending_kecamatan', 'pending_dispora'])
            ->when(isset($scope['village_id']), fn($q) => $q->where('reporting_village_id', $scope['village_id']))
            ->count();

        return [
            'reference_date'    => $referenceDate->format('d M Y'),
            'reference_date_iso'=> $referenceDate->toDateString(),
            'scope'             => $this->formatScopeLabel($scope),
            'has_data'          => true,

            'total_youth' => [
                'value'       => $total,
                'denominator' => 'Pemuda unik memenuhi usia dan disetujui',
                'note'        => 'Hanya data terverifikasi dalam scope',
            ],

            'gender' => [
                'male'        => $genderCounts->get('L', 0),
                'female'      => $genderCounts->get('P', 0),
                'total'       => $total,
                'denominator' => $total,
                'male_pct'    => $total > 0 ? round($genderCounts->get('L', 0) / $total * 100, 1) : null,
                'female_pct'  => $total > 0 ? round($genderCounts->get('P', 0) / $total * 100, 1) : null,
            ],

            'age_brackets'   => $ageBrackets,
            'education'      => $educationDist->toArray(),
            'active_okp'     => $activeOkpCount,
            'pending_queue'  => $pendingQueue,

            // Catatan: tidak ada skor IPP rekaan (AT-13)
            'ipp_note' => 'Data pendukung IPP tersedia. Skor IPP resmi tidak dihitung oleh sistem ini.',
        ];
    }

    /**
     * Distribusi usia dalam kelompok umur.
     */
    private function getAgeBrackets($baseQuery, Carbon $referenceDate): array
    {
        $brackets = [
            '16-17' => [16, 17],
            '18-20' => [18, 20],
            '21-24' => [21, 24],
            '25-27' => [25, 27],
            '28-30' => [28, 30],
        ];

        $result = [];
        foreach ($brackets as $label => [$minAge, $maxAge]) {
            $maxDate = $referenceDate->copy()->subYears($minAge);
            $minDate = $referenceDate->copy()->subYears($maxAge + 1)->addDay();
            $result[$label] = (clone $baseQuery)->whereBetween('birth_date', [$minDate, $maxDate])->count();
        }

        return $result;
    }

    /**
     * Return kosong dengan keterangan "belum ada data" (AT-13).
     */
    private function emptyStats(Carbon $referenceDate, array $scope): array
    {
        return [
            'reference_date' => $referenceDate->format('d M Y'),
            'scope'          => $this->formatScopeLabel($scope),
            'has_data'       => false,
            'empty_message'  => 'Belum ada data pemuda terverifikasi untuk filter ini.',
        ];
    }

    private function formatScopeLabel(array $scope): string
    {
        if (isset($scope['village_id'])) {
            $village = Village::find($scope['village_id']);
            return 'Desa/Kel. ' . ($village?->name ?? 'Tidak diketahui');
        }
        if (isset($scope['district_id'])) {
            $district = District::find($scope['district_id']);
            return 'Kec. ' . ($district?->name ?? 'Tidak diketahui');
        }
        return 'Kabupaten Muara Enim';
    }
}
