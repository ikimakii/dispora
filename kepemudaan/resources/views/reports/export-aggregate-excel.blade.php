<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        table { border-collapse: collapse; width: 100%; font-family: Arial, sans-serif; font-size: 11pt; }
        th, td { border: 1px solid #334155; padding: 6px 8px; }
        th { background-color: #0B2545; color: #FFFFFF; font-weight: bold; }
    </style>
</head>
<body>
    <table>
        <tr><th colspan="3">{{ $title }}</th></tr>
        <tr><td colspan="3">Wilayah: {{ $scopeLabel }} | Dicetak: {{ $printedAt->translatedFormat('d F Y, H:i') }} WIB</td></tr>
        <tr>
            <th>Indikator</th>
            <th>Nilai</th>
            <th>Keterangan</th>
        </tr>
        @if($stats['has_data'] ?? false)
            <tr>
                <td>Total Pemuda Terverifikasi Lokal</td>
                <td>{{ $stats['total_youth']['value'] ?? 0 }}</td>
                <td>{{ $stats['total_youth']['denominator'] ?? '-' }}</td>
            </tr>
            <tr>
                <td>Pemuda Laki-laki</td>
                <td>{{ $stats['gender']['male'] ?? 0 }}</td>
                <td>{{ $stats['gender']['male_pct'] ?? 0 }}%</td>
            </tr>
            <tr>
                <td>Pemuda Perempuan</td>
                <td>{{ $stats['gender']['female'] ?? 0 }}</td>
                <td>{{ $stats['gender']['female_pct'] ?? 0 }}%</td>
            </tr>
        @else
            <tr>
                <td colspan="3">{{ $stats['empty_message'] ?? 'Belum ada data.' }}</td>
            </tr>
        @endif
    </table>
</body>
</html>

