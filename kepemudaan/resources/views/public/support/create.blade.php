@extends('layouts.app')

@section('title', 'Pusat Bantuan Akun — Portal Kepemudaan Muara Enim')
@section('description', 'Layanan bantuan pemulihan akses akun, kendala masuk, lupa kontak, atau permohonan bantuan bagi pemuda dan operator')

@section('content')
<main id="konten-utama" style="max-width: 900px; margin: var(--space-8) auto; padding: 0 var(--space-4);">
    <div style="margin-bottom: var(--space-4);">
        <a href="{{ route('home') }}" class="btn-back">
            <x-icon name="arrow-left" size="14" />
            <span>Kembali ke Beranda</span>
        </a>
    </div>

    <div style="margin-bottom: var(--space-6); text-align: left;">
        <div style="display: inline-flex; align-items: center; gap: 0.5rem; background: rgba(11, 37, 69, 0.06); border: 1px solid rgba(11, 37, 69, 0.15); border-radius: 9999px; padding: 0.25rem 0.75rem; font-size: var(--font-size-xs); font-weight: 600; color: var(--color-brand-800); margin-bottom: var(--space-2);">
            <x-icon name="shield-check" size="14" />
            <span>Layanan Resmi Bantuan Pengguna (FR-17)</span>
        </div>
        <h1 class="text-h1" style="color: var(--color-brand-900); margin-bottom: var(--space-2); font-size: 1.875rem;">
            Pusat Bantuan Akun & Akses
        </h1>
        <p class="text-body" style="color: var(--color-ink-muted); margin: 0; max-width: 680px;">
            Mengalami kendala masuk, lupa nama pengguna, pergantian email/nomor kontak, atau kesulitan mengakses akun? Kirimkan permohonan bantuan di bawah ini. Petugas Dispora akan melakukan verifikasi identitas resmi dan menghubungi Anda.
        </p>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 340px; gap: var(--space-6); align-items: flex-start;" class="responsive-two-col">
        {{-- Formulir Permohonan Bantuan --}}
        <div class="card" style="padding: var(--space-6); border: 1px solid var(--color-border); box-shadow: var(--shadow-sm);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-4); border-bottom: 1px solid var(--color-border); padding-bottom: var(--space-3);">
                <h2 class="text-h2" style="font-size: 1.125rem; color: var(--color-brand-900); margin: 0;">
                    Formulir Permintaan Bantuan
                </h2>
                <a href="{{ route('support.status') }}" style="font-size: var(--font-size-xs); color: var(--color-brand-600); text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.25rem;">
                    <span>Cek Status Tiket</span>
                    <x-icon name="arrow-right" size="12" />
                </a>
            </div>

            @if($errors->any())
                <div style="background: #fef2f2; border: 1px solid #fecaca; border-radius: var(--radius-sm); padding: var(--space-3) var(--space-4); margin-bottom: var(--space-4); color: #991b1b; font-size: var(--font-size-sm);">
                    <ul style="margin: 0; padding-left: var(--space-4);">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('support.store') }}">
                @csrf

                <div style="margin-bottom: var(--space-4);">
                    <label for="issue_type" class="form-label" style="display: block; font-weight: 600; margin-bottom: var(--space-1); font-size: var(--font-size-sm);">
                        Jenis Masalah / Kendala <span style="color: #dc2626;">*</span>
                    </label>
                    <select id="issue_type" name="issue_type" required
                        class="form-control" style="width: 100%; padding: 0.625rem 0.75rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: var(--font-size-sm); background: #fff;">
                        <option value="">-- Pilih Jenis Kendala --</option>
                        @foreach(\App\Models\SupportRequest::ISSUE_TYPES as $val => $lbl)
                            <option value="{{ $val }}" {{ old('issue_type') === $val ? 'selected' : '' }}>
                                {{ $lbl }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div style="margin-bottom: var(--space-4);">
                    <label for="applicant_name" class="form-label" style="display: block; font-weight: 600; margin-bottom: var(--space-1); font-size: var(--font-size-sm);">
                        Nama Lengkap Pemohon <span style="color: #dc2626;">*</span>
                    </label>
                    <input type="text" id="applicant_name" name="applicant_name" value="{{ old('applicant_name') }}" required
                        class="form-control" style="width: 100%; padding: 0.625rem 0.75rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: var(--font-size-sm);"
                        placeholder="Nama lengkap sesuai KTP / Akun">
                </div>

                <div style="margin-bottom: var(--space-4);">
                    <label for="region_or_organization" class="form-label" style="display: block; font-weight: 600; margin-bottom: var(--space-1); font-size: var(--font-size-sm);">
                        Kecamatan / Desa / Nama Organisasi (OKP)
                    </label>
                    <input type="text" id="region_or_organization" name="region_or_organization" value="{{ old('region_or_organization') }}"
                        class="form-control" style="width: 100%; padding: 0.625rem 0.75rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: var(--font-size-sm);"
                        placeholder="Contoh: Kec. Muara Enim / Desa Pasar I / Karang Taruna">
                </div>

                <div style="display: grid; grid-template-columns: 140px 1fr; gap: var(--space-2); margin-bottom: var(--space-4);">
                    <div>
                        <label for="contact_channel" class="form-label" style="display: block; font-weight: 600; margin-bottom: var(--space-1); font-size: var(--font-size-sm);">
                            Saluran Kontak <span style="color: #dc2626;">*</span>
                        </label>
                        <select id="contact_channel" name="contact_channel" required
                            class="form-control" style="width: 100%; padding: 0.625rem 0.75rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: var(--font-size-sm); background: #fff;">
                            <option value="email" {{ old('contact_channel') === 'email' ? 'selected' : '' }}>Email</option>
                            <option value="phone" {{ old('contact_channel') === 'phone' ? 'selected' : '' }}>No. WhatsApp / HP</option>
                        </select>
                    </div>
                    <div>
                        <label for="contact_value" class="form-label" style="display: block; font-weight: 600; margin-bottom: var(--space-1); font-size: var(--font-size-sm);">
                            Alamat Email / Nomor HP Aktif <span style="color: #dc2626;">*</span>
                        </label>
                        <input type="text" id="contact_value" name="contact_value" value="{{ old('contact_value') }}" required
                            class="form-control" style="width: 100%; padding: 0.625rem 0.75rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: var(--font-size-sm);"
                            placeholder="nama@email.com atau 0812xxxxxxxx">
                    </div>
                </div>

                <div style="margin-bottom: var(--space-4);">
                    <label for="description" class="form-label" style="display: block; font-weight: 600; margin-bottom: var(--space-1); font-size: var(--font-size-sm);">
                        Penjelasan Kendala Akun <span style="color: #dc2626;">*</span>
                    </label>
                    <textarea id="description" name="description" rows="4" required
                        class="form-control" style="width: 100%; padding: 0.625rem 0.75rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: var(--font-size-sm); resize: vertical;"
                        placeholder="Jelaskan secara singkat kendala akun yang dihadapi...">{{ old('description') }}</textarea>
                </div>

                <div style="background: #f8fafc; border: 1px solid var(--color-border); border-radius: var(--radius-sm); padding: var(--space-3) var(--space-4); margin-bottom: var(--space-6); font-size: var(--font-size-xs); color: var(--color-ink-muted); display: flex; gap: var(--space-2); align-items: flex-start;">
                    <x-icon name="info" size="16" style="color: var(--color-brand-600); flex-shrink: 0; margin-top: 2px;" />
                    <div>
                        <strong>Pemberitahuan Privasi (FR-17):</strong> Jangan mencantumkan NIK atau dokumen pribadi pada formulir publik ini. Petugas verifikasi Dispora akan menghubungi kontak di atas untuk prosedur verifikasi identitas resmi sebelum reset akses atau pembaruan kontak dilakukan.
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.75rem; justify-content: center; font-weight: 600;">
                    <x-icon name="send" size="16" />
                    <span>Kirim Permintaan Bantuan</span>
                </button>
            </form>
        </div>

        {{-- Panel Informasi Jam Layanan & Prosedur --}}
        <div>
            <div class="card" style="padding: var(--space-5); border: 1px solid var(--color-border); margin-bottom: var(--space-4);">
                <div style="display: flex; align-items: center; gap: var(--space-2); margin-bottom: var(--space-3); color: var(--color-brand-900);">
                    <x-icon name="clock" size="18" />
                    <h3 style="font-size: var(--font-size-md); font-weight: 700; margin: 0;">Jam Layanan Administrator</h3>
                </div>
                <div style="font-size: var(--font-size-sm); color: var(--color-ink); line-height: 1.6;">
                    <p style="margin: 0 0 var(--space-2) 0;"><strong>Senin – Kamis:</strong> 08.00 – 16.00 WIB</p>
                    <p style="margin: 0 0 var(--space-2) 0;"><strong>Jumat:</strong> 08.00 – 16.30 WIB</p>
                    <p style="margin: 0; color: var(--color-ink-muted); font-size: var(--font-size-xs);">Sabtu, Minggu & Hari Libur Nasional: Tutup</p>
                </div>
            </div>

            <div class="card" style="padding: var(--space-5); border: 1px solid var(--color-border); margin-bottom: var(--space-4);">
                <div style="display: flex; align-items: center; gap: var(--space-2); margin-bottom: var(--space-3); color: var(--color-brand-900);">
                    <x-icon name="landmark" size="18" />
                    <h3 style="font-size: var(--font-size-md); font-weight: 700; margin: 0;">Lokasi Kantor Dispora</h3>
                </div>
                <div style="font-size: var(--font-size-sm); color: var(--color-ink); line-height: 1.6;">
                    <p style="margin: 0 0 var(--space-2) 0; font-weight: 600;">Bidang Pengembangan Pemuda</p>
                    <p style="margin: 0; color: var(--color-ink-muted); font-size: var(--font-size-xs);">
                        Dinas Kepemudaan dan Olahraga Kabupaten Muara Enim<br>
                        Jl. Mayor Tjik Agus Kiemas, Kawasan Islamic Center, Muara Enim, Sumatera Selatan
                    </p>
                </div>
            </div>

            <div class="card" style="padding: var(--space-5); background: #f8fafc; border: 1px solid var(--color-border);">
                <div style="display: flex; align-items: center; gap: var(--space-2); margin-bottom: var(--space-2); color: var(--color-brand-800);">
                    <x-icon name="search" size="16" />
                    <h4 style="font-size: var(--font-size-sm); font-weight: 700; margin: 0;">Sudah Punya Kode Tiket?</h4>
                </div>
                <p style="font-size: var(--font-size-xs); color: var(--color-ink-muted); margin-bottom: var(--space-3);">
                    Pantau tahapan verifikasi atau hasil penyelesaian kendala akun Anda secara mandiri.
                </p>
                <a href="{{ route('support.status') }}" class="btn btn-secondary" style="width: 100%; justify-content: center; font-size: var(--font-size-xs); padding: 0.5rem;">
                    <span>Periksa Status Tiket Saya</span>
                </a>
            </div>
        </div>
    </div>
</main>
@endsection

