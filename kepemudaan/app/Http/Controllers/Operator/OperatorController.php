<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\EducationLevel;
use App\Models\Village;
use App\Models\Youth;
use App\Services\AgeService;
use App\Services\NikService;
use App\Services\ReportingService;
use App\Services\ScopeResolver;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Controller Operator Wilayah (Desa & Kecamatan):
 * - Daftar pemuda ter-scope + pencarian + umur real-time
 * - Input data pemuda oleh operator (Assisted Registration)
 * - Lihat Detail & Ekspor PDF/Excel pemuda (keseluruhan wilayah & per peserta)
 * - Laporan Agregat Wilayah & Ekspor Resmi (PDF/Excel)
 */
class OperatorController extends Controller
{
    public function __construct(
        private ScopeResolver $scopeResolver,
        private NikService $nikService,
        private AgeService $ageService,
    ) {}

    public function youthIndex(Request $request)
    {
        $user = auth()->user();
        $youths = $this->buildScopedYouthQuery($request)->paginate(15)->withQueryString();

        $villages = $user->user_type === 'operator_desa'
            ? Village::where('id', $user->village_id)->get()
            : Village::where('district_id', $user->district_id)->orderBy('name')->get();

        $educationLevels = EducationLevel::orderBy('id')->get();

        return view('operator.youth.index', [
            'youths'          => $youths,
            'villages'        => $villages,
            'educationLevels' => $educationLevels,
            'filters'         => [
                'q'          => $request->string('q')->toString(),
                'village_id' => $request->input('village_id', ''),
                'status'     => $request->string('status')->toString(),
                'gender'     => $request->string('gender')->toString(),
            ],
        ]);
    }

    /**
     * Assisted Registration: Operator desa/kecamatan menginput data pemuda lapangan.
     * Pemuda dapat mengklaim akunnya kapan saja melalui menu Klaim Akun Profil.
     */
    public function youthStore(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name'               => ['required', 'string', 'max:200'],
            'nik'                => ['required', 'string', 'regex:/^\d{16}$/'],
            'birth_date'         => ['required', 'date', 'before:today'],
            'birth_place'        => ['nullable', 'string', 'max:120'],
            'gender'             => ['required', 'in:L,P'],
            'village_id'         => ['nullable', 'exists:regions_villages,id'],
            'education_level_id' => ['nullable', 'exists:education_levels,id'],
            'phone'              => ['nullable', 'string', 'max:30'],
        ], [
            'nik.regex' => 'NIK harus terdiri dari 16 digit angka.',
        ]);

        // Validasi rentang usia 16–30 tahun
        $birthDate = Carbon::parse($validated['birth_date']);
        $ageCheck = $this->ageService->validateForRegistration($birthDate);
        if (!$ageCheck['valid']) {
            return back()->withErrors(['birth_date' => $ageCheck['message']])->withInput();
        }

        // Cek duplikat NIK
        if ($this->nikService->isDuplicate($validated['nik'])) {
            return back()->withErrors(['nik' => 'NIK tersebut sudah terdaftar dalam sistem.'])->withInput();
        }

        // Enforce scope wilayah operator (server-side authority)
        if ($user->user_type === 'operator_desa') {
            $villageId = $user->village_id;
        } else {
            $village = Village::where('id', $validated['village_id'] ?? 0)
                ->where('district_id', $user->district_id)
                ->first();
            $villageId = $village?->id ?? Village::where('district_id', $user->district_id)->value('id');
        }

        $initialStatus = $user->user_type === 'operator_desa' ? 'pending_kecamatan' : 'pending_dispora';

        $youth = Youth::create([
            'name'                 => $validated['name'],
            'encrypted_nik'        => $this->nikService->encrypt($validated['nik']),
            'nik_fingerprint'      => $this->nikService->fingerprint($validated['nik']),
            'birth_date'           => $birthDate,
            'birth_place'          => $validated['birth_place'] ?? null,
            'gender'               => $validated['gender'],
            'identity_village_id'  => $villageId,
            'domicile_village_id'  => $villageId,
            'reporting_village_id' => $villageId,
            'education_level_id'   => $validated['education_level_id'] ?? null,
            'phone'                => $validated['phone'] ?? null,
            'data_year'            => now()->year,
            'submission_status'    => $initialStatus,
            'residency_status'     => 'verified_local',
            'created_by'           => $user->id,
        ]);

        AuditLog::record('operator_created_youth', $user->id, Youth::class, $youth->id, [
            'actor_role' => $user->user_type,
            'new_status' => $initialStatus,
        ]);

        return redirect()->route('dashboard.operator.youth')
            ->with('success', "Data pemuda {$youth->name} berhasil ditambahkan oleh operator dan siap diverifikasi pada tahap selanjutnya.");
    }

    public function youthShow(Youth $youth)
    {
        if (!$this->scopeResolver->canAccessYouth(auth()->user(), $youth)) {
            abort(403, 'Anda tidak memiliki akses ke data pemuda di luar wilayah tugas Anda.');
        }

        $youth->load([
            'reportingVillage.district',
            'identityVillage.district',
            'domicileVillage.district',
            'educationLevel',
            'achievements',
            'memberships.organization',
            'participations.activity',
            'businesses',
            'interests',
            'user',
        ]);

        return view('operator.youth.show', compact('youth'));
    }

    public function youthExportAll(Request $request, string $format)
    {
        $youths = $this->buildScopedYouthQuery($request)->get();
        $printedAt = now();
        $dateSlug = $printedAt->format('Y-m-d');

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('dispora.youth.export-pdf-all', [
                'youths'    => $youths,
                'printedAt' => $printedAt,
                'filters'   => $request->only(['q', 'status', 'gender']),
            ])->setPaper('a4', 'landscape');

            return $pdf->download("data-pemuda-wilayah-{$dateSlug}.pdf");
        }

        $html = view('dispora.youth.export-excel-all', [
            'youths'    => $youths,
            'printedAt' => $printedAt,
        ])->render();

        return response("\xEF\xBB\xBF" . $html, 200, [
            'Content-Type'        => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"data-pemuda-wilayah-{$dateSlug}.xls\"",
            'Cache-Control'       => 'max-age=0',
        ]);
    }

    public function youthExportSingle(Youth $youth, string $format)
    {
        if (!$this->scopeResolver->canAccessYouth(auth()->user(), $youth)) {
            abort(403, 'Anda tidak memiliki akses ke data pemuda di luar wilayah tugas Anda.');
        }

        $youth->load([
            'reportingVillage.district',
            'identityVillage.district',
            'domicileVillage.district',
            'educationLevel',
            'achievements',
            'memberships.organization',
            'participations.activity',
            'businesses',
            'interests',
            'user',
        ]);

        $printedAt = now();
        $nameSlug = Str::slug($youth->name ?: 'pemuda') . '-' . $youth->id;

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('dispora.youth.export-pdf-single', [
                'youth'     => $youth,
                'printedAt' => $printedAt,
            ])->setPaper('a4', 'portrait');

            return $pdf->download("profil-pemuda-{$nameSlug}.pdf");
        }

        $html = view('dispora.youth.export-excel-single', [
            'youth'     => $youth,
            'printedAt' => $printedAt,
        ])->render();

        return response("\xEF\xBB\xBF" . $html, 200, [
            'Content-Type'        => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"profil-pemuda-{$nameSlug}.xls\"",
            'Cache-Control'       => 'max-age=0',
        ]);
    }

    public function reportsIndex(Request $request, ReportingService $reportingService)
    {
        $user = auth()->user();
        $resolved = $this->resolveOperatorReportScope($request);
        $stats = $reportingService->getDashboardStats($resolved['scope']);
        $villages = $user->user_type === 'operator_kecamatan' && $user->district_id
            ? Village::where('district_id', $user->district_id)->orderBy('name')->get()
            : collect();

        return view('operator.reports.index', [
            'stats'      => $stats,
            'villages'   => $villages,
            'filters'    => $resolved['filters'],
            'scopeLabel' => $resolved['label'],
        ]);
    }

    public function reportsExport(Request $request, string $format, ReportingService $reportingService)
    {
        $user = auth()->user();
        $resolved = $this->resolveOperatorReportScope($request);
        $stats = $reportingService->getDashboardStats($resolved['scope']);
        $scopeLabel = $resolved['label'];
        $printedAt = now();
        $dateSlug = $printedAt->format('Y-m-d');

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('reports.export-aggregate-pdf', [
                'stats'       => $stats,
                'title'       => "Laporan Agregat Pendataan Pemuda — {$scopeLabel}",
                'scopeLabel'  => $scopeLabel . ', Kabupaten Muara Enim',
                'printedAt'   => $printedAt,
                'signerTitle' => $user->user_type === 'operator_desa' ? 'Kepala Desa / Lurah' : 'Camat ' . ($user->district?->name ?? ''),
            ])->setPaper('a4', 'portrait');

            return $pdf->download("laporan-wilayah-{$dateSlug}.pdf");
        }

        $html = view('reports.export-aggregate-excel', [
            'stats'      => $stats,
            'title'      => "LAPORAN AGREGAT PENDATAAN PEMUDA — {$scopeLabel}",
            'scopeLabel' => $scopeLabel,
            'printedAt'  => $printedAt,
        ])->render();

        return response("\xEF\xBB\xBF" . $html, 200, [
            'Content-Type'        => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"laporan-wilayah-{$dateSlug}.xls\"",
            'Cache-Control'       => 'max-age=0',
        ]);
    }

    private function resolveOperatorReportScope(Request $request): array
    {
        $user = auth()->user();
        if ($user->user_type === 'operator_desa' && $user->village_id) {
            return [
                'scope'   => ['village_id' => $user->village_id],
                'filters' => ['village_id' => (string) $user->village_id],
                'label'   => 'Desa/Kelurahan ' . ($user->village?->name ?? '-'),
            ];
        }
        if ($user->user_type === 'operator_kecamatan' && $user->district_id) {
            if ($request->filled('village_id')) {
                $v = Village::where('id', (int) $request->input('village_id'))
                    ->where('district_id', $user->district_id)
                    ->first();
                if ($v) {
                    return [
                        'scope'   => ['village_id' => $v->id],
                        'filters' => ['village_id' => (string) $v->id],
                        'label'   => ($v->type === 'kelurahan' ? 'Kelurahan ' : 'Desa ') . $v->name . ', Kec. ' . ($user->district?->name ?? '-'),
                    ];
                }
            }
            return [
                'scope'   => ['district_id' => $user->district_id],
                'filters' => ['village_id' => ''],
                'label'   => 'Kecamatan ' . ($user->district?->name ?? '-'),
            ];
        }
        return [
            'scope'   => [],
            'filters' => ['village_id' => ''],
            'label'   => 'Kabupaten Muara Enim',
        ];
    }

    private function buildScopedYouthQuery(Request $request): Builder
    {
        $user = auth()->user();
        $query = $this->scopeResolver->applyYouthScope(
            Youth::with(['reportingVillage.district', 'educationLevel', 'achievements', 'memberships.organization']),
            $user
        )->orderBy('name');

        if ($user->user_type === 'operator_kecamatan' && $request->filled('village_id')) {
            $village = Village::where('id', (int) $request->input('village_id'))
                ->where('district_id', $user->district_id)
                ->first();
            if ($village) {
                $query->where('reporting_village_id', $village->id);
            }
        }

        if ($request->filled('q')) {
            $search = trim($request->string('q')->toString());
            $query->where(function (Builder $q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('school_name', 'like', "%{$search}%")
                  ->orWhereHas('reportingVillage', fn(Builder $vq) => $vq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('submission_status', $request->string('status')->toString());
        }

        if ($request->filled('gender') && in_array($request->input('gender'), ['L', 'P'], true)) {
            $query->where('gender', $request->input('gender'));
        }

        return $query;
    }
}

