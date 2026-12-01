<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Pemuda Kabupaten Muara Enim</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 10px; color: #0f172a; margin: 16px; }
        .header { text-align: center; border-bottom: 2px solid #0b2545; padding-bottom: 10px; margin-bottom: 14px; }
        .header h1 { font-size: 15px; margin: 0 0 3px 0; color: #0b2545; text-transform: uppercase; }
        .header h2 { font-size: 12px; margin: 0 0 4px 0; color: #1e3a8a; }
        .header p { font-size: 9px; margin: 0; color: #475569; }
        .meta { margin-bottom: 10px; font-size: 9px; color: #334155; }
        table { width: 100%; border-collapse: collapse; margin-top: 6px; }
        th, td { border: 1px solid #cbd5e1; padding: 5px 6px; text-align: left; vertical-align: top; }
        th { background-color: #0b2545; color: #ffffff; font-weight: bold; font-size: 9px; }
        tr:nth-child(even) td { background-color: #f8fafc; }
        .footer { margin-top: 18px; font-size: 8.5px; color: #64748b; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h1>PEMERINTAH KABUPATEN MUARA ENIM</h1>
        <h2>DINAS KEPEMUDAAN DAN OLAHRAGA — BIDANG PENGEMBANGAN PEMUDA</h2>
        <p>Rekapitulasi Data Seluruh Pemuda Kabupaten Muara Enim • Jl. Jenderal Sudirman, Muara Enim</p>
    </div>

    <div class="meta">
        <strong>Tanggal Cetak &amp; Acuan Umur Real-time:</strong> {{ $printedAt->translatedFormat('d F Y, H:i') }} WIB |
        <strong>Total Peserta:</strong> {{ $youths->count() }} Pemuda
        @if(!empty($filters['q']))
            | <strong>Filter Kata Kunci:</strong> "{{ $filters['q'] }}"
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 24px;">No</th>
                <th>Nama Lengkap</th>
                <th>NIK (Tersamar)</th>
                <th>L/P</th>
                <th>Tempat, Tgl Lahir</th>
                <th>Umur Real-time</th>
                <th>Kecamatan / Desa</th>
                <th>Pendidikan</th>
                <th>Prestasi</th>
                <th>Organisasi (OKP)</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($youths as $idx => $y)
                @php
                    $village = $y->reportingVillage ?? $y->identityVillage;
                    $district = $village?->district;
                    $ageYears = $y->birth_date ? $y->getAgeOn($printedAt) : null;
                    $achList = $y->achievements->pluck('title')->implode(', ');
                    $orgList = $y->memberships->map(fn($m) => $m->org_display_name)->implode(', ');
                @endphp
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td><strong>{{ $y->name }}</strong></td>
                    <td style="font-family: monospace;">{{ $y->masked_nik }}</td>
                    <td>{{ $y->gender }}</td>
                    <td>{{ $y->birth_place ? $y->birth_place . ', ' : '' }}{{ $y->birth_date?->format('d/m/Y') ?? '—' }}</td>
                    <td><strong>{{ !is_null($ageYears) ? $ageYears . ' Tahun' : '—' }}</strong></td>
                    <td>{{ $district?->name ?? '—' }} / {{ $village?->name ?? '—' }}</td>
                    <td>{{ $y->educationLevel?->name ?? '—' }}</td>
                    <td>{{ $achList ?: '—' }}</td>
                    <td>{{ $orgList ?: '—' }}</td>
                    <td>{{ $y->submission_status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="11" style="text-align: center;">Tidak ada data pemuda.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 26px; width: 100%; page-break-inside: avoid;">
        <div style="width: 240px; float: right; text-align: center; font-size: 9.5px;">
            <div>Muara Enim, {{ $printedAt->translatedFormat('d F Y') }}</div>
            <div style="font-weight: bold;">Kepala Bidang Pengembangan Pemuda</div>
            <div style="height: 46px;"></div>
            <div style="font-weight: bold; text-decoration: underline;">( ................................................ )</div>
            <div style="font-size: 8.5px; color: #475569;">NIP. ........................................</div>
        </div>
        <div style="clear: both;"></div>
    </div>

    <div class="footer">
        Dicetak resmi melalui Sistem Informasi Pendataan Pemuda Dispora Kabupaten Muara Enim pada {{ $printedAt->format('d/m/Y H:i:s') }}
    </div>
</body>
</html>

