@extends('layouts.app')

@section('title', 'Profil & Legalitas Organisasi (OKP)')

@section('content')
@php
    $org = $org ?? auth()->user()->organization;
@endphp

<div style="max-width: 1280px; margin: var(--space-8) auto; padding: 0 var(--space-4);">
    <div style="margin-bottom: var(--space-4);">
        <a href="{{ route('okp.dashboard') }}" class="btn-back">
            <x-icon name="arrow-left" size="14" />
            <span>Kembali ke Dashboard OKP</span>
        </a>
    </div>

    <div class="profile-layout">
        <div>
            <x-role-sidebar />
        </div>

        <div style="min-width: 0;">
            <div style="margin-bottom: var(--space-6);">
                <nav aria-label="Breadcrumb" class="page-header__breadcrumb">
                    <a href="{{ route('okp.dashboard') }}">Dashboard OKP</a> / <span>Profil Organisasi</span>
                </nav>
                <h1 class="text-h1" style="color: var(--color-heading); margin-bottom: var(--space-1);">
                    Profil &amp; Legalitas Organisasi
                </h1>
                <p class="text-body" style="color: var(--color-ink-muted); margin: 0;">
                    Perbarui informasi resmi, nomor SK legalitas, dan deskripsi organisasi kepemudaan Anda.
                </p>
            </div>

            @if($org)
                <div class="card">
                    <div class="card-header">
                        <h2 class="text-h3" style="margin: 0; color: var(--color-heading);">Data Resmi Organisasi</h2>
                        <span class="badge {{ $org->verification_status === 'approved' ? 'badge-success' : 'badge-warning' }}">
                            {{ ucfirst(str_replace('_', ' ', $org->verification_status ?? 'draft')) }}
                        </span>
                    </div>
                    <form method="POST" action="{{ route('okp.profile.update') }}">
                        @csrf
                        @method('PUT')
                        <div class="card-body" style="display: flex; flex-direction: column; gap: var(--space-4);">
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 250px), 1fr)); gap: var(--space-4);">
                                <div class="form-group">
                                    <label for="org-name" class="form-label">Nama Resmi Organisasi <span class="form-required">(wajib)</span></label>
                                    <input type="text" id="org-name" name="name" class="form-control" value="{{ old('name', $org->name) }}" required>
                                </div>
                                <div class="form-group">
                                    <label for="org-type" class="form-label">Jenis Organisasi <span class="form-required">(wajib)</span></label>
                                    <select id="org-type" name="type" class="form-control" required>
                                        @foreach(['karang_taruna' => 'Karang Taruna', 'knpi' => 'KNPI', 'pramuka' => 'Pramuka', 'keagamaan' => 'OKP Keagamaan', 'kemahasiswaan' => 'Organisasi Kemahasiswaan', 'komunitas' => 'Komunitas / Minat Bakat', 'lainnya' => 'Lainnya'] as $val => $lbl)
                                            <option value="{{ $val }}" {{ old('type', $org->type) === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="org-legal-no" class="form-label">Nomor SK / Legalitas</label>
                                    <input type="text" id="org-legal-no" name="legal_number" class="form-control" value="{{ old('legal_number', $org->legal_number) }}" placeholder="Nomor SK resmi">
                                </div>
                                <div class="form-group">
                                    <label for="org-legal-date" class="form-label">Tanggal SK Legalitas</label>
                                    <input type="date" id="org-legal-date" name="legal_date" class="form-control" value="{{ old('legal_date', $org->legal_date?->format('Y-m-d')) }}">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="org-desc" class="form-label">Deskripsi / Fokus Program Organisasi</label>
                                <textarea id="org-desc" name="description" rows="4" class="form-control">{{ old('description', $org->description) }}</textarea>
                            </div>
                        </div>
                        <div class="card-footer" style="display: flex; justify-content: flex-end;">
                            <button type="submit" class="btn btn-primary">Simpan Perubahan Profil OKP</button>
                        </div>
                    </form>
                </div>
            @else
                <div class="card empty-state">
                    <p style="margin: 0;">Akun ini belum terhubung ke Organisasi Kepemudaan (OKP).</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
