@extends('layouts.app')

@section('title', 'Cek Status NIK')
@section('description', 'Periksa apakah NIK Anda sudah terdaftar di Portal Kepemudaan Dispora Muara Enim sebelum melakukan pendaftaran')

@section('content')
<div style="max-width: 680px; margin: var(--space-8) auto; padding: 0 var(--space-4);"
     x-data="nikCheck()"
     x-init="init()">

    {{-- Tombol Kembali --}}
    <div style="margin-bottom: var(--space-4);">
        <a href="{{ route('home') }}" class="btn-back">
            <x-icon name="arrow-left" size="14" />
            <span>Kembali ke Beranda</span>
        </a>
    </div>

    {{-- Breadcrumb --}}
    <nav aria-label="Breadcrumb" style="font-size: var(--font-size-sm); color: var(--color-ink-muted); margin-bottom: var(--space-3);">
        <a href="{{ route('home') }}" style="color: var(--color-brand-600); text-decoration: none;">Beranda</a> /
        <span>Cek NIK</span>
    </nav>

    <div style="margin-bottom: var(--space-6);">
        <h1 class="text-h1" style="color: var(--color-brand-900); margin-bottom: var(--space-2);">
            Cek Status NIK
        </h1>
        <p class="text-body" style="color: var(--color-ink-muted);">
            Periksa apakah NIK Anda sudah terdaftar di sistem sebelum melakukan pendaftaran.
            Masukkan NIK dan tanggal lahir sesuai KTP.
        </p>
    </div>

    {{-- Peringatan privasi --}}
    <div style="display:flex; gap: var(--space-3); padding: var(--space-4); background: #eff6ff; border: 1px solid #bfdbfe; border-radius: var(--radius-md); margin-bottom: var(--space-6);">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="flex-shrink:0; margin-top:2px;">
            <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
        </svg>
        <p style="font-size: var(--font-size-sm); color: #1e40af; margin: 0; line-height: 1.6;">
            Sistem hanya menampilkan status generik. <strong>Data pribadi Anda tidak ditampilkan</strong> kepada siapapun.
            NIK Anda tidak disimpan dalam log pemeriksaan ini.
        </p>
    </div>

    {{-- Form Cek NIK --}}
    <div class="card" style="padding: var(--space-6); margin-bottom: var(--space-6);">
        <form @submit.prevent="submitCheck" novalidate>

            {{-- NIK --}}
            <div style="margin-bottom: var(--space-5);">
                <label
                    for="input-nik"
                    style="display:block; font-weight:600; margin-bottom: var(--space-2); color: var(--color-ink-dark);"
                >
                    Nomor Induk Kependudukan (NIK)
                    <span aria-hidden="true" style="color: var(--color-danger-fg);">*</span>
                </label>
                <input
                    id="input-nik"
                    type="text"
                    inputmode="numeric"
                    pattern="[0-9]{16}"
                    maxlength="16"
                    autocomplete="off"
                    x-model="form.nik"
                    :aria-invalid="errors.nik ? 'true' : 'false'"
                    :aria-describedby="errors.nik ? 'error-nik' : 'hint-nik'"
                    :disabled="loading"
                    class="form-control"
                    style="width:100%; font-size: 1.1rem; letter-spacing: .08em; font-family: monospace;"
                    placeholder="Masukkan 16 digit NIK"
                >
                <span id="hint-nik" style="display:block; font-size: var(--font-size-sm); color: var(--color-ink-muted); margin-top: var(--space-1);">
                    16 digit angka sesuai KTP
                </span>
                <span
                    id="error-nik"
                    role="alert"
                    x-show="errors.nik"
                    x-text="errors.nik"
                    style="display:block; font-size: var(--font-size-sm); color: var(--color-danger-fg); margin-top: var(--space-1);"
                ></span>
            </div>

            {{-- Tanggal Lahir --}}
            <div style="margin-bottom: var(--space-5);">
                <label
                    for="input-birth-date"
                    style="display:block; font-weight:600; margin-bottom: var(--space-2); color: var(--color-ink-dark);"
                >
                    Tanggal Lahir
                    <span aria-hidden="true" style="color: var(--color-danger-fg);">*</span>
                </label>
                <input
                    id="input-birth-date"
                    type="date"
                    x-model="form.birth_date"
                    :aria-invalid="errors.birth_date ? 'true' : 'false'"
                    :aria-describedby="errors.birth_date ? 'error-birth-date' : 'hint-birth-date'"
                    :disabled="loading"
                    :max="maxDate"
                    class="form-control"
                    style="width:100%;"
                >
                <span id="hint-birth-date" style="display:block; font-size: var(--font-size-sm); color: var(--color-ink-muted); margin-top: var(--space-1);">
                    Sesuai tanggal lahir di KTP / Kartu Keluarga
                </span>
                <span
                    id="error-birth-date"
                    role="alert"
                    x-show="errors.birth_date"
                    x-text="errors.birth_date"
                    style="display:block; font-size: var(--font-size-sm); color: var(--color-danger-fg); margin-top: var(--space-1);"
                ></span>
            </div>

            {{-- CAPTCHA placeholder (muncul setelah percobaan ke-3) --}}
            <div
                x-show="requiresCaptcha"
                style="margin-bottom: var(--space-5); padding: var(--space-4); background: #fffbeb; border: 1px solid #fcd34d; border-radius: var(--radius-md);"
                role="note"
                aria-live="polite"
            >
                <div style="display:flex; gap: var(--space-2); align-items:flex-start;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#b45309" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="flex-shrink:0; margin-top:2px;">
                        <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
                    </svg>
                    <div>
                        <p style="font-weight:600; color: #92400e; margin:0 0 var(--space-1) 0; font-size: var(--font-size-sm);">
                            Verifikasi CAPTCHA Diperlukan
                        </p>
                        <p style="color: #78350f; margin:0; font-size: var(--font-size-sm); line-height:1.5;">
                            Anda telah melakukan beberapa percobaan. Verifikasi CAPTCHA diperlukan untuk melanjutkan.
                            Silakan hubungi kantor Dispora Muara Enim jika Anda mengalami kesulitan.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Tombol submit --}}
            <button
                type="submit"
                class="btn btn-primary"
                style="width:100%; justify-content:center; gap: var(--space-2);"
                :disabled="loading || requiresCaptcha"
                :aria-busy="loading ? 'true' : 'false'"
            >
                <span x-show="loading" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="animation: spin 1s linear infinite;">
                        <path d="M21 12a9 9 0 1 1-6.219-8.56"/>
                    </svg>
                </span>
                <span x-text="loading ? 'Memeriksa...' : 'Cek Status NIK'"></span>
            </button>

            {{-- Counter percobaan --}}
            <p
                x-show="attemptCount > 0"
                style="text-align:center; font-size: var(--font-size-sm); color: var(--color-ink-muted); margin-top: var(--space-3);"
                aria-live="polite"
            >
                Percobaan: <span x-text="attemptCount"></span>/5 dalam 15 menit
            </p>
        </form>
    </div>

    {{-- Area Hasil --}}
    <div
        x-show="result !== null"
        x-transition
        id="hasil-cek-nik"
        role="region"
        aria-label="Hasil pemeriksaan NIK"
        aria-live="polite"
        style="margin-bottom: var(--space-6);"
    >
        {{-- Status: not_found --}}
        <div x-show="result && result.status === 'not_found'" class="card" style="padding: var(--space-5); border-left: 4px solid #6366f1;">
            <div style="display:flex; gap: var(--space-3); align-items:flex-start;">
                <div style="width:40px; height:40px; border-radius:50%; background:#ede9fe; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#6366f1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-h3" style="color: #4338ca; margin-bottom: var(--space-1);">NIK Belum Terdaftar</h2>
                    <p class="text-body" style="color: var(--color-ink); margin-bottom: var(--space-4);">
                        NIK ini belum ada dalam sistem kami. Anda dapat langsung melakukan pendaftaran baru.
                    </p>
                    <a href="{{ route('register') }}" class="btn btn-primary">
                        Daftar Sekarang
                    </a>
                </div>
            </div>
        </div>

        {{-- Status: registered_unclaimed --}}
        <div x-show="result && result.status === 'registered_unclaimed'" class="card" style="padding: var(--space-5); border-left: 4px solid #10b981;">
            <div style="display:flex; gap: var(--space-3); align-items:flex-start;">
                <div style="width:40px; height:40px; border-radius:50%; background:#d1fae5; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-h3" style="color: #065f46; margin-bottom: var(--space-1);">NIK Ditemukan — Belum Diklaim</h2>
                    <p class="text-body" style="color: var(--color-ink); margin-bottom: var(--space-4);">
                        NIK Anda sudah terdaftar dalam sistem Dispora, namun belum memiliki akun.
                        Ajukan klaim profil untuk menghubungkan NIK dengan akun Anda.
                    </p>
                    <a
                        :href="`{{ route('nik.claim.form') }}?nik=${encodeURIComponent(form.nik)}&birth_date=${encodeURIComponent(form.birth_date)}`"
                        class="btn btn-primary"
                    >
                        Ajukan Klaim Profil
                    </a>
                </div>
            </div>
        </div>

        {{-- Status: registered_claimed --}}
        <div x-show="result && result.status === 'registered_claimed'" class="card" style="padding: var(--space-5); border-left: 4px solid #3b82f6;">
            <div style="display:flex; gap: var(--space-3); align-items:flex-start;">
                <div style="width:40px; height:40px; border-radius:50%; background:#dbeafe; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-h3" style="color: #1e3a8a; margin-bottom: var(--space-1);">NIK Sudah Terdaftar & Aktif</h2>
                    <p class="text-body" style="color: var(--color-ink); margin-bottom: var(--space-4);">
                        NIK ini sudah terdaftar dan telah dihubungkan dengan akun aktif. Silakan masuk ke akun Anda.
                    </p>
                    <a href="{{ route('login') }}" class="btn btn-primary">
                        Masuk ke Akun
                    </a>
                </div>
            </div>
        </div>

        {{-- Status: registered_pending --}}
        <div x-show="result && result.status === 'registered_pending'" class="card" style="padding: var(--space-5); border-left: 4px solid #f59e0b;">
            <div style="display:flex; gap: var(--space-3); align-items:flex-start;">
                <div style="width:40px; height:40px; border-radius:50%; background:#fef3c7; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-h3" style="color: #78350f; margin-bottom: var(--space-1);">Sedang Dalam Proses Verifikasi</h2>
                    <p class="text-body" style="color: var(--color-ink); margin-bottom: 0;">
                        Pendaftaran Anda sedang diproses oleh tim verifikasi berjenjang. Silakan masuk ke akun Anda
                        untuk memantau status pengajuan.
                    </p>
                </div>
            </div>
        </div>

        {{-- Status: registered_age_archived --}}
        <div x-show="result && result.status === 'registered_age_archived'" class="card" style="padding: var(--space-5); border-left: 4px solid #6b7280;">
            <div style="display:flex; gap: var(--space-3); align-items:flex-start;">
                <div style="width:40px; height:40px; border-radius:50%; background:#f3f4f6; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#6b7280" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="21 8 21 21 3 21 3 8"/><rect x="1" y="3" width="22" height="5"/><line x1="10" y1="12" x2="14" y2="12"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-h3" style="color: #374151; margin-bottom: var(--space-1);">Data Diarsipkan</h2>
                    <p class="text-body" style="color: var(--color-ink); margin-bottom: 0;">
                        Data ini tidak memenuhi syarat kelayakan usia kepemudaan (16–30 tahun sesuai UU No. 40/2009).
                        Silakan hubungi kantor Dinas Kepemudaan dan Olahraga Muara Enim untuk informasi lebih lanjut.
                    </p>
                </div>
            </div>
        </div>

        {{-- Status: rate_limited --}}
        <div x-show="result && result.status === 'rate_limited'" class="card" style="padding: var(--space-5); border-left: 4px solid #ef4444;">
            <div style="display:flex; gap: var(--space-3); align-items:flex-start;">
                <div style="width:40px; height:40px; border-radius:50%; background:#fee2e2; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10"/><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-h3" style="color: #991b1b; margin-bottom: var(--space-1);">Terlalu Banyak Percobaan</h2>
                    <p class="text-body" style="color: var(--color-ink); margin-bottom: 0;" x-text="result ? result.message : ''"></p>
                </div>
            </div>
        </div>

        {{-- Status: invalid_format atau error lain --}}
        <div x-show="result && !['not_found','registered_unclaimed','registered_claimed','registered_pending','registered_age_archived','rate_limited'].includes(result.status)"
             class="card" style="padding: var(--space-5); border-left: 4px solid #ef4444;">
            <div style="display:flex; gap: var(--space-3); align-items:flex-start;">
                <div style="width:40px; height:40px; border-radius:50%; background:#fee2e2; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-h3" style="color: #991b1b; margin-bottom: var(--space-1);">Terjadi Kesalahan</h2>
                    <p class="text-body" style="color: var(--color-ink); margin-bottom: 0;" x-text="result ? result.message : ''"></p>
                </div>
            </div>
        </div>

    </div>

    {{-- Informasi tambahan --}}
    <div class="card" style="padding: var(--space-5);">
        <h2 class="text-h3" style="color: var(--color-brand-800); margin-bottom: var(--space-3);">Informasi</h2>
        <ul style="padding-left: var(--space-5); line-height: 1.8; color: var(--color-ink-muted); font-size: var(--font-size-sm); margin:0;">
            <li>Layanan ini hanya menampilkan <strong>status generik</strong> — data pribadi tidak ditampilkan.</li>
            <li>Pemeriksaan dibatasi <strong>5 kali per 15 menit</strong> untuk menjaga keamanan sistem.</li>
            <li>Jika NIK Anda tidak ditemukan, silakan <a href="{{ route('register') }}" style="color: var(--color-brand-600);">daftar baru</a>.</li>
            <li>Jika mengalami kesulitan, hubungi kantor Dispora Muara Enim.</li>
        </ul>
    </div>
</div>
@endsection

@push('scripts')
<style>
@keyframes spin {
    from { transform: rotate(0deg); }
    to   { transform: rotate(360deg); }
}
.form-control {
    display: block;
    width: 100%;
    padding: .625rem .875rem;
    font-size: var(--font-size-base, 1rem);
    line-height: 1.5;
    color: var(--color-ink-dark);
    background-color: #fff;
    background-clip: padding-box;
    border: 1px solid var(--color-border);
    border-radius: var(--radius-md, .375rem);
    transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;
    box-sizing: border-box;
}
.form-control:focus {
    border-color: var(--color-brand-500);
    outline: 2px solid var(--color-brand-200);
    outline-offset: 0;
}
.form-control[aria-invalid="true"] {
    border-color: var(--color-danger-fg);
}
.form-control:disabled {
    background-color: var(--color-surface-subtle);
    opacity: .65;
    cursor: not-allowed;
}
@media (max-width: 480px) {
    div[x-data] { margin-top: var(--space-4); }
}
</style>

<script>
function nikCheck() {
    return {
        form: {
            nik: '',
            birth_date: '',
        },
        errors: {},
        loading: false,
        result: null,
        attemptCount: 0,
        requiresCaptcha: false,
        maxDate: new Date().toISOString().split('T')[0],

        init() {
            // Baca counter dari localStorage
            this.attemptCount = parseInt(localStorage.getItem('nik_check_attempts') || '0', 10);
            const lastReset   = parseInt(localStorage.getItem('nik_check_reset_at') || '0', 10);
            const windowMs    = 15 * 60 * 1000; // 15 menit

            // Reset counter jika sudah lebih dari 15 menit
            if (Date.now() - lastReset > windowMs) {
                this.attemptCount = 0;
                this.requiresCaptcha = false;
                localStorage.setItem('nik_check_attempts', '0');
                localStorage.setItem('nik_check_reset_at', Date.now().toString());
            }

            this.requiresCaptcha = this.attemptCount >= 3;
        },

        validate() {
            this.errors = {};
            if (!this.form.nik) {
                this.errors.nik = 'NIK wajib diisi.';
            } else if (!/^\d{16}$/.test(this.form.nik)) {
                this.errors.nik = 'NIK harus berupa 16 digit angka.';
            }
            if (!this.form.birth_date) {
                this.errors.birth_date = 'Tanggal lahir wajib diisi.';
            }
            return Object.keys(this.errors).length === 0;
        },

        async submitCheck() {
            if (!this.validate()) {
                // Fokuskan ke field error pertama (WCAG 3.3.1)
                const firstErr = this.errors.nik ? 'input-nik' : 'input-birth-date';
                this.$nextTick(() => document.getElementById(firstErr)?.focus());
                return;
            }

            this.loading = true;
            this.result  = null;

            try {
                const resp = await fetch('{{ route("api.v1.nik.check") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept':        'application/json',
                        'X-CSRF-TOKEN':  document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        nik:        this.form.nik,
                        birth_date: this.form.birth_date,
                    }),
                });

                const data = await resp.json();
                this.result = data;

                // Perbarui counter percobaan di localStorage
                if (data.status !== 'rate_limited') {
                    this.attemptCount += 1;
                    localStorage.setItem('nik_check_attempts', this.attemptCount.toString());
                    if (!localStorage.getItem('nik_check_reset_at')) {
                        localStorage.setItem('nik_check_reset_at', Date.now().toString());
                    }
                    this.requiresCaptcha = this.attemptCount >= 3;
                }

                // Fokus ke area hasil (WCAG 2.4.3)
                this.$nextTick(() => document.getElementById('hasil-cek-nik')?.focus());

            } catch (err) {
                this.result = {
                    status:  'error',
                    message: 'Gagal menghubungi server. Periksa koneksi internet Anda dan coba lagi.',
                };
            } finally {
                this.loading = false;
            }
        },
    };
}
</script>
@endpush
