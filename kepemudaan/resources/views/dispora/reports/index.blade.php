@extends('layouts.app')

@section('title', 'Laporan & Rekap Kabupaten')

@section('content')
@php
    $stats = $stats ?? app(\App\Services\ReportingService::class)->getDashboardStats([]);
@endphp

<div style="max-width: 1280px; margin: var(--space-8) auto; padding: 0 var(--space-4);">
    <div style="margin-bottom: var(--space-4);">
        <a href="{{ route('dispora.dashboard') }}" class="btn-back">
            <x-icon name="arrow-left" size="14" />
            <span>Kembali ke Dashboard Dispora</span>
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
                        <a href="{{ route('dispora.dashboard') }}">Dashboard</a> / <span>Laporan Kabupaten</span>
                    </nav>
                    <h1 class="text-h1" style="color: var(--color-heading); margin-bottom: var(--space-1);">
                        Laporan Agregat Kabupaten Muara Enim
                    </h1>
                    <p class="text-body" style="color: var(--color-ink-muted); margin: 0;">
                        Statistik resmi pemuda terverifikasi se-Kabupaten Muara Enim siap cetak (Kop Surat &amp; Blok Tanda Tangan).
                    </p>
                </div>

                <div style="display: flex; gap: var(--space-2); flex-wrap: wrap;">
                    <a href="{{ route('dispora.reports.export', array_merge(['format' => 'pdf'], request()->query())) }}" class="btn btn-primary btn-sm" style="display: inline-flex; align-items: center; gap: 0.4rem;">
                        <x-icon name="printer" size="15" />
                        <span>Cetak Laporan Resmi (PDF)</span>
                    </a>
                    <a href="{{ route('dispora.reports.export', array_merge(['format' => 'excel'], request()->query())) }}" class="btn btn-secondary btn-sm" style="display: inline-flex; align-items: center; gap: 0.4rem; border-color: #15803d; color: #15803d;">
                        <x-icon name="file-spreadsheet" size="15" />
                        <span>Unduh Rekap (Excel)</span>
                    </a>
                </div>
            </div>

            {{-- Filter Wilayah Laporan Kecamatan & Kelurahan/Desa --}}
            <x-region-filter-bar
                :action="route('dispora.reports')"
                :districts="$districts ?? null"
                :selectedDistrict="$filters['district_id'] ?? ''"
                :selectedVillage="$filters['village_id'] ?? ''"
                :scopeLabel="$scopeLabel ?? 'Seluruh Kabupaten Muara Enim'"
                mode="kabupaten"
            />

            @if(!$stats['has_data'])
                <div class="card" style="padding: var(--space-8); text-align: center; color: var(--color-ink-muted);">
                    <p class="text-body" style="margin: 0;">{{ $stats['empty_message'] }}</p>
                    <p style="font-size: var(--font-size-xs); color: var(--color-ink-muted); margin-top: var(--space-2);">
                        Wilayah: {{ $stats['scope'] }} | Tanggal Acuan: {{ $stats['reference_date'] }}
                    </p>
                </div>
            @else
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: var(--space-4); margin-bottom: var(--space-6);">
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

                <div class="card" style="padding: var(--space-6);">
                    <h3 class="text-h3" style="color: var(--color-heading); margin-bottom: var(--space-3);">Catatan Pelaporan Resmi</h3>
                    <p class="text-body" style="color: var(--color-ink); margin-bottom: var(--space-2);">
                        {{ $stats['ipp_note'] }}
                    </p>
                    <p style="font-size: var(--font-size-sm); color: var(--color-ink-muted); margin: 0;">
                        Data disajikan per tanggal acuan <strong>{{ $stats['reference_date'] }}</strong>.
                    </p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
