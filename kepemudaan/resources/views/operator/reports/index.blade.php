@extends('layouts.app')

@section('title', 'Laporan & Rekap Wilayah')
@section('description', 'Rekap data dan laporan wilayah')

@section('content')
@php
    if (!isset($stats)) {
        $reportingService = app(\App\Services\ReportingService::class);
        $user = auth()->user();
        $scope = [];
        if ($user->user_type === 'operator_desa' && $user->village_id) {
            $scope['village_id'] = $user->village_id;
        } elseif ($user->user_type === 'operator_kecamatan' && $user->district_id) {
            $scope['district_id'] = $user->district_id;
        }
        $stats = $reportingService->getDashboardStats($scope);
    }
@endphp

<div style="max-width: 1280px; margin: var(--space-8) auto; padding: 0 var(--space-4);">
    <div style="margin-bottom: var(--space-4);">
        <a href="{{ route('dashboard.operator.index') }}" class="btn-back">
            <x-icon name="arrow-left" size="14" />
            <span>Kembali ke Dashboard Operator</span>
        </a>
    </div>

    <div class="profile-layout">
        <div>
            <x-role-sidebar />
        </div>

        <div style="min-width: 0;">
            <div style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: var(--space-4); margin-bottom: var(--space-6);">
                <div>
                    <nav aria-label="Breadcrumb" class="page-header__breadcrumb">
                        <a href="{{ route('dashboard.operator.index') }}">Dashboard</a> / <span>Laporan Wilayah</span>
                    </nav>
                    <h1 class="text-h1" style="color: var(--color-heading); margin-bottom: var(--space-1);">
                        Laporan &amp; Rekap Wilayah
                    </h1>
                    <p class="text-body" style="color: var(--color-ink-muted); margin: 0;">
                        Statistik pemuda terverifikasi pada wilayah kewenangan Anda siap cetak resmi.
                    </p>
                </div>

                <div style="display: flex; gap: var(--space-2); flex-wrap: wrap;">
                    <a href="{{ route('dashboard.operator.reports.export', array_merge(['format' => 'pdf'], request()->query())) }}" class="btn btn-primary btn-sm" style="display: inline-flex; align-items: center; gap: 0.4rem;">
                        <x-icon name="printer" size="15" />
                        <span>Cetak Laporan Resmi (PDF)</span>
                    </a>
                    <a href="{{ route('dashboard.operator.reports.export', array_merge(['format' => 'excel'], request()->query())) }}" class="btn btn-secondary btn-sm" style="display: inline-flex; align-items: center; gap: 0.4rem; border-color: #15803d; color: #15803d;">
                        <x-icon name="file-spreadsheet" size="15" />
                        <span>Unduh Rekap (Excel)</span>
                    </a>
                </div>
            </div>

            {{-- Filter Kelurahan/Desa khusus Operator Kecamatan --}}
            @if(auth()->user()->user_type === 'operator_kecamatan' && isset($villages) && $villages->count() > 0)
                <x-region-filter-bar
                    :action="route('dashboard.operator.reports')"
                    :villages="$villages"
                    :selectedVillage="$filters['village_id'] ?? ''"
                    :scopeLabel="$scopeLabel ?? null"
                    mode="kecamatan"
                />
            @endif

            @if(!$stats['has_data'])
                <div class="card" style="padding: var(--space-8); text-align: center; color: var(--color-ink-muted);">
                    <p class="text-body" style="margin: 0;">{{ $stats['empty_message'] }}</p>
                    <p style="font-size: var(--font-size-xs); color: var(--color-ink-muted); margin-top: var(--space-2);">
                        Wilayah: {{ $stats['scope'] }} | Tanggal Acuan: {{ $stats['reference_date'] }}
                    </p>
                </div>
            @else
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: var(--space-4);">
                    <div class="card" style="padding: var(--space-6);">
                        <div style="font-size: var(--font-size-sm); color: var(--color-ink-muted);">Total Pemuda Terverifikasi</div>
                        <div style="font-size: 2rem; font-weight: 700; color: var(--color-heading);">{{ $stats['total_youth']['value'] }}</div>
                        <div style="font-size: var(--font-size-xs); color: var(--color-ink-muted);">{{ $stats['total_youth']['denominator'] }}</div>
                    </div>
                    <div class="card" style="padding: var(--space-6);">
                        <div style="font-size: var(--font-size-sm); color: var(--color-ink-muted);">Laki-laki</div>
                        <div style="font-size: 2rem; font-weight: 700; color: var(--color-heading);">{{ $stats['gender']['male'] }}</div>
                        <div style="font-size: var(--font-size-xs); color: var(--color-ink-muted);">{{ $stats['gender']['male_pct'] }}%</div>
                    </div>
                    <div class="card" style="padding: var(--space-6);">
                        <div style="font-size: var(--font-size-sm); color: var(--color-ink-muted);">Perempuan</div>
                        <div style="font-size: 2rem; font-weight: 700; color: var(--color-heading);">{{ $stats['gender']['female'] }}</div>
                        <div style="font-size: var(--font-size-xs); color: var(--color-ink-muted);">{{ $stats['gender']['female_pct'] }}%</div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
