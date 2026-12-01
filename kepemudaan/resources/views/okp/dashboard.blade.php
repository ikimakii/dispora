@extends('layouts.app')

@section('title', 'Dashboard Organisasi Kepemudaan (OKP)')

@section('content')
@php
    $data = $data ?? (auth()->check() && auth()->user()->organization ? app(\App\Services\DashboardAggregatorService::class)->getOkpDashboardData(auth()->user()->organization) : []);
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
                Dashboard Organisasi Kepemudaan
            </h1>
            <p class="text-body" style="color: var(--color-ink-muted); margin: 0;">
                Organisasi: <strong>{{ $data['organization_name'] ?? auth()->user()->organization?->name ?? 'Belum terhubung' }}</strong>
            </p>
        </div>
    </div>

    {{-- Menu Tab OKP --}}
    <div style="display: flex; gap: var(--space-2); margin-bottom: var(--space-6); flex-wrap: wrap; border-bottom: 1px solid var(--color-border); padding-bottom: var(--space-3);">
        <a href="{{ route('okp.dashboard') }}" class="btn btn-sm btn-secondary active">Ringkasan</a>
        <a href="{{ route('okp.profile') }}" class="btn btn-sm btn-secondary">Profil Organisasi</a>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: var(--space-4); margin-bottom: var(--space-8);">
        {{-- Status Verifikasi --}}
        <div class="card" style="padding: var(--space-6);">
            <div style="font-size: var(--font-size-sm); color: var(--color-ink-muted); margin-bottom: var(--space-1);">Status Verifikasi OKP</div>
            <div style="font-size: 1.5rem; font-weight: 700; color: var(--color-brand-800); margin-bottom: var(--space-2);">
                <span class="badge {{ ($data['verification_status'] ?? '') === 'approved' ? 'badge-success' : 'badge-warning' }}">
                    {{ ucfirst($data['verification_status'] ?? 'draft') }}
                </span>
            </div>
            <div style="font-size: var(--font-size-xs); color: var(--color-ink-muted);">Diverifikasi oleh Dispora Muara Enim</div>
        </div>

        {{-- Anggota Terverifikasi --}}
        <div class="card" style="padding: var(--space-6);">
            <div style="font-size: var(--font-size-sm); color: var(--color-ink-muted); margin-bottom: var(--space-1);">Anggota Terverifikasi</div>
            <div style="font-size: 2.25rem; font-weight: 700; color: var(--color-brand-900);">
                {{ $data['member_count'] ?? 0 }}
            </div>
            <div style="font-size: var(--font-size-xs); color: var(--color-ink-muted);">Anggota pemuda terdaftar & disetujui</div>
        </div>

        {{-- Status Operasional --}}
        <div class="card" style="padding: var(--space-6);">
            <div style="font-size: var(--font-size-sm); color: var(--color-ink-muted); margin-bottom: var(--space-1);">Status Operasional</div>
            <div style="font-size: 1.5rem; font-weight: 700; color: var(--color-brand-800); margin-bottom: var(--space-2);">
                {{ ($data['is_operationally_active'] ?? false) ? 'Aktif' : 'Tidak Aktif' }}
            </div>
            <div style="font-size: var(--font-size-xs); color: var(--color-ink-muted);">Keaktifan operasional organisasi</div>
        </div>

        {{-- Periode Kepengurusan --}}
        <div class="card" style="padding: var(--space-6);">
            <div style="font-size: var(--font-size-sm); color: var(--color-ink-muted); margin-bottom: var(--space-1);">Periode Kepengurusan</div>
            <div style="font-size: 1.5rem; font-weight: 700; color: var(--color-brand-800); margin-bottom: var(--space-2);">
                @if(isset($data['active_period']) && $data['active_period'])
                    {{ $data['active_period']['start_year'] }} – {{ $data['active_period']['end_year'] ?? 'Sekarang' }}
                @else
                    <span style="font-size: 1rem; color: var(--color-ink-muted);">Belum ditentukan</span>
                @endif
            </div>
            <div style="font-size: var(--font-size-xs); color: var(--color-ink-muted);">SK & Struktur Pengurus Terdaftar</div>
        </div>
    </div>
        </div>
    </div>
</div>
@endsection
