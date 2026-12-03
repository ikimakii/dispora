<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\Submission;
use App\Models\Village;
use App\Models\Youth;
use App\Services\ChartDataProviderService;
use App\Services\DashboardAggregatorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * DashboardController — FR-18: Dashboard per Role.
 *
 * Controller ini mendispatch ke view dan data yang berbeda berdasarkan role user.
 * PRINSIP:
 * - Scope-first: semua query melewati scope resolver (AT-04, AT-22)
 * - Tidak ada query global yang melewati policy
 * - Widget kosong → "belum ada data", bukan dummy/nol menyesatkan
 */
class DashboardController extends Controller
{
    public function __construct(
        private readonly DashboardAggregatorService $aggregator,
        private readonly ChartDataProviderService   $chartProvider,
    ) {}

    /**
     * Tampilkan dashboard sesuai role user yang sedang login.
     * GET /dashboard
     */
    public function index(Request $request): \Illuminate\View\View|\Illuminate\Http\RedirectResponse
    {
        $user = auth()->user();

        // Dispatch ke view + data berdasarkan role (FR-18.1)
        if ($user->user_type === 'pemuda') {
            return $this->youthDashboard();
        }

        if ($user->user_type === 'admin_okp') {
            return $this->okpDashboard();
        }

        if ($user->user_type === 'operator_desa' || $user->user_type === 'operator_kecamatan') {
            return $this->operatorDashboard($request);
        }

        if ($user->user_type === 'verifikator_dispora') {
            return $this->verifikatorDashboard($request);
        }

        if ($user->user_type === 'admin_dispora') {
            return $this->disporaDashboard($request);
        }

        if ($user->user_type === 'pimpinan') {
            return $this->pimpinanSummary($request);
        }

        // Role tidak dikenal — redirect ke halaman status
        return redirect()->route('youth.status');
    }

    /**
     * Dashboard Pemuda.
     */
    public function youthDashboard(): \Illuminate\View\View|\Illuminate\Http\RedirectResponse
    {
        $user = auth()->user();
        $youth = $user?->youth()->first();
        if (!$youth) {
            return redirect()->route('youth.profile.step', 1);
        }
        $youth->load(['identityVillage.district', 'educationLevel']);

        return view('youth.dashboard', [
            'youth' => $youth,
            'data'  => $this->aggregator->getYouthDashboardData($youth),
        ]);
    }

    /**
     * Dashboard Dispora Administrator (mendukung filter Kecamatan & Kelurahan/Desa).
     */
    public function disporaDashboard(?Request $request = null): \Illuminate\View\View
    {
        $request = $request ?? request();
        $resolved = $this->resolveFilteredScope(auth()->user(), $request);
        $districts = District::with(['villages' => fn($q) => $q->orderBy('name')])->orderBy('name')->get();

        return view('dispora.dashboard', [
            'data'        => $this->aggregator->getDisporaDashboardData($resolved['scope']),
            'scope'       => $resolved['scope'],
            'districts'   => $districts,
            'filters'     => $resolved['filters'],
            'scopeLabel'  => $resolved['label'],
        ]);
    }

    /**
     * Dashboard Operator Wilayah (Desa/Kecamatan) — Operator Kecamatan bisa filter per Kelurahan/Desa.
     */
    public function operatorDashboard(?Request $request = null): \Illuminate\View\View
    {
        $request = $request ?? request();
        $user = auth()->user();
        $resolved = $this->resolveFilteredScope($user, $request);
        $villages = $user->user_type === 'operator_kecamatan' && $user->district_id
            ? Village::where('district_id', $user->district_id)->orderBy('name')->get()
            : collect();

        return view('operator.dashboard', [
            'data'       => $this->aggregator->getOperatorDashboardData($user, $resolved['scope']),
            'scope'      => $resolved['scope'],
            'villages'   => $villages,
            'filters'    => $resolved['filters'],
            'scopeLabel' => $resolved['label'],
        ]);
    }

    /**
     * Dashboard Organisasi Kepemudaan (OKP).
     */
    public function okpDashboard(): \Illuminate\View\View|\Illuminate\Http\RedirectResponse
    {
        $user = auth()->user();
        $org = $user?->organization;
        if (!$org) {
            return redirect()->route('okp.profile');
        }
        return view('okp.dashboard', [
            'data' => $this->aggregator->getOkpDashboardData($org),
        ]);
    }

    /**
     * Dashboard Verifikator Dispora.
     */
    public function verifikatorDashboard(?Request $request = null): \Illuminate\View\View
    {
        $request = $request ?? request();
        $resolved = $this->resolveFilteredScope(auth()->user(), $request);
        return view('verifikator.dashboard', [
            'data'       => $this->aggregator->getDisporaDashboardData($resolved['scope']),
            'filters'    => $resolved['filters'],
            'scopeLabel' => $resolved['label'],
        ]);
    }

    /**
     * Ringkasan Eksekutif Pimpinan (mendukung filter Kecamatan & Kelurahan/Desa).
     */
    public function pimpinanSummary(?Request $request = null): \Illuminate\View\View
    {
        $request = $request ?? request();
        $resolved = $this->resolveFilteredScope(auth()->user(), $request);
        $districts = District::with(['villages' => fn($q) => $q->orderBy('name')])->orderBy('name')->get();

        return view('pimpinan.summary', [
            'data'       => $this->aggregator->getPimpinanDashboardData($resolved['scope']),
            'districts'  => $districts,
            'filters'    => $resolved['filters'],
            'scopeLabel' => $resolved['label'],
        ]);
    }

    /**
     * Badge counter antrean untuk polling ringan — FR-16 (MUST: badge).
     * GET /api/v1/dashboard/badge-count
     */
    public function badgeCount(Request $request): JsonResponse
    {
        $user  = auth()->user();
        $count = $this->aggregator->getPendingQueueCount($user);

        return response()->json(['count' => $count]);
    }

    /**
     * Data grafik per tipe — FR-19 (mendukung filter district_id & village_id sesuai hak akses).
     * GET /api/v1/dashboard/chart/{type}
     */
    public function chartData(Request $request, string $type): JsonResponse
    {
        $user     = auth()->user();
        $resolved = $this->resolveFilteredScope($user, $request);
        $scope    = $resolved['scope'];

        $data = match ($type) {
            'gender'       => $this->chartProvider->getGenderChartData($scope),
            'age'          => $this->chartProvider->getAgeDistributionChartData($scope),
            'district'     => $this->chartProvider->getDistrictChartData(),
            'trend'        => $this->chartProvider->getMonthlyTrendData($scope, (int) now()->year),
            'education'    => $this->chartProvider->getEducationChartData($scope),
            'verification' => $this->chartProvider->getVerificationStatusChartData($scope),
            default        => ['error' => 'Tipe grafik tidak dikenal'],
        };

        return response()->json($data);
    }

    // -------------------------------------------------------------------------
    // Internal
    // -------------------------------------------------------------------------

    /**
     * Resolusi scope wilayah yang aman berdasarkan hak akses user + filter opsional kecamatan/kelurahan/desa.
     *
     * @return array{scope: array{type: string, id: int|null}, filters: array{district_id: string, village_id: string}, label: string}
     */
    private function resolveFilteredScope(\App\Models\User $user, Request $request): array
    {
        // 1. Operator Desa — selalu terkunci pada desa tugasnya
        if ($user->user_type === 'operator_desa' && $user->village_id) {
            return [
                'scope'   => ['type' => 'village', 'id' => (int) $user->village_id],
                'filters' => ['district_id' => (string) $user->district_id, 'village_id' => (string) $user->village_id],
                'label'   => 'Desa/Kelurahan ' . ($user->village?->name ?? '-'),
            ];
        }

        // 2. Operator Kecamatan — boleh memfilter Kelurahan/Desa di dalam kecamatannya saja
        if ($user->user_type === 'operator_kecamatan' && $user->district_id) {
            $reqVillageId = $request->filled('village_id') ? (int) $request->input('village_id') : null;
            if ($reqVillageId) {
                $village = Village::where('id', $reqVillageId)->where('district_id', $user->district_id)->first();
                if ($village) {
                    return [
                        'scope'   => ['type' => 'village', 'id' => $village->id],
                        'filters' => ['district_id' => (string) $user->district_id, 'village_id' => (string) $village->id],
                        'label'   => ($village->type === 'kelurahan' ? 'Kelurahan ' : 'Desa ') . $village->name . ', Kec. ' . ($user->district?->name ?? '-'),
                    ];
                }
            }

            return [
                'scope'   => ['type' => 'district', 'id' => (int) $user->district_id],
                'filters' => ['district_id' => (string) $user->district_id, 'village_id' => ''],
                'label'   => 'Seluruh Kelurahan/Desa di Kec. ' . ($user->district?->name ?? '-'),
            ];
        }

        // 3. Dispora / Verifikator / Pimpinan — bebas memfilter Kecamatan & Kelurahan/Desa
        $reqDistrictId = $request->filled('district_id') ? (int) $request->input('district_id') : null;
        $reqVillageId  = $request->filled('village_id') ? (int) $request->input('village_id') : null;

        if ($reqVillageId) {
            $village = Village::with('district')->find($reqVillageId);
            if ($village) {
                return [
                    'scope'   => ['type' => 'village', 'id' => $village->id],
                    'filters' => ['district_id' => (string) $village->district_id, 'village_id' => (string) $village->id],
                    'label'   => ($village->type === 'kelurahan' ? 'Kelurahan ' : 'Desa ') . $village->name . ', Kec. ' . ($village->district?->name ?? '-'),
                ];
            }
        }

        if ($reqDistrictId) {
            $district = District::find($reqDistrictId);
            if ($district) {
                return [
                    'scope'   => ['type' => 'district', 'id' => $district->id],
                    'filters' => ['district_id' => (string) $district->id, 'village_id' => ''],
                    'label'   => 'Kecamatan ' . $district->name,
                ];
            }
        }

        return [
            'scope'   => ['type' => 'kabupaten', 'id' => null],
            'filters' => ['district_id' => '', 'village_id' => ''],
            'label'   => 'Seluruh Kabupaten Muara Enim (22 Kecamatan)',
        ];
    }

    /**
     * Konversi user ke scope array berdasarkan role/penugasan.
     *
     * @return array{type: string, id: int|null}
     */
    private function scopeFromUser(\App\Models\User $user): array
    {
        if ($user->user_type === 'operator_desa' && $user->village_id) {
            return ['type' => 'village', 'id' => $user->village_id];
        }

        if ($user->user_type === 'operator_kecamatan' && $user->district_id) {
            return ['type' => 'district', 'id' => $user->district_id];
        }

        return ['type' => 'kabupaten', 'id' => null];
    }
}

