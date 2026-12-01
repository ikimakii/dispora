<?php

namespace App\Http\Controllers\Dispora;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\ActivityType;
use App\Models\Announcement;
use App\Models\AuditLog;
use App\Models\District;
use App\Models\Organization;
use App\Models\User;
use App\Models\Village;
use App\Services\ReportingService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

/**
 * Controller Manajemen Modul Dispora:
 * - Pengumuman (CRUD)
 * - Kegiatan & Pelatihan (CRUD)
 * - Audit Trail (Filter & Pencarian)
 * - Direktori Operator Wilayah
 * - Laporan Agregat Kabupaten & Ekspor Resmi (PDF/Excel)
 * - Verifikasi Status Organisasi (OKP)
 */
class ManagementController extends Controller
{
    // =========================================================================
    // PENGUMUMAN RESMI (CRUD)
    // =========================================================================

    public function announcementsIndex(Request $request)
    {
        $query = Announcement::with('creator')->orderByDesc('publish_at')->orderByDesc('created_at');

        if ($request->filled('q')) {
            $q = trim($request->string('q')->toString());
            $query->where(fn($sub) => $sub->where('title', 'like', "%{$q}%")->orWhere('content', 'like', "%{$q}%"));
        }

        $announcements = $query->paginate(10)->withQueryString();

        return view('dispora.announcements.index', [
            'announcements' => $announcements,
            'search'        => $request->string('q')->toString(),
        ]);
    }

    public function announcementStore(Request $request)
    {
        $validated = $request->validate([
            'title'          => ['required', 'string', 'max:200'],
            'content'        => ['required', 'string', 'max:5000'],
            'publish_at'     => ['nullable', 'date'],
            'expire_at'      => ['nullable', 'date', 'after_or_equal:publish_at'],
            'show_as_banner' => ['nullable', 'boolean'],
            'show_as_modal'  => ['nullable', 'boolean'],
            'is_active'      => ['nullable', 'boolean'],
        ]);

        $ann = Announcement::create([
            'title'          => $validated['title'],
            'content'        => $validated['content'],
            'publish_at'     => $validated['publish_at'] ?? now(),
            'expire_at'      => $validated['expire_at'] ?? null,
            'show_as_banner' => $request->boolean('show_as_banner'),
            'show_as_modal'  => $request->boolean('show_as_modal'),
            'is_active'      => $request->boolean('is_active', true),
            'created_by'     => auth()->id(),
        ]);

        AuditLog::record('announcement_created', auth()->id(), Announcement::class, $ann->id, [
            'new_status' => $ann->is_active ? 'active' : 'inactive',
        ]);

        return redirect()->route('dispora.announcements')
            ->with('success', 'Pengumuman berhasil dipublikasikan.');
    }

    public function announcementUpdate(Request $request, Announcement $announcement)
    {
        $validated = $request->validate([
            'title'          => ['required', 'string', 'max:200'],
            'content'        => ['required', 'string', 'max:5000'],
            'publish_at'     => ['nullable', 'date'],
            'expire_at'      => ['nullable', 'date'],
            'show_as_banner' => ['nullable', 'boolean'],
            'show_as_modal'  => ['nullable', 'boolean'],
            'is_active'      => ['nullable', 'boolean'],
        ]);

        $announcement->update([
            'title'          => $validated['title'],
            'content'        => $validated['content'],
            'publish_at'     => $validated['publish_at'] ?? $announcement->publish_at,
            'expire_at'      => $validated['expire_at'] ?? null,
            'show_as_banner' => $request->boolean('show_as_banner'),
            'show_as_modal'  => $request->boolean('show_as_modal'),
            'is_active'      => $request->boolean('is_active'),
        ]);

        AuditLog::record('announcement_updated', auth()->id(), Announcement::class, $announcement->id);

        return redirect()->route('dispora.announcements')
            ->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function announcementDestroy(Announcement $announcement)
    {
        $id = $announcement->id;
        $announcement->delete();

        AuditLog::record('announcement_deleted', auth()->id(), Announcement::class, $id);

        return redirect()->route('dispora.announcements')
            ->with('success', 'Pengumuman berhasil dihapus.');
    }

    // =========================================================================
    // KEGIATAN & PELATIHAN KEPEMUDAAN (CRUD)
    // =========================================================================

    public function activitiesIndex(Request $request)
    {
        $query = Activity::with(['activityType', 'agency', 'organization'])
            ->withCount('participations')
            ->orderByDesc('start_date')
            ->orderByDesc('created_at');

        if ($request->filled('q')) {
            $q = trim($request->string('q')->toString());
            $query->where(fn($sub) => $sub->where('name', 'like', "%{$q}%")->orWhere('location', 'like', "%{$q}%"));
        }

        if ($request->filled('status')) {
            $query->where('activity_status', $request->string('status')->toString());
        }

        return view('dispora.activities.index', [
            'activities'    => $query->paginate(15)->withQueryString(),
            'activityTypes' => ActivityType::orderBy('name')->get(),
            'organizations' => Organization::where('verification_status', 'approved')->orderBy('name')->get(),
            'filters'       => [
                'q'      => $request->string('q')->toString(),
                'status' => $request->string('status')->toString(),
            ],
        ]);
    }

    public function activityStore(Request $request)
    {
        $validated = $request->validate([
            'name'             => ['required', 'string', 'max:200'],
            'activity_type_id' => ['nullable', 'exists:activity_types,id'],
            'organization_id'  => ['nullable', 'exists:organizations,id'],
            'start_date'       => ['required', 'date'],
            'end_date'         => ['nullable', 'date', 'after_or_equal:start_date'],
            'location'         => ['required', 'string', 'max:200'],
            'description'      => ['nullable', 'string', 'max:2000'],
            'activity_status'  => ['required', 'in:proposed,verified,official,cancelled'],
        ]);

        $activity = Activity::create([
            'name'                => $validated['name'],
            'activity_type_id'    => $validated['activity_type_id'] ?? null,
            'organization_id'     => $validated['organization_id'] ?? null,
            'start_date'          => $validated['start_date'],
            'end_date'            => $validated['end_date'] ?? $validated['start_date'],
            'location'            => $validated['location'],
            'description'         => $validated['description'] ?? null,
            'data_source'         => 'official',
            'verification_status' => $validated['activity_status'] === 'official' ? 'approved' : 'pending_dispora',
            'activity_status'     => $validated['activity_status'],
            'created_by'          => auth()->id(),
        ]);

        AuditLog::record('activity_created', auth()->id(), Activity::class, $activity->id, [
            'new_status' => $activity->activity_status,
        ]);

        return redirect()->route('dispora.activities')
            ->with('success', 'Kegiatan kepemudaan berhasil ditambahkan.');
    }

    public function activityUpdate(Request $request, Activity $activity)
    {
        $validated = $request->validate([
            'name'            => ['required', 'string', 'max:200'],
            'start_date'      => ['required', 'date'],
            'end_date'        => ['nullable', 'date', 'after_or_equal:start_date'],
            'location'        => ['required', 'string', 'max:200'],
            'description'     => ['nullable', 'string', 'max:2000'],
            'activity_status' => ['required', 'in:proposed,needs_revision,verified,official,rejected,cancelled'],
        ]);

        $oldStatus = $activity->activity_status;
        $activity->update([
            'name'                => $validated['name'],
            'start_date'          => $validated['start_date'],
            'end_date'            => $validated['end_date'] ?? $validated['start_date'],
            'location'            => $validated['location'],
            'description'         => $validated['description'] ?? null,
            'activity_status'     => $validated['activity_status'],
            'verification_status' => in_array($validated['activity_status'], ['official', 'verified'], true) ? 'approved' : ($validated['activity_status'] === 'rejected' ? 'rejected' : 'pending_dispora'),
            'cancelled_at'        => $validated['activity_status'] === 'cancelled' ? now() : null,
        ]);

        AuditLog::record('activity_updated', auth()->id(), Activity::class, $activity->id, [
            'old_status' => $oldStatus,
            'new_status' => $activity->activity_status,
        ]);

        return redirect()->route('dispora.activities')
            ->with('success', 'Data kegiatan berhasil diperbarui.');
    }

    public function activityDestroy(Activity $activity)
    {
        $id = $activity->id;
        $activity->delete();

        AuditLog::record('activity_deleted', auth()->id(), Activity::class, $id);

        return redirect()->route('dispora.activities')
            ->with('success', 'Kegiatan berhasil dihapus.');
    }

    // =========================================================================
    // VERIFIKASI OKP OLEH DISPORA
    // =========================================================================

    public function organizationUpdateStatus(Request $request, Organization $organization)
    {
        $validated = $request->validate([
            'verification_status'     => ['required', 'in:approved,needs_revision,rejected,pending_dispora'],
            'is_operationally_active' => ['nullable', 'boolean'],
            'rejection_reason'        => ['nullable', 'string', 'max:500'],
        ]);

        $oldStatus = $organization->verification_status;
        $newStatus = $validated['verification_status'];

        $organization->update([
            'verification_status'     => $newStatus,
            'is_operationally_active' => $newStatus === 'approved' ? $request->boolean('is_operationally_active', true) : false,
            'verified_by'             => auth()->id(),
            'verified_at'             => $newStatus === 'approved' ? now() : $organization->verified_at,
            'rejection_reason'        => $validated['rejection_reason'] ?? null,
        ]);

        // Aktifkan akun pengurus utama jika OKP disetujui
        if ($newStatus === 'approved' && $organization->primaryUser && $organization->primaryUser->account_status === 'pending') {
            $organization->primaryUser->update(['account_status' => 'active']);
        }

        AuditLog::record('organization_status_updated', auth()->id(), Organization::class, $organization->id, [
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
        ]);

        return redirect()->route('dispora.organizations.show', $organization)
            ->with('success', 'Status verifikasi Organisasi Kepemudaan (OKP) berhasil diperbarui.');
    }

    // =========================================================================
    // AUDIT TRAIL (FILTER & PENCARIAN)
    // =========================================================================

    public function auditIndex(Request $request)
    {
        $query = AuditLog::with('user')->orderByDesc('logged_at');

        if ($request->filled('q')) {
            $q = trim($request->string('q')->toString());
            $query->where(function ($sub) use ($q) {
                $sub->where('action', 'like', "%{$q}%")
                    ->orWhere('subject_type', 'like', "%{$q}%")
                    ->orWhereHas('user', fn($uq) => $uq->where('name', 'like', "%{$q}%")->orWhere('username', 'like', "%{$q}%"));
            });
        }

        if ($request->filled('action')) {
            $query->where('action', $request->string('action')->toString());
        }

        if ($request->filled('from')) {
            $query->whereDate('logged_at', '>=', $request->input('from'));
        }

        if ($request->filled('to')) {
            $query->whereDate('logged_at', '<=', $request->input('to'));
        }

        $actions = AuditLog::select('action')->distinct()->orderBy('action')->pluck('action');

        return view('dispora.audit.index', [
            'logs'    => $query->paginate(20)->withQueryString(),
            'actions' => $actions,
            'filters' => [
                'q'      => $request->string('q')->toString(),
                'action' => $request->string('action')->toString(),
                'from'   => $request->string('from')->toString(),
                'to'     => $request->string('to')->toString(),
            ],
        ]);
    }

    // =========================================================================
    // DIREKTORI OPERATOR WILAYAH
    // =========================================================================

    public function operatorsIndex(Request $request)
    {
        $query = User::whereIn('user_type', ['operator_desa', 'operator_kecamatan'])
            ->with(['district', 'village'])
            ->orderBy('name');

        if ($request->filled('q')) {
            $q = trim($request->string('q')->toString());
            $query->where(fn($sub) => $sub->where('name', 'like', "%{$q}%")->orWhere('username', 'like', "%{$q}%"));
        }

        return view('dispora.operators.index', [
            'operators' => $query->paginate(15)->withQueryString(),
            'search'    => $request->string('q')->toString(),
        ]);
    }

    // =========================================================================
    // LAPORAN AGREGAT KABUPATEN + FILTER KECAMATAN & KELURAHAN/DESA + EKSPOR PDF/EXCEL
    // =========================================================================

    public function reportsIndex(Request $request, ReportingService $reportingService)
    {
        $resolved = $this->resolveReportScope($request);
        $stats = $reportingService->getDashboardStats($resolved['scope']);
        $districts = District::with(['villages' => fn($q) => $q->orderBy('name')])->orderBy('name')->get();

        return view('dispora.reports.index', [
            'stats'      => $stats,
            'districts'  => $districts,
            'filters'    => $resolved['filters'],
            'scopeLabel' => $resolved['label'],
        ]);
    }

    public function reportsExport(Request $request, string $format, ReportingService $reportingService)
    {
        $resolved = $this->resolveReportScope($request);
        $stats = $reportingService->getDashboardStats($resolved['scope']);
        $printedAt = now();
        $dateSlug = $printedAt->format('Y-m-d');

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('reports.export-aggregate-pdf', [
                'stats'       => $stats,
                'title'       => 'Laporan Agregat Pendataan Pemuda — ' . $resolved['label'],
                'scopeLabel'  => $resolved['label'],
                'printedAt'   => $printedAt,
                'signerTitle' => 'Kepala Dinas Kepemudaan dan Olahraga Kabupaten Muara Enim',
            ])->setPaper('a4', 'portrait');

            return $pdf->download("laporan-agregat-{$dateSlug}.pdf");
        }

        $html = view('reports.export-aggregate-excel', [
            'stats'      => $stats,
            'title'      => 'LAPORAN AGREGAT PENDATAAN PEMUDA — ' . strtoupper($resolved['label']),
            'scopeLabel' => $resolved['label'],
            'printedAt'  => $printedAt,
        ])->render();

        return response("\xEF\xBB\xBF" . $html, 200, [
            'Content-Type'        => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"laporan-agregat-{$dateSlug}.xls\"",
            'Cache-Control'       => 'max-age=0',
        ]);
    }

    private function resolveReportScope(Request $request): array
    {
        $districtId = $request->filled('district_id') ? (int) $request->input('district_id') : null;
        $villageId  = $request->filled('village_id') ? (int) $request->input('village_id') : null;

        if ($villageId) {
            $village = Village::with('district')->find($villageId);
            if ($village) {
                return [
                    'scope'   => ['village_id' => $village->id],
                    'filters' => ['district_id' => (string) $village->district_id, 'village_id' => (string) $village->id],
                    'label'   => ($village->type === 'kelurahan' ? 'Kelurahan ' : 'Desa ') . $village->name . ', Kec. ' . ($village->district?->name ?? '-'),
                ];
            }
        }

        if ($districtId) {
            $district = District::find($districtId);
            if ($district) {
                return [
                    'scope'   => ['district_id' => $district->id],
                    'filters' => ['district_id' => (string) $district->id, 'village_id' => ''],
                    'label'   => 'Kecamatan ' . $district->name . ', Kab. Muara Enim',
                ];
            }
        }

        return [
            'scope'   => [],
            'filters' => ['district_id' => '', 'village_id' => ''],
            'label'   => 'Seluruh Wilayah Kabupaten Muara Enim (22 Kecamatan)',
        ];
    }
}

