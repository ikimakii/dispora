@extends('layouts.app')

@section('title', 'Wajib Perbarui Kata Sandi')
@section('description', 'Perbarui kata sandi Anda untuk melanjutkan akses ke sistem')

@section('content')
<main id="konten-utama" style="max-width: 520px; margin: var(--space-8) auto; padding: 0 var(--space-4);">
    <div style="margin-bottom: var(--space-4);">
        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
            @csrf
            <button type="submit" class="btn-back" style="background: none; border: 1px solid var(--color-neutral-300); cursor: pointer;">
                <x-icon name="log-out" size="14" />
                <span>Batal & Keluar</span>
            </button>
        </form>
    </div>

    <div class="card" style="padding: var(--space-8); box-shadow: var(--shadow-sm); border: 1px solid var(--color-border);">
        <div style="display: flex; align-items: center; gap: var(--space-3); margin-bottom: var(--space-4);">
            <div style="width: 44px; height: 44px; border-radius: var(--radius-md); background: #fef3c7; color: #b45309; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                <x-icon name="shield" size="24" />
            </div>
            <div>
                <h1 class="text-h2" style="color: var(--color-brand-900); margin: 0; font-size: 1.25rem;">
                    Pembaruan Kata Sandi Wajib
                </h1>
                <p class="text-body" style="color: var(--color-ink-muted); margin: 0; font-size: var(--font-size-sm);">
                    Akun Anda baru saja dibuat atau direset oleh administrator.
                </p>
            </div>
        </div>

        <div style="background: #f8fafc; border-left: 3px solid var(--color-accent-500); padding: var(--space-3) var(--space-4); margin-bottom: var(--space-6); font-size: var(--font-size-sm); color: var(--color-ink);">
            Demi keamanan akun Anda (FR-16 / AT-17), silakan masukkan kata sandi sementara yang diberikan dan buat kata sandi baru yang kuat (minimal 8 karakter, kombinasi huruf dan angka).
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

        <form method="POST" action="{{ route('password.force_change.update') }}">
            @csrf

            <div style="margin-bottom: var(--space-4);">
                <label for="current_password" class="form-label" style="display: block; font-weight: 600; margin-bottom: var(--space-1); font-size: var(--font-size-sm);">
                    Kata Sandi Sementara Saat Ini <span style="color: #dc2626;">*</span>
                </label>
                <input type="password" id="current_password" name="current_password" required
                    class="form-control" style="width: 100%; padding: 0.625rem 0.75rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: var(--font-size-sm);"
                    placeholder="Masukkan kata sandi sementara">
            </div>

            <div style="margin-bottom: var(--space-4);">
                <label for="password" class="form-label" style="display: block; font-weight: 600; margin-bottom: var(--space-1); font-size: var(--font-size-sm);">
                    Kata Sandi Baru <span style="color: #dc2626;">*</span>
                </label>
                <input type="password" id="password" name="password" required
                    class="form-control" style="width: 100%; padding: 0.625rem 0.75rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: var(--font-size-sm);"
                    placeholder="Minimal 8 karakter kombinasi huruf & angka">
            </div>

            <div style="margin-bottom: var(--space-6);">
                <label for="password_confirmation" class="form-label" style="display: block; font-weight: 600; margin-bottom: var(--space-1); font-size: var(--font-size-sm);">
                    Ulangi Kata Sandi Baru <span style="color: #dc2626;">*</span>
                </label>
                <input type="password" id="password_confirmation" name="password_confirmation" required
                    class="form-control" style="width: 100%; padding: 0.625rem 0.75rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: var(--font-size-sm);"
                    placeholder="Ulangi kata sandi baru yang sama">
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.75rem; justify-content: center; font-weight: 600;">
                <x-icon name="check-circle" size="16" />
                <span>Simpan Kata Sandi & Masuk</span>
            </button>
        </form>
    </div>
</main>
@endsection

