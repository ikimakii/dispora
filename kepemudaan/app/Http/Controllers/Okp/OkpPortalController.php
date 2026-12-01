<?php

namespace App\Http\Controllers\Okp;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\ActivityType;
use App\Models\AuditLog;
use App\Models\Membership;
use App\Models\Organization;
use App\Models\OrganizationAnnualReport;
use App\Models\OrganizationOfficer;
use App\Models\OrganizationPeriod;
use Illuminate\Http\Request;

/**
 * Controller Portal Pengurus Organisasi Kepemudaan (OKP).
 * Semua query & aksi diisolasi ketat hanya ke organization_id milik user yang login (AT-05, AT-09).
 */
class OkpPortalController extends Controller
{
    private function currentOrg(): ?Organization
    {
        $orgId = auth()->user()->organization_id;
        return $orgId ? Organization::with(['localVillage.district', 'activePeriod.officers', 'periods.officers'])->find($orgId) : null;
    }

    public function profile()
    {
        $org = $this->currentOrg();
        return view('okp.profile', compact('org'));
    }

    public function updateProfile(Request $request)
    {
        $org = $this->currentOrg();
        if (!$org) {
            abort(403, 'Akun Anda belum terhubung dengan organisasi.');
        }

        $validated = $request->validate([
            'name'         => ['required', 'string', 'max:200'],
            'type'         => ['required', 'string', 'max:100'],
            'description'  => ['nullable', 'string', 'max:1000'],
            'legal_number' => ['nullable', 'string', 'max:100'],
            'legal_date'   => ['nullable', 'date'],
        ]);

        $org->update($validated);

        AuditLog::record('okp_profile_updated', auth()->id(), Organization::class, $org->id);

        return redirect()->route('okp.profile')
            ->with('success', 'Profil & legalitas organisasi berhasil diperbarui.');
    }

    public function officers()
    {
        $org = $this->currentOrg();
        $periods = $org
            ? OrganizationPeriod::where('organization_id', $org->id)->with('officers.youth')->orderByDesc('start_year')->get()
            : collect();

        return view('okp.officers', compact('org', 'periods'));
    }

    public function storePeriod(Request $request)
    {
        $org = $this->currentOrg();
        if (!$org) {
            abort(403);
        }

        $validated = $request->validate([
            'label'      => ['required', 'string', 'max:100'],
            'start_year' => ['required', 'integer', 'min:1990', 'max:2100'],
            'end_year'   => ['nullable', 'integer', 'gte:start_year', 'max:2100'],
        ]);

        // Akhiri periode aktif sebelumnya bila ada
        OrganizationPeriod::where('organization_id', $org->id)
            ->where('status', 'active')
            ->update(['status' => 'ended']);

        OrganizationPeriod::create([
            'organization_id' => $org->id,
            'label'           => $validated['label'],
            'start_year'      => $validated['start_year'],
            'end_year'        => $validated['end_year'] ?? null,
            'status'          => 'active',
        ]);

        return redirect()->route('okp.officers')
            ->with('success', 'Periode kepengurusan baru berhasil ditambahkan.');
    }

    public function storeOfficer(Request $request)
    {
        $org = $this->currentOrg();
        if (!$org) {
            abort(403);
        }

        $validated = $request->validate([
            'period_id'            => ['required', 'exists:organization_periods,id'],
            'name_snapshot'        => ['required', 'string', 'max:200'],
            'position'             => ['required', 'string', 'max:100'],
            'is_outside_age_range' => ['nullable', 'boolean'],
        ]);

        $period = OrganizationPeriod::where('id', $validated['period_id'])
            ->where('organization_id', $org->id)
            ->firstOrFail();

        OrganizationOfficer::create([
            'period_id'            => $period->id,
            'name_snapshot'        => $validated['name_snapshot'],
            'position'             => $validated['position'],
            'data_source'          => 'manual',
            'is_outside_age_range' => $request->boolean('is_outside_age_range'),
        ]);

        return redirect()->route('okp.officers')
            ->with('success', 'Pengurus organisasi berhasil ditambahkan.');
    }

    public function destroyOfficer(OrganizationOfficer $officer)
    {
        $org = $this->currentOrg();
        if (!$org || $officer->period?->organization_id !== $org->id) {
            abort(403);
        }

        $officer->delete();

        return redirect()->route('okp.officers')
            ->with('success', 'Data pengurus berhasil dihapus.');
    }

    public function members(Request $request)
    {
        $orgId = auth()->user()->organization_id;
        $query = Membership::where('organization_id', $orgId)->with('youth')->orderByDesc('start_year');

        if ($request->filled('q')) {
            $q = trim($request->string('q')->toString());
            $query->whereHas('youth', fn($yq) => $yq->where('name', 'like', "%{$q}%"));
        }

        $members = $query->paginate(15)->withQueryString();
        $search = $request->string('q')->toString();

        return view('okp.members', compact('members', 'search'));
    }

    public function activities()
    {
        $org = $this->currentOrg();
        $activities = $org
            ? Activity::where('organization_id', $org->id)->with('activityType')->orderByDesc('start_date')->paginate(15)
            : collect();
        $activityTypes = ActivityType::orderBy('name')->get();

        return view('okp.activities', compact('org', 'activities', 'activityTypes'));
    }

    public function storeActivity(Request $request)
    {
        $org = $this->currentOrg();
        if (!$org) {
            abort(403);
        }

        $validated = $request->validate([
            'name'             => ['required', 'string', 'max:200'],
            'activity_type_id' => ['nullable', 'exists:activity_types,id'],
            'start_date'       => ['required', 'date'],
            'end_date'         => ['nullable', 'date', 'after_or_equal:start_date'],
            'location'         => ['required', 'string', 'max:200'],
            'description'      => ['nullable', 'string', 'max:1500'],
        ]);

        Activity::create([
            'name'                => $validated['name'],
            'activity_type_id'    => $validated['activity_type_id'] ?? null,
            'organization_id'     => $org->id,
            'start_date'          => $validated['start_date'],
            'end_date'            => $validated['end_date'] ?? $validated['start_date'],
            'location'            => $validated['location'],
            'description'         => $validated['description'] ?? null,
            'data_source'         => 'proposed',
            'verification_status' => 'pending_dispora',
            'activity_status'     => 'proposed',
            'created_by'          => auth()->id(),
        ]);

        return redirect()->route('okp.activities')
            ->with('success', 'Usulan kegiatan organisasi berhasil diajukan ke Dispora.');
    }

    public function confirmation()
    {
        $org = $this->currentOrg();
        $pendingClaims = $org
            ? Membership::where('organization_id', $org->id)
                ->whereIn('verification_status', ['draft', 'submitted', 'pending_dispora'])
                ->with('youth')
                ->orderByDesc('created_at')
                ->get()
            : collect();

        $annualReports = $org
            ? OrganizationAnnualReport::where('organization_id', $org->id)->orderByDesc('year')->get()
            : collect();

        return view('okp.confirmation', compact('org', 'pendingClaims', 'annualReports'));
    }

    public function confirmMembership(Request $request, Membership $membership)
    {
        $org = $this->currentOrg();
        if (!$org || $membership->organization_id !== $org->id) {
            abort(403);
        }

        $validated = $request->validate([
            'decision' => ['required', 'in:approve,reject'],
        ]);

        $newStatus = $validated['decision'] === 'approve' ? 'approved' : 'rejected';
        $oldStatus = $membership->verification_status;
        $membership->update(['verification_status' => $newStatus]);

        AuditLog::record('okp_membership_confirmed', auth()->id(), Membership::class, $membership->id, [
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
        ]);

        return redirect()->route('okp.confirmation')
            ->with('success', $newStatus === 'approved' ? 'Klaim keanggotaan pemuda disetujui.' : 'Klaim keanggotaan pemuda ditolak.');
    }

    public function storeAnnualReport(Request $request)
    {
        $org = $this->currentOrg();
        if (!$org) {
            abort(403);
        }

        $validated = $request->validate([
            'year'                    => ['required', 'integer', 'min:2020', 'max:2100'],
            'reported_members_male'   => ['required', 'integer', 'min:0'],
            'reported_members_female' => ['required', 'integer', 'min:0'],
        ]);

        $total = (int) $validated['reported_members_male'] + (int) $validated['reported_members_female'];

        OrganizationAnnualReport::updateOrCreate(
            ['organization_id' => $org->id, 'year' => $validated['year']],
            [
                'reported_members_total'  => $total,
                'reported_members_male'   => $validated['reported_members_male'],
                'reported_members_female' => $validated['reported_members_female'],
                'last_confirmed_at'       => now(),
                'confirmed_by'            => auth()->id(),
            ]
        );

        $org->update(['is_operationally_active' => true]);

        return redirect()->route('okp.confirmation')
            ->with('success', "Laporan keaktifan tahun {$validated['year']} berhasil dikonfirmasi.");
    }
}

