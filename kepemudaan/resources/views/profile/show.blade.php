@extends('layouts.app')

@section('title', 'Profil & Pengaturan Akun')
@section('description', 'Kelola informasi profil, penugasan, dan keamanan kata sandi akun Anda')

@section('content')
<div style="max-width: 1200px; margin: var(--space-8) auto; padding: 0 var(--space-4);">
    {{-- Tombol Navigasi Kembali --}}
    <div style="margin-bottom: var(--space-4);">
        <a href="{{ route('dashboard') }}" class="btn-back">
            <x-icon name="arrow-left" size="14" />
            <span>Kembali ke Dashboard</span>
        </a>
    </div>

    {{-- Header Halaman --}}
    <div style="margin-bottom: var(--space-6);">
        <nav aria-label="Breadcrumb" style="font-size: var(--font-size-sm); color: var(--color-ink-muted); margin-bottom: var(--space-2);">
            <a href="{{ route('home') }}" style="color: var(--color-brand-600); text-decoration: none;">Beranda</a> /
            <a href="{{ route('dashboard') }}" style="color: var(--color-brand-600); text-decoration: none;">Dashboard</a> /
            <span>Profil Pengguna</span>
        </nav>
        <h1 class="text-h1" style="color: var(--color-brand-900); margin-bottom: var(--space-1);">
            Profil & Pengaturan Akun
        </h1>
        <p class="text-body" style="color: var(--color-ink-muted); margin: 0;">
            Kelola data akun, informasi penugasan resmi, dan pembaruan kata sandi sistem.
        </p>
    </div>

    {{-- Layout 2 Kolom: Menu Navigasi Samping Sesuai Role & Konten Profil --}}
    <div class="profile-layout">
        {{-- Kolom Kiri: Sidebar Menu Sesuai Role & Pengaturan Akun --}}
        <div>
            <x-role-sidebar :activeTab="'detail'" :isProfilePage="true" />
        </div>

        {{-- Kolom Kanan: Panel Konten Pengaturan & Profil --}}
        <main class="profile-main-content">
            {{-- TAB 1: Detail & Informasi Akun --}}
            <section id="pane-detail-akun" class="profile-tab-pane active" aria-labelledby="heading-detail-akun">
                <div class="card" style="padding: var(--space-6); margin-bottom: var(--space-6);">
                    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--color-border); padding-bottom: var(--space-4); margin-bottom: var(--space-5); flex-wrap: wrap; gap: var(--space-3);">
                        <div>
                            <h2 id="heading-detail-akun" class="text-h2" style="color: var(--color-brand-900); margin: 0;">
                                Informasi Akun Pengguna
                            </h2>
                            <p class="text-body-sm" style="color: var(--color-ink-muted); margin: 0.25rem 0 0;">
                                Rincian kredensial akun dan status penugasan resmi di Portal Kepemudaan.
                            </p>
                        </div>
                        <div style="display: flex; gap: var(--space-2);">
                            <button type="button" class="btn btn-secondary tab-trigger-btn" data-target="edit-profil" style="display: inline-flex; align-items: center; gap: 0.35rem; font-size: 0.8125rem;">
                                <x-icon name="pencil" size="14" />
                                <span>Ubah Data</span>
                            </button>
                            <button type="button" class="btn btn-secondary tab-trigger-btn" data-target="ganti-password" style="display: inline-flex; align-items: center; gap: 0.35rem; font-size: 0.8125rem;">
                                <x-icon name="key" size="14" />
                                <span>Ganti Password</span>
                            </button>
                        </div>
                    </div>

                    {{-- Data Rincian Akun --}}
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 250px), 1fr)); gap: var(--space-4);">
                        <div style="padding: var(--space-3) var(--space-4); background: var(--color-surface-muted); border-radius: var(--radius-md); border: 1px solid var(--color-border);">
                            <div style="font-size: 0.75rem; text-transform: uppercase; font-weight: 600; color: var(--color-ink-muted); margin-bottom: 0.25rem;">Nama Lengkap</div>
                            <div style="font-size: 1rem; font-weight: 600; color: var(--color-brand-900);">{{ $user->name }}</div>
                        </div>

                        <div style="padding: var(--space-3) var(--space-4); background: var(--color-surface-muted); border-radius: var(--radius-md); border: 1px solid var(--color-border);">
                            <div style="font-size: 0.75rem; text-transform: uppercase; font-weight: 600; color: var(--color-ink-muted); margin-bottom: 0.25rem;">Username Akun</div>
                            <div style="font-size: 1rem; font-weight: 600; font-family: var(--font-mono); color: var(--color-ink);">{{ $user->username }}</div>
                        </div>

                        <div style="padding: var(--space-3) var(--space-4); background: var(--color-surface-muted); border-radius: var(--radius-md); border: 1px solid var(--color-border);">
                            <div style="font-size: 0.75rem; text-transform: uppercase; font-weight: 600; color: var(--color-ink-muted); margin-bottom: 0.25rem;">Alamat Email</div>
                            <div style="font-size: 0.9375rem; color: var(--color-ink);">
                                {{ $user->email ?: 'Belum ditambahkan' }}
                            </div>
                        </div>

                        <div style="padding: var(--space-3) var(--space-4); background: var(--color-surface-muted); border-radius: var(--radius-md); border: 1px solid var(--color-border);">
                            <div style="font-size: 0.75rem; text-transform: uppercase; font-weight: 600; color: var(--color-ink-muted); margin-bottom: 0.25rem;">Nomor Telepon / WhatsApp</div>
                            <div style="font-size: 0.9375rem; color: var(--color-ink);">
                                {{ $user->phone ?: 'Belum ditambahkan' }}
                            </div>
                        </div>

                        <div style="padding: var(--space-3) var(--space-4); background: var(--color-surface-muted); border-radius: var(--radius-md); border: 1px solid var(--color-border);">
                            <div style="font-size: 0.75rem; text-transform: uppercase; font-weight: 600; color: var(--color-ink-muted); margin-bottom: 0.25rem;">Peran Akses (Role)</div>
                            <div>
                                <span class="badge badge-primary" style="font-size: 0.8125rem; text-transform: capitalize;">
                                    {{ str_replace('_', ' ', $user->user_type) }}
                                </span>
                            </div>
                        </div>

                        <div style="padding: var(--space-3) var(--space-4); background: var(--color-surface-muted); border-radius: var(--radius-md); border: 1px solid var(--color-border);">
                            <div style="font-size: 0.75rem; text-transform: uppercase; font-weight: 600; color: var(--color-ink-muted); margin-bottom: 0.25rem;">Status Akun</div>
                            <div>
                                <span class="badge badge-success" style="font-size: 0.8125rem; text-transform: capitalize;">
                                    {{ $user->account_status ?: 'Aktif' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Data Penugasan Resmi (Jika Operator / Dispora) --}}
                    @if($user->assignment_letter_no || $user->district || $user->village || $user->organization)
                        <div style="margin-top: var(--space-6); padding-top: var(--space-5); border-top: 1px solid var(--color-border);">
                            <h3 class="text-h3" style="color: var(--color-brand-800); margin-bottom: var(--space-3); font-size: 1.0625rem;">
                                Informasi Wilayah & SK Penugasan
                            </h3>
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: var(--space-4);">
                                @if($user->district)
                                    <div>
                                        <div style="font-size: 0.8125rem; color: var(--color-ink-muted);">Kecamatan Tugas</div>
                                        <div style="font-weight: 600; color: var(--color-brand-900);">{{ $user->district->name }}</div>
                                    </div>
                                @endif
                                @if($user->village)
                                    <div>
                                        <div style="font-size: 0.8125rem; color: var(--color-ink-muted);">Desa / Kelurahan Tugas</div>
                                        <div style="font-weight: 600; color: var(--color-brand-900);">{{ $user->village->name }}</div>
                                    </div>
                                @endif
                                @if($user->organization)
                                    <div>
                                        <div style="font-size: 0.8125rem; color: var(--color-ink-muted);">Organisasi Kepemudaan (OKP)</div>
                                        <div style="font-weight: 600; color: var(--color-brand-900);">{{ $user->organization->name }}</div>
                                    </div>
                                @endif
                                @if($user->assignment_letter_no)
                                    <div>
                                        <div style="font-size: 0.8125rem; color: var(--color-ink-muted);">Nomor Surat Tugas / SK</div>
                                        <div style="font-weight: 600; color: var(--color-brand-900);">{{ $user->assignment_letter_no }}</div>
                                    </div>
                                @endif
                                @if($user->assignment_start || $user->assignment_end)
                                    <div>
                                        <div style="font-size: 0.8125rem; color: var(--color-ink-muted);">Masa Berlaku SK</div>
                                        <div style="font-weight: 600; color: var(--color-brand-900);">
                                            {{ $user->assignment_start?->format('d M Y') ?? '—' }} s/d {{ $user->assignment_end?->format('d M Y') ?? 'Sekarang' }}
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    {{-- Info Keamanan & Sesi --}}
                    <div style="margin-top: var(--space-6); padding-top: var(--space-4); border-top: 1px solid var(--color-border); display: flex; justify-content: space-between; flex-wrap: wrap; gap: var(--space-2); font-size: 0.8125rem; color: var(--color-ink-muted);">
                        <div>Terdaftar sejak: <strong>{{ $user->created_at?->format('d F Y, H:i') ?? '—' }}</strong></div>
                        <div>Login terakhir: <strong>{{ $user->last_login_at?->format('d F Y, H:i') ?? 'Sesi saat ini aktif' }}</strong></div>
                    </div>
                </div>
            </section>

            {{-- TAB 2: Edit Data Profil --}}
            <section id="pane-edit-profil" class="profile-tab-pane" aria-labelledby="heading-edit-profil">
                <div class="card" style="padding: var(--space-6); margin-bottom: var(--space-6);">
                    <div style="border-bottom: 1px solid var(--color-border); padding-bottom: var(--space-4); margin-bottom: var(--space-5);">
                        <h2 id="heading-edit-profil" class="text-h2" style="color: var(--color-brand-900); margin: 0;">
                            Ubah Informasi Profil
                        </h2>
                        <p class="text-body-sm" style="color: var(--color-ink-muted); margin: 0.25rem 0 0;">
                            Perbarui nama lengkap, alamat email resmi, dan nomor kontak aktif Anda.
                        </p>
                    </div>

                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div style="display: flex; flex-direction: column; gap: var(--space-5); max-width: 600px;">
                            {{-- Field Username (Disabled) --}}
                            <div>
                                <label for="field-username" class="form-label" style="display: block; font-weight: 600; font-size: 0.875rem; margin-bottom: var(--space-1); color: var(--color-ink);">
                                    Username Akun
                                </label>
                                <input type="text" id="field-username" value="{{ $user->username }}" disabled
                                       style="width: 100%; padding: 0.625rem 0.875rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); background: var(--color-surface-muted); color: var(--color-ink-muted); font-family: var(--font-mono); cursor: not-allowed;" />
                                <div style="font-size: 0.75rem; color: var(--color-ink-muted); margin-top: 0.25rem;">
                                    Username dibuat saat pendaftaran sistem dan tidak dapat diubah demi konsistensi jejak audit.
                                </div>
                            </div>

                            {{-- Field Nama Lengkap --}}
                            <div>
                                <label for="field-name" class="form-label" style="display: block; font-weight: 600; font-size: 0.875rem; margin-bottom: var(--space-1); color: var(--color-ink);">
                                    Nama Lengkap <span style="color: var(--color-danger-fg);">*</span>
                                </label>
                                <input type="text" name="name" id="field-name" value="{{ old('name', $user->name) }}" required
                                       class="form-control @error('name') is-invalid @enderror"
                                       style="width: 100%; padding: 0.625rem 0.875rem; border: 1px solid {{ $errors->has('name') ? 'var(--color-danger-fg)' : 'var(--color-border-strong)' }}; border-radius: var(--radius-sm);" />
                                @error('name')
                                    <div style="color: var(--color-danger-fg); font-size: 0.8125rem; margin-top: 0.25rem;">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Field Email --}}
                            <div>
                                <label for="field-email" class="form-label" style="display: block; font-weight: 600; font-size: 0.875rem; margin-bottom: var(--space-1); color: var(--color-ink);">
                                    Alamat Email Aktif
                                </label>
                                <input type="email" name="email" id="field-email" value="{{ old('email', $user->email) }}"
                                       class="form-control @error('email') is-invalid @enderror"
                                       placeholder="contoh@domain.com"
                                       style="width: 100%; padding: 0.625rem 0.875rem; border: 1px solid {{ $errors->has('email') ? 'var(--color-danger-fg)' : 'var(--color-border-strong)' }}; border-radius: var(--radius-sm);" />
                                @error('email')
                                    <div style="color: var(--color-danger-fg); font-size: 0.8125rem; margin-top: 0.25rem;">{{ $message }}</div>
                                @enderror
                                <div style="font-size: 0.75rem; color: var(--color-ink-muted); margin-top: 0.25rem;">
                                    Digunakan untuk notifikasi verifikasi berkas dan penerimaan pemberitahuan resmi.
                                </div>
                            </div>

                            {{-- Field Nomor Telepon / WA --}}
                            <div>
                                <label for="field-phone" class="form-label" style="display: block; font-weight: 600; font-size: 0.875rem; margin-bottom: var(--space-1); color: var(--color-ink);">
                                    Nomor Telepon / WhatsApp
                                </label>
                                <input type="tel" name="phone" id="field-phone" value="{{ old('phone', $user->phone) }}"
                                       class="form-control @error('phone') is-invalid @enderror"
                                       placeholder="081234567890"
                                       style="width: 100%; padding: 0.625rem 0.875rem; border: 1px solid {{ $errors->has('phone') ? 'var(--color-danger-fg)' : 'var(--color-border-strong)' }}; border-radius: var(--radius-sm);" />
                                @error('phone')
                                    <div style="color: var(--color-danger-fg); font-size: 0.8125rem; margin-top: 0.25rem;">{{ $message }}</div>
                                @enderror
                                <div style="font-size: 0.75rem; color: var(--color-ink-muted); margin-top: 0.25rem;">
                                    Pastikan nomor aktif dan dapat menerima konfirmasi dari operator Dispora.
                                </div>
                            </div>

                            {{-- Tombol Aksi --}}
                            <div style="display: flex; gap: var(--space-3); margin-top: var(--space-3);">
                                <button type="submit" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 0.5rem;">
                                    <x-icon name="check" size="16" />
                                    <span>Simpan Perubahan Profil</span>
                                </button>
                                <button type="button" class="btn btn-secondary tab-trigger-btn" data-target="detail-akun">
                                    <span>Batal</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </section>

            {{-- TAB 3: Ganti Kata Sandi --}}
            <section id="pane-ganti-password" class="profile-tab-pane" aria-labelledby="heading-ganti-password">
                <div class="card" style="padding: var(--space-6); margin-bottom: var(--space-6);">
                    <div style="border-bottom: 1px solid var(--color-border); padding-bottom: var(--space-4); margin-bottom: var(--space-5);">
                        <h2 id="heading-ganti-password" class="text-h2" style="color: var(--color-brand-900); margin: 0;">
                            Ganti Kata Sandi Akun
                        </h2>
                        <p class="text-body-sm" style="color: var(--color-ink-muted); margin: 0.25rem 0 0;">
                            Pastikan kata sandi baru Anda kuat, aman, dan tidak dibagikan kepada pihak lain.
                        </p>
                    </div>

                    <form action="{{ route('profile.password') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div style="display: flex; flex-direction: column; gap: var(--space-5); max-width: 600px;">
                            {{-- Field Current Password --}}
                            <div>
                                <label for="field-current-password" class="form-label" style="display: block; font-weight: 600; font-size: 0.875rem; margin-bottom: var(--space-1); color: var(--color-ink);">
                                    Kata Sandi Saat Ini <span style="color: var(--color-danger-fg);">*</span>
                                </label>
                                <div style="position: relative;">
                                    <input type="password" name="current_password" id="field-current-password" required
                                           class="form-control @error('current_password') is-invalid @enderror"
                                           placeholder="Masukkan kata sandi lama Anda"
                                           style="width: 100%; padding: 0.625rem 2.5rem 0.625rem 0.875rem; border: 1px solid {{ $errors->has('current_password') ? 'var(--color-danger-fg)' : 'var(--color-border-strong)' }}; border-radius: var(--radius-sm);" />
                                    <button type="button" class="toggle-password-btn" data-input="field-current-password"
                                            style="position: absolute; right: 8px; top: 50%; transform: translateY(-50%); background: transparent; border: none; cursor: pointer; color: var(--color-ink-muted); padding: 4px;"
                                            title="Tampilkan / Sembunyikan Kata Sandi" aria-label="Tampilkan atau sembunyikan kata sandi">
                                        <x-icon name="lock" size="16" />
                                    </button>
                                </div>
                                @error('current_password')
                                    <div style="color: var(--color-danger-fg); font-size: 0.8125rem; margin-top: 0.25rem;">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Field Password Baru --}}
                            <div>
                                <label for="field-password" class="form-label" style="display: block; font-weight: 600; font-size: 0.875rem; margin-bottom: var(--space-1); color: var(--color-ink);">
                                    Kata Sandi Baru <span style="color: var(--color-danger-fg);">*</span>
                                </label>
                                <div style="position: relative;">
                                    <input type="password" name="password" id="field-password" required
                                           class="form-control @error('password') is-invalid @enderror"
                                           placeholder="Minimal 8 karakter kombinasi huruf & angka"
                                           style="width: 100%; padding: 0.625rem 2.5rem 0.625rem 0.875rem; border: 1px solid {{ $errors->has('password') ? 'var(--color-danger-fg)' : 'var(--color-border-strong)' }}; border-radius: var(--radius-sm);" />
                                    <button type="button" class="toggle-password-btn" data-input="field-password"
                                            style="position: absolute; right: 8px; top: 50%; transform: translateY(-50%); background: transparent; border: none; cursor: pointer; color: var(--color-ink-muted); padding: 4px;"
                                            title="Tampilkan / Sembunyikan Kata Sandi" aria-label="Tampilkan atau sembunyikan kata sandi">
                                        <x-icon name="lock" size="16" />
                                    </button>
                                </div>
                                @error('password')
                                    <div style="color: var(--color-danger-fg); font-size: 0.8125rem; margin-top: 0.25rem;">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Field Konfirmasi Password Baru --}}
                            <div>
                                <label for="field-password-confirmation" class="form-label" style="display: block; font-weight: 600; font-size: 0.875rem; margin-bottom: var(--space-1); color: var(--color-ink);">
                                    Konfirmasi Kata Sandi Baru <span style="color: var(--color-danger-fg);">*</span>
                                </label>
                                <div style="position: relative;">
                                    <input type="password" name="password_confirmation" id="field-password-confirmation" required
                                           class="form-control"
                                           placeholder="Ulangi kata sandi baru Anda"
                                           style="width: 100%; padding: 0.625rem 2.5rem 0.625rem 0.875rem; border: 1px solid var(--color-border-strong); border-radius: var(--radius-sm);" />
                                    <button type="button" class="toggle-password-btn" data-input="field-password-confirmation"
                                            style="position: absolute; right: 8px; top: 50%; transform: translateY(-50%); background: transparent; border: none; cursor: pointer; color: var(--color-ink-muted); padding: 4px;"
                                            title="Tampilkan / Sembunyikan Kata Sandi" aria-label="Tampilkan atau sembunyikan kata sandi">
                                        <x-icon name="lock" size="16" />
                                    </button>
                                </div>
                            </div>

                            {{-- Petunjuk Keamanan Kata Sandi --}}
                            <div style="background: var(--color-surface-muted); border: 1px solid var(--color-border); border-radius: var(--radius-md); padding: var(--space-4);">
                                <div style="font-weight: 600; font-size: 0.8125rem; color: var(--color-brand-900); margin-bottom: 0.35rem; display: flex; align-items: center; gap: 0.35rem;">
                                    <x-icon name="shield" size="14" />
                                    <span>Standar Keamanan Kata Sandi:</span>
                                </div>
                                <ul style="margin: 0; padding-left: 1.25rem; font-size: 0.75rem; color: var(--color-ink-muted); line-height: 1.6;">
                                    <li>Minimal 8 karakter.</li>
                                    <li>Kombinasi huruf besar, huruf kecil, dan angka.</li>
                                    <li>Hindari menggunakan tanggal lahir atau nomor telepon pribadi.</li>
                                </ul>
                            </div>

                            {{-- Tombol Aksi --}}
                            <div style="display: flex; gap: var(--space-3); margin-top: var(--space-3);">
                                <button type="submit" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 0.5rem;">
                                    <x-icon name="key" size="16" />
                                    <span>Perbarui Kata Sandi</span>
                                </button>
                                <button type="button" class="btn btn-secondary tab-trigger-btn" data-target="detail-akun">
                                    <span>Batal</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </section>

            {{-- TAB 4: Riwayat & Jejak Aktivitas Akun --}}
            <section id="pane-riwayat-akun" class="profile-tab-pane" aria-labelledby="heading-riwayat-akun">
                <div class="card" style="padding: var(--space-6); margin-bottom: var(--space-6);">
                    <div style="border-bottom: 1px solid var(--color-border); padding-bottom: var(--space-4); margin-bottom: var(--space-5);">
                        <h2 id="heading-riwayat-akun" class="text-h2" style="color: var(--color-brand-900); margin: 0;">
                            Riwayat Aktivitas & Keamanan Akun
                        </h2>
                        <p class="text-body-sm" style="color: var(--color-ink-muted); margin: 0.25rem 0 0;">
                            Catatan audit aktivitas perubahan data akun dan pembaruan kredensial Anda.
                        </p>
                    </div>

                    @if(isset($recentActions) && $recentActions->count() > 0)
                        <div style="overflow-x: auto;">
                            <table class="table" style="width: 100%; border-collapse: collapse; font-size: 0.875rem;">
                                <thead>
                                    <tr style="border-bottom: 2px solid var(--color-border); text-align: left; color: var(--color-ink-muted);">
                                        <th style="padding: 0.75rem 0.5rem;">Tanggal & Waktu</th>
                                        <th style="padding: 0.75rem 0.5rem;">Jenis Tindakan</th>
                                        <th style="padding: 0.75rem 0.5rem;">Keterangan / Alasan</th>
                                        <th style="padding: 0.75rem 0.5rem;">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentActions as $act)
                                        <tr style="border-bottom: 1px solid var(--color-border);">
                                            <td style="padding: 0.75rem 0.5rem; color: var(--color-ink-muted); font-size: 0.8125rem;">
                                                {{ $act->created_at?->format('d M Y, H:i') ?? '—' }}
                                            </td>
                                            <td style="padding: 0.75rem 0.5rem; font-weight: 600; color: var(--color-brand-900);">
                                                {{ \App\Models\AccountAction::ACTIONS[$act->action] ?? ucfirst($act->action) }}
                                            </td>
                                            <td style="padding: 0.75rem 0.5rem; color: var(--color-ink); font-size: 0.8125rem;">
                                                {{ $act->reason ?: 'Tindakan sistem' }}
                                            </td>
                                            <td style="padding: 0.75rem 0.5rem;">
                                                <span class="badge badge-success" style="font-size: 0.75rem;">
                                                    Berhasil
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="empty-state" style="padding: var(--space-8) 0; color: var(--color-ink-muted); text-align: center;">
                            <div class="empty-state__icon" style="margin-bottom: var(--space-2);">
                                <x-icon name="shield-check" size="24" />
                            </div>
                            <p style="font-weight: 600; margin: 0; color: var(--color-ink);">Belum ada riwayat perubahan</p>
                            <p style="font-size: 0.8125rem; margin-top: 0.25rem;">
                                Seluruh aktivitas pembaruan profil atau kata sandi akan tercatat secara otomatis di sini.
                            </p>
                        </div>
                    @endif
                </div>
            </section>
        </main>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Tab Switching Logic
    const tabButtons = document.querySelectorAll('.tab-btn');
    const tabPanes = document.querySelectorAll('.profile-tab-pane');
    const triggerButtons = document.querySelectorAll('.tab-trigger-btn');

    function activateTab(tabId) {
        tabPanes.forEach(pane => {
            if (pane.id === 'pane-' + tabId) {
                pane.classList.add('active');
            } else {
                pane.classList.remove('active');
            }
        });

        tabButtons.forEach(btn => {
            if (btn.getAttribute('data-target') === tabId) {
                btn.classList.add('active');
            } else {
                btn.classList.remove('active');
            }
        });

        // Update URL hash smoothly without jump
        if (history.replaceState) {
            history.replaceState(null, null, '#' + tabId);
        }
    }

    tabButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            const target = this.getAttribute('data-target');
            activateTab(target);
        });
    });

    triggerButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            const target = this.getAttribute('data-target');
            activateTab(target);
        });
    });

    // 2. Hash & Error routing on load
    const hash = window.location.hash.replace('#', '');
    const hasPasswordError = {{ $errors->has('current_password') || $errors->has('password') ? 'true' : 'false' }};
    const hasProfileError = {{ $errors->has('name') || $errors->has('email') || $errors->has('phone') ? 'true' : 'false' }};

    if (hasPasswordError) {
        activateTab('ganti-password');
    } else if (hasProfileError) {
        activateTab('edit-profil');
    } else if (hash && document.getElementById('pane-' + hash)) {
        activateTab(hash);
    }

    // 3. Toggle password visibility
    document.querySelectorAll('.toggle-password-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const inputId = this.getAttribute('data-input');
            const input = document.getElementById(inputId);
            if (!input) return;

            if (input.type === 'password') {
                input.type = 'text';
                this.style.color = 'var(--color-brand-600)';
            } else {
                input.type = 'password';
                this.style.color = 'var(--color-ink-muted)';
            }
        });
    });
});
</script>
@endsection

