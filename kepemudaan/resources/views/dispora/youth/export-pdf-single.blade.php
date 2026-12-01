<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Pemuda — {{ $youth->name }}</title>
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
    @php
        $ageYears = $youth->birth_date ? $youth->getAgeOn($printedAt) : null;
        $ageDiff = $youth->birth_date ? $youth->birth_date->diff($printedAt) : null;
        $village = $youth->reportingVillage ?? $youth->identityVillage;
        $district = $village?->district;
    @endphp

    <div class="header">
        <h1>PEMERINTAH KABUPATEN MUARA ENIM</h1>
        <h2>DINAS KEPEMUDAAN DAN OLAHRAGA — BIDANG PENGEMBANGAN PEMUDA</h2>
        <p>Lembar Profil Lengkap Peserta Pemuda Kabupaten Muara Enim</p>
    </div>

    <div class="section-title">A. BIODATA &amp; UMUR REAL-TIME PESERTA</div>
    <table>
        <tr>
            <td class="label-col">Nama Lengkap</td>
            <td><strong>{{ $youth->name }}</strong></td>
        </tr>
        <tr>
            <td class="label-col">NIK (Tersamar)</td>
            <td style="font-family: monospace;">{{ $youth->masked_nik }}</td>
        </tr>
        <tr>
            <td class="label-col">Tempat, Tanggal Lahir</td>
            <td>{{ $youth->birth_place ?: '—' }}, {{ $youth->birth_date?->translatedFormat('d F Y') ?? '—' }}</td>
        </tr>
        <tr>
            <td class="label-col">Umur Real-time (Per {{ $printedAt->format('d/m/Y') }})</td>
            <td>
                <strong>{{ !is_null($ageYears) ? $ageYears . ' Tahun' : '—' }}</strong>
                @if($ageDiff)
                    ({{ $ageDiff->y }} Tahun, {{ $ageDiff->m }} Bulan, {{ $ageDiff->d }} Hari)
                @endif
            </td>
        </tr>
        <tr>
            <td class="label-col">Jenis Kelamin</td>
            <td>{{ $youth->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
        </tr>
        <tr>
            <td class="label-col">Kecamatan / Desa</td>
            <td>Kec. {{ $district?->name ?? '—' }} / Desa {{ $village?->name ?? '—' }}</td>
        </tr>
        <tr>
            <td class="label-col">Pendidikan &amp; Institusi</td>
            <td>{{ $youth->educationLevel?->name ?? '—' }} {{ $youth->school_name ? '(' . $youth->school_name . ')' : '' }}</td>
        </tr>
        <tr>
            <td class="label-col">Pekerjaan / Status Pelajar</td>
            <td>{{ $youth->employment_status ?: '—' }} / {{ $youth->student_status ?: '—' }}</td>
        </tr>
        <tr>
            <td class="label-col">Kontak (Telepon / Email)</td>
            <td>{{ $youth->phone ?: '—' }} / {{ $youth->email ?: '—' }}</td>
        </tr>
        <tr>
            <td class="label-col">Minat Kepemudaan</td>
            <td>{{ $youth->interests->pluck('name')->implode(', ') ?: '—' }}</td>
        </tr>
        <tr>
            <td class="label-col">Status Verifikasi</td>
            <td>{{ strtoupper($youth->submission_status) }} ({{ $youth->residency_status ?? 'verified_local' }})</td>
        </tr>
    </table>

    <div class="section-title">B. DAFTAR PRESTASI PEMUDA ({{ $youth->achievements->count() }})</div>
    <table>
        <thead>
            <tr>
                <th style="width: 30px;">No</th>
                <th>Nama / Judul Prestasi</th>
                <th>Tingkat</th>
                <th>Tahun</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($youth->achievements as $idx => $ach)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td><strong>{{ $ach->title }}</strong></td>
                    <td>{{ ucfirst($ach->level) }}</td>
                    <td>{{ $ach->year }}</td>
                    <td>{{ $ach->description ?: '—' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center;">Belum ada prestasi tercatat.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="section-title">C. RIWAYAT ORGANISASI KEPEMUDAAN / OKP ({{ $youth->memberships->count() }})</div>
    <table>
        <thead>
            <tr>
                <th style="width: 30px;">No</th>
                <th>Nama Organisasi (OKP)</th>
                <th>Jabatan</th>
                <th>Periode Tahun</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($youth->memberships as $idx => $mem)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td><strong>{{ $mem->org_display_name }}</strong></td>
                    <td>{{ $mem->position ?: 'Anggota' }}</td>
                    <td>{{ $mem->start_year ?: '—' }} – {{ $mem->end_year ?: ($mem->is_current ? 'Sekarang' : '—') }}</td>
                    <td>{{ $mem->verification_status ?: 'Tercatat' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center;">Belum ada riwayat organisasi tercatat.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="section-title">D. PARTISIPASI KEGIATAN &amp; WIRAUSAHA MUDA</div>
    <table>
        <thead>
            <tr>
                <th>Kategori</th>
                <th>Nama Kegiatan / Usaha</th>
                <th>Detail / Tahun</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($youth->participations as $part)
                <tr>
                    <td>Kegiatan</td>
                    <td>{{ $part->activity?->name ?? 'Kegiatan Kepemudaan' }}</td>
                    <td>{{ $part->activity?->start_date?->format('d/m/Y') ?? '—' }}</td>
                    <td>{{ $part->status ?? 'Tercatat' }}</td>
                </tr>
            @endforeach
            @foreach($youth->businesses as $biz)
                <tr>
                    <td>Wirausaha</td>
                    <td>{{ $biz->business_name }} ({{ $biz->type ?: 'Usaha Muda' }})</td>
                    <td>Berdiri: {{ $biz->established_year ?: '—' }}</td>
                    <td>Aktif</td>
                </tr>
            @endforeach
            @if($youth->participations->isEmpty() && $youth->businesses->isEmpty())
                <tr>
                    <td colspan="4" style="text-align: center;">Belum ada kegiatan atau wirausaha tercatat.</td>
                </tr>
            @endif
        </tbody>
    </table>

    <div class="footer">
        Dicetak resmi melalui Portal Kepemudaan Dispora Kabupaten Muara Enim pada {{ $printedAt->translatedFormat('d F Y, H:i') }} WIB
    </div>
</body>
</html>

