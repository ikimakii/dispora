<?php

namespace App\Http\Controllers\Dispora;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\District;
use App\Models\Organization;
use App\Models\Youth;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DataRegistryController extends Controller
{
    /**
     * Daftar seluruh pemuda Kabupaten Muara Enim dengan pencarian & filter.
     */
    public function youthIndex(Request $request)
    {
        $query = $this->buildYouthQuery($request);
        $youths = $query->paginate(15)->withQueryString();
        $districts = District::with(['villages' => fn($q) => $q->orderBy('name')])->orderBy('name')->get();

        return view('dispora.youth.index', [
            'youths'    => $youths,
            'districts' => $districts,
            'filters'   => [
                'q'           => $request->string('q')->toString(),
                'district_id' => $request->input('district_id', ''),
                'village_id'  => $request->input('village_id', ''),
                'status'      => $request->string('status')->toString(),
                'gender'      => $request->string('gender')->toString(),
            ],
        ]);
    }

    /**
     * Halaman detail lengkap pemuda (biodata, umur real-time, prestasi, organisasi, kegiatan, usaha, minat).
     */
    public function youthShow(Youth $youth)
    {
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

        return view('dispora.youth.show', [
            'youth' => $youth,
        ]);
    }

    /**
     * Cetak / ekspor seluruh data pemuda (sesuai filter pencarian aktif) ke PDF atau Excel.
     */
    public function youthExportAll(Request $request, string $format)
    {
        $youths = $this->buildYouthQuery($request)->get();
        $printedAt = now();
        $dateSlug = $printedAt->format('Y-m-d');

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('dispora.youth.export-pdf-all', [
                'youths'    => $youths,
                'printedAt' => $printedAt,
                'filters'   => $request->only(['q', 'district_id', 'status', 'gender']),
            ])->setPaper('a4', 'landscape');

            return $pdf->download("data-seluruh-pemuda-muara-enim-{$dateSlug}.pdf");
        }

        $html = view('dispora.youth.export-excel-all', [
            'youths'    => $youths,
            'printedAt' => $printedAt,
        ])->render();

        return response("\xEF\xBB\xBF" . $html, 200, [
            'Content-Type'        => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"data-seluruh-pemuda-muara-enim-{$dateSlug}.xls\"",
            'Cache-Control'       => 'max-age=0',
        ]);
    }

    /**
     * Cetak / ekspor data detail masing-masing peserta pemuda ke PDF atau Excel.
     */
    public function youthExportSingle(Youth $youth, string $format)
    {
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

    /**
     * Daftar seluruh Organisasi Kepemudaan (OKP) dengan pencarian & filter.
     */
    public function organizationIndex(Request $request)
    {
        $query = $this->buildOrganizationQuery($request);
        $orgs = $query->paginate(15)->withQueryString();
        $districts = District::with(['villages' => fn($q) => $q->orderBy('name')])->orderBy('name')->get();

        return view('dispora.organizations.index', [
            'orgs'      => $orgs,
            'districts' => $districts,
            'filters'   => [
                'q'           => $request->string('q')->toString(),
                'district_id' => $request->input('district_id', ''),
                'village_id'  => $request->input('village_id', ''),
                'type'        => $request->string('type')->toString(),
                'status'      => $request->string('status')->toString(),
                'active'      => $request->string('active')->toString(),
            ],
        ]);
    }

    /**
     * Halaman detail lengkap Organisasi Kepemudaan (OKP).
     */
    public function organizationShow(Organization $organization)
    {
        $organization->load([
            'localVillage.district',
            'primaryUser',
            'activePeriod.officers.youth',
            'periods.officers.youth',
            'memberships.youth',
            'annualReports.confirmedBy',
        ]);

        $activities = Activity::where('organization_id', $organization->id)
            ->orderBy('start_date', 'desc')
            ->get();

        return view('dispora.organizations.show', [
            'organization' => $organization,
            'activities'   => $activities,
        ]);
    }

    /**
     * Cetak / ekspor seluruh data Organisasi Kepemudaan (OKP) ke PDF atau Excel.
     */
    public function organizationExportAll(Request $request, string $format)
    {
        $orgs = $this->buildOrganizationQuery($request)->get();
        $printedAt = now();
        $dateSlug = $printedAt->format('Y-m-d');

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('dispora.organizations.export-pdf-all', [
                'orgs'      => $orgs,
                'printedAt' => $printedAt,
                'filters'   => $request->only(['q', 'type', 'status', 'active']),
            ])->setPaper('a4', 'landscape');

            return $pdf->download("data-organisasi-okp-muara-enim-{$dateSlug}.pdf");
        }

        $html = view('dispora.organizations.export-excel-all', [
            'orgs'      => $orgs,
            'printedAt' => $printedAt,
        ])->render();

        return response("\xEF\xBB\xBF" . $html, 200, [
            'Content-Type'        => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"data-organisasi-okp-muara-enim-{$dateSlug}.xls\"",
            'Cache-Control'       => 'max-age=0',
        ]);
    }

    /**
     * Cetak / ekspor data detail masing-masing Organisasi Kepemudaan (OKP) ke PDF atau Excel.
     */
    public function organizationExportSingle(Organization $organization, string $format)
    {
        $organization->load([
            'localVillage.district',
            'primaryUser',
            'activePeriod.officers.youth',
            'periods.officers.youth',
            'memberships.youth',
            'annualReports.confirmedBy',
        ]);

        $activities = Activity::where('organization_id', $organization->id)
            ->orderBy('start_date', 'desc')
            ->get();

        $printedAt = now();
        $orgSlug = Str::slug($organization->name ?: 'okp') . '-' . $organization->id;

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('dispora.organizations.export-pdf-single', [
                'organization' => $organization,
                'activities'   => $activities,
                'printedAt'    => $printedAt,
            ])->setPaper('a4', 'portrait');

            return $pdf->download("profil-organisasi-{$orgSlug}.pdf");
        }

        $html = view('dispora.organizations.export-excel-single', [
            'organization' => $organization,
            'activities'   => $activities,
            'printedAt'    => $printedAt,
        ])->render();

        return response("\xEF\xBB\xBF" . $html, 200, [
            'Content-Type'        => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"profil-organisasi-{$orgSlug}.xls\"",
            'Cache-Control'       => 'max-age=0',
        ]);
    }

    /**
     * Query builder untuk data pemuda beserta filter pencarian.
     */
    private function buildYouthQuery(Request $request): Builder
    {
        $query = Youth::with([
            'reportingVillage.district',
            'identityVillage.district',
            'educationLevel',
            'achievements',
            'memberships.organization',
            'participations.activity',
            'businesses',
            'interests',
        ])->orderBy('name');

        if ($request->filled('q')) {
            $search = trim($request->string('q')->toString());
            $query->where(function (Builder $q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('birth_place', 'like', "%{$search}%")
                  ->orWhere('school_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhereHas('reportingVillage', function (Builder $vq) use ($search) {
                      $vq->where('name', 'like', "%{$search}%")
                         ->orWhereHas('district', fn (Builder $dq) => $dq->where('name', 'like', "%{$search}%"));
                  })
                  ->orWhereHas('identityVillage', function (Builder $vq) use ($search) {
                      $vq->where('name', 'like', "%{$search}%")
                         ->orWhereHas('district', fn (Builder $dq) => $dq->where('name', 'like', "%{$search}%"));
                  })
                  ->orWhereHas('achievements', fn (Builder $aq) => $aq->where('title', 'like', "%{$search}%"))
                  ->orWhereHas('memberships', function (Builder $mq) use ($search) {
                      $mq->where('proposed_org_name', 'like', "%{$search}%")
                         ->orWhereHas('organization', fn (Builder $oq) => $oq->where('name', 'like', "%{$search}%"));
                  });
            });
        }

        if ($request->filled('village_id')) {
            $villageId = (int) $request->input('village_id');
            $query->where(function (Builder $q) use ($villageId) {
                $q->where('reporting_village_id', $villageId)
                  ->orWhere('identity_village_id', $villageId);
            });
        } elseif ($request->filled('district_id')) {
            $districtId = (int) $request->input('district_id');
            $query->where(function (Builder $q) use ($districtId) {
                $q->whereHas('reportingVillage', fn (Builder $vq) => $vq->where('district_id', $districtId))
                  ->orWhereHas('identityVillage', fn (Builder $vq) => $vq->where('district_id', $districtId));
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

    /**
     * Query builder untuk data Organisasi Kepemudaan (OKP) beserta filter pencarian.
     */
    private function buildOrganizationQuery(Request $request): Builder
    {
        $query = Organization::with([
            'localVillage.district',
            'primaryUser',
            'activePeriod.officers',
            'memberships.youth',
            'annualReports',
        ])->orderBy('name');

        if ($request->filled('q')) {
            $search = trim($request->string('q')->toString());
            $query->where(function (Builder $q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('type', 'like', "%{$search}%")
                  ->orWhere('legal_number', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('outside_region_text', 'like', "%{$search}%")
                  ->orWhereHas('localVillage', function (Builder $vq) use ($search) {
                      $vq->where('name', 'like', "%{$search}%")
                         ->orWhereHas('district', fn (Builder $dq) => $dq->where('name', 'like', "%{$search}%"));
                  });
            });
        }

        if ($request->filled('village_id')) {
            $query->where('local_village_id', (int) $request->input('village_id'));
        } elseif ($request->filled('district_id')) {
            $districtId = (int) $request->input('district_id');
            $query->whereHas('localVillage', fn (Builder $vq) => $vq->where('district_id', $districtId));
        }

        if ($request->filled('type')) {
            $query->where('type', $request->string('type')->toString());
        }

        if ($request->filled('status')) {
            $query->where('verification_status', $request->string('status')->toString());
        }

        if ($request->filled('active')) {
            $isActive = $request->input('active') === '1' || $request->input('active') === 'active';
            $query->where('is_operationally_active', $isActive);
        }

        return $query;
    }
}

