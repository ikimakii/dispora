@extends('layouts.app')

@section('title', 'Permintaan Bantuan Terkirim — Portal Kepemudaan Muara Enim')

@section('content')
<main id="konten-utama" style="max-width: 640px; margin: var(--space-8) auto; padding: 0 var(--space-4);">
    <div style="margin-bottom: var(--space-4);">
        <a href="{{ route('home') }}" class="btn-back">
            <x-icon name="arrow-left" size="14" />
            <span>Kembali ke Beranda</span>
        </a>
    </div>

    <div class="card" style="padding: var(--space-8); text-align: center; border: 1px solid var(--color-border); box-shadow: var(--shadow-sm);">
        <div style="width: 56px; height: 56px; border-radius: 50%; background: #dcfce7; color: #15803d; display: inline-flex; align-items: center; justify-content: center; margin-bottom: var(--space-4);">
            <x-icon name="check-circle" size="32" />
        </div>

        <h1 class="text-h1" style="color: var(--color-brand-900); font-size: 1.5rem; margin-bottom: var(--space-2);">
            Permintaan Bantuan Akun Diterima
        </h1>
        <p class="text-body" style="color: var(--color-ink-muted); margin-bottom: var(--space-6); font-size: var(--font-size-sm); line-height: 1.6;">
            Permintaan bantuan Anda telah tersimpan dalam sistem antrean layanan administrator Dispora Muara Enim. Petugas akan melakukan verifikasi identitas pemohon dan menghubungi kontak yang Anda berikan.
        </p>

        <div style="background: #f8fafc; border: 2px dashed var(--color-border); border-radius: var(--radius-md); padding: var(--space-5); margin-bottom: var(--space-6);">
            <div style="font-size: var(--font-size-xs); text-transform: uppercase; letter-spacing: 0.05em; color: var(--color-ink-muted); margin-bottom: var(--space-1); font-weight: 600;">
                Kode Tiket Bantuan Anda
            </div>
            <div style="font-size: 1.75rem; font-family: monospace; font-weight: 700; color: var(--color-brand-900); letter-spacing: 0.05em; user-select: all;" id="ticketCodeDisplay">
                {{ $code }}
            </div>
            <div style="font-size: var(--font-size-xs); color: var(--color-ink-muted); margin-top: var(--space-2);">
                Simpan kode ini beserta email / nomor kontak yang Anda daftarkan untuk memeriksa status penyelesaian tiket.
            </div>
        </div>

        <div style="display: flex; gap: var(--space-3); justify-content: center; flex-wrap: wrap;">
            <a href="{{ route('support.status') }}" class="btn btn-primary" style="padding: 0.625rem 1.25rem;">
                <x-icon name="search" size="14" />
                <span>Periksa Status Tiket</span>
            </a>
            <a href="{{ route('home') }}" class="btn btn-secondary" style="padding: 0.625rem 1.25rem;">
                <span>Kembali ke Beranda</span>
            </a>
        </div>
    </div>
</main>
@endsection

