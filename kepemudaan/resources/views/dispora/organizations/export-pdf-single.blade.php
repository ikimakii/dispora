<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Organisasi — {{ $organization->name }}</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 11px; color: #0f172a; margin: 20px; line-height: 1.45; }
        .header { text-align: center; border-bottom: 2px solid #0b2545; padding-bottom: 10px; margin-bottom: 16px; }
        .header h1 { font-size: 15px; margin: 0 0 3px 0; color: #0b2545; }
        .header h2 { font-size: 12px; margin: 0 0 4px 0; color: #1e3a8a; }
        .header p { font-size: 9.5px; margin: 0; color: #475569; }
        .section-title { background: #0b2545; color: #ffffff; padding: 5px 10px; font-weight: bold; font-size: 11px; margin-top: 14px; margin-bottom: 6px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: left; vertical-align: top; }
        th { background-color: #f1f5f9; color: #0f172a; font-weight: bold; }
        .label-col { width: 32%; font-weight: bold; background-color: #f8fafc; }
        .footer { margin-top: 24px; font-size: 9px; color: #64748b; text-align: right; border-top: 1px solid #cbd5e1; padding-top: 8px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>PEMERINTAH KABUPATEN MUARA ENIM</h1>
        <h2>DINAS KEPEMUDAAN DAN OLAHRAGA — BIDANG PENGEMBANGAN PEMUDA</h2>
        <p>Lembar Profil Lengkap Organisasi Kepemudaan (OKP) Kabupaten Muara Enim</p>
    </div>

    <div class="section-title">A. IDENTITAS &amp; LEGALITAS ORGANISASI</div>
    <table>
        <tr>
            <td class="label-col">Nama Organisasi</td>
            <td><strong>{{ $organization->name }}</strong></td>
        </tr>
        <tr>
            <td class="label-col">Jenis Organisasi</td>
            <td>{{ ucfirst(str_replace('_', ' ', $organization->type ?? '—')) }}</td>
        </tr>
        <tr>
            <td class="label-col">Nomor &amp; Tanggal SK</td>
            <td>{{ $organization->legal_number ?: '—' }} / {{ $organization->legal_date?->translatedFormat('d F Y') ?? '—' }}</td>
        </tr>
        <tr>
            <td class="label-col">Wilayah Kedudukan</td>
            <td>
                @if($organization->localVillage)
                    Kec. {{ $organization->localVillage->district?->name ?? '—' }}, Desa/Kel. {{ $organization->localVillage->name }}
                @else
                    {{ $organization->outside_region_text ?: 'Kabupaten Muara Enim' }}
                @endif
            </td>
        </tr>
        <tr>
            <td class="label-col">Status Verifikasi &amp; Operasional</td>
            <td>{{ strtoupper($organization->verification_status ?? 'draft') }} / {{ $organization->is_operationally_active ? 'Aktif' : 'Tidak Aktif' }}</td>
        </tr>
        <tr>
            <td class="label-col">Deskripsi</td>
            <td>{{ $organization->description ?: '—' }}</td>
        </tr>
    </table>

    <div class="section-title">B. DAFTAR ANGGOTA PEMUDA TERDAFTAR ({{ $organization->memberships->count() }})</div>
    <table>
        <thead>
            <tr>
                <th style="width: 30px;">No</th>
                <th>Nama Anggota</th>
                <th>Umur Real-time</th>
                <th>Jabatan</th>
                <th>Masa Keanggotaan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($organization->memberships as $idx => $mem)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td><strong>{{ $mem->youth?->name ?? '—' }}</strong></td>
                    <td>{{ $mem->youth?->birth_date ? $mem->youth->getAgeOn($printedAt) . ' Tahun' : '—' }}</td>
                    <td>{{ $mem->position ?: 'Anggota' }}</td>
                    <td>{{ $mem->start_year ?: '—' }} – {{ $mem->end_year ?: ($mem->is_current ? 'Sekarang' : '—') }}</td>
                    <td>{{ $mem->verification_status ?: 'Tercatat' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center;">Belum ada anggota pemuda terdaftar.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="section-title">C. DAFTAR KEGIATAN ORGANISASI ({{ $activities->count() }})</div>
    <table>
        <thead>
            <tr>
                <th style="width: 30px;">No</th>
                <th>Nama Kegiatan</th>
                <th>Tanggal</th>
                <th>Lokasi</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($activities as $idx => $act)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td><strong>{{ $act->name }}</strong></td>
                    <td>{{ $act->start_date?->format('d/m/Y') ?? '—' }}</td>
                    <td>{{ $act->location ?: '—' }}</td>
                    <td>{{ $act->activity_status ?: 'Tercatat' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center;">Belum ada kegiatan tercatat.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak resmi melalui Portal Kepemudaan Dispora Kabupaten Muara Enim pada {{ $printedAt->translatedFormat('d F Y, H:i') }} WIB
    </div>
</body>
</html>

