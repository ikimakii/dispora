@extends('layouts.app')

@section('title', 'Dashboard Verifikator')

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

    {{-- Tombol Kembali --}}
    <div style="margin-bottom: var(--space-4);">
        <a href="{{ route('home') }}" class="btn-back">
            <x-icon name="arrow-left" size="14" />
            <span>Kembali ke Beranda</span>
        </a>
    </div>

    <h1 class="text-h2" style="margin-bottom:1.5rem">Dashboard Verifikator</h1>

    {{-- Antrean Verifikasi Dispora --}}
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:1rem;margin-bottom:2rem">

        {{-- Antrean pemuda final --}}
        <a href="{{ route('verification.queue') }}?stage=dispora&type=pemuda"
           class="card"
           style="text-decoration:none;display:flex;flex-direction:column;align-items:center;padding:1.5rem;text-align:center;transition:box-shadow .2s"
           onmouseenter="this.style.boxShadow='0 4px 16px rgba(0,0,0,.12)'"
           onmouseleave="this.style.boxShadow=''">
            <div style="font-size:2.5rem;font-weight:700;color:var(--color-brand-700)">
                {{ $data['pending_youth_dispora'] ?? 0 }}
            </div>
            <div style="font-size:.9rem;color:var(--color-muted);margin-top:.25rem">Antrean Pemuda</div>
            <span class="badge badge-warning" style="margin-top:.5rem">Final Dispora</span>
        </a>

        {{-- Antrean OKP --}}
        <a href="{{ route('verification.queue') }}?stage=dispora&type=okp"
           class="card"
           style="text-decoration:none;display:flex;flex-direction:column;align-items:center;padding:1.5rem;text-align:center">
            <div style="font-size:2.5rem;font-weight:700;color:var(--color-brand-700)">
                {{ $data['pending_okp'] ?? 0 }}
            </div>
            <div style="font-size:.9rem;color:var(--color-muted);margin-top:.25rem">Antrean OKP</div>
            <span class="badge badge-warning" style="margin-top:.5rem">Verifikasi Langsung</span>
        </a>

        {{-- Antrean riwayat organisasi --}}
        <a href="{{ route('verification.queue') }}?stage=dispora&type=riwayat"
           class="card"
           style="text-decoration:none;display:flex;flex-direction:column;align-items:center;padding:1.5rem;text-align:center">
            <div style="font-size:2.5rem;font-weight:700;color:var(--color-brand-700)">
                {{ $data['pending_history'] ?? 0 }}
            </div>
            <div style="font-size:.9rem;color:var(--color-muted);margin-top:.25rem">Antrean Riwayat</div>
            <span class="badge badge-info" style="margin-top:.5rem">Org. History</span>
        </a>

        {{-- Antrean kegiatan --}}
        <a href="{{ route('verification.queue') }}?stage=dispora&type=kegiatan"
           class="card"
           style="text-decoration:none;display:flex;flex-direction:column;align-items:center;padding:1.5rem;text-align:center">
            <div style="font-size:2.5rem;font-weight:700;color:var(--color-brand-700)">
                {{ $data['pending_activity'] ?? 0 }}
            </div>
            <div style="font-size:.9rem;color:var(--color-muted);margin-top:.25rem">Antrean Kegiatan</div>
            <span class="badge badge-info" style="margin-top:.5rem">Usulan Kegiatan</span>
        </a>

    </div>

    {{-- Jika semua antrean kosong --}}
    @if(($data['pending_youth_dispora'] ?? 0) + ($data['pending_okp'] ?? 0) + ($data['pending_history'] ?? 0) + ($data['pending_activity'] ?? 0) === 0)
        <div class="card" style="text-align:center;padding:3rem">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="var(--color-success)" stroke-width="1.5" style="margin:0 auto 1rem" aria-hidden="true">
                <polyline points="20 6 9 17 4 12"/>
            </svg>
            <p style="color:var(--color-muted)">Belum ada data antrean yang perlu ditindaklanjuti saat ini.</p>
        </div>
    @endif

    {{-- ================================================================
         RINGKASAN KABUPATEN (opsional untuk Verifikator)
         ================================================================ --}}
    <section aria-labelledby="ringkasan-heading" style="margin-top:2rem">
        <h2 id="ringkasan-heading" class="text-h3" style="margin-bottom:1rem">Ringkasan Kabupaten</h2>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1rem">
            <div class="card" style="text-align:center;padding:1.25rem">
                <div style="font-size:2rem;font-weight:700;color:var(--color-brand-700)">
                    {{ $data['total_approved'] ?? 0 }}
                </div>
                <div style="font-size:.85rem;color:var(--color-muted)">Total Pemuda Terverifikasi</div>
            </div>
        </div>
    </section>

        </div>
    </div>
</div>
@endsection

