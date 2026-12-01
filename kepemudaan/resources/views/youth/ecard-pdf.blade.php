<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kartu Pemuda Digital — {{ $youth->name }}</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; margin: 18px; color: #0f172a; }
        .card-shell {
            border: 2px solid #0b2545;
            border-radius: 12px;
            overflow: hidden;
            width: 100%;
            background: #ffffff;
        }
        .card-top {
            background: #0b2545;
            color: #ffffff;
            padding: 14px 20px;
            border-bottom: 4px solid #d97706;
        }
        .card-top h1 { margin: 0; font-size: 14px; letter-spacing: 0.6px; }
        .card-top p { margin: 3px 0 0; font-size: 10px; color: #fcd34d; }
        .card-body { padding: 18px 20px; }
        table { width: 100%; border-collapse: collapse; }
        td { vertical-align: top; }
        .label { font-size: 9px; color: #64748b; text-transform: uppercase; letter-spacing: 0.4px; }
        .val { font-size: 12px; font-weight: bold; color: #0b2545; margin-bottom: 10px; }
        .verify-box {
            border: 1.5px solid #cbd5e1;
            border-radius: 8px;
            padding: 12px;
            text-align: center;
            background: #f8fafc;
        }
        .badge-verified {
            display: inline-block;
            background: #dcfce7;
            color: #166534;
            font-size: 9.5px;
            font-weight: bold;
            padding: 3px 8px;
            border-radius: 4px;
            margin-top: 6px;
        }
        .card-foot {
            background: #f1f5f9;
            padding: 8px 20px;
            font-size: 9px;
            color: #475569;
            border-top: 1px solid #cbd5e1;
        }
    </style>
</head>
<body>
    @php
        $village = $youth->reportingVillage ?? $youth->identityVillage;
        $district = $village?->district;
        $ageYears = $youth->birth_date ? $youth->getAgeOn($printedAt) : null;
    @endphp
    <div class="card-shell">
        <div class="card-top">
            <h1>KARTU TANDA PEMUDA TERDAFTAR (E-CARD)</h1>
            <p>DINAS KEPEMUDAAN DAN OLAHRAGA — PEMERINTAH KABUPATEN MUARA ENIM</p>
        </div>

        <div class="card-body">
            <table>
                <tr>
                    <td style="width: 68%; padding-right: 14px;">
                        <div class="label">Nomor Registrasi Digital</div>
                        <div class="val" style="font-family: monospace; color: #b45309;">{{ $cardNumber }}</div>

                        <div class="label">Nama Lengkap Pemuda</div>
                        <div class="val" style="font-size: 15px;">{{ $youth->name }}</div>

                        <div class="label">NIK (Tersamar — Standar UU PDP)</div>
                        <div class="val" style="font-family: monospace;">{{ $youth->masked_nik }}</div>

                        <div class="label">Tempat, Tanggal Lahir &amp; Umur Real-time</div>
                        <div class="val">
                            {{ $youth->birth_place ?: 'Muara Enim' }}, {{ $youth->birth_date?->translatedFormat('d F Y') ?? '—' }}
                            ({{ !is_null($ageYears) ? $ageYears . ' Tahun' : '—' }})
                        </div>

                        <div class="label">Wilayah Domisili</div>
                        <div class="val">Kec. {{ $district?->name ?? '—' }}, Desa/Kel. {{ $village?->name ?? '—' }}</div>
                    </td>
                    <td style="width: 32%;">
                        <div class="verify-box">
                            <div style="font-size: 10px; font-weight: bold; color: #0b2545; margin-bottom: 6px;">VERIFIKASI RESMI</div>
                            <div style="border: 2px solid #0b2545; padding: 10px 6px; font-family: monospace; font-size: 11px; font-weight: bold; background: #ffffff; letter-spacing: 1px;">
                                {{ $verifyHash }}
                            </div>
                            <div class="badge-verified">TERVERIFIKASI DISPORA</div>
                            <div style="font-size: 8.5px; color: #64748b; margin-top: 8px;">
                                Prestasi Tercatat: <strong>{{ $youth->achievements->count() }}</strong><br>
                                Disetujui: {{ $youth->approved_at?->format('d/m/Y') ?? $printedAt->format('d/m/Y') }}
                            </div>
                        </div>
                    </td>
                </tr>
            </table>
        </div>

        <div class="card-foot">
            Dicetak resmi melalui Portal Kepemudaan Muara Enim pada {{ $printedAt->translatedFormat('d F Y, H:i') }} WIB • Berlaku selama usia memenuhi kriteria UU No. 40 Tahun 2009 (16–30 Tahun).
        </div>
    </div>
</body>
</html>

