<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Organisasi Kepemudaan (OKP) Kabupaten Muara Enim</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 10px; color: #0f172a; margin: 16px; }
        .header { text-align: center; border-bottom: 2px solid #0b2545; padding-bottom: 10px; margin-bottom: 14px; }
        .header h1 { font-size: 15px; margin: 0 0 3px 0; color: #0b2545; }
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
        <p>Rekapitulasi Data Seluruh Organisasi Kepemudaan (OKP) Kabupaten Muara Enim</p>
    </div>

    <div class="meta">
        <strong>Tanggal Cetak:</strong> {{ $printedAt->translatedFormat('d F Y, H:i') }} WIB |
        <strong>Total Organisasi:</strong> {{ $orgs->count() }} OKP
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 24px;">No</th>
                <th>Nama Organisasi (OKP)</th>
                <th>Jenis</th>
                <th>Nomor &amp; Tanggal SK</th>
                <th>Wilayah Kedudukan</th>
                <th>Periode Aktif</th>
                <th>Jml Anggota</th>
                <th>Status Verifikasi</th>
                <th>Operasional</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orgs as $idx => $org)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td><strong>{{ $org->name }}</strong></td>
                    <td>{{ ucfirst(str_replace('_', ' ', $org->type ?? '—')) }}</td>
                    <td>{{ $org->legal_number ?: '—' }} {{ $org->legal_date ? '(' . $org->legal_date->format('d/m/Y') . ')' : '' }}</td>
                    <td>
                        @if($org->localVillage)
                            {{ $org->localVillage->district?->name ?? '—' }} / {{ $org->localVillage->name }}
                        @else
                            {{ $org->outside_region_text ?: 'Kab. Muara Enim' }}
                        @endif
                    </td>
                    <td>
                        @if($org->activePeriod)
                            {{ $org->activePeriod->start_year }}–{{ $org->activePeriod->end_year ?? 'Sekarang' }}
                        @else
                            —
                        @endif
                    </td>
                    <td>{{ $org->memberships->count() }} Anggota</td>
                    <td>{{ $org->verification_status }}</td>
                    <td>{{ $org->is_operationally_active ? 'Aktif' : 'Tidak Aktif' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align: center;">Belum ada data organisasi kepemudaan.</td>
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

