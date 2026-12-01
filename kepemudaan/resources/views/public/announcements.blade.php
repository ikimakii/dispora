@extends('layouts.app')

@section('title', 'Pengumuman Resmi')
@section('description', 'Daftar pengumuman resmi dari Bidang Pengembangan Pemuda, Dispora Kabupaten Muara Enim')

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
            <a href="{{ route('home') }}" style="color: var(--color-brand-600); text-decoration: none;">Beranda</a> / <span>Pengumuman</span>
        </nav>
        <h1 class="text-h1" style="color: var(--color-brand-900); margin-bottom: var(--space-2);">
            Pengumuman Resmi Dispora
        </h1>
        <p class="text-body" style="color: var(--color-ink-muted);">
            Informasi terkini seputar kegiatan kepemudaan, beasiswa, pelatihan, dan pendataan di Kabupaten Muara Enim.
        </p>
    </div>

    @forelse($announcements as $announcement)
        <article class="card" style="margin-bottom: var(--space-4); padding: var(--space-6);">
            <div style="font-size: var(--font-size-xs); color: var(--color-ink-muted); margin-bottom: var(--space-2);">
                Diterbitkan: {{ $announcement->publish_at ? \Carbon\Carbon::parse($announcement->publish_at)->format('d F Y') : '-' }}
            </div>
            <h2 class="text-h2" style="color: var(--color-brand-800); margin-bottom: var(--space-3);">
                {{ $announcement->title }}
            </h2>
            <div class="text-body" style="color: var(--color-ink-dark); line-height: 1.6;">
                {!! nl2br(e($announcement->content)) !!}
            </div>
        </article>
    @empty
        <div class="card" style="padding: var(--space-10); text-align: center; color: var(--color-ink-muted);">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="margin: 0 auto var(--space-3) auto; display: block; opacity: .5;" aria-hidden="true">
                <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            <p class="text-body" style="margin: 0;">Belum ada pengumuman resmi yang aktif saat ini.</p>
        </div>
    @endforelse

    @if(method_exists($announcements, 'links'))
        <div style="margin-top: var(--space-6);">
            {{ $announcements->links() }}
        </div>
    @endif
</div>
@endsection
