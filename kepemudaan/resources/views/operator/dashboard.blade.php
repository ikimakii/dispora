@extends('layouts.app')

@section('title', 'Dashboard Operator Wilayah')
@section('description', 'Dashboard Operator Wilayah Pendataan Pemuda')

@section('content')
@php
    $data = $data ?? (auth()->check() ? app(\App\Services\DashboardAggregatorService::class)->getOperatorDashboardData(auth()->user()) : []);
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
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: var(--space-6); flex-wrap: wrap; gap: var(--space-4);">
        <div>
            <h1 class="text-h1" style="color: var(--color-brand-900); margin-bottom: var(--space-1);">
                Dashboard Operator Wilayah
            </h1>
            <p class="text-body" style="color: var(--color-ink-muted); margin: 0;">
                Penugasan: <strong>{{ auth()->user()->user_type === 'operator_desa' ? 'Desa/Kelurahan ' . (auth()->user()->village?->name ?? '-') : 'Kecamatan ' . (auth()->user()->district?->name ?? '-') }}</strong>
            </p>
        </div>
        <div>
            <a href="{{ route('verification.queue') }}" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 0.5rem;">
                <span>Buka Antrean Verifikasi</span>
                @if(isset($data['pending_queue']) && $data['pending_queue'] > 0)
                    <span style="background: #e53e3e; color: #fff; font-size: 0.75rem; font-weight: 700; border-radius: 9999px; padding: 0.15rem 0.5rem;">
                        {{ $data['pending_queue'] }}
                    </span>
                @endif
                &rarr;
            </a>
        </div>
    </div>

    {{-- Filter Kelurahan/Desa khusus Operator Kecamatan --}}
    @if(auth()->user()->user_type === 'operator_kecamatan' && isset($villages) && $villages->count() > 0)
        <x-region-filter-bar
            :action="route('dashboard.operator.index')"
            :villages="$villages"
            :selectedVillage="$filters['village_id'] ?? ''"
            :scopeLabel="$scopeLabel ?? null"
            mode="kecamatan"
        />
    @endif

    {{-- Kartu Metrik Utama (FR-18) --}}
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: var(--space-4); margin-bottom: var(--space-6);">
        {{-- Total Pemuda Terverifikasi --}}
        <div class="card" style="padding: var(--space-6);">
            <div style="font-size: var(--font-size-sm); color: var(--color-ink-muted); margin-bottom: var(--space-1);">Pemuda Terverifikasi</div>
            <div style="font-size: 2.25rem; font-weight: 700; color: var(--color-brand-900);">
                {{ $data['total_approved'] ?? 0 }}
            </div>
            <div style="font-size: var(--font-size-xs); color: var(--color-ink-muted); margin-top: var(--space-1);">
                Usia 16–30 tahun terverifikasi lokal
            </div>
        </div>

        {{-- Antrean Pending --}}
        <div class="card" style="padding: var(--space-6);">
            <div style="font-size: var(--font-size-sm); color: var(--color-ink-muted); margin-bottom: var(--space-1);">Menunggu Verifikasi</div>
            <div style="font-size: 2.25rem; font-weight: 700; color: {{ ($data['pending_queue'] ?? 0) > 0 ? '#d97706' : 'var(--color-brand-900)' }};">
                {{ $data['pending_queue'] ?? 0 }}
            </div>
            <div style="font-size: var(--font-size-xs); color: var(--color-ink-muted); margin-top: var(--space-1);">
                Berkas dalam antrean wilayah Anda
            </div>
        </div>

        {{-- Gender Breakdown --}}
        <div class="card" style="padding: var(--space-6);">
            <div style="font-size: var(--font-size-sm); color: var(--color-ink-muted); margin-bottom: var(--space-1);">Komposisi Gender</div>
            <div style="display: flex; gap: var(--space-4); align-items: baseline; margin-top: var(--space-1);">
                <div>
                    <span style="font-size: 1.5rem; font-weight: 700; color: var(--color-brand-900);">{{ $data['gender_breakdown']['L'] ?? 0 }}</span>
                    <span style="font-size: var(--font-size-xs); color: var(--color-ink-muted);">Laki-laki</span>
                </div>
                <div>
                    <span style="font-size: 1.5rem; font-weight: 700; color: var(--color-brand-900);">{{ $data['gender_breakdown']['P'] ?? 0 }}</span>
                    <span style="font-size: var(--font-size-xs); color: var(--color-ink-muted);">Perempuan</span>
                </div>
            </div>
            <div style="font-size: var(--font-size-xs); color: var(--color-ink-muted); margin-top: var(--space-2);">
                Total input: {{ $data['gender_breakdown']['total'] ?? 0 }}
            </div>
        </div>

        {{-- Status Residensi --}}
        <div class="card" style="padding: var(--space-6);">
            <div style="font-size: var(--font-size-sm); color: var(--color-ink-muted); margin-bottom: var(--space-1);">Status Residensi</div>
            <div style="font-size: var(--font-size-sm); line-height: 1.6; margin-top: var(--space-1);">
                <div>Lokal Terverifikasi: <strong>{{ $data['residency_breakdown']['verified_local'] ?? 0 }}</strong></div>
                <div>Menunggu Review: <strong>{{ $data['residency_breakdown']['pending_review'] ?? 0 }}</strong></div>
                <div>Di Luar Wilayah: <strong>{{ $data['residency_breakdown']['outside_region'] ?? 0 }}</strong></div>
            </div>
        </div>
    </div>

    {{-- Visualisasi Grafik (FR-19) --}}
    <div class="dashboard-chart-grid">
        {{-- Grafik Gender --}}
        <div class="card" style="padding: var(--space-6);">
            <h3 class="text-h3" style="color: var(--color-brand-900); margin-bottom: var(--space-4);">
                Distribusi Komposisi Gender
            </h3>
            <div style="position: relative; height: 260px;">
                <canvas id="chart-gender" aria-label="Grafik distribusi gender pemuda wilayah" role="img"></canvas>
            </div>
            <div id="chart-gender-table" style="margin-top: var(--space-4);"></div>
        </div>

        {{-- Grafik Usia --}}
        <div class="card" style="padding: var(--space-6);">
            <h3 class="text-h3" style="color: var(--color-brand-900); margin-bottom: var(--space-4);">
                Distribusi Kelompok Usia
            </h3>
            <div style="position: relative; height: 260px;">
                <canvas id="chart-age" aria-label="Grafik distribusi kelompok usia pemuda wilayah" role="img"></canvas>
            </div>
            <div id="chart-age-table" style="margin-top: var(--space-4);"></div>
        </div>
    </div>

    {{-- Menu Tautan Cepat --}}
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: var(--space-4);">
        <div class="card" style="padding: var(--space-6);">
            <h4 style="font-weight: 700; color: var(--color-brand-800); margin-bottom: var(--space-2);">Daftar Pemuda Wilayah</h4>
            <p style="font-size: var(--font-size-sm); color: var(--color-ink-muted); margin-bottom: var(--space-4);">
                Daftar lengkap profil pemuda yang berada di bawah kewenangan wilayah Anda.
            </p>
            <a href="{{ route('dashboard.operator.youth') }}" class="btn btn-secondary btn-sm">Lihat Data Pemuda &rarr;</a>
        </div>

        <div class="card" style="padding: var(--space-6);">
            <h4 style="font-weight: 700; color: var(--color-brand-800); margin-bottom: var(--space-2);">Laporan Wilayah (PDF)</h4>
            <p style="font-size: var(--font-size-sm); color: var(--color-ink-muted); margin-bottom: var(--space-4);">
                Cetak laporan ringkasan data statistik wilayah bertanda tangan resmi.
            </p>
            <a href="{{ route('dashboard.operator.reports') }}" class="btn btn-secondary btn-sm">Buka Menu Laporan &rarr;</a>
        </div>
    </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof window.initPortalChart === 'function') {
        window.initPortalChart('chart-gender', 'doughnut', 'gender');
        window.initPortalChart('chart-age', 'bar', 'age');
    }
});
</script>
@endsection
