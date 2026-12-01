<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Organisasi — {{ $organization->name }}</title>
    <style>
        table { border-collapse: collapse; width: 100%; font-family: Arial, sans-serif; font-size: 11pt; margin-bottom: 16px; }
        th, td { border: 1px solid #334155; padding: 6px 8px; vertical-align: top; }
        th { background-color: #0B2545; color: #FFFFFF; font-weight: bold; }
        .section { background-color: #13396B; color: #FFFFFF; font-weight: bold; }
    </style>
</head>
<body>
    <table>
        <tr>
            <th colspan="4">PROFIL LENGKAP ORGANISASI KEPEMUDAAN (OKP) — DISPORA KABUPATEN MUARA ENIM</th>
        </tr>
        <tr>
            <td><strong>Nama Organisasi</strong></td>
            <td>{{ $organization->name }}</td>
            <td><strong>Jenis Organisasi</strong></td>
            <td>{{ ucfirst(str_replace('_', ' ', $organization->type ?? '-')) }}</td>
        </tr>
        <tr>
            <td><strong>Nomor SK Legalitas</strong></td>
            <td>{{ $organization->legal_number ?: '-' }}</td>
            <td><strong>Tanggal SK</strong></td>
            <td>{{ $organization->legal_date?->format('Y-m-d') ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>Status Verifikasi</strong></td>
            <td>{{ $organization->verification_status }}</td>
            <td><strong>Keaktifan Operasional</strong></td>
            <td>{{ $organization->is_operationally_active ? 'Aktif' : 'Tidak Aktif' }}</td>
        </tr>
    </table>

    <table>
        <tr>
            <th colspan="5" class="section">DAFTAR ANGGOTA PEMUDA TERDAFTAR ({{ $organization->memberships->count() }})</th>
        </tr>
        <tr>
            <th>No</th>
            <th>Nama Anggota</th>
            <th>Umur Real-time</th>
            <th>Jabatan</th>
            <th>Periode</th>
        </tr>
        @forelse($organization->memberships as $idx => $mem)
            <tr>
                <td>{{ $idx + 1 }}</td>
                <td>{{ $mem->youth?->name ?? '-' }}</td>
                <td>{{ $mem->youth?->birth_date ? $mem->youth->getAgeOn($printedAt) . ' Tahun' : '-' }}</td>
                <td>{{ $mem->position ?: 'Anggota' }}</td>
                <td>{{ $mem->start_year ?: '-' }} s/d {{ $mem->end_year ?: ($mem->is_current ? 'Sekarang' : '-') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="5">Belum ada anggota terdaftar.</td>
            </tr>
        @endforelse
    </table>
</body>
</html>

