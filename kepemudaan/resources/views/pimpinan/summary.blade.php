@extends('layouts.app')

@section('title', 'Ringkasan Eksekutif Kepemudaan')

@section('content')
@php
    $data = $data ?? app(\App\Services\DashboardAggregatorService::class)->getPimpinanDashboardData();
@endphp
<div style="max-width: 1280px; margin: var(--space-8) auto; padding: 0 var(--space-4);">
    <div class="profile-layout">
        <div>
            <x-role-sidebar />
        </div>
        <div style="min-width: 0;">
    <div style="margin-bottom: var(--space-4);">
        <a href="{{ route('home') }}" class="btn-back">
            <x-icon name="arrow-left" size="14" />
            <span>Kembali ke Beranda</span>
        </a>
    </div>
    <div style="margin-bottom: var(--space-6);">
        <h1 class="text-h1" style="color: var(--color-brand-900); margin-bottom: var(--space-1);">
            Ringkasan Eksekutif Kepemudaan
        </h1>
        <p class="text-body" style="color: var(--color-ink-muted);">
            Laporan agregat tingkat pimpinan Dispora Kabupaten Muara Enim (data statistik agregat resmi).
        </p>
    </div>

    {{-- Filter Wilayah Kecamatan & Kelurahan/Desa --}}
    <x-region-filter-bar
        :action="route('pimpinan.summary')"
        :districts="$districts ?? null"
        :selectedDistrict="$filters['district_id'] ?? ''"
        :selectedVillage="$filters['village_id'] ?? ''"
        :scopeLabel="$scopeLabel ?? 'Seluruh Kabupaten Muara Enim'"
        mode="kabupaten"
    />

    {{-- Kartu Metrik Agregat Eksekutif --}}
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: var(--space-4); margin-bottom: var(--space-6);">
        <div class="card" style="padding: var(--space-6);">
            <div style="font-size: var(--font-size-sm); color: var(--color-ink-muted); margin-bottom: var(--space-1);">Total Pemuda Terverifikasi Lokal</div>
            <div style="font-size: 2.25rem; font-weight: 700; color: var(--color-brand-900);">
                {{ $data['total_approved'] ?? 0 }}
            </div>
            <div style="font-size: var(--font-size-xs); color: var(--color-ink-muted);">
                Usia 16–30 tahun terverifikasi resmi per {{ now()->translatedFormat('d F Y') }}
            </div>
        </div>

        <div class="card" style="padding: var(--space-6);">
            <div style="font-size: var(--font-size-sm); color: var(--color-ink-muted); margin-bottom: var(--space-1);">Pemuda Laki-laki</div>
            <div style="font-size: 2.25rem; font-weight: 700; color: var(--color-brand-900);">
                {{ $data['gender_breakdown']['L'] ?? 0 }}
            </div>
            <div style="font-size: var(--font-size-xs); color: var(--color-ink-muted);">
                @php
                    $tot = $data['gender_breakdown']['total'] ?? 0;
                    $lPct = $tot > 0 ? round((($data['gender_breakdown']['L'] ?? 0) / $tot) * 100, 1) : 0;
                @endphp
                {{ $lPct }}% dari pemuda terdata
            </div>
        </div>

        <div class="card" style="padding: var(--space-6);">
            <div style="font-size: var(--font-size-sm); color: var(--color-ink-muted); margin-bottom: var(--space-1);">Pemuda Perempuan</div>
            <div style="font-size: 2.25rem; font-weight: 700; color: var(--color-brand-900);">
                {{ $data['gender_breakdown']['P'] ?? 0 }}
            </div>
            <div style="font-size: var(--font-size-xs); color: var(--color-ink-muted);">
                @php
                    $pPct = $tot > 0 ? round((($data['gender_breakdown']['P'] ?? 0) / $tot) * 100, 1) : 0;
                @endphp
                {{ $pPct }}% dari pemuda terdata
            </div>
        </div>

        <div class="card" style="padding: var(--space-6);">
            <div style="font-size: var(--font-size-sm); color: var(--color-ink-muted); margin-bottom: var(--space-1);">Sebaran Residensi</div>
            <div style="font-size: var(--font-size-sm); line-height: 1.6; margin-top: var(--space-1);">
                <div>Lokal Sah: <strong>{{ $data['residency_breakdown']['verified_local'] ?? 0 }}</strong></div>
                <div>Review: <strong>{{ $data['residency_breakdown']['pending_review'] ?? 0 }}</strong></div>
                <div>Luar Daerah: <strong>{{ $data['residency_breakdown']['outside_region'] ?? 0 }}</strong></div>
            </div>
        </div>
    </div>

    {{-- Visualisasi Grafik (FR-19) --}}
    <div class="dashboard-chart-grid">
        {{-- Grafik Gender --}}
        <div class="card" style="padding: var(--space-6);">
            <h3 class="text-h3" style="color: var(--color-brand-900); margin-bottom: var(--space-4);">
                Komposisi Gender Pemuda Kabupaten
            </h3>
            <div style="position: relative; height: 260px;">
                <canvas id="chart-pimpinan-gender" aria-label="Grafik perbandingan gender pemuda" role="img"></canvas>
            </div>
            <div id="chart-pimpinan-gender-table" style="margin-top: var(--space-4);"></div>
        </div>

        {{-- Grafik Usia --}}
        <div class="card" style="padding: var(--space-6);">
            <h3 class="text-h3" style="color: var(--color-brand-900); margin-bottom: var(--space-4);">
                Distribusi Kelompok Usia Pemuda
            </h3>
            <div style="position: relative; height: 260px;">
                <canvas id="chart-pimpinan-age" aria-label="Grafik distribusi usia pemuda" role="img"></canvas>
            </div>
            <div id="chart-pimpinan-age-table" style="margin-top: var(--space-4);"></div>
        </div>

        {{-- Grafik Sebaran per Kecamatan --}}
        <div class="card" style="padding: var(--space-6); grid-column: 1 / -1;">
            <h3 class="text-h3" style="color: var(--color-brand-900); margin-bottom: var(--space-4);">
                Sebaran Terverifikasi per Wilayah Kecamatan
            </h3>
            <div style="position: relative; height: 320px;">
                <canvas id="chart-pimpinan-district" aria-label="Grafik sebaran per kecamatan" role="img"></canvas>
            </div>
            <div id="chart-pimpinan-district-table" style="margin-top: var(--space-4);"></div>
        </div>
    </div>

    {{-- Catatan Kebijakan & Indeks Pembangunan Pemuda (IPP) --}}
    <div class="card" style="padding: var(--space-6);">
        <h3 class="text-h3" style="color: var(--color-brand-800); margin-bottom: var(--space-3);">
            Catatan Kebijakan & Indeks Pembangunan Pemuda (IPP)
        </h3>
        <p class="text-body" style="color: var(--color-ink-dark); margin-bottom: var(--space-2); line-height: 1.6;">
            Data di atas mencerminkan jumlah pemuda yang telah terdaftar dan terverifikasi secara berjenjang (Desa &rarr; Kecamatan &rarr; Dispora) dan berstatus <strong>verified_local</strong>. Indeks Pembangunan Pemuda (IPP) resmi diterbitkan oleh Kementerian Pemuda dan Olahraga (Kemenpora) / BPS; sistem ini menyediakan basis data granular terverifikasi untuk mendukung perencanaan program kepemudaan daerah.
        </p>
        <p style="font-size: var(--font-size-sm); color: var(--color-ink-muted); margin: 0;">
            Data diperbarui secara real-time dari registrasi terverifikasi dan cache agregat diperbarui setiap siklus approval.
        </p>
    </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof window.initPortalChart === 'function') {
        window.initPortalChart('chart-pimpinan-gender', 'doughnut', 'gender');
        window.initPortalChart('chart-pimpinan-age', 'bar', 'age');
        window.initPortalChart('chart-pimpinan-district', 'bar', 'district');
    }
});
</script>
@endsection
