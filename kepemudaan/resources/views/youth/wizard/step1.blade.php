@extends('youth.wizard.layout')

@section('step-content')
<form method="POST" action="{{ route('youth.profile.save', ['step' => 1]) }}" data-no-confirm novalidate>
    @csrf
    <div class="card-header">
        <h2 class="text-h3">Langkah 1: Identitas Dasar</h2>
    </div>
    <div class="card-body" style="display:flex;flex-direction:column;gap:var(--space-5);">

        {{-- Info nama dan NIK dari registrasi --}}
        <div style="background:var(--color-surface-muted);border-radius:var(--radius-sm);padding:var(--space-4);">
            <p class="text-body-sm" style="color:var(--color-ink-muted);margin-bottom:var(--space-3);">
                Data berikut sudah terisi dari saat pendaftaran dan tidak dapat diubah melalui formulir ini.
                Hubungi petugas bila ada kesalahan.
            </p>
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:var(--space-4);">
                <div>
                    <p class="text-caption" style="color:var(--color-ink-muted);">Nama Lengkap</p>
                    <p class="text-body" style="font-weight:500;color:var(--color-ink);">{{ $youth?->name ?? auth()->user()->name }}</p>
                </div>
                <div>
                    <p class="text-caption" style="color:var(--color-ink-muted);">NIK</p>
                    <p class="text-body" style="font-weight:500;color:var(--color-ink);font-family:var(--font-mono);">
                        {{-- NIK tersamar — tidak ditampilkan lengkap (BR-03, DESIGN §7.4) --}}
                        @if($youth?->encrypted_nik)
                            {{ $youth->masked_nik }}
                        @else
                            ••••••••••••••••
                        @endif
                    </p>
                    <p class="text-caption" style="color:var(--color-ink-muted);">NIK tersamar untuk keamanan</p>
                </div>
                <div>
                    <p class="text-caption" style="color:var(--color-ink-muted);">Tanggal Lahir</p>
                    <p class="text-body" style="font-weight:500;color:var(--color-ink);">
                        {{ $youth?->birth_date?->translatedFormat('j F Y') ?? '—' }}
                    </p>
                </div>
                <div>
                    <p class="text-caption" style="color:var(--color-ink-muted);">Jenis Kelamin</p>
                    <p class="text-body" style="font-weight:500;color:var(--color-ink);">
                        {{ $youth?->gender === 'L' ? 'Laki-laki' : ($youth?->gender === 'P' ? 'Perempuan' : '—') }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Tempat Lahir --}}
        <div class="form-group">
            <label for="birth_place" class="form-label">Tempat Lahir</label>
            <input
                type="text"
                id="birth_place"
                name="birth_place"
                class="form-control {{ $errors->has('birth_place') ? 'is-invalid' : '' }}"
                value="{{ old('birth_place', $staged['birth_place'] ?? $youth?->birth_place) }}"
                maxlength="100"
                autocomplete="address-level2"
                aria-describedby="{{ $errors->has('birth_place') ? 'birth-place-error' : '' }}"
            >
            @error('birth_place')
                <div class="form-error" id="birth-place-error" role="alert">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/></svg>
                    {{ $message }}
                </div>
            @enderror
        </div>

        {{-- Nomor HP (opsional, FR-04) --}}
        <div class="form-group">
            <label for="phone" class="form-label">
                Nomor HP
                <span class="form-required" style="color:var(--color-ink-muted)">(opsional)</span>
            </label>
            <input
                type="tel"
                id="phone"
                name="phone"
                class="form-control {{ $errors->has('phone') ? 'is-invalid' : '' }}"
                value="{{ old('phone', $staged['phone'] ?? $youth?->phone) }}"
                inputmode="tel"
                maxlength="20"
                autocomplete="tel"
                aria-describedby="phone-help {{ $errors->has('phone') ? 'phone-error' : '' }}"
            >
            <p class="form-help" id="phone-help">
                Nomor HP bersifat opsional dan tidak ditampilkan kepada umum.
            </p>
            @error('phone')
                <div class="form-error" id="phone-error" role="alert">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/></svg>
                    {{ $message }}
                </div>
            @enderror
        </div>

        {{-- Email (opsional) --}}
        <div class="form-group">
            <label for="email" class="form-label">
                Alamat Email
                <span class="form-required" style="color:var(--color-ink-muted)">(opsional)</span>
            </label>
            <input
                type="email"
                id="email"
                name="email"
                class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                value="{{ old('email', $staged['email'] ?? $youth?->email) }}"
                inputmode="email"
                maxlength="150"
                autocomplete="email"
            >
            @error('email')
                <div class="form-error" role="alert">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/></svg>
                    {{ $message }}
                </div>
            @enderror
        </div>

    </div>
    <div class="card-footer" style="display:flex;align-items:center;justify-content:space-between;gap:var(--space-3);flex-wrap:wrap;">
        <a href="{{ route('youth.status') }}" class="btn btn-secondary">
            ← Kembali ke Status
        </a>
        <div style="display:flex;align-items:center;gap:var(--space-3);">
            <span class="text-caption" style="color:var(--color-ink-muted);">Penyimpanan akhir dilakukan di Langkah 6</span>
            <button type="submit" class="btn btn-primary">
                Lanjut ke Wilayah &amp; Dokumen →
            </button>
        </div>
    </div>
</form>
@endsection
