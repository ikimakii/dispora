@extends('layouts.app')

@section('title', 'Detail Pemuda Wilayah — ' . $youth->name)

@section('content')
@php
    $ageYears = $youth->birth_date ? $youth->getAgeOn() : null;
    $ageDiff = $youth->birth_date ? $youth->birth_date->diff(now()) : null;
    $village = $youth->reportingVillage ?? $youth->identityVillage;
@endphp

<div style="max-width: 1280px; margin: var(--space-8) auto; padding: 0 var(--space-4);">
    <div class="profile-layout">
        <div>
            <x-role-sidebar />
        </div>
        <div style="min-width: 0;">
    <div style="margin-bottom: var(--space-4);">
        <a href="{{ route('dashboard.operator.youth') }}" class="btn-back">
            <x-icon name="arrow-left" size="14" />
            <span>Kembali ke Data Pemuda Wilayah</span>
        </a>
    </div>

    <div class="card" style="padding: var(--space-6); margin-bottom: var(--space-6); border-top: 4px solid var(--color-brand-900);">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: var(--space-4);">
            <div>
                <h1 class="text-h1" style="color: var(--color-heading); margin-bottom: 0.25rem;">{{ $youth->name }}</h1>
                <p class="text-body-sm" style="color: var(--color-ink-muted); margin: 0;">
                    NIK Tersamar: <strong style="font-family: var(--font-mono);">{{ $youth->masked_nik }}</strong>
                    • Umur Real-time: <strong>{{ !is_null($ageYears) ? $ageYears . ' Tahun' : '—' }}</strong>
                    @if($ageDiff) ({{ $ageDiff->y }} thn {{ $ageDiff->m }} bln) @endif
                </p>
            </div>
            <div style="display: flex; gap: var(--space-2); flex-wrap: wrap;">
                <a href="{{ route('dashboard.operator.youth.export.single', [$youth, 'pdf']) }}" class="btn btn-primary btn-sm">Cetak PDF</a>
                <a href="{{ route('dashboard.operator.youth.export.single', [$youth, 'excel']) }}" class="btn btn-secondary btn-sm" style="border-color: #15803d; color: #15803d;">Unduh Excel</a>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: var(--space-4); margin-top: var(--space-5); padding-top: var(--space-5); border-top: 1px solid var(--color-border);">
            <div><div style="font-size: 0.75rem; color: var(--color-ink-muted);">Tempat, Tgl Lahir</div><div style="font-weight: 600;">{{ $youth->birth_place ?: '—' }}, {{ $youth->birth_date?->translatedFormat('d F Y') ?? '—' }}</div></div>
            <div><div style="font-size: 0.75rem; color: var(--color-ink-muted);">Jenis Kelamin</div><div style="font-weight: 600;">{{ $youth->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</div></div>
            <div><div style="font-size: 0.75rem; color: var(--color-ink-muted);">Desa / Kecamatan</div><div style="font-weight: 600;">{{ $village?->name ?? '—' }}, {{ $village?->district?->name ?? '—' }}</div></div>
            <div><div style="font-size: 0.75rem; color: var(--color-ink-muted);">Pendidikan</div><div style="font-weight: 600;">{{ $youth->educationLevel?->name ?? '—' }}</div></div>
            <div><div style="font-size: 0.75rem; color: var(--color-ink-muted);">Status Verifikasi</div><div><span class="badge badge-info">{{ $youth->submission_status }}</span></div></div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 340px), 1fr)); gap: var(--space-6);">
        <div class="card">
            <div class="card-header"><h2 class="text-h3" style="margin: 0;">Prestasi ({{ $youth->achievements->count() }})</h2></div>
            <div class="card-body">
                @forelse($youth->achievements as $ach)
                    <div style="padding: 0.5rem 0; border-bottom: 1px solid var(--color-border);">
                        <div style="font-weight: 600;">{{ $ach->title }}</div>
                        <div style="font-size: 0.8125rem; color: var(--color-ink-muted);">{{ ucfirst($ach->level) }} • {{ $ach->year }}</div>
                    </div>
                @empty
                    <p style="margin: 0; color: var(--color-ink-muted); font-size: 0.875rem;">Belum ada prestasi tercatat.</p>
                @endforelse
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h2 class="text-h3" style="margin: 0;">Organisasi / OKP ({{ $youth->memberships->count() }})</h2></div>
            <div class="card-body">
                @forelse($youth->memberships as $mem)
                    <div style="padding: 0.5rem 0; border-bottom: 1px solid var(--color-border);">
                        <div style="font-weight: 600;">{{ $mem->org_display_name }}</div>
                        <div style="font-size: 0.8125rem; color: var(--color-ink-muted);">{{ $mem->position ?: 'Anggota' }} ({{ $mem->start_year }})</div>
                    </div>
                @empty
                    <p style="margin: 0; color: var(--color-ink-muted); font-size: 0.875rem;">Belum ada keanggotaan organisasi tercatat.</p>
                @endforelse
            </div>
        </div>
    </div>
        </div>
    </div>
</div>
@endsection

