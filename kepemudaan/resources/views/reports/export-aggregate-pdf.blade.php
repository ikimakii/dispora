<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 11px; color: #0f172a; margin: 24px; line-height: 1.5; }
        .kop-table { width: 100%; border-collapse: collapse; border-bottom: 3px double #0b2545; margin-bottom: 18px; padding-bottom: 10px; }
        .kop-table td { border: none; vertical-align: middle; padding: 4px; }
        .kop-logo { width: 66px; text-align: center; }
        .kop-text { text-align: center; }
        .kop-text .gov { font-size: 13px; font-weight: bold; color: #0b2545; letter-spacing: 0.5px; }
        .kop-text .dept { font-size: 15px; font-weight: bold; color: #0b2545; margin: 2px 0; }
        .kop-text .addr { font-size: 9px; color: #475569; }
        .doc-title { text-align: center; margin: 14px 0 18px; }
        .doc-title h2 { font-size: 13px; text-transform: uppercase; margin: 0 0 4px; color: #0b2545; text-decoration: underline; }
        .doc-title p { font-size: 10px; color: #475569; margin: 0; }
        table.data { width: 100%; border-collapse: collapse; margin: 12px 0 16px; }
        table.data th, table.data td { border: 1px solid #cbd5e1; padding: 7px 9px; text-align: left; }
        table.data th { background-color: #0b2545; color: #ffffff; font-size: 10px; }
        .note-box { background: #f8fafc; border: 1px solid #cbd5e1; border-left: 4px solid #d97706; padding: 10px 12px; font-size: 10px; margin-top: 12px; }
        .sig-wrap { width: 100%; margin-top: 34px; }
        .sig-box { width: 260px; float: right; text-align: center; font-size: 10.5px; }
        .sig-space { height: 64px; }
        .sig-name { font-weight: bold; text-decoration: underline; }
    </style>
</head>
<body>
    {{-- KOP SURAT RESMI PEMKAB MUARA ENIM --}}
    <table class="kop-table">
        <tr>
            <td class="kop-logo">
                <div style="width: 54px; height: 54px; border: 2px solid #0b2545; border-radius: 50%; background: #fef3c7; color: #0b2545; font-weight: bold; font-size: 14px; line-height: 50px; text-align: center; margin: 0 auto;">
                    ME
                </div>
            </td>
            <td class="kop-text">
                <div class="gov">PEMERINTAH KABUPATEN MUARA ENIM</div>
                <div class="dept">DINAS KEPEMUDAAN DAN OLAHRAGA</div>
                <div class="addr">Bidang Pengembangan Pemuda • Jl. Jenderal Sudirman, Muara Enim, Sumatera Selatan</div>
            </td>
            <td style="width: 66px;"></td>
        </tr>
    </table>

    <div class="doc-title">
        <h2>{{ $title }}</h2>
        <p>Wilayah Cakupan: {{ $scopeLabel }} • Tanggal Acuan: {{ $stats['reference_date'] ?? $printedAt->translatedFormat('d F Y') }}</p>
    </div>

    @if(!($stats['has_data'] ?? false))
        <div class="note-box">
            {{ $stats['empty_message'] ?? 'Belum ada data pemuda terverifikasi lokal pada wilayah ini.' }}
        </div>
    @else
        <table class="data">
            <thead>
                <tr>
                    <th style="width: 50%;">Indikator Statistik Kepemudaan</th>
                    <th style="width: 25%;">Jumlah</th>
                    <th style="width: 25%;">Keterangan / Persentase</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Total Pemuda Terverifikasi Lokal (Usia 16–30 Tahun)</strong></td>
                    <td><strong>{{ $stats['total_youth']['value'] ?? 0 }} Orang</strong></td>
                    <td>{{ $stats['total_youth']['denominator'] ?? 'Verified Local' }}</td>
                </tr>
                <tr>
                    <td>Pemuda Laki-laki</td>
                    <td>{{ $stats['gender']['male'] ?? 0 }} Orang</td>
                    <td>{{ $stats['gender']['male_pct'] ?? 0 }}%</td>
                </tr>
                <tr>
                    <td>Pemuda Perempuan</td>
                    <td>{{ $stats['gender']['female'] ?? 0 }} Orang</td>
                    <td>{{ $stats['gender']['female_pct'] ?? 0 }}%</td>
                </tr>
            </tbody>
        </table>

        @if(!empty($stats['ipp_note']))
            <div class="note-box">
                <strong>Catatan Pelaporan Resmi:</strong><br>
                {{ $stats['ipp_note'] }}
            </div>
        @endif
    @endif

    {{-- BLOK TANDA TANGAN PEJABAT --}}
    <div class="sig-wrap">
        <div class="sig-box">
            <div>Muara Enim, {{ $printedAt->translatedFormat('d F Y') }}</div>
            <div style="font-weight: bold; margin-top: 2px;">{{ $signerTitle }}</div>
            <div class="sig-space"></div>
            <div class="sig-name">( .................................................. )</div>
            <div style="font-size: 9.5px; color: #475569; margin-top: 2px;">NIP. ..........................................</div>
        </div>
    </div>
</body>
</html>

