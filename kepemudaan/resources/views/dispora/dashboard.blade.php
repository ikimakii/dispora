@extends('layouts.app')

@section('title', 'Dashboard Dispora Kabupaten Muara Enim')
@section('description', 'Dashboard Administrasi Pendataan Pemuda Dispora Muara Enim')

@section('content')
@php
    $data = $data ?? app(\App\Services\DashboardAggregatorService::class)->getDisporaDashboardData();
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
                Dashboard Dispora Kabupaten
            </h1>
            <p class="text-body" style="color: var(--color-ink-muted); margin: 0;">
                Bidang Pengembangan Pemuda — Kabupaten Muara Enim
            </p>
        </div>
        <div style="display: flex; gap: var(--space-2);">
            <a href="{{ route('verification.queue') }}" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 0.5rem;">
                <span>Antrean Verifikasi Dispora</span>
                @if(isset($data['pending_queue_dispora']) && $data['pending_queue_dispora'] > 0)
                    <span style="background: #e53e3e; color: #fff; font-size: 0.75rem; font-weight: 700; border-radius: 9999px; padding: 0.15rem 0.5rem;">
                        {{ $data['pending_queue_dispora'] }}
                    </span>
                @endif
                &rarr;
            </a>
        </div>
    </div>

    {{-- Menu Navigasi Modul Dispora --}}
    <div style="display: flex; gap: var(--space-2); margin-bottom: var(--space-6); flex-wrap: wrap; border-bottom: 1px solid var(--color-border); padding-bottom: var(--space-3);">
        <a href="{{ route('dispora.dashboard') }}" class="btn btn-sm btn-secondary active">Ringkasan</a>
        <a href="{{ route('dispora.youth') }}" class="btn btn-sm btn-secondary">Data Pemuda</a>
        <a href="{{ route('dispora.organizations') }}" class="btn btn-sm btn-secondary">Organisasi (OKP)</a>
        <a href="{{ route('dispora.activities') }}" class="btn btn-sm btn-secondary">Kegiatan</a>
        <a href="{{ route('dispora.announcements') }}" class="btn btn-sm btn-secondary">Pengumuman</a>
        <a href="{{ route('dispora.users.index') }}" class="btn btn-sm btn-secondary">Manajemen Pengguna</a>
        @php
            $newTicketCount = \App\Models\SupportRequest::where('status', 'baru')->count();
        @endphp
        <a href="{{ route('dispora.support.index') }}" class="btn btn-sm btn-secondary" style="display: inline-flex; align-items: center; gap: 0.25rem;">
            <span>Pusat Bantuan</span>
            @if($newTicketCount > 0)
                <span style="background: #e53e3e; color: #fff; font-size: 11px; font-weight: 700; border-radius: 9999px; padding: 1px 6px;">
                    {{ $newTicketCount }}
                </span>
            @endif
        </a>
        <a href="{{ route('dispora.reports') }}" class="btn btn-sm btn-secondary">Laporan</a>
        <a href="{{ route('dispora.audit') }}" class="btn btn-sm btn-secondary">Audit Trail</a>
    </div>

    {{-- Filter Wilayah Kecamatan & Kelurahan/Desa --}}
    <x-region-filter-bar
        :action="route('dispora.dashboard')"
        :districts="$districts ?? null"
        :selectedDistrict="$filters['district_id'] ?? ''"
        :selectedVillage="$filters['village_id'] ?? ''"
        :scopeLabel="$scopeLabel ?? 'Seluruh Kabupaten Muara Enim'"
        mode="kabupaten"
    />

    {{-- Ringkasan Statistik Utama (FR-18) --}}
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: var(--space-4); margin-bottom: var(--space-6);">
        <div class="card" style="padding: var(--space-6);">
            <div style="font-size: var(--font-size-sm); color: var(--color-ink-muted); margin-bottom: var(--space-1);">Pemuda Terverifikasi Lokal</div>
            <div style="font-size: 2.25rem; font-weight: 700; color: var(--color-brand-900);">
                {{ $data['total_approved'] ?? 0 }}
            </div>
            <div style="font-size: var(--font-size-xs); color: var(--color-ink-muted);">
                Usia 16–30 tahun terverifikasi
            </div>
        </div>

        <div class="card" style="padding: var(--space-6);">
            <div style="font-size: var(--font-size-sm); color: var(--color-ink-muted); margin-bottom: var(--space-1);">Antrean Tahap Dispora</div>
            <div style="font-size: 2.25rem; font-weight: 700; color: {{ ($data['pending_queue_dispora'] ?? 0) > 0 ? '#d97706' : 'var(--color-brand-900)' }};">
                {{ $data['pending_queue_dispora'] ?? 0 }}
            </div>
            <div style="font-size: var(--font-size-xs); color: var(--color-ink-muted);">Berkas menunggu persetujuan</div>
        </div>

        <div class="card" style="padding: var(--space-6);">
            <div style="font-size: var(--font-size-sm); color: var(--color-ink-muted); margin-bottom: var(--space-1);">OKP Terdaftar &amp; Aktif</div>
            <div style="font-size: 2.25rem; font-weight: 700; color: var(--color-brand-900);">
                {{ $data['approved_okp_count'] ?? \App\Models\Organization::where('verification_status', 'approved')->count() }}
            </div>
            <div style="font-size: var(--font-size-xs); color: var(--color-ink-muted);">Organisasi kepemudaan</div>
        </div>

        <div class="card" style="padding: var(--space-6);">
            <div style="font-size: var(--font-size-sm); color: var(--color-ink-muted); margin-bottom: var(--space-1);">Residensi Terverifikasi</div>
            <div style="font-size: 2.25rem; font-weight: 700; color: var(--color-brand-900);">
                {{ $data['residency_breakdown']['verified_local'] ?? 0 }}
            </div>
            <div style="font-size: var(--font-size-xs); color: var(--color-ink-muted);">
                {{ $data['residency_breakdown']['pending_review'] ?? 0 }} pending review
            </div>
        </div>

        <div class="card" style="padding: var(--space-6);">
            <div style="font-size: var(--font-size-sm); color: var(--color-ink-muted); margin-bottom: var(--space-1);">Prestasi Pemuda Tercatat</div>
            <div style="font-size: 2.25rem; font-weight: 700; color: var(--color-brand-900);">
                {{ $data['achievement_stats']['total'] ?? 0 }}
            </div>
            <div style="font-size: var(--font-size-xs); color: var(--color-ink-muted);">
                Capaian talenta daerah
            </div>
        </div>
    </div>

    {{-- Sorotan Prestasi Pemuda Kabupaten (FR-18.1, AT-24) --}}
    <div class="card" style="padding: var(--space-6); margin-bottom: var(--space-6);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-4); flex-wrap: wrap; gap: var(--space-2);">
            <div>
                <h2 class="text-h3" style="color: var(--color-brand-900); margin: 0;">
                    Sorotan Prestasi Pemuda Kabupaten
                </h2>
                <p class="text-body-sm" style="color: var(--color-ink-muted); margin: 0.25rem 0 0;">
                    Pencatatan prestasi dan capaian talenta pemuda terverifikasi lokal Kabupaten Muara Enim
                </p>
            </div>
            <div style="display: flex; gap: var(--space-2); flex-wrap: wrap;">
                <span class="badge" style="background:#e0e7ff;color:#3730a3;font-weight:600;">
                    Internasional: {{ $data['achievement_stats']['by_level']['internasional'] ?? 0 }}
                </span>
                <span class="badge" style="background:#dbeafe;color:#1e40af;font-weight:600;">
                    Nasional: {{ $data['achievement_stats']['by_level']['nasional'] ?? 0 }}
                </span>
                <span class="badge" style="background:#dcfce7;color:#166534;font-weight:600;">
                    Provinsi: {{ $data['achievement_stats']['by_level']['provinsi'] ?? 0 }}
                </span>
                <span class="badge" style="background:#fef3c7;color:#92400e;font-weight:600;">
                    Kabupaten: {{ $data['achievement_stats']['by_level']['kabupaten'] ?? 0 }}
                </span>
            </div>
        </div>

        @php
            $recentAchievements = $data['achievement_stats']['recent'] ?? [];
            $hasRecentAchievements = (is_countable($recentAchievements) || is_iterable($recentAchievements)) && count($recentAchievements) > 0;
        @endphp

        @if($hasRecentAchievements)
            <div style="overflow-x: auto;">
                <table class="table" style="width: 100%; border-collapse: collapse; font-size: 0.875rem;">
                    <thead>
                        <tr style="border-bottom: 2px solid var(--color-border); text-align: left; color: var(--color-ink-muted);">
                            <th style="padding: 0.75rem 0.5rem;">Nama / Judul Prestasi</th>
                            <th style="padding: 0.75rem 0.5rem;">Tingkat</th>
                            <th style="padding: 0.75rem 0.5rem;">Tahun</th>
                            <th style="padding: 0.75rem 0.5rem;">Nama Pemuda</th>
                            <th style="padding: 0.75rem 0.5rem;">Kecamatan / Asal</th>
                            <th style="padding: 0.75rem 0.5rem;">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentAchievements as $ach)
                            <tr style="border-bottom: 1px solid var(--color-border);">
                                <td style="padding: 0.75rem 0.5rem; font-weight: 600; color: var(--color-brand-900);">
                                    {{ $ach->title }}
                                </td>
                                <td style="padding: 0.75rem 0.5rem;">
                                    <span class="badge badge-primary" style="text-transform: capitalize; font-size: 0.75rem;">
                                        {{ $ach->level }}
                                    </span>
                                </td>
                                <td style="padding: 0.75rem 0.5rem; color: var(--color-ink-muted);">
                                    {{ $ach->year }}
                                </td>
                                <td style="padding: 0.75rem 0.5rem; font-weight: 500;">
                                    {{ $ach->youth?->name ?? '—' }}
                                </td>
                                <td style="padding: 0.75rem 0.5rem; color: var(--color-ink-muted);">
                                    {{ $ach->youth?->identityVillage?->district?->name ?? $ach->youth?->identityVillage?->name ?? 'Kab. Muara Enim' }}
                                </td>
                                <td style="padding: 0.75rem 0.5rem; color: var(--color-ink-muted); font-size: 0.8125rem;">
                                    {{ $ach->description ?? '—' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state" style="padding: var(--space-8) 0; color: var(--color-ink-muted);">
                <div class="empty-state__icon" style="margin-bottom: var(--space-2);">
                    <x-icon name="trophy" size="22" />
                </div>
                <p style="font-weight: 600; margin: 0; color: var(--color-ink);">Belum ada prestasi pemuda terverifikasi</p>
                <p style="font-size: 0.8125rem; margin-top: 0.25rem;">
                    Prestasi yang diinput pemuda terverifikasi lokal akan otomatis terangkum di sini.
                </p>
            </div>
        @endif
    </div>

    {{-- Visualisasi Grafik (FR-19) --}}
    <div class="dashboard-chart-grid">
        {{-- Grafik Gender --}}
        <div class="card" style="padding: var(--space-6);">
            <h3 class="text-h3" style="color: var(--color-brand-900); margin-bottom: var(--space-4);">
                Distribusi Gender Kabupaten
            </h3>
            <div style="position: relative; height: 260px;">
                <canvas id="chart-dispora-gender" aria-label="Grafik distribusi gender pemuda tingkat kabupaten" role="img"></canvas>
            </div>
            <div id="chart-dispora-gender-table" style="margin-top: var(--space-4);"></div>
        </div>

        {{-- Grafik Usia --}}
        <div class="card" style="padding: var(--space-6);">
            <h3 class="text-h3" style="color: var(--color-brand-900); margin-bottom: var(--space-4);">
                Distribusi Kelompok Usia Kabupaten
            </h3>
            <div style="position: relative; height: 260px;">
                <canvas id="chart-dispora-age" aria-label="Grafik distribusi kelompok usia pemuda tingkat kabupaten" role="img"></canvas>
            </div>
            <div id="chart-dispora-age-table" style="margin-top: var(--space-4);"></div>
        </div>

        {{-- Grafik Sebaran Kecamatan --}}
        <div class="card" style="padding: var(--space-6); grid-column: 1 / -1;">
            <h3 class="text-h3" style="color: var(--color-brand-900); margin-bottom: var(--space-4);">
                Sebaran Pemuda per Wilayah Kecamatan
            </h3>
            <div style="position: relative; height: 320px;">
                <canvas id="chart-dispora-district" aria-label="Grafik sebaran pemuda per kecamatan" role="img"></canvas>
            </div>
            <div id="chart-dispora-district-table" style="margin-top: var(--space-4);"></div>
        </div>
    </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof window.initPortalChart === 'function') {
        window.initPortalChart('chart-dispora-gender', 'doughnut', 'gender');
        window.initPortalChart('chart-dispora-age', 'bar', 'age');
        window.initPortalChart('chart-dispora-district', 'bar', 'district');
    }
});
</script>
@endsection
