<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Pemuda — {{ $youth->name }}</title>
    <style>
        table { border-collapse: collapse; width: 100%; font-family: Arial, sans-serif; font-size: 11pt; margin-bottom: 16px; }
        th, td { border: 1px solid #334155; padding: 6px 8px; vertical-align: top; }
        th { background-color: #0B2545; color: #FFFFFF; font-weight: bold; }
        .section { background-color: #13396B; color: #FFFFFF; font-weight: bold; }
    </style>
</head>
<body>
    @php
        $ageYears = $youth->birth_date ? $youth->getAgeOn($printedAt) : null;
        $ageDiff = $youth->birth_date ? $youth->birth_date->diff($printedAt) : null;
        $village = $youth->reportingVillage ?? $youth->identityVillage;
        $district = $village?->district;
    @endphp

    <table>
        <tr>
            <th colspan="4">PROFIL LENGKAP PESERTA PEMUDA — DISPORA KABUPATEN MUARA ENIM</th>
        </tr>
        <tr>
            <td><strong>Nama Lengkap</strong></td>
            <td colspan="3">{{ $youth->name }}</td>
        </tr>
        <tr>
            <td><strong>NIK (Tersamar)</strong></td>
            <td>{{ $youth->masked_nik }}</td>
            <td><strong>Jenis Kelamin</strong></td>
            <td>{{ $youth->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
        </tr>
        <tr>
            <td><strong>Tempat, Tanggal Lahir</strong></td>
            <td>{{ $youth->birth_place ?: '-' }}, {{ $youth->birth_date?->format('Y-m-d') ?? '-' }}</td>
            <td><strong>Umur Real-time ({{ $printedAt->format('Y-m-d') }})</strong></td>
            <td>{{ !is_null($ageYears) ? $ageYears . ' Tahun (' . $ageDiff->y . ' thn ' . $ageDiff->m . ' bln)' : '-' }}</td>
        </tr>
        <tr>
            <td><strong>Kecamatan / Desa</strong></td>
            <td>{{ $district?->name ?? '-' }} / {{ $village?->name ?? '-' }}</td>
            <td><strong>Pendidikan</strong></td>
            <td>{{ $youth->educationLevel?->name ?? '-' }} {{ $youth->school_name ? '(' . $youth->school_name . ')' : '' }}</td>
        </tr>
        <tr>
            <td><strong>Status Verifikasi</strong></td>
            <td>{{ $youth->submission_status }}</td>
            <td><strong>Minat &amp; Bakat</strong></td>
            <td>{{ $youth->interests->pluck('name')->implode(', ') ?: '-' }}</td>
        </tr>
    </table>

    <table>
        <tr>
            <th colspan="4" class="section">DAFTAR PRESTASI PEMUDA ({{ $youth->achievements->count() }})</th>
        </tr>
        <tr>
            <th>Judul Prestasi</th>
            <th>Tingkat</th>
            <th>Tahun</th>
            <th>Keterangan</th>
        </tr>
        @forelse($youth->achievements as $ach)
            <tr>
                <td>{{ $ach->title }}</td>
                <td>{{ $ach->level }}</td>
                <td>{{ $ach->year }}</td>
                <td>{{ $ach->description ?: '-' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4">Belum ada prestasi tercatat.</td>
            </tr>
        @endforelse
    </table>

    <table>
        <tr>
            <th colspan="4" class="section">RIWAYAT ORGANISASI KEPEMUDAAN / OKP ({{ $youth->memberships->count() }})</th>
        </tr>
        <tr>
            <th>Nama Organisasi</th>
            <th>Jabatan</th>
            <th>Periode</th>
            <th>Status</th>
        </tr>
        @forelse($youth->memberships as $mem)
            <tr>
                <td>{{ $mem->org_display_name }}</td>
                <td>{{ $mem->position ?: 'Anggota' }}</td>
                <td>{{ $mem->start_year ?: '-' }} s/d {{ $mem->end_year ?: ($mem->is_current ? 'Sekarang' : '-') }}</td>
                <td>{{ $mem->verification_status ?: 'Tercatat' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4">Belum ada keanggotaan organisasi tercatat.</td>
            </tr>
        @endforelse
    </table>
</body>
</html>

