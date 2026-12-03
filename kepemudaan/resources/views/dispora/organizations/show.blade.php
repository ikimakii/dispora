@extends('layouts.app')

@section('title', 'Detail Organisasi — ' . $organization->name)

@section('content')
@php
    $orgTypes = [
        'karang_taruna' => 'Karang Taruna',
        'knpi'          => 'KNPI',
        'pramuka'       => 'Pramuka',
        'keagamaan'     => 'OKP Keagamaan',
        'kemahasiswaan' => 'Organisasi Kemahasiswaan',
        'komunitas'     => 'Komunitas / Minat Bakat',
        'lainnya'       => 'Lainnya',
    ];
    $typeLabel = $orgTypes[$organization->type] ?? ucfirst(str_replace('_', ' ', $organization->type ?? '-'));
    $activePeriod = $organization->activePeriod;
@endphp

<div style="max-width: 1280px; margin: var(--space-8) auto; padding: 0 var(--space-4);">
    <div class="profile-layout">
        <div>
            <x-role-sidebar />
        </div>
        <div style="min-width: 0;">
    {{-- Tombol Kembali --}}
    <div style="margin-bottom: var(--space-4);">
        <a href="{{ route('dispora.organizations') }}" class="btn-back">
            <x-icon name="arrow-left" size="14" />
            <span>Kembali ke Daftar Organisasi (OKP)</span>
        </a>
    </div>

    {{-- Header Profil OKP & Tombol Cetak Individu (PDF / Excel) --}}
    <div class="card" style="padding: var(--space-6); margin-bottom: var(--space-6); border-top: 4px solid var(--color-brand-900);">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: var(--space-4);">
            <div>
                <nav aria-label="Breadcrumb" style="font-size: 0.8125rem; color: var(--color-ink-muted); margin-bottom: var(--space-2);">
                    <a href="{{ route('dispora.dashboard') }}" style="color: var(--color-brand-600); text-decoration: none;">Dashboard</a> /
                    <a href="{{ route('dispora.organizations') }}" style="color: var(--color-brand-600); text-decoration: none;">Organisasi (OKP)</a> /
                    <span>Detail Organisasi</span>
                </nav>
                <div style="display: flex; align-items: center; gap: var(--space-3); flex-wrap: wrap; margin-bottom: var(--space-1);">
                    <h1 class="text-h1" style="color: var(--color-brand-900); margin: 0;">
                        {{ $organization->name }}
                    </h1>
                    <span class="badge badge-primary">{{ $typeLabel }}</span>
                    <span class="badge {{ $organization->verification_status === 'approved' ? 'badge-success' : 'badge-warning' }}">
                        {{ ucfirst($organization->verification_status ?? 'draft') }}
                    </span>
                    <span class="badge {{ $organization->is_operationally_active ? 'badge-success' : 'badge-neutral' }}">
                        {{ $organization->is_operationally_active ? 'Operasional Aktif' : 'Tidak Aktif' }}
                    </span>
                </div>
                <p class="text-body-sm" style="color: var(--color-ink-muted); margin: 0;">
                    Nomor SK: <strong>{{ $organization->legal_number ?: 'Belum dicantumkan' }}</strong>
                    @if($organization->legal_date)
                        • Tanggal SK: <strong>{{ $organization->legal_date->translatedFormat('d F Y') }}</strong>
                    @endif
                </p>
            </div>

            {{-- Tombol Cetak Data Organisasi Ini (PDF & Excel) --}}
            <div style="display: flex; gap: var(--space-2); flex-wrap: wrap;">
                <a href="{{ route('dispora.organizations.export.single', ['organization' => $organization->id, 'format' => 'pdf']) }}"
                   class="btn btn-primary"
                   style="display: inline-flex; align-items: center; gap: 0.45rem;">
                    <x-icon name="printer" size="16" />
                    <span>Cetak Profil OKP (PDF)</span>
                </a>
                <a href="{{ route('dispora.organizations.export.single', ['organization' => $organization->id, 'format' => 'excel']) }}"
                   class="btn btn-secondary"
                   style="display: inline-flex; align-items: center; gap: 0.45rem; border-color: #15803d; color: #15803d; font-weight: 600;">
                    <x-icon name="file-spreadsheet" size="16" />
                    <span>Unduh Data OKP (Excel)</span>
                </a>
            </div>
        </div>

        {{-- Strip Ringkasan Metrik OKP --}}
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 210px), 1fr)); gap: var(--space-4); margin-top: var(--space-6); padding-top: var(--space-5); border-top: 1px solid var(--color-border);">
            <div style="padding: var(--space-4); background: var(--color-surface-muted); border-radius: var(--radius-md); border: 1px solid var(--color-border);">
                <div style="font-size: 0.75rem; font-weight: 600; text-transform: uppercase; color: var(--color-ink-muted);">Periode Kepengurusan Aktif</div>
                <div style="font-size: 1.35rem; font-weight: 800; color: var(--color-brand-900); margin-top: 0.25rem;">
                    @if($activePeriod)
                        {{ $activePeriod->start_year }} – {{ $activePeriod->end_year ?? 'Sekarang' }}
                    @else
                        Belum Ditentukan
                    @endif
                </div>
                <div style="font-size: 0.75rem; color: var(--color-ink-muted); margin-top: 2px;">
                    {{ $activePeriod?->label ?: 'Masa bakti pengurus' }}
                </div>
            </div>

            <div style="padding: var(--space-4); background: var(--color-surface-muted); border-radius: var(--radius-md); border: 1px solid var(--color-border);">
                <div style="font-size: 0.75rem; font-weight: 600; text-transform: uppercase; color: var(--color-ink-muted);">Anggota Pemuda Terdata</div>
                <div style="font-size: 1.5rem; font-weight: 800; color: var(--color-brand-700); margin-top: 0.25rem;">
                    {{ $organization->memberships->count() }} Anggota
                </div>
                <div style="font-size: 0.75rem; color: var(--color-ink-muted); margin-top: 2px;">
                    Terhubung ke profil pemuda
                </div>
            </div>

            <div style="padding: var(--space-4); background: var(--color-surface-muted); border-radius: var(--radius-md); border: 1px solid var(--color-border);">
                <div style="font-size: 0.75rem; font-weight: 600; text-transform: uppercase; color: var(--color-ink-muted);">Susunan Pengurus</div>
                <div style="font-size: 1.5rem; font-weight: 800; color: var(--color-accent-500); margin-top: 0.25rem;">
                    {{ $activePeriod?->officers?->count() ?? 0 }} Pengurus
                </div>
                <div style="font-size: 0.75rem; color: var(--color-ink-muted); margin-top: 2px;">
                    {{ $organization->periods->count() }} total periode tercatat
                </div>
            </div>

            <div style="padding: var(--space-4); background: var(--color-surface-muted); border-radius: var(--radius-md); border: 1px solid var(--color-border);">
                <div style="font-size: 0.75rem; font-weight: 600; text-transform: uppercase; color: var(--color-ink-muted);">Kegiatan &amp; Laporan</div>
                <div style="font-size: 1.5rem; font-weight: 800; color: var(--color-brand-900); margin-top: 0.25rem;">
                    {{ $activities->count() }} Kegiatan
                </div>
                <div style="font-size: 0.75rem; color: var(--color-ink-muted); margin-top: 2px;">
                    {{ $organization->annualReports->count() }} laporan tahunan
                </div>
            </div>
        </div>
    </div>

    {{-- Bagian 1: Identitas & Legalitas Organisasi --}}
    <div class="card" style="margin-bottom: var(--space-6);">
        <div class="card-header">
            <h2 class="text-h3" style="margin: 0; color: var(--color-heading);">1. Identitas &amp; Legalitas Organisasi</h2>
        </div>
        <div class="card-body">
            {{-- Panel Keputusan Verifikasi OKP oleh Dispora --}}
            @if(in_array(auth()->user()->user_type, ['admin_dispora', 'verifikator_dispora']))
                <div style="margin-bottom: var(--space-5); padding: var(--space-4); background: var(--color-surface-muted); border: 1px solid var(--color-border); border-radius: var(--radius-md);">
                    <div style="font-size: 0.8125rem; font-weight: 700; color: var(--color-heading); margin-bottom: var(--space-3);">
                        Tindakan Verifikasi &amp; Keaktifan OKP (Dispora)
                    </div>
                    <form method="POST" action="{{ route('dispora.organizations.status', $organization) }}" style="display: flex; flex-wrap: wrap; gap: var(--space-3); align-items: flex-end;">
                        @csrf
                        <div class="form-group" style="min-width: 200px;">
                            <label class="form-label" style="font-size: 0.75rem;">Status Verifikasi</label>
                            <select name="verification_status" class="form-control" style="min-height: 36px; font-size: 0.875rem;">
                                <option value="approved" {{ $organization->verification_status === 'approved' ? 'selected' : '' }}>Setujui (Approved)</option>
                                <option value="pending_dispora" {{ $organization->verification_status === 'pending_dispora' ? 'selected' : '' }}>Menunggu Dispora</option>
                                <option value="needs_revision" {{ $organization->verification_status === 'needs_revision' ? 'selected' : '' }}>Perlu Revisi</option>
                                <option value="rejected" {{ $organization->verification_status === 'rejected' ? 'selected' : '' }}>Tolak (Rejected)</option>
                            </select>
                        </div>
                        <label style="display: inline-flex; align-items: center; gap: 0.45rem; font-size: 0.8125rem; min-height: 36px; cursor: pointer;">
                            <input type="checkbox" name="is_operationally_active" value="1" {{ $organization->is_operationally_active ? 'checked' : '' }}>
                            <span>Status Operasional Aktif</span>
                        </label>
                        <button type="submit" class="btn btn-primary btn-sm">Simpan Status OKP</button>
                    </form>
                </div>
            @endif
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: var(--space-4);">
                <div>
                    <div style="font-size: 0.75rem; color: var(--color-ink-muted);">Nama Organisasi</div>
                    <div style="font-weight: 600;">{{ $organization->name }}</div>
                </div>
                <div>
                    <div style="font-size: 0.75rem; color: var(--color-ink-muted);">Jenis OKP</div>
                    <div style="font-weight: 600;">{{ $typeLabel }}</div>
                </div>
                <div>
                    <div style="font-size: 0.75rem; color: var(--color-ink-muted);">Nomor SK Legalitas</div>
                    <div style="font-weight: 600;">{{ $organization->legal_number ?: '—' }}</div>
                </div>
                <div>
                    <div style="font-size: 0.75rem; color: var(--color-ink-muted);">Tanggal SK</div>
                    <div style="font-weight: 600;">{{ $organization->legal_date?->translatedFormat('d F Y') ?? '—' }}</div>
                </div>
                <div>
                    <div style="font-size: 0.75rem; color: var(--color-ink-muted);">Wilayah Kedudukan</div>
                    <div style="font-weight: 600;">
                        @if($organization->localVillage)
                            Kec. {{ $organization->localVillage->district?->name ?? '—' }}, Desa/Kel. {{ $organization->localVillage->name }}
                        @else
                            {{ $organization->outside_region_text ?: 'Kabupaten Muara Enim' }}
                        @endif
                    </div>
                </div>
                <div>
                    <div style="font-size: 0.75rem; color: var(--color-ink-muted);">Akun Pengurus Utama</div>
                    <div style="font-weight: 600;">
                        {{ $organization->primaryUser ? $organization->primaryUser->name . ' (@' . $organization->primaryUser->username . ')' : 'Belum terhubung' }}
                    </div>
                </div>
            </div>
            @if($organization->description)
                <div style="margin-top: var(--space-4); padding-top: var(--space-4); border-top: 1px solid var(--color-border);">
                    <div style="font-size: 0.75rem; color: var(--color-ink-muted); margin-bottom: 0.25rem;">Deskripsi / Profil Singkat</div>
                    <div style="font-size: 0.9375rem; color: var(--color-ink); line-height: 1.6;">{{ $organization->description }}</div>
                </div>
            @endif
        </div>
    </div>

    {{-- Bagian 2: Struktur Pengurus --}}
    <div class="card" style="margin-bottom: var(--space-6);">
        <div class="card-header">
            <h2 class="text-h3" style="margin: 0; color: var(--color-brand-900);">2. Struktur &amp; Susunan Pengurus</h2>
        </div>
        <div class="card-body">
            @if($organization->periods->count() > 0)
                @foreach($organization->periods as $period)
                    <div style="margin-bottom: var(--space-4);">
                        <div style="font-weight: 700; color: var(--color-brand-800); margin-bottom: var(--space-2);">
                            Periode {{ $period->start_year }} – {{ $period->end_year ?? 'Sekarang' }}
                            ({{ $period->label ?: ucfirst($period->status) }})
                        </div>
                        @if($period->officers->count() > 0)
                            <div class="table-wrap">
                                <table class="table table-dense">
                                    <thead>
                                        <tr>
                                            <th style="width: 48px;">No</th>
                                            <th>Nama Pengurus</th>
                                            <th>Jabatan</th>
                                            <th>Umur Real-time</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($period->officers as $idx => $off)
                                            <tr>
                                                <td>{{ $idx + 1 }}</td>
                                                <td style="font-weight: 600;">
                                                    @if($off->youth)
                                                        <a href="{{ route('dispora.youth.show', $off->youth) }}" style="color: var(--color-brand-700);">
                                                            {{ $off->youth->name }}
                                                        </a>
                                                    @else
                                                        {{ $off->name_snapshot ?: '—' }}
                                                    @endif
                                                </td>
                                                <td>{{ $off->position }}</td>
                                                <td>
                                                    @if($off->youth?->birth_date)
                                                        {{ $off->youth->getAgeOn() }} Tahun
                                                    @else
                                                        —
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p style="font-size: 0.875rem; color: var(--color-ink-muted); margin: 0;">Belum ada daftar pengurus pada periode ini.</p>
                        @endif
                    </div>
                @endforeach
            @else
                <p style="margin: 0; color: var(--color-ink-muted);">Belum ada periode kepengurusan tercatat.</p>
            @endif
        </div>
    </div>

    {{-- Bagian 3: Daftar Anggota Pemuda Terdaftar --}}
    <div class="card" style="margin-bottom: var(--space-6);">
        <div class="card-header">
            <h2 class="text-h3" style="margin: 0; color: var(--color-brand-900);">3. Daftar Anggota Pemuda Terdaftar</h2>
            <span class="badge badge-info">{{ $organization->memberships->count() }} Anggota</span>
        </div>
        <div class="card-body">
            @if($organization->memberships->count() > 0)
                <div class="table-wrap">
                    <table class="table table-dense">
                        <thead>
                            <tr>
                                <th style="width: 48px;">No</th>
                                <th>Nama Anggota Pemuda</th>
                                <th>Umur Real-time</th>
                                <th>Jabatan / Peran</th>
                                <th>Periode Keanggotaan</th>
                                <th>Status</th>
                                <th style="text-align: right;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($organization->memberships as $idx => $mem)
                                <tr>
                                    <td>{{ $idx + 1 }}</td>
                                    <td style="font-weight: 600; color: var(--color-brand-900);">
                                        @if($mem->youth)
                                            <a href="{{ route('dispora.youth.show', $mem->youth) }}" style="color: var(--color-brand-700); text-decoration: none;">
                                                {{ $mem->youth->name }}
                                            </a>
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td>
                                        @if($mem->youth?->birth_date)
                                            <strong>{{ $mem->youth->getAgeOn() }} Tahun</strong>
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td>{{ $mem->position ?: 'Anggota' }}</td>
                                    <td>{{ $mem->start_year ?: '—' }} – {{ $mem->end_year ?: ($mem->is_current ? 'Sekarang' : '—') }}</td>
                                    <td>
                                        <span class="badge {{ $mem->verification_status === 'approved' ? 'badge-success' : 'badge-neutral' }}">
                                            {{ $mem->verification_status ?: 'Tercatat' }}
                                        </span>
                                    </td>
                                    <td style="text-align: right;">
                                        @if($mem->youth)
                                            <a href="{{ route('dispora.youth.show', $mem->youth) }}" class="btn btn-secondary btn-sm">
                                                Detail Pemuda
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p style="margin: 0; color: var(--color-ink-muted);">Belum ada anggota pemuda yang tertaut pada organisasi ini.</p>
            @endif
        </div>
    </div>

    {{-- Bagian 4: Kegiatan & Laporan Tahunan OKP --}}
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 360px), 1fr)); gap: var(--space-6);">
        <div class="card">
            <div class="card-header">
                <h2 class="text-h3" style="margin: 0; color: var(--color-brand-900);">4. Kegiatan Organisasi</h2>
                <span class="badge badge-neutral">{{ $activities->count() }}</span>
            </div>
            <div class="card-body">
                @if($activities->count() > 0)
                    <div class="table-wrap">
                        <table class="table table-dense">
                            <thead>
                                <tr>
                                    <th>Nama Kegiatan</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($activities as $act)
                                    <tr>
                                        <td style="font-weight: 600;">{{ $act->name }}</td>
                                        <td>{{ $act->start_date?->format('d M Y') ?? '—' }}</td>
                                        <td><span class="badge badge-info">{{ $act->activity_status ?? 'Tercatat' }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p style="margin: 0; color: var(--color-ink-muted); font-size: 0.875rem;">Belum ada kegiatan yang diselenggarakan organisasi ini.</p>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2 class="text-h3" style="margin: 0; color: var(--color-brand-900);">5. Rekap Laporan Tahunan</h2>
                <span class="badge badge-neutral">{{ $organization->annualReports->count() }}</span>
            </div>
            <div class="card-body">
                @if($organization->annualReports->count() > 0)
                    <div class="table-wrap">
                        <table class="table table-dense">
                            <thead>
                                <tr>
                                    <th>Tahun</th>
                                    <th>Total Anggota</th>
                                    <th>L / P</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($organization->annualReports as $rep)
                                    <tr>
                                        <td style="font-weight: 600;">{{ $rep->year }}</td>
                                        <td>{{ $rep->reported_members_total }}</td>
                                        <td>L: {{ $rep->reported_members_male ?? 0 }} / P: {{ $rep->reported_members_female ?? 0 }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p style="margin: 0; color: var(--color-ink-muted); font-size: 0.875rem;">Belum ada laporan tahunan tercatat.</p>
                @endif
            </div>
        </div>
    </div>
        </div>
    </div>
</div>
@endsection

