@extends('layouts.app')

@section('title', 'Daftar Pemuda')
@section('description', 'Daftar akun Pemuda di Portal Kepemudaan Muara Enim')

@section('content')
<div x-data="registerNikModal()" style="padding:var(--space-8) var(--space-4);display:flex;justify-content:center;">
    <div style="width:100%;max-width:520px;">

        {{-- Tombol Kembali --}}
        <div style="margin-bottom: var(--space-4);">
            <a href="{{ route('home') }}" class="btn-back">
                <x-icon name="arrow-left" size="14" />
                <span>Kembali ke Beranda</span>
            </a>
        </div>

        {{-- Judul --}}
        <div style="text-align:center;margin-bottom:var(--space-6);">
            <div style="width:56px;height:56px;background:var(--color-brand-700);border-radius:var(--radius-md);display:flex;align-items:center;justify-content:center;margin:0 auto var(--space-4);">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <line x1="19" y1="8" x2="19" y2="14"/>
                    <line x1="22" y1="11" x2="16" y2="11"/>
                </svg>
            </div>
            <h1 class="text-h1" style="color:var(--color-brand-900);margin-bottom:var(--space-1)">Pendaftaran Pemuda</h1>
            <p class="text-body" style="color:var(--color-ink-muted)">
                Untuk warga Kabupaten Muara Enim usia 16–30 tahun
            </p>
        </div>

        {{-- Banner Bantuan Cek NIK Mandiri --}}
        <div style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: var(--radius-sm); padding: var(--space-3) var(--space-4); margin-bottom: var(--space-4); display: flex; align-items: center; justify-content: space-between; gap: var(--space-3); flex-wrap: wrap;">
            <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.875rem; color: #1e40af;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <span>Ingin memeriksa status NIK terlebih dahulu?</span>
            </div>
            <button type="button" @click="openModal()" class="btn btn-secondary btn-sm" style="font-size: 0.8125rem; font-weight: 600; padding: 0.25rem 0.75rem;">
                Cek NIK di Sini
            </button>
        </div>

        {{-- Info syarat --}}
        <div style="background:var(--color-info-bg);border:1px solid #bcd4f0;border-radius:var(--radius-sm);padding:var(--space-4);margin-bottom:var(--space-6);display:flex;gap:var(--space-3);color:var(--color-info-fg);">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:2px" aria-hidden="true">
                <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            <p class="text-body-sm">
                Pendaftaran baru untuk <strong>usia 16–30 tahun</strong>.
                Setelah mendaftar, Anda perlu melengkapi profil dan mengunggah bukti identitas sebelum mengirim pengajuan.
            </p>
        </div>

        {{-- Form Registrasi --}}
        <div class="card">
            <div class="card-body">
                {{-- Ringkasan error --}}
                @if($errors->any())
                    <div role="alert" aria-live="polite" style="background:var(--color-danger-bg);border:1px solid #f0b8b9;border-radius:var(--radius-sm);padding:var(--space-3) var(--space-4);margin-bottom:var(--space-5);">
                        <p style="color:var(--color-danger-fg);font-weight:600;margin-bottom:var(--space-2);font-size:.9375rem;">
                            Terdapat kesalahan pada isian berikut:
                        </p>
                        <ul style="color:var(--color-danger-fg);font-size:.875rem;list-style:disc;padding-left:1.25rem;display:flex;flex-direction:column;gap:.25rem;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if($errors->has('general'))
                    <div role="alert" style="background:var(--color-warning-bg);border:1px solid #e0c070;border-radius:var(--radius-sm);padding:var(--space-3) var(--space-4);margin-bottom:var(--space-5);color:var(--color-warning-fg);font-size:.9375rem;">
                        {{ $errors->first('general') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" novalidate>
                    @csrf

                    {{-- Nama Lengkap --}}
                    <div class="form-group" style="margin-bottom:var(--space-4);">
                        <label for="name" class="form-label">
                            Nama Lengkap
                            <span class="form-required">(wajib)</span>
                        </label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                            value="{{ old('name') }}"
                            autocomplete="name"
                            required
                            maxlength="200"
                            aria-describedby="{{ $errors->has('name') ? 'name-error' : '' }}"
                        >
                        @error('name')
                            <div class="form-error" id="name-error" role="alert">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Username --}}
                    <div class="form-group" style="margin-bottom:var(--space-4);">
                        <label for="username" class="form-label">
                            Nama Pengguna
                            <span class="form-required">(wajib)</span>
                        </label>
                        <input
                            type="text"
                            id="username"
                            name="username"
                            class="form-control {{ $errors->has('username') ? 'is-invalid' : '' }}"
                            value="{{ old('username') }}"
                            autocomplete="username"
                            autocapitalize="none"
                            spellcheck="false"
                            required
                            maxlength="50"
                            pattern="[a-zA-Z0-9_\-]+"
                            aria-describedby="username-help {{ $errors->has('username') ? 'username-error' : '' }}"
                        >
                        <p class="form-help" id="username-help">
                            Huruf, angka, tanda hubung, dan garis bawah. Digunakan untuk masuk.
                        </p>
                        @error('username')
                            <div class="form-error" id="username-error" role="alert">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- NIK --}}
                    <div class="form-group" style="margin-bottom:var(--space-4);">
                        <label for="nik" class="form-label">
                            Nomor Induk Kependudukan (NIK)
                            <span class="form-required">(wajib)</span>
                        </label>
                        <input
                            type="text"
                            id="nik"
                            name="nik"
                            class="form-control {{ $errors->has('nik') ? 'is-invalid' : '' }}"
                            inputmode="numeric"
                            maxlength="16"
                            pattern="\d{16}"
                            autocomplete="off"
                            spellcheck="false"
                            required
                            aria-describedby="nik-help nik-count {{ $errors->has('nik') ? 'nik-error' : '' }}"
                            oninput="document.getElementById('nik-count').textContent = this.value.length + ' / 16'"
                        >
                        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-top:.25rem;">
                            <p class="form-help" id="nik-help" style="margin-top:0;">
                                16 digit angka. NIK tidak ditampilkan di URL atau log sistem.
                            </p>
                            <span class="char-count" id="nik-count" aria-live="polite">0 / 16</span>
                        </div>
                        @error('nik')
                            <div class="form-error" id="nik-error" role="alert">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Tanggal Lahir --}}
                    <div class="form-group" style="margin-bottom:var(--space-4);">
                        <label for="birth_date" class="form-label">
                            Tanggal Lahir
                            <span class="form-required">(wajib)</span>
                        </label>
                        <input
                            type="date"
                            id="birth_date"
                            name="birth_date"
                            class="form-control {{ $errors->has('birth_date') ? 'is-invalid' : '' }}"
                            value="{{ old('birth_date') }}"
                            autocomplete="bday"
                            required
                            max="{{ now()->subYears(16)->format('Y-m-d') }}"
                            min="{{ now()->subYears(30)->format('Y-m-d') }}"
                            aria-describedby="birth-date-help {{ $errors->has('birth_date') ? 'birth-date-error' : '' }}"
                        >
                        <p class="form-help" id="birth-date-help">
                            Umur akan dihitung otomatis dari tanggal lahir, bukan dari NIK.
                        </p>
                        @error('birth_date')
                            <div class="form-error" id="birth-date-error" role="alert">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Jenis Kelamin --}}
                    <div class="form-group" style="margin-bottom:var(--space-4);">
                        <fieldset>
                            <legend class="form-label" style="display:block;margin-bottom:var(--space-2);">
                                Jenis Kelamin
                                <span class="form-required">(wajib)</span>
                            </legend>
                            <div style="display:flex;gap:var(--space-6);">
                                <label style="display:flex;align-items:center;gap:var(--space-2);cursor:pointer;font-size:.9375rem;">
                                    <input type="radio" name="gender" value="L" {{ old('gender') === 'L' ? 'checked' : '' }} required style="width:18px;height:18px;accent-color:var(--color-brand-700);">
                                    Laki-laki
                                </label>
                                <label style="display:flex;align-items:center;gap:var(--space-2);cursor:pointer;font-size:.9375rem;">
                                    <input type="radio" name="gender" value="P" {{ old('gender') === 'P' ? 'checked' : '' }} required style="width:18px;height:18px;accent-color:var(--color-brand-700);">
                                    Perempuan
                                </label>
                            </div>
                        </fieldset>
                        @error('gender')
                            <div class="form-error" role="alert">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Kata Sandi --}}
                    <div class="form-group" style="margin-bottom:var(--space-4);">
                        <label for="password" class="form-label">
                            Kata Sandi
                            <span class="form-required">(wajib)</span>
                        </label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}"
                            autocomplete="new-password"
                            required
                            minlength="8"
                            aria-describedby="password-help {{ $errors->has('password') ? 'password-error' : '' }}"
                        >
                        <p class="form-help" id="password-help">
                            Minimal 8 karakter. Gunakan kombinasi huruf dan angka untuk keamanan lebih baik.
                        </p>
                        @error('password')
                            <div class="form-error" id="password-error" role="alert">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Konfirmasi Kata Sandi --}}
                    <div class="form-group" style="margin-bottom:var(--space-6);">
                        <label for="password_confirmation" class="form-label">
                            Konfirmasi Kata Sandi
                            <span class="form-required">(wajib)</span>
                        </label>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            class="form-control"
                            autocomplete="new-password"
                            required
                        >
                    </div>

                    <button type="submit" class="btn btn-primary" style="width:100%;">
                        Buat Akun dan Lanjutkan
                    </button>
                </form>
            </div>

            <div class="card-footer" style="text-align:center;">
                <p class="text-body-sm" style="color:var(--color-ink-muted);">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" style="color:var(--color-info-fg);font-weight:500;">Masuk di sini</a>
                </p>
            </div>
        </div>

    </div>

    {{-- ================================================================
         POP-UP MODAL CEK NIK PRA-PENDAFTARAN
         ================================================================ --}}
    <div x-show="showModal" 
         x-cloak 
         class="modal-backdrop"
         style="position: fixed; inset: 0; background: rgba(11, 37, 69, 0.75); z-index: 1000; backdrop-filter: blur(4px); display: flex; align-items: center; justify-content: center; padding: 1rem;"
         @keydown.escape.window="closeModal()">
        
        <div class="modal" 
             @click.outside="closeModal()" 
             style="max-width: 480px; width: 100%; background: #FFFFFF; border-radius: var(--radius-lg); box-shadow: var(--shadow-overlay); overflow: hidden; border: 1px solid var(--color-border);">
            
            {{-- Header Pop-up --}}
            <div style="background: var(--color-brand-900); color: #FFFFFF; padding: var(--space-4) var(--space-5); border-bottom: 2px solid var(--color-accent-400); display: flex; align-items: center; justify-content: space-between;">
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <x-icon name="search" size="18" class="text-amber-400" />
                    <h2 style="font-size: 1rem; font-weight: 700; margin: 0; color: #FFFFFF;">
                        Cek NIK Pra-Pendaftaran
                    </h2>
                </div>
                <button type="button" 
                        @click="closeModal()" 
                        aria-label="Tutup modal"
                        style="background: transparent; border: none; color: rgba(255, 255, 255, 0.85); font-size: 1.25rem; cursor: pointer; padding: 0.25rem; line-height: 1; border-radius: var(--radius-sm); display: flex; align-items: center; justify-content: center;">
                    <x-icon name="x" size="18" />
                </button>
            </div>

            {{-- Body Pop-up --}}
            <div style="padding: var(--space-5);">
                <p class="text-body-sm" style="color: var(--color-ink-muted); margin-bottom: var(--space-4); line-height: 1.5;">
                    Sebelum mendaftar, periksa NIK Anda terlebih dahulu untuk memastikan status akun di sistem.
                </p>

                {{-- FORM INPUT POPUP --}}
                <div x-show="!checkResult">
                    {{-- Input NIK --}}
                    <div style="margin-bottom: var(--space-4);">
                        <label for="check_nik" class="form-label" style="font-weight: 600; font-size: 0.875rem;">
                            Nomor Induk Kependudukan (NIK) <span style="color: var(--color-danger-fg);">*</span>
                        </label>
                        <input type="text" 
                               id="check_nik" 
                               x-model="checkNikValue" 
                               inputmode="numeric" 
                               maxlength="16" 
                               class="form-control" 
                               placeholder="16 digit angka NIK"
                               style="letter-spacing: 0.05em; font-family: monospace; font-size: 1.05rem;"
                               :disabled="checking"
                               @keydown.enter.prevent="performCheck()">
                        <div style="display: flex; justify-content: space-between; font-size: 0.75rem; color: var(--color-ink-muted); margin-top: 0.25rem;">
                            <span>Sesuai KTP / KK / KIA</span>
                            <span x-text="(checkNikValue ? checkNikValue.length : 0) + ' / 16'"></span>
                        </div>
                    </div>

                    {{-- Input Tanggal Lahir --}}
                    <div style="margin-bottom: var(--space-4);">
                        <label for="check_birth_date" class="form-label" style="font-weight: 600; font-size: 0.875rem;">
                            Tanggal Lahir <span style="color: var(--color-danger-fg);">*</span>
                        </label>
                        <input type="date" 
                               id="check_birth_date" 
                               x-model="checkBirthDateValue" 
                               class="form-control"
                               :disabled="checking"
                               @keydown.enter.prevent="performCheck()">
                        <p style="font-size: 0.75rem; color: var(--color-ink-muted); margin-top: 0.25rem;">
                            Digunakan untuk verifikasi usia 16–30 tahun
                        </p>
                    </div>

                    {{-- Alert Pesan Error Validasi --}}
                    <div x-show="checkError" 
                         x-cloak 
                         style="background: var(--color-danger-bg); color: var(--color-danger-fg); border: 1px solid #f0b8b9; padding: var(--space-3); border-radius: var(--radius-sm); font-size: 0.875rem; margin-bottom: var(--space-4); display: flex; align-items: center; gap: 0.5rem;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        <span x-text="checkError"></span>
                    </div>

                    <div style="margin-top: var(--space-5);">
                        <button type="button" 
                                @click="performCheck()" 
                                :disabled="checking" 
                                class="btn btn-primary" 
                                style="width: 100%; justify-content: center; font-weight: 600;">
                            <span x-show="!checking">Periksa NIK Saya &rarr;</span>
                            <span x-show="checking" x-cloak>Memeriksa Status NIK...</span>
                        </button>
                    </div>

                    <div style="text-align: center; margin-top: var(--space-4);">
                        <button type="button" 
                                @click="closeModal()" 
                                style="background: none; border: none; color: var(--color-ink-muted); font-size: 0.8125rem; text-decoration: underline; cursor: pointer;">
                            Lewati dan isi formulir langsung
                        </button>
                    </div>
                </div>

                {{-- TAMPILAN HASIL PEMERIKSAAN --}}
                <div x-show="checkResult" x-cloak>
                    {{-- KASUS 1: AKUN SUDAH TERDAFTAR (registered_claimed) --}}
                    <div x-show="checkResult && checkResult.status === 'registered_claimed'">
                        <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: var(--radius-md); padding: var(--space-5); text-align: center;">
                            <div style="width: 44px; height: 44px; border-radius: var(--radius-sm); background: #15803d; color: #fff; display: flex; align-items: center; justify-content: center; margin: 0 auto var(--space-3);">
                                <x-icon name="check-circle" size="24" />
                            </div>
                            <h3 style="color: #15803d; font-size: 1.1rem; font-weight: 700; margin-bottom: var(--space-2);">
                                Akun Anda Sudah Terdaftar
                            </h3>
                            <p style="color: var(--color-ink); font-size: 0.875rem; line-height: 1.5; margin-bottom: var(--space-4);">
                                NIK Anda sudah terdaftar dan akun Anda sudah aktif di Portal Kepemudaan.
                                Mengalihkan otomatis ke halaman login dalam 
                                <strong style="color: #15803d;" x-text="redirectCountdown">3</strong> detik...
                            </p>
                            <a href="{{ route('login') }}" class="btn btn-primary" style="width: 100%; justify-content: center; font-weight: 600;">
                                Masuk ke Akun Sekarang &rarr;
                            </a>
                        </div>
                    </div>

                    {{-- KASUS 2: PENDAFTARAN SEDANG PENDING (registered_pending) --}}
                    <div x-show="checkResult && checkResult.status === 'registered_pending'">
                        <div style="background: #fffbeb; border: 1px solid #fde68a; border-radius: var(--radius-md); padding: var(--space-5); text-align: center;">
                            <div style="width: 44px; height: 44px; border-radius: var(--radius-sm); background: #b45309; color: #fff; display: flex; align-items: center; justify-content: center; margin: 0 auto var(--space-3);">
                                <x-icon name="clock" size="24" />
                            </div>
                            <h3 style="color: #b45309; font-size: 1.1rem; font-weight: 700; margin-bottom: var(--space-2);">
                                Pendaftaran Sedang Diverifikasi
                            </h3>
                            <p style="color: var(--color-ink); font-size: 0.875rem; line-height: 1.5; margin-bottom: var(--space-4);">
                                NIK Anda sudah terdaftar dan saat ini sedang dalam proses verifikasi oleh petugas.
                                Mengalihkan otomatis ke halaman login dalam 
                                <strong style="color: #b45309;" x-text="redirectCountdown">3</strong> detik untuk memantau status...
                            </p>
                            <a href="{{ route('login') }}" class="btn btn-primary" style="width: 100%; justify-content: center; font-weight: 600;">
                                Masuk ke Akun Sekarang &rarr;
                            </a>
                        </div>
                    </div>

                    {{-- KASUS 3: DATA ADA DI SISTEM TAPI BELUM PUNYA AKUN (registered_unclaimed) --}}
                    <div x-show="checkResult && checkResult.status === 'registered_unclaimed'">
                        <div style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: var(--radius-md); padding: var(--space-5); text-align: center;">
                            <div style="width: 44px; height: 44px; border-radius: var(--radius-sm); background: #1d4ed8; color: #fff; display: flex; align-items: center; justify-content: center; margin: 0 auto var(--space-3);">
                                <x-icon name="shield-check" size="24" />
                            </div>
                            <h3 style="color: #1d4ed8; font-size: 1.1rem; font-weight: 700; margin-bottom: var(--space-2);">
                                Data Profil Ditemukan
                            </h3>
                            <p style="color: var(--color-ink); font-size: 0.875rem; line-height: 1.5; margin-bottom: var(--space-4);">
                                Data NIK Anda sudah tercatat oleh petugas/operator desa, namun belum memiliki akun login mandiri. Silakan ajukan klaim profil.
                            </p>
                            <a :href="'{{ route('nik.claim.form') }}?nik=' + checkNikValue + '&birth_date=' + checkBirthDateValue" 
                               class="btn btn-primary" 
                               style="width: 100%; justify-content: center; font-weight: 600;">
                                Klaim Akun Profil Sekarang &rarr;
                            </a>
                        </div>
                    </div>

                    {{-- KASUS 4: NIK BELUM TERDAFTAR (not_found) -> SIAP DAFTAR --}}
                    <div x-show="checkResult && checkResult.status === 'not_found'">
                        <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: var(--radius-md); padding: var(--space-5); text-align: center;">
                            <div style="width: 44px; height: 44px; border-radius: var(--radius-sm); background: #15803d; color: #fff; display: flex; align-items: center; justify-content: center; margin: 0 auto var(--space-3);">
                                <x-icon name="sparkles" size="24" />
                            </div>
                            <h3 style="color: #15803d; font-size: 1.1rem; font-weight: 700; margin-bottom: var(--space-2);">
                                NIK Siap untuk Didaftarkan
                            </h3>
                            <p style="color: var(--color-ink); font-size: 0.875rem; line-height: 1.5; margin-bottom: var(--space-4);">
                                NIK Anda belum terdaftar di sistem. Silakan lanjutkan pengisian formulir pendaftaran. NIK dan tanggal lahir Anda akan otomatis disalin ke formulir.
                            </p>
                            <button type="button" 
                                    @click="proceedToRegistration()" 
                                    class="btn btn-accent btn-lg" 
                                    style="width: 100%; justify-content: center; font-weight: 700;">
                                Lanjutkan Pengisian Formulir &rarr;
                            </button>
                        </div>
                    </div>

                    {{-- KASUS 5: USIA MELEBIHI 30 TAHUN (registered_age_archived) --}}
                    <div x-show="checkResult && checkResult.status === 'registered_age_archived'">
                        <div style="background: #fef2f2; border: 1px solid #fecaca; border-radius: var(--radius-md); padding: var(--space-5); text-align: center;">
                            <div style="width: 44px; height: 44px; border-radius: var(--radius-sm); background: #b91c1c; color: #fff; display: flex; align-items: center; justify-content: center; margin: 0 auto var(--space-3);">
                                <x-icon name="alert-triangle" size="24" />
                            </div>
                            <h3 style="color: #b91c1c; font-size: 1.1rem; font-weight: 700; margin-bottom: var(--space-2);">
                                Usia Melewati Batas Syarat
                            </h3>
                            <p style="color: var(--color-ink); font-size: 0.875rem; line-height: 1.5; margin-bottom: var(--space-4);">
                                Berdasarkan tanggal lahir yang dimasukkan, usia Anda telah melewati batas ketentuan kepemudaan (maksimal 30 tahun) sesuai UU No. 40 Tahun 2009.
                            </p>
                            <button type="button" @click="checkResult = null" class="btn btn-secondary" style="width: 100%; justify-content: center;">
                                Coba NIK Lain
                            </button>
                        </div>
                    </div>

                    {{-- Tombol Cek Ulang jika ingin ganti NIK --}}
                    <div style="text-align: center; margin-top: var(--space-4);" x-show="checkResult && checkResult.status !== 'registered_claimed' && checkResult.status !== 'registered_pending'">
                        <button type="button" 
                                @click="checkResult = null; checkError = '';" 
                                style="background: none; border: none; color: var(--color-brand-700); font-size: 0.8125rem; text-decoration: underline; cursor: pointer;">
                            &larr; Periksa NIK yang lain
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function registerNikModal() {
    return {
        showModal: {{ $errors->any() ? 'false' : 'true' }},
        checking: false,
        checkNikValue: '',
        checkBirthDateValue: '',
        checkError: '',
        checkResult: null,
        redirectCountdown: 3,
        redirectTimer: null,

        openModal() {
            this.showModal = true;
            this.checkResult = null;
            this.checkError = '';
            if (this.redirectTimer) clearInterval(this.redirectTimer);
        },

        closeModal() {
            this.showModal = false;
            if (this.redirectTimer) clearInterval(this.redirectTimer);
        },

        async performCheck() {
            this.checkError = '';
            this.checkResult = null;

            // Validasi client-side
            if (!this.checkNikValue || this.checkNikValue.length !== 16 || !/^\d{16}$/.test(this.checkNikValue)) {
                this.checkError = 'NIK harus berupa 16 digit angka.';
                return;
            }

            if (!this.checkBirthDateValue) {
                this.checkError = 'Tanggal lahir wajib diisi.';
                return;
            }

            this.checking = true;

            try {
                const response = await fetch('{{ route('api.v1.nik.check') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        nik: this.checkNikValue,
                        birth_date: this.checkBirthDateValue
                    })
                });

                const data = await response.json();

                if (!response.ok && response.status !== 429) {
                    this.checkError = data.message || 'Terjadi kesalahan saat memeriksa NIK. Silakan coba lagi.';
                    this.checking = false;
                    return;
                }

                this.checkResult = data;

                // Jika akun sudah terdaftar, otomatis arahkan ke login!
                if (data.status === 'registered_claimed' || data.status === 'registered_pending') {
                    this.redirectCountdown = 3;
                    this.redirectTimer = setInterval(() => {
                        this.redirectCountdown--;
                        if (this.redirectCountdown <= 0) {
                            clearInterval(this.redirectTimer);
                            window.location.href = "{{ route('login') }}";
                        }
                    }, 1000);
                }
            } catch (err) {
                this.checkError = 'Koneksi ke server gagal. Silakan periksa jaringan Anda.';
            } finally {
                this.checking = false;
            }
        },

        proceedToRegistration() {
            const nikInput = document.getElementById('nik');
            const birthDateInput = document.getElementById('birth_date');
            const nikCount = document.getElementById('nik-count');

            if (nikInput) {
                nikInput.value = this.checkNikValue;
                if (nikCount) {
                    nikCount.textContent = this.checkNikValue.length + ' / 16';
                }
            }
            if (birthDateInput) {
                birthDateInput.value = this.checkBirthDateValue;
            }

            this.closeModal();

            setTimeout(() => {
                const nameInput = document.getElementById('name');
                if (nameInput) nameInput.focus();
            }, 100);
        }
    };
}
</script>
@endsection
