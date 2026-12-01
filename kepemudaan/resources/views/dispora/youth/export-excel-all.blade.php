<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pemuda Kabupaten Muara Enim</title>
    <style>
        table { border-collapse: collapse; width: 100%; font-family: Arial, sans-serif; font-size: 11pt; }
        th, td { border: 1px solid #334155; padding: 6px 8px; vertical-align: top; }
        th { background-color: #0B2545; color: #FFFFFF; font-weight: bold; }
        .title { font-size: 14pt; font-weight: bold; color: #0B2545; }
    </style>
</head>
<body>
    <table>
        <tr>
            <td colspan="12" class="title">DATA SELURUH PEMUDA KABUPATEN MUARA ENIM — DISPORA MUARA ENIM</td>
        </tr>
        <tr>
            <td colspan="12">Tanggal Cetak &amp; Acuan Umur Real-time: {{ $printedAt->translatedFormat('d F Y, H:i') }} WIB | Total: {{ $youths->count() }} Pemuda</td>
        </tr>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Pemuda</th>
                <th>NIK (Tersamar)</th>
                <th>Jenis Kelamin</th>
                <th>Tempat Lahir</th>
                <th>Tanggal Lahir</th>
                <th>Umur Real-time (Tahun)</th>
                <th>Kecamatan</th>
                <th>Desa / Kelurahan</th>
                <th>Pendidikan</th>
                <th>Daftar Prestasi</th>
                <th>Daftar Organisasi (OKP)</th>
                <th>Status Verifikasi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($youths as $idx => $y)
                @php
                    $village = $y->reportingVillage ?? $y->identityVillage;
                    $district = $village?->district;
                    $ageYears = $y->birth_date ? $y->getAgeOn($printedAt) : null;
                    $achList = $y->achievements->map(fn($a) => $a->title . ' (' . $a->level . ' ' . $a->year . ')')->implode('; ');
                    $orgList = $y->memberships->map(fn($m) => $m->org_display_name . ' (' . ($m->position ?: 'Anggota') . ')')->implode('; ');
                @endphp
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td>{{ $y->name }}</td>
                    <td>{{ $y->masked_nik }}</td>
                    <td>{{ $y->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                    <td>{{ $y->birth_place ?: '-' }}</td>
                    <td>{{ $y->birth_date?->format('Y-m-d') ?? '-' }}</td>
                    <td>{{ !is_null($ageYears) ? $ageYears . ' Tahun' : '-' }}</td>
                    <td>{{ $district?->name ?? '-' }}</td>
                    <td>{{ $village?->name ?? '-' }}</td>
                    <td>{{ $y->educationLevel?->name ?? '-' }}</td>
                    <td>{{ $achList ?: '-' }}</td>
                    <td>{{ $orgList ?: '-' }}</td>
                    <td>{{ $y->submission_status }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

