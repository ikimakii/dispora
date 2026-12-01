<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Organisasi Kepemudaan (OKP)</title>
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
            <td colspan="9" class="title">DATA SELURUH ORGANISASI KEPEMUDAAN (OKP) KABUPATEN MUARA ENIM</td>
        </tr>
        <tr>
            <td colspan="9">Tanggal Cetak: {{ $printedAt->translatedFormat('d F Y, H:i') }} WIB | Total: {{ $orgs->count() }} OKP</td>
        </tr>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Organisasi</th>
                <th>Jenis</th>
                <th>Nomor SK Legalitas</th>
                <th>Tanggal SK</th>
                <th>Wilayah Kedudukan</th>
                <th>Jumlah Anggota</th>
                <th>Status Verifikasi</th>
                <th>Keaktifan Operasional</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orgs as $idx => $org)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td>{{ $org->name }}</td>
                    <td>{{ ucfirst(str_replace('_', ' ', $org->type ?? '-')) }}</td>
                    <td>{{ $org->legal_number ?: '-' }}</td>
                    <td>{{ $org->legal_date?->format('Y-m-d') ?? '-' }}</td>
                    <td>
                        @if($org->localVillage)
                            {{ $org->localVillage->district?->name ?? '-' }} / {{ $org->localVillage->name }}
                        @else
                            {{ $org->outside_region_text ?: 'Kab. Muara Enim' }}
                        @endif
                    </td>
                    <td>{{ $org->memberships->count() }}</td>
                    <td>{{ $org->verification_status }}</td>
                    <td>{{ $org->is_operationally_active ? 'Aktif' : 'Tidak Aktif' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

