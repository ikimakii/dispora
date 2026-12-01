@extends('layouts.app')

@section('title', 'Masuk')
@section('description', 'Masuk ke Portal Kepemudaan Muara Enim')

@section('content')
<div style="min-height:calc(100vh - 130px);display:flex;align-items:center;justify-content:center;padding:var(--space-8) var(--space-4);">
    <div style="width:100%;max-width:420px;">

        {{-- Tombol Kembali --}}
        <div style="margin-bottom: var(--space-4);">
            <a href="{{ route('home') }}" class="btn-back">
                <x-icon name="arrow-left" size="14" />
                <span>Kembali ke Beranda</span>
            </a>
        </div>

        {{-- Judul --}}
        <div style="text-align:center;margin-bottom:var(--space-8);">
            <div style="width:56px;height:56px;background:var(--color-brand-700);border-radius:var(--radius-md);display:flex;align-items:center;justify-content:center;margin:0 auto var(--space-4);">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                    <polyline points="10 17 15 12 10 7"/>
                    <line x1="15" y1="12" x2="3" y2="12"/>
                </svg>
            </div>
            <h1 class="text-h1" style="color:var(--color-brand-900);margin-bottom:var(--space-1)">Masuk</h1>
            <p class="text-body" style="color:var(--color-ink-muted)">
                Portal Kepemudaan Muara Enim
            </p>
        </div>

        {{-- Form Login --}}
        <div class="card">
            <div class="card-body">
                {{-- Ringkasan error --}}
                @if($errors->any())
                    <div role="alert" style="background:var(--color-danger-bg);border:1px solid #f0b8b9;border-radius:var(--radius-sm);padding:var(--space-3) var(--space-4);margin-bottom:var(--space-4);">
                        <div style="display:flex;align-items:flex-start;gap:var(--space-2);color:var(--color-danger-fg);">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px" aria-hidden="true">
                                <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                            </svg>
                            <span class="text-body-sm">{{ $errors->first() }}</span>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" data-no-confirm novalidate>
                    @csrf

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
                            aria-describedby="{{ $errors->has('username') ? 'username-error' : '' }}"
                        >
                        @error('username')
                            <div class="form-error" id="username-error" role="alert">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Kata Sandi --}}
                    <div class="form-group" style="margin-bottom:var(--space-6);">
                        <label for="password" class="form-label">
                            Kata Sandi
                            <span class="form-required">(wajib)</span>
                        </label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}"
                            autocomplete="current-password"
                            required
                            aria-describedby="{{ $errors->has('password') ? 'password-error' : '' }}"
                        >
                        @error('password')
                            <div class="form-error" id="password-error" role="alert">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Ingat saya --}}
                    <div style="display:flex;align-items:center;gap:var(--space-2);margin-bottom:var(--space-6);">
                        <input
                            type="checkbox"
                            id="remember"
                            name="remember"
                            style="width:18px;height:18px;accent-color:var(--color-brand-700);cursor:pointer;"
                        >
                        <label for="remember" class="text-body-sm" style="cursor:pointer;">
                            Ingat saya di perangkat ini
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width:100%;">
                        Masuk
                    </button>

                    {{-- Link Butuh Bantuan Akun (FR-17) --}}
                    <div style="margin-top: var(--space-4); text-align: center;">
                        <a href="{{ route('support.create') }}" style="color: var(--color-brand-600); font-size: var(--font-size-xs); font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 0.25rem;">
                            <x-icon name="info" size="14" />
                            <span>Butuh bantuan akun?</span>
                        </a>
                    </div>
                </form>
            </div>

            <div class="card-footer" style="text-align:center;">
                <p class="text-body-sm" style="color:var(--color-ink-muted)">
                    Belum punya akun?
                    <a href="{{ route('register') }}" style="color:var(--color-info-fg);font-weight:500;">Daftar sebagai Pemuda</a>
                    atau
                    <a href="{{ route('register.okp') }}" style="color:var(--color-info-fg);font-weight:500;">Daftar OKP</a>
                </p>
            </div>
        </div>

        {{-- Catatan keamanan --}}
        <p class="text-caption" style="text-align:center;color:var(--color-ink-muted);margin-top:var(--space-4);">
            Informasi masuk Anda dilindungi dan tidak akan dibagikan kepada pihak ketiga.
        </p>
    </div>
</div>
@endsection
