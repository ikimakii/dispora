@extends('layouts.app')

@section('title', 'Konfirmasi Keanggotaan & Keaktifan OKP')

@section('content')
@php
    $org = $org ?? auth()->user()->organization;
    $pendingClaims = $pendingClaims ?? collect();
    $annualReports = $annualReports ?? collect();
@endphp

<div style="max-width: 1280px; margin: var(--space-8) auto; padding: 0 var(--space-4);">
    <div style="margin-bottom: var(--space-4);">
        <a href="{{ route('okp.dashboard') }}" class="btn-back">
            <x-icon name="arrow-left" size="14" />
            <span>Kembali ke Dashboard OKP</span>
        </a>
    </div>

    <div class="profile-layout">
        <div>
            <x-role-sidebar />
        </div>

        <div style="min-width: 0;">
            <div style="margin-bottom: var(--space-6);">
                <nav aria-label="Breadcrumb" class="page-header__breadcrumb">
                    <a href="{{ route('okp.dashboard') }}">Dashboard OKP</a> / <span>Konfirmasi &amp; Keaktifan</span>
                </nav>
                <h1 class="text-h1" style="color: var(--color-heading); margin-bottom: var(--space-1);">
                    Konfirmasi Keanggotaan &amp; Laporan Keaktifan Tahunan
                </h1>
                <p class="text-body" style="color: var(--color-ink-muted); margin: 0;">
                    Validasi pengajuan klaim keanggotaan pemuda dan laporkan keaktifan tahunan OKP Anda ke Dispora.
                </p>
            </div>

            {{-- Klaim Keanggotaan Menunggu Konfirmasi --}}
            <div class="card" style="margin-bottom: var(--space-6);">
                <div class="card-header">
                    <h2 class="text-h3" style="margin: 0; color: var(--color-heading);">1. Klaim Keanggotaan Pemuda</h2>
                    <span class="badge badge-info">{{ $pendingClaims->count() }} Menunggu</span>
                </div>
                @if($pendingClaims->count() > 0)
                    <div class="table-wrap" style="border: none;">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Nama Pemuda</th>
                                    <th>Jabatan / Tahun</th>
                                    <th style="text-align: right;">Keputusan OKP</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pendingClaims as $claim)
                                    <tr>
                                        <td style="font-weight: 600;">{{ $claim->youth?->name ?? '—' }}</td>
                                        <td>{{ $claim->position ?: 'Anggota' }} ({{ $claim->start_year }})</td>
                                        <td style="text-align: right; white-space: nowrap;">
                                            <form method="POST" action="{{ route('okp.confirmation.decide', $claim) }}" style="display: inline-flex; gap: 0.35rem; margin: 0;">
                                                @csrf
                                                <button type="submit" name="decision" value="approve" class="btn btn-primary btn-sm">Setujui</button>
                                                <button type="submit" name="decision" value="reject" class="btn btn-danger btn-sm">Tolak</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="card-body" style="text-align: center; color: var(--color-ink-muted);">
                        Tidak ada klaim keanggotaan baru yang menunggu konfirmasi saat ini.
                    </div>
                @endif
            </div>

            {{-- Laporan Keaktifan Tahunan OKP --}}
            <div class="card">
                <div class="card-header">
                    <h2 class="text-h3" style="margin: 0; color: var(--color-heading);">2. Konfirmasi Keaktifan Tahunan Organisasi</h2>
                </div>
                <form method="POST" action="{{ route('okp.annual_report.store') }}">
                    @csrf
                    <div class="card-body" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: var(--space-4);">
                        <div class="form-group">
                            <label class="form-label">Tahun Laporan</label>
                            <input type="number" name="year" class="form-control" required value="{{ now()->year }}" min="2020" max="2100">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Jumlah Anggota Laki-laki</label>
                            <input type="number" name="reported_members_male" class="form-control" required min="0" value="0">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Jumlah Anggota Perempuan</label>
                            <input type="number" name="reported_members_female" class="form-control" required min="0" value="0">
                        </div>
                    </div>
                    <div class="card-footer" style="display: flex; justify-content: flex-end;">
                        <button type="submit" class="btn btn-primary btn-sm">Konfirmasi Keaktifan Tahun Ini</button>
                    </div>
                </form>

                @if($annualReports->count() > 0)
                    <div class="table-wrap" style="border: none; border-top: 1px solid var(--color-border); border-radius: 0;">
                        <table class="table table-dense">
                            <thead>
                                <tr>
                                    <th>Tahun</th>
                                    <th>Total Anggota Dilaporkan</th>
                                    <th>Laki-laki / Perempuan</th>
                                    <th>Terkonfirmasi Pada</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($annualReports as $rep)
                                    <tr>
                                        <td style="font-weight: 700;">{{ $rep->year }}</td>
                                        <td>{{ $rep->reported_members_total }} Anggota</td>
                                        <td>L: {{ $rep->reported_members_male }} / P: {{ $rep->reported_members_female }}</td>
                                        <td>{{ $rep->last_confirmed_at?->translatedFormat('d M Y, H:i') ?? '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
