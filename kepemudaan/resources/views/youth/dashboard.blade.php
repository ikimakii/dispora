@extends('layouts.app')

@section('title', 'Dashboard Saya')

@section('content')
@php
    $data = $data ?? (auth()->check() && auth()->user()->youth ? app(\App\Services\DashboardAggregatorService::class)->getYouthDashboardData(auth()->user()->youth) : []);
@endphp
<div style="max-width: 1280px; margin: var(--space-8) auto; padding: 0 var(--space-4);">
    <div class="profile-layout">
        <div>
            <x-role-sidebar />
        </div>
        <div style="min-width: 0;">

    {{-- Tombol Kembali --}}
    <div style="margin-bottom: var(--space-4);">
        <a href="{{ route('home') }}" class="btn-back">
            <x-icon name="arrow-left" size="14" />
            <span>Kembali ke Beranda</span>
        </a>
    </div>

    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: var(--space-3); margin-bottom: 1.5rem;">
        <h1 class="text-h2" style="margin: 0; color: var(--color-heading);">Dashboard Saya</h1>
        @if(($data['submission_status'] ?? null) === 'approved')
            <a href="{{ route('youth.ecard.download') }}" class="btn btn-accent btn-sm" style="display: inline-flex; align-items: center; gap: 0.4rem;">
                <x-icon name="printer" size="15" />
                <span>Unduh Kartu Pemuda Digital (PDF)</span>
            </a>
        @endif
    </div>

    {{-- ================================================================
         WIDGET 1: STATUS PENGAJUAN (FR-18 PEMUDA — wajib)
         ================================================================ --}}
    <section aria-labelledby="status-heading" style="margin-bottom:1.5rem">
        <div class="card">
            <div class="card-header">
                <h2 id="status-heading" class="text-h3">Status Pengajuan</h2>
            </div>
            <div class="card-body">
                @if(isset($data['submission_status']))
                    @php
                        $status = $data['submission_status'];
                        $statusLabel = [
                            'draft'               => 'Draft',
                            'pending_desa'        => 'Menunggu Verifikasi Operator Kelurahan/Desa',
                            'pending_kecamatan'   => 'Menunggu Verifikasi Operator Kecamatan',
                            'pending_dispora'     => 'Menunggu Verifikasi Dispora',
                            'needs_revision'      => 'Perlu Revisi',
                            'rejected'            => 'Ditolak',
                            'approved'            => 'Disetujui',
                        ][$status] ?? $status;
                    @endphp
                    <div style="display:flex;align-items:center;gap:1rem;margin-bottom:1rem">
                        <span class="badge {{ $status === 'approved' ? 'badge-success' : ($status === 'needs_revision' || $status === 'rejected' ? 'badge-danger' : 'badge-warning') }}">
                            {{ $statusLabel }}
                        </span>
                    </div>

                    {{-- Timeline (FR-18 PEMUDA wajib) --}}
                    @if(!empty($data['timeline']))
                        <ol style="list-style:none;padding:0;margin:0;border-left:2px solid var(--color-border);padding-left:1rem">
                            @foreach($data['timeline'] as $event)
                                <li style="margin-bottom:.75rem;position:relative">
                                    <span style="position:absolute;left:-1.4rem;width:12px;height:12px;border-radius:50%;background:var(--color-brand-600);border:2px solid #fff;top:3px"></span>
                                    <div style="font-weight:600;font-size:.9rem">{{ $event['label'] }}</div>
                                    <div style="font-size:.8125rem;color:var(--color-muted)">{{ $event['date'] ?? '' }}</div>
                                    @if(!empty($event['reason']))
                                        <div style="font-size:.875rem;color:var(--color-danger-fg);margin-top:.25rem">
                                            Alasan: {{ $event['reason'] }}
                                        </div>
                                    @endif
                                </li>
                            @endforeach
                        </ol>
                    @endif

                    @if($status === 'needs_revision')
                        <a href="{{ route('youth.profile.step', 1) }}" class="btn btn-primary" style="margin-top:1rem">
                            Perbaiki Pengajuan
                        </a>
                    @elseif($status === 'draft')
                        <a href="{{ route('youth.profile.step', 1) }}" class="btn btn-primary" style="margin-top:1rem">
                            Lanjutkan Pengisian
                        </a>
                    @endif
                @else
                    <p style="color:var(--color-muted)">Belum ada pengajuan. <a href="{{ route('youth.profile.step', 1) }}">Mulai pendaftaran</a>.</p>
                @endif
            </div>
        </div>
    </section>

    {{-- ================================================================
         WIDGET 2: KELENGKAPAN PROFIL (FR-18 PEMUDA — wajib)
         ================================================================ --}}
    <section aria-labelledby="profil-heading" style="margin-bottom:1.5rem">
        <div class="card">
            <div class="card-header">
                <h2 id="profil-heading" class="text-h3">Kelengkapan Profil</h2>
            </div>
            <div class="card-body">
                @php $pct = $data['profile_completeness'] ?? 0; @endphp
                <div style="margin-bottom:.5rem;font-size:.9rem">
                    Profil terisi <strong>{{ $pct }}%</strong>
                </div>
                <div role="progressbar" aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100"
                     aria-label="Kelengkapan profil {{ $pct }} persen"
                     style="height:10px;background:var(--color-border);border-radius:999px;overflow:hidden">
                    <div style="height:100%;width:{{ $pct }}%;background:var(--color-brand-600);transition:width .3s"></div>
                </div>
                @if($pct < 100)
                    <p style="margin-top:.75rem;font-size:.875rem;color:var(--color-muted)">
                        Lengkapi profil Anda agar pengajuan bisa diproses.
                        <a href="{{ route('youth.profile.step', 1) }}">Lengkapi sekarang</a>
                    </p>
                @endif
            </div>
        </div>
    </section>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:1.5rem;margin-bottom:1.5rem">

        {{-- ================================================================
             WIDGET 3: KEGIATAN DIIKUTI (FR-18 PEMUDA — wajib)
             ================================================================ --}}
        <section aria-labelledby="kegiatan-heading">
            <div class="card" style="height:100%">
                <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;">
                    <h2 id="kegiatan-heading" class="text-h3">Kegiatan Diikuti</h2>
                    <a href="{{ route('youth.profile.step', 5) }}" class="btn btn-sm btn-link" style="font-size:0.8125rem;">+ Kelola</a>
                </div>
                <div class="card-body">
                    @if(!empty($data['activities']))
                        <ul style="list-style:none;padding:0;margin:0">
                            @foreach($data['activities'] as $act)
                                <li style="padding:.5rem 0;border-bottom:1px solid var(--color-border)">
                                    <div style="font-weight:600;font-size:.9rem">{{ $act['name'] }}</div>
                                    <div style="font-size:.8125rem;color:var(--color-muted)">
                                        {{ $act['date'] ?? '' }}
                                        @if(!empty($act['status'])) · {{ $act['status'] }} @endif
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p style="color:var(--color-muted);font-size:.9rem">Belum ada kegiatan yang diikuti. <a href="{{ route('youth.profile.step', 5) }}">Tambah kegiatan</a>.</p>
                    @endif
                </div>
            </div>
        </section>

        {{-- ================================================================
             WIDGET 4: STATUS KEANGGOTAAN OKP (FR-18 PEMUDA — wajib)
             ================================================================ --}}
        <section aria-labelledby="okp-heading">
            <div class="card" style="height:100%">
                <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;">
                    <h2 id="okp-heading" class="text-h3">Keanggotaan OKP</h2>
                    <a href="{{ route('youth.profile.step', 5) }}" class="btn btn-sm btn-link" style="font-size:0.8125rem;">+ Kelola</a>
                </div>
                <div class="card-body">
                    @if(!empty($data['memberships']))
                        <ul style="list-style:none;padding:0;margin:0">
                            @foreach($data['memberships'] as $m)
                                <li style="padding:.5rem 0;border-bottom:1px solid var(--color-border)">
                                    <div style="display:flex;align-items:center;justify-content:space-between;gap:0.4rem;flex-wrap:wrap;">
                                        <div style="font-weight:600;font-size:.9rem">{{ $m['org_name'] }}</div>
                                        <span class="badge {{ !empty($m['is_current']) ? 'badge-success' : 'badge-neutral' }}" style="font-size:0.7rem;">
                                            {{ !empty($m['is_current']) ? 'Sedang Aktif' : 'Pernah Mengikuti' }}
                                        </span>
                                    </div>
                                    <div style="font-size:.8125rem;color:var(--color-muted)">
                                        {{ $m['position'] ?? 'Anggota' }} · {{ $m['start_year'] }}{{ !empty($m['is_current']) ? '–sekarang' : (!empty($m['end_year']) ? '–'.$m['end_year'] : '') }}
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p style="color:var(--color-muted);font-size:.9rem">Belum terdaftar di OKP mana pun. <a href="{{ route('youth.profile.step', 5) }}">Tambah organisasi</a>.</p>
                    @endif
                </div>
            </div>
        </section>

        {{-- ================================================================
             WIDGET: PRESTASI SAYA (FR-03, FR-18 PEMUDA)
             ================================================================ --}}
        <section aria-labelledby="prestasi-heading">
            <div class="card" style="height:100%">
                <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;">
                    <h2 id="prestasi-heading" class="text-h3">Prestasi & Penghargaan</h2>
                    <a href="{{ route('youth.profile.step', 4) }}" class="btn btn-sm btn-link" style="font-size:0.8125rem;">+ Kelola</a>
                </div>
                <div class="card-body">
                    @php
                        $youthAchievements = $data['achievements'] ?? [];
                        $hasAchievements = (is_countable($youthAchievements) || is_iterable($youthAchievements)) && count($youthAchievements) > 0;
                    @endphp
                    @if($hasAchievements)
                        <ul style="list-style:none;padding:0;margin:0">
                            @foreach($youthAchievements as $ach)
                                <li style="padding:.5rem 0;border-bottom:1px solid var(--color-border)">
                                    <div style="display:flex;align-items:center;gap:0.5rem;justify-content:space-between;">
                                        <div style="font-weight:600;font-size:.9rem">{{ $ach->title }}</div>
                                        <span class="badge badge-success" style="font-size:0.75rem;text-transform:capitalize;">{{ $ach->level }}</span>
                                    </div>
                                    <div style="font-size:.8125rem;color:var(--color-muted)">
                                        Tahun {{ $ach->year }} @if($ach->description) · {{ $ach->description }} @endif
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p style="color:var(--color-muted);font-size:.9rem">Belum ada riwayat prestasi yang dicatat. <a href="{{ route('youth.profile.step', 4) }}">Tambah prestasi</a>.</p>
                    @endif
                </div>
            </div>
        </section>

    </div>

    {{-- ================================================================
         WIDGET 5: PENGINGAT PEMBARUAN TAHUNAN (FR-18 PEMUDA wajib, FR-09)
         ================================================================ --}}
    @if(!empty($data['needs_update']))
        <div role="alert" style="background:#fef3c7;border:1px solid #d97706;border-radius:8px;padding:1rem 1.25rem;display:flex;gap:.75rem;align-items:flex-start;margin-bottom:1.5rem">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2" aria-hidden="true" style="flex-shrink:0;margin-top:1px">
                <path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
            </svg>
            <div>
                <strong>Pembaruan data diperlukan</strong>
                <p style="margin:.25rem 0 0;font-size:.9rem">Data profil Anda belum diperbarui tahun ini. Konfirmasi atau perbarui data Anda agar tetap tercatat aktif.</p>
                <a href="{{ route('youth.profile.step', 1) }}" class="btn btn-primary btn-sm" style="margin-top:.5rem">Perbarui Sekarang</a>
            </div>
        </div>
    @endif

        </div>
    </div>
</div>
@endsection

