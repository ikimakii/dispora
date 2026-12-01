@extends('layouts.app')

@section('title', 'Panduan Pendaftaran & Alur Verifikasi')
@section('description', 'Panduan resmi pendaftaran pemuda dan organisasi kepemudaan (OKP) di Portal Kepemudaan Dispora Muara Enim')

@section('content')
<div style="max-width: 1000px; margin: var(--space-8) auto; padding: 0 var(--space-4);">
    <div style="margin-bottom: var(--space-4);">
        <a href="{{ route('home') }}" class="btn-back">
            <x-icon name="arrow-left" size="14" />
            <span>Kembali ke Beranda</span>
        </a>
    </div>
    <div style="margin-bottom: var(--space-8);">
        <nav aria-label="Breadcrumb" style="font-size: var(--font-size-sm); color: var(--color-ink-muted); margin-bottom: var(--space-3);">
            <a href="{{ route('home') }}" style="color: var(--color-brand-600); text-decoration: none;">Beranda</a> / <span>Panduan</span>
        </nav>
        <h1 class="text-h1" style="color: var(--color-brand-900); margin-bottom: var(--space-2);">
            Panduan Pendataan Pemuda & OKP
        </h1>
        <p class="text-body" style="color: var(--color-ink-muted);">
            Sistem Informasi Pendataan Pemuda dan Organisasi Kepemudaan Kabupaten Muara Enim
        </p>
    </div>

    {{-- Kriteria Kelayakan --}}
    <div class="card" style="margin-bottom: var(--space-6); padding: var(--space-6);">
        <h2 class="text-h2" style="color: var(--color-brand-800); margin-bottom: var(--space-4);">
            1. Syarat dan Kriteria Pemuda
        </h2>
        <ul style="padding-left: var(--space-5); line-height: 1.8; color: var(--color-ink-dark);">
            <li><strong>Usia:</strong> Berusia 16 sampai dengan 30 tahun sesuai UU No. 40 Tahun 2009 tentang Kepemudaan. Usia dihitung tepat dari tanggal lahir.</li>
            <li><strong>Identitas:</strong> Memiliki Nomor Induk Kependudukan (NIK) sah warga Kabupaten Muara Enim (atau domisili sah di Muara Enim).</li>
            <li><strong>Dokumen:</strong> Foto/scan KTP atau Kartu Keluarga (KK) yang terbaca jelas untuk verifikasi identitas.</li>
            <li><strong>Satu Akun Satu NIK:</strong> NIK dienkripsi dan diproteksi sidik jari kriptografis untuk mencegah duplikasi tanpa membocorkan data pribadi.</li>
        </ul>
    </div>

    {{-- Alur Verifikasi Berjenjang --}}
    <div class="card" style="margin-bottom: var(--space-6); padding: var(--space-6);">
        <h2 class="text-h2" style="color: var(--color-brand-800); margin-bottom: var(--space-4);">
            2. Alur Verifikasi Berjenjang
        </h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: var(--space-4); margin-top: var(--space-4);">
            <div style="border: 1px solid var(--color-border); border-radius: var(--radius-md); padding: var(--space-4); background: var(--color-surface-subtle);">
                <div style="font-weight: 700; color: var(--color-brand-700); margin-bottom: var(--space-1);">Tahap 1: Desa / Kelurahan</div>
                <p style="font-size: var(--font-size-sm); color: var(--color-ink-muted); margin: 0;">
                    Operator desa/kelurahan mencocokkan kebenaran domisili dan dokumen identitas pemuda.
                </p>
            </div>
            <div style="border: 1px solid var(--color-border); border-radius: var(--radius-md); padding: var(--space-4); background: var(--color-surface-subtle);">
                <div style="font-weight: 700; color: var(--color-brand-700); margin-bottom: var(--space-1);">Tahap 2: Kecamatan</div>
                <p style="font-size: var(--font-size-sm); color: var(--color-ink-muted); margin: 0;">
                    Operator kecamatan memvalidasi kelayakan berkas di tingkat wilayah kecamatan.
                </p>
            </div>
            <div style="border: 1px solid var(--color-border); border-radius: var(--radius-md); padding: var(--space-4); background: var(--color-surface-subtle);">
                <div style="font-weight: 700; color: var(--color-brand-700); margin-bottom: var(--space-1);">Tahap 3: Dispora (Final)</div>
                <p style="font-size: var(--font-size-sm); color: var(--color-ink-muted); margin: 0;">
                    Dispora Kabupaten Muara Enim mengesahkan profil dan memasukkan pemuda ke rekap resmi.
                </p>
            </div>
        </div>
    </div>

    {{-- FAQ / Bantuan --}}
    <div class="card" style="padding: var(--space-6);">
        <h2 class="text-h2" style="color: var(--color-brand-800); margin-bottom: var(--space-4);">
            3. Pertanyaan yang Sering Diajukan (FAQ)
        </h2>
        <div style="display: flex; flex-direction: column; gap: var(--space-4);">
            <div>
                <h3 class="text-h3" style="color: var(--color-brand-900); margin-bottom: var(--space-1);">
                    Apakah data pribadi saya aman?
                </h3>
                <p class="text-body" style="color: var(--color-ink-muted); margin: 0;">
                    Ya. NIK Anda disimpan dalam bentuk terenkripsi standar industri (AES-256) dan tidak pernah ditampilkan secara utuh di halaman publik atau operator.
                </p>
            </div>
            <div>
                <h3 class="text-h3" style="color: var(--color-brand-900); margin-bottom: var(--space-1);">
                    Bagaimana jika pengajuan saya dikembalikan?
                </h3>
                <p class="text-body" style="color: var(--color-ink-muted); margin: 0;">
                    Jika dokumen buram atau kurang lengkap, verifikator akan menyertakan catatan revisi. Anda dapat masuk ke akun Anda, memperbaiki bagian yang diminta, dan mengirimkan kembali.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
