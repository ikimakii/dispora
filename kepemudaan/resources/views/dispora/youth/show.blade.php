@extends('layouts.app')

@section('title', 'Detail Pemuda — ' . $youth->name)

@section('content')
@php
    $ageYears = $youth->birth_date ? $youth->getAgeOn() : null;
    $ageDiff = $youth->birth_date ? $youth->birth_date->diff(now()) : null;
    $isEligibleAge = $youth->birth_date ? $youth->isAgeEligibleOn() : false;
    $reportingVillage = $youth->reportingVillage ?? $youth->identityVillage;
    $reportingDistrict = $reportingVillage?->district;
    $identityVillage = $youth->identityVillage;
    $identityDistrict = $identityVillage?->district;
    $domicileVillage = $youth->domicileVillage ?? $identityVillage;
    $domicileDistrict = $domicileVillage?->district;

    $statusLabels = [
        'approved'          => ['label' => 'Disetujui (Terverifikasi)', 'class' => 'badge-success'],
        'pending_desa'      => ['label' => 'Menunggu Verifikasi Desa', 'class' => 'badge-info'],
        'pending_kecamatan' => ['label' => 'Menunggu Verifikasi Kecamatan', 'class' => 'badge-info'],
        'pending_dispora'   => ['label' => 'Menunggu Verifikasi Dispora', 'class' => 'badge-warning'],
        'needs_revision'    => ['label' => 'Perlu Revisi', 'class' => 'badge-warning'],
        'rejected'          => ['label' => 'Ditolak', 'class' => 'badge-danger'],
        'draft'             => ['label' => 'Draft', 'class' => 'badge-neutral'],
    ];
    $stInfo = $statusLabels[$youth->submission_status] ?? ['label' => $youth->submission_status, 'class' => 'badge-neutral'];
@endphp

<div style="max-width: 1280px; margin: var(--space-8) auto; padding: 0 var(--space-4);">
    <div class="profile-layout">
        <div>
            <x-role-sidebar />
        </div>
        <div style="min-width: 0;">
    {{-- Tombol Navigasi Kembali --}}
    <div style="margin-bottom: var(--space-4);">
        <a href="{{ route('dispora.youth') }}" class="btn-back">
            <x-icon name="arrow-left" size="14" />
            <span>Kembali ke Daftar Pemuda</span>
        </a>
    </div>

    {{-- Header Profil & Tombol Cetak Individu (PDF / Excel) --}}
    <div class="card" style="padding: var(--space-6); margin-bottom: var(--space-6); border-top: 4px solid var(--color-brand-900);">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: var(--space-4);">
            <div>
                <nav aria-label="Breadcrumb" style="font-size: 0.8125rem; color: var(--color-ink-muted); margin-bottom: var(--space-2);">
                    <a href="{{ route('dispora.dashboard') }}" style="color: var(--color-brand-600); text-decoration: none;">Dashboard</a> /
                    <a href="{{ route('dispora.youth') }}" style="color: var(--color-brand-600); text-decoration: none;">Data Pemuda</a> /
                    <span>Detail Peserta</span>
                </nav>
                <div style="display: flex; align-items: center; gap: var(--space-3); flex-wrap: wrap; margin-bottom: var(--space-1);">
                    <h1 class="text-h1" style="color: var(--color-brand-900); margin: 0;">
                        {{ $youth->name }}
                    </h1>
                    <span class="badge {{ $stInfo['class'] }}">
                        {{ $stInfo['label'] }}
                    </span>
                </div>
                <p class="text-body-sm" style="color: var(--color-ink-muted); margin: 0;">
                    NIK Tersamar: <strong style="font-family: var(--font-mono);">{{ $youth->masked_nik }}</strong>
                    • Wilayah: <strong>{{ $reportingDistrict?->name ?? '—' }}, {{ $reportingVillage?->name ?? '—' }}</strong>
                </p>
            </div>

            {{-- Tombol Cetak Data Peserta Ini (PDF & Excel) --}}
            <div style="display: flex; gap: var(--space-2); flex-wrap: wrap;">
                <a href="{{ route('dispora.youth.export.single', ['youth' => $youth->id, 'format' => 'pdf']) }}"
                   class="btn btn-primary"
                   style="display: inline-flex; align-items: center; gap: 0.45rem;">
                    <x-icon name="printer" size="16" />
                    <span>Cetak Profil Peserta (PDF)</span>
                </a>
                <a href="{{ route('dispora.youth.export.single', ['youth' => $youth->id, 'format' => 'excel']) }}"
                   class="btn btn-secondary"
                   style="display: inline-flex; align-items: center; gap: 0.45rem; border-color: #15803d; color: #15803d; font-weight: 600;">
                    <x-icon name="file-spreadsheet" size="16" />
                    <span>Unduh Data Peserta (Excel)</span>
                </a>
            </div>
        </div>

        {{-- Strip Ringkasan Real-time Umur, Prestasi, Organisasi, Kegiatan --}}
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 210px), 1fr)); gap: var(--space-4); margin-top: var(--space-6); padding-top: var(--space-5); border-top: 1px solid var(--color-border);">
            <div style="padding: var(--space-4); background: var(--color-surface-muted); border-radius: var(--radius-md); border: 1px solid var(--color-border);">
                <div style="font-size: 0.75rem; font-weight: 600; text-transform: uppercase; color: var(--color-ink-muted);">Umur Saat Ini (Real-time)</div>
                <div style="font-size: 1.5rem; font-weight: 800; color: var(--color-brand-900); margin-top: 0.25rem;">
                    {{ !is_null($ageYears) ? $ageYears . ' Tahun' : '—' }}
                </div>
                @if($ageDiff)
                    <div style="font-size: 0.75rem; color: var(--color-ink-muted); margin-top: 2px;">
                        {{ $ageDiff->y }} Tahun, {{ $ageDiff->m }} Bulan, {{ $ageDiff->d }} Hari
                    </div>
                    <div style="margin-top: 0.35rem;">
                        <span class="badge {{ $isEligibleAge ? 'badge-success' : 'badge-warning' }}" style="font-size: 0.7rem;">
                            {{ $isEligibleAge ? 'Memenuhi Syarat UU (16–30 Thn)' : 'Di Luar Rentang Usia 16–30 Thn' }}
                        </span>
                    </div>
                @endif
            </div>

            <div style="padding: var(--space-4); background: var(--color-surface-muted); border-radius: var(--radius-md); border: 1px solid var(--color-border);">
                <div style="font-size: 0.75rem; font-weight: 600; text-transform: uppercase; color: var(--color-ink-muted);">Total Prestasi</div>
                <div style="font-size: 1.5rem; font-weight: 800; color: var(--color-accent-500); margin-top: 0.25rem;">
                    {{ $youth->achievements->count() }} Prestasi
                </div>
                <div style="font-size: 0.75rem; color: var(--color-ink-muted); margin-top: 2px;">
                    Capaian &amp; penghargaan tercatat
                </div>
            </div>

            <div style="padding: var(--space-4); background: var(--color-surface-muted); border-radius: var(--radius-md); border: 1px solid var(--color-border);">
                <div style="font-size: 0.75rem; font-weight: 600; text-transform: uppercase; color: var(--color-ink-muted);">Keanggotaan OKP</div>
                <div style="font-size: 1.5rem; font-weight: 800; color: var(--color-brand-700); margin-top: 0.25rem;">
                    {{ $youth->memberships->count() }} Organisasi
                </div>
                <div style="font-size: 0.75rem; color: var(--color-ink-muted); margin-top: 2px;">
                    Riwayat organisasi kepemudaan
                </div>
            </div>

            <div style="padding: var(--space-4); background: var(--color-surface-muted); border-radius: var(--radius-md); border: 1px solid var(--color-border);">
                <div style="font-size: 0.75rem; font-weight: 600; text-transform: uppercase; color: var(--color-ink-muted);">Kegiatan &amp; Wirausaha</div>
                <div style="font-size: 1.5rem; font-weight: 800; color: var(--color-brand-900); margin-top: 0.25rem;">
                    {{ $youth->participations->count() }} Kegiatan
                </div>
                <div style="font-size: 0.75rem; color: var(--color-ink-muted); margin-top: 2px;">
                    {{ $youth->businesses->count() }} Usaha / Kewirausahaan Muda
                </div>
            </div>
        </div>
    </div>

    {{-- Grid Informasi Biodata & Domisili --}}
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 360px), 1fr)); gap: var(--space-6); margin-bottom: var(--space-6);">
        {{-- Kartu 1: Biodata & Pendidikan --}}
        <div class="card">
            <div class="card-header">
                <h2 class="text-h3" style="margin: 0; color: var(--color-brand-900);">1. Biodata, Pendidikan &amp; Pekerjaan</h2>
            </div>
            <div class="card-body">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: var(--space-4);">
                    <div>
                        <div style="font-size: 0.75rem; color: var(--color-ink-muted);">Nama Lengkap</div>
                        <div style="font-weight: 600;">{{ $youth->name }}</div>
                    </div>
                    <div>
                        <div style="font-size: 0.75rem; color: var(--color-ink-muted);">NIK (Tersamar)</div>
                        <div style="font-weight: 600; font-family: var(--font-mono);">{{ $youth->masked_nik }}</div>
                    </div>
                    <div>
                        <div style="font-size: 0.75rem; color: var(--color-ink-muted);">Tempat, Tanggal Lahir</div>
                        <div style="font-weight: 600;">
                            {{ $youth->birth_place ?: '—' }}, {{ $youth->birth_date?->translatedFormat('d F Y') ?? '—' }}
                        </div>
                    </div>
                    <div>
                        <div style="font-size: 0.75rem; color: var(--color-ink-muted);">Umur Real-time (Per {{ now()->format('d/m/Y') }})</div>
                        <div style="font-weight: 700; color: var(--color-brand-800);">
                            {{ !is_null($ageYears) ? $ageYears . ' Tahun (' . $ageDiff->y . ' thn ' . $ageDiff->m . ' bln)' : '—' }}
                        </div>
                    </div>
                    <div>
                        <div style="font-size: 0.75rem; color: var(--color-ink-muted);">Jenis Kelamin</div>
                        <div style="font-weight: 600;">{{ $youth->gender === 'L' ? 'Laki-laki' : ($youth->gender === 'P' ? 'Perempuan' : '—') }}</div>
                    </div>
                    <div>
                        <div style="font-size: 0.75rem; color: var(--color-ink-muted);">Pendidikan Terakhir</div>
                        <div style="font-weight: 600;">{{ $youth->educationLevel?->name ?? '—' }}</div>
                    </div>
                    <div>
                        <div style="font-size: 0.75rem; color: var(--color-ink-muted);">Institusi Sekolah / Kampus</div>
                        <div style="font-weight: 600;">{{ $youth->school_name ?: '—' }}</div>
                    </div>
                    <div>
                        <div style="font-size: 0.75rem; color: var(--color-ink-muted);">Status Pelajar / Pekerjaan</div>
                        <div style="font-weight: 600;">
                            {{ $youth->student_status ?: '—' }} / {{ $youth->employment_status ?: '—' }}
                        </div>
                    </div>
                    <div>
                        <div style="font-size: 0.75rem; color: var(--color-ink-muted);">Telepon / WhatsApp</div>
                        <div style="font-weight: 600;">{{ $youth->phone ?: ($youth->user?->phone ?: '—') }}</div>
                    </div>
                    <div>
                        <div style="font-size: 0.75rem; color: var(--color-ink-muted);">Alamat Email</div>
                        <div style="font-weight: 600;">{{ $youth->email ?: ($youth->user?->email ?: '—') }}</div>
                    </div>
                </div>

                {{-- Minat & Bakat --}}
                <div style="margin-top: var(--space-5); padding-top: var(--space-4); border-top: 1px solid var(--color-border);">
                    <div style="font-size: 0.75rem; color: var(--color-ink-muted); margin-bottom: var(--space-2);">Minat &amp; Bakat Kepemudaan</div>
                    @if($youth->interests->count() > 0)
                        <div style="display: flex; flex-wrap: wrap; gap: 0.35rem;">
                            @foreach($youth->interests as $interest)
                                <span class="badge badge-primary">{{ $interest->name }}</span>
                            @endforeach
                        </div>
                    @else
                        <span style="font-size: 0.875rem; color: var(--color-ink-muted);">Belum ada minat tercatat.</span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Kartu 2: Wilayah KTP, Domisili & Status Verifikasi --}}
        <div class="card">
            <div class="card-header">
                <h2 class="text-h3" style="margin: 0; color: var(--color-brand-900);">2. Wilayah Domisili &amp; Status Residensi</h2>
            </div>
            <div class="card-body">
                <div style="display: flex; flex-direction: column; gap: var(--space-4);">
                    <div style="padding: var(--space-3) var(--space-4); background: var(--color-surface-muted); border-radius: var(--radius-sm);">
                        <div style="font-size: 0.75rem; font-weight: 600; color: var(--color-ink-muted);">Wilayah Identitas (KTP/KK)</div>
                        <div style="font-weight: 600; color: var(--color-brand-900); margin-top: 2px;">
                            Kec. {{ $identityDistrict?->name ?? '—' }} — Desa/Kel. {{ $identityVillage?->name ?? '—' }}
                        </div>
                        @if($youth->identity_address)
                            <div style="font-size: 0.8125rem; color: var(--color-ink-muted); margin-top: 2px;">{{ $youth->identity_address }}</div>
                        @endif
                    </div>

                    <div style="padding: var(--space-3) var(--space-4); background: var(--color-surface-muted); border-radius: var(--radius-sm);">
                        <div style="font-size: 0.75rem; font-weight: 600; color: var(--color-ink-muted);">Wilayah Domisili Saat Ini</div>
                        <div style="font-weight: 600; color: var(--color-brand-900); margin-top: 2px;">
                            Kec. {{ $domicileDistrict?->name ?? '—' }} — Desa/Kel. {{ $domicileVillage?->name ?? '—' }}
                        </div>
                        @if($youth->domicile_address)
                            <div style="font-size: 0.8125rem; color: var(--color-ink-muted); margin-top: 2px;">{{ $youth->domicile_address }}</div>
                        @endif
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: var(--space-3);">
                        <div>
                            <div style="font-size: 0.75rem; color: var(--color-ink-muted);">Status Residensi</div>
                            <div style="font-weight: 600; text-transform: capitalize;">{{ str_replace('_', ' ', $youth->residency_status ?? 'verified_local') }}</div>
                        </div>
                        <div>
                            <div style="font-size: 0.75rem; color: var(--color-ink-muted);">Tahun Data</div>
                            <div style="font-weight: 600;">{{ $youth->data_year ?? now()->year }}</div>
                        </div>
                        <div>
                            <div style="font-size: 0.75rem; color: var(--color-ink-muted);">Tanggal Disetujui</div>
                            <div style="font-weight: 600;">{{ $youth->approved_at?->translatedFormat('d M Y, H:i') ?? '—' }}</div>
                        </div>
                        <div>
                            <div style="font-size: 0.75rem; color: var(--color-ink-muted);">Akun Terhubung</div>
                            <div style="font-weight: 600;">{{ $youth->user ? '@' . $youth->user->username : 'Belum diklaim' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Bagian 3: Prestasi Pemuda --}}
    <div class="card" style="margin-bottom: var(--space-6);">
        <div class="card-header">
            <h2 class="text-h3" style="margin: 0; color: var(--color-brand-900);">3. Riwayat Prestasi &amp; Penghargaan Pemuda</h2>
            <span class="badge badge-warning">{{ $youth->achievements->count() }} Prestasi</span>
        </div>
        <div class="card-body">
            @if($youth->achievements->count() > 0)
                <div class="table-wrap">
                    <table class="table table-dense">
                        <thead>
                            <tr>
                                <th style="width: 48px;">No</th>
                                <th>Judul / Nama Prestasi</th>
                                <th>Tingkat</th>
                                <th>Tahun</th>
                                <th>Keterangan / Penyelenggara</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($youth->achievements as $idx => $ach)
                                <tr>
                                    <td>{{ $idx + 1 }}</td>
                                    <td style="font-weight: 600; color: var(--color-brand-900);">{{ $ach->title }}</td>
                                    <td>
                                        <span class="badge badge-primary" style="text-transform: capitalize;">{{ $ach->level }}</span>
                                    </td>
                                    <td>{{ $ach->year }}</td>
                                    <td>{{ $ach->description ?: '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state" style="padding: var(--space-6) 0;">
                    <p style="margin: 0; color: var(--color-ink-muted);">Belum ada data prestasi yang dicatatkan oleh pemuda ini.</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Bagian 4: Keanggotaan Organisasi (OKP) --}}
    <div class="card" style="margin-bottom: var(--space-6);">
        <div class="card-header">
            <h2 class="text-h3" style="margin: 0; color: var(--color-brand-900);">4. Keanggotaan Organisasi Kepemudaan (OKP)</h2>
            <span class="badge badge-info">{{ $youth->memberships->count() }} Organisasi</span>
        </div>
        <div class="card-body">
            @if($youth->memberships->count() > 0)
                <div class="table-wrap">
                    <table class="table table-dense">
                        <thead>
                            <tr>
                                <th style="width: 48px;">No</th>
                                <th>Nama Organisasi (OKP)</th>
                                <th>Jabatan / Peran</th>
                                <th>Masa Keanggotaan</th>
                                <th>Status Verifikasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($youth->memberships as $idx => $mem)
                                <tr>
                                    <td>{{ $idx + 1 }}</td>
                                    <td style="font-weight: 600; color: var(--color-brand-900);">
                                        @if($mem->organization)
                                            <a href="{{ route('dispora.organizations.show', $mem->organization) }}" style="color: var(--color-brand-700); text-decoration: underline;">
                                                {{ $mem->org_display_name }}
                                            </a>
                                        @else
                                            {{ $mem->org_display_name }}
                                        @endif
                                    </td>
                                    <td>{{ $mem->position ?: 'Anggota' }}</td>
                                    <td>{{ $mem->start_year ?: '—' }} – {{ $mem->end_year ?: ($mem->is_current ? 'Sekarang' : '—') }}</td>
                                    <td>
                                        <span class="badge {{ $mem->verification_status === 'approved' ? 'badge-success' : 'badge-neutral' }}">
                                            {{ $mem->verification_status ?: 'Tercatat' }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state" style="padding: var(--space-6) 0;">
                    <p style="margin: 0; color: var(--color-ink-muted);">Pemuda ini belum tercatat dalam keanggotaan Organisasi Kepemudaan (OKP).</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Bagian 5 & 6: Kegiatan & Kewirausahaan Pemuda --}}
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 360px), 1fr)); gap: var(--space-6);">
        {{-- Kegiatan --}}
        <div class="card">
            <div class="card-header">
                <h2 class="text-h3" style="margin: 0; color: var(--color-brand-900);">5. Partisipasi Kegiatan</h2>
                <span class="badge badge-neutral">{{ $youth->participations->count() }}</span>
            </div>
            <div class="card-body">
                @if($youth->participations->count() > 0)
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
                                @foreach($youth->participations as $part)
                                    <tr>
                                        <td style="font-weight: 600;">
                                            {{ $part->activity_display_name }}
                                            @if(!$part->activity_id)
                                                <span class="badge badge-warning" style="font-size: 0.65rem; margin-left: 4px;">Manual</span>
                                            @endif
                                        </td>
                                        <td>{{ $part->activity?->start_date?->format('d M Y') ?? ($part->activity_year ? 'Tahun ' . $part->activity_year : '—') }}</td>
                                        <td><span class="badge badge-info">{{ $part->participation_status_label }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p style="margin: 0; color: var(--color-ink-muted); font-size: 0.875rem;">Belum ada riwayat kegiatan yang diikuti.</p>
                @endif
            </div>
        </div>

        {{-- Kewirausahaan / Bisnis --}}
        <div class="card">
            <div class="card-header">
                <h2 class="text-h3" style="margin: 0; color: var(--color-brand-900);">6. Wirausaha &amp; Bisnis Pemuda</h2>
                <span class="badge badge-neutral">{{ $youth->businesses->count() }}</span>
            </div>
            <div class="card-body">
                @if($youth->businesses->count() > 0)
                    <div class="table-wrap">
                        <table class="table table-dense">
                            <thead>
                                <tr>
                                    <th>Nama Usaha</th>
                                    <th>Bidang</th>
                                    <th>Tahun Berdiri</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($youth->businesses as $biz)
                                    <tr>
                                        <td>
                                            <div style="font-weight: 600;">{{ $biz->business_name }}</div>
                                            @if($biz->description)
                                                <div style="font-size: 0.75rem; color: var(--color-ink-muted);">{{ $biz->description }}</div>
                                            @endif
                                        </td>
                                        <td>{{ $biz->type ?: '—' }}</td>
                                        <td>{{ $biz->established_year ?: '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p style="margin: 0; color: var(--color-ink-muted); font-size: 0.875rem;">Belum ada data usaha/bisnis pemuda tercatat.</p>
                @endif
            </div>
        </div>
    </div>
        </div>
    </div>
</div>
@endsection

