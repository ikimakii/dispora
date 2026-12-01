@extends('layouts.app')

@section('title', 'Manajemen Pengumuman Dispora')

@section('content')
@php
    $announcements = $announcements ?? \App\Models\Announcement::orderByDesc('publish_at')->paginate(10);
    $search = $search ?? request('q', '');
@endphp

<div style="max-width: 1280px; margin: var(--space-8) auto; padding: 0 var(--space-4);" x-data="{ showCreate: false, editId: null }">
    <div style="margin-bottom: var(--space-4);">
        <a href="{{ route('dispora.dashboard') }}" class="btn-back">
            <x-icon name="arrow-left" size="14" />
            <span>Kembali ke Dashboard Dispora</span>
        </a>
    </div>

    <div class="profile-layout">
        <div>
            <x-role-sidebar />
        </div>

        <div style="min-width: 0;">
            <div style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: var(--space-4); margin-bottom: var(--space-6);">
                <div>
                    <nav aria-label="Breadcrumb" class="page-header__breadcrumb">
                        <a href="{{ route('dispora.dashboard') }}">Dashboard</a> / <span>Pengumuman</span>
                    </nav>
                    <h1 class="text-h1" style="color: var(--color-heading); margin-bottom: var(--space-1);">
                        Manajemen Pengumuman Dispora
                    </h1>
                    <p class="text-body" style="color: var(--color-ink-muted); margin: 0;">
                        Publikasikan pengumuman resmi, banner info beranda, dan notifikasi modal bagi seluruh pemuda.
                    </p>
                </div>
                <button type="button" @click="showCreate = !showCreate" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 0.45rem;">
                    <x-icon name="plus" size="16" />
                    <span x-text="showCreate ? 'Tutup Form' : 'Buat Pengumuman Baru'"></span>
                </button>
            </div>

            {{-- Form Tambah Pengumuman --}}
            <div x-show="showCreate" x-cloak class="card" style="margin-bottom: var(--space-6); border-top: 3px solid var(--color-accent-400);">
                <div class="card-header">
                    <h2 class="text-h3" style="margin: 0; color: var(--color-heading);">Publikasikan Pengumuman Baru</h2>
                </div>
                <form method="POST" action="{{ route('dispora.announcements.store') }}">
                    @csrf
                    <div class="card-body" style="display: flex; flex-direction: column; gap: var(--space-4);">
                        <div class="form-group">
                            <label for="ann-title" class="form-label">Judul Pengumuman <span class="form-required">(wajib)</span></label>
                            <input type="text" id="ann-title" name="title" class="form-control" required placeholder="Contoh: Pembukaan Seleksi Pemuda Pelopor 2026">
                        </div>
                        <div class="form-group">
                            <label for="ann-content" class="form-label">Isi Pengumuman <span class="form-required">(wajib)</span></label>
                            <textarea id="ann-content" name="content" rows="4" class="form-control" required placeholder="Tuliskan detail jadwal, syarat, dan tautan informasi resmi..."></textarea>
                        </div>
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: var(--space-4);">
                            <div class="form-group">
                                <label for="ann-publish" class="form-label">Tanggal Terbit</label>
                                <input type="datetime-local" id="ann-publish" name="publish_at" class="form-control" value="{{ now()->format('Y-m-d\TH:i') }}">
                            </div>
                            <div class="form-group">
                                <label for="ann-expire" class="form-label">Berakhir Pada (Opsional)</label>
                                <input type="datetime-local" id="ann-expire" name="expire_at" class="form-control">
                            </div>
                        </div>
                        <div style="display: flex; gap: var(--space-6); flex-wrap: wrap;">
                            <label style="display: inline-flex; align-items: center; gap: 0.5rem; font-size: 0.875rem; cursor: pointer;">
                                <input type="checkbox" name="is_active" value="1" checked>
                                <span>Aktif (Ditampilkan ke publik)</span>
                            </label>
                            <label style="display: inline-flex; align-items: center; gap: 0.5rem; font-size: 0.875rem; cursor: pointer;">
                                <input type="checkbox" name="show_as_banner" value="1">
                                <span>Tampilkan sebagai Banner Atas</span>
                            </label>
                            <label style="display: inline-flex; align-items: center; gap: 0.5rem; font-size: 0.875rem; cursor: pointer;">
                                <input type="checkbox" name="show_as_modal" value="1">
                                <span>Tampilkan sebagai Pop-up Modal</span>
                            </label>
                        </div>
                    </div>
                    <div class="card-footer" style="display: flex; justify-content: flex-end; gap: var(--space-2);">
                        <button type="button" @click="showCreate = false" class="btn btn-secondary btn-sm">Batal</button>
                        <button type="submit" class="btn btn-primary btn-sm">Simpan &amp; Publikasikan</button>
                    </div>
                </form>
            </div>

            {{-- Pencarian --}}
            <div class="card" style="padding: var(--space-4); margin-bottom: var(--space-5);">
                <form method="GET" action="{{ route('dispora.announcements') }}" style="display: flex; gap: var(--space-3); flex-wrap: wrap;">
                    <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Cari judul atau isi pengumuman..." style="flex: 1; min-width: 200px; min-height: 38px;">
                    @if($search)
                        <a href="{{ route('dispora.announcements') }}" class="btn btn-secondary btn-sm">Reset</a>
                    @endif
                    <button type="submit" class="btn btn-primary btn-sm">Cari</button>
                </form>
            </div>

            {{-- Daftar Pengumuman --}}
            <div class="card">
                @forelse($announcements as $a)
                    <div style="padding: var(--space-5); border-bottom: 1px solid var(--color-border);">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: var(--space-3);">
                            <div style="flex: 1; min-width: 220px;">
                                <div style="display: flex; align-items: center; gap: 0.45rem; flex-wrap: wrap; margin-bottom: 0.35rem;">
                                    <span class="badge {{ $a->is_active ? 'badge-success' : 'badge-neutral' }}">
                                        {{ $a->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                    @if($a->show_as_banner)
                                        <span class="badge badge-info">Banner Atas</span>
                                    @endif
                                    @if($a->show_as_modal)
                                        <span class="badge badge-warning">Modal Pop-up</span>
                                    @endif
                                    <span style="font-size: 0.75rem; color: var(--color-ink-muted);">
                                        Terbit: {{ $a->publish_at?->translatedFormat('d M Y, H:i') ?? '—' }}
                                    </span>
                                </div>
                                <h3 class="text-h3" style="margin: 0 0 0.25rem; color: var(--color-heading);">{{ $a->title }}</h3>
                                <p class="text-body-sm" style="margin: 0; color: var(--color-ink-muted); line-height: 1.55;">
                                    {{ \Illuminate\Support\Str::limit($a->content, 180) }}
                                </p>
                            </div>
                            <div style="display: flex; gap: 0.35rem; flex-wrap: wrap;">
                                <button type="button" @click="editId = (editId === {{ $a->id }} ? null : {{ $a->id }})" class="btn btn-secondary btn-sm">
                                    <x-icon name="pencil" size="14" />
                                    <span>Edit</span>
                                </button>
                                <form method="POST" action="{{ route('dispora.announcements.destroy', $a) }}" style="margin: 0;"
                                      data-confirm-title="Hapus Pengumuman"
                                      data-confirm="Apakah Anda yakin ingin menghapus pengumuman '{{ $a->title }}' secara permanen?"
                                      data-confirm-tone="danger"
                                      data-confirm-label="Ya, Hapus">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <x-icon name="trash-2" size="14" />
                                        <span>Hapus</span>
                                    </button>
                                </form>
                            </div>
                        </div>

                        {{-- Inline Edit Form --}}
                        <div x-show="editId === {{ $a->id }}" x-cloak style="margin-top: var(--space-4); padding-top: var(--space-4); border-top: 1px dashed var(--color-border);">
                            <form method="POST" action="{{ route('dispora.announcements.update', $a) }}" style="display: flex; flex-direction: column; gap: var(--space-3);">
                                @csrf
                                @method('PUT')
                                <div class="form-group">
                                    <label class="form-label">Judul</label>
                                    <input type="text" name="title" class="form-control" value="{{ $a->title }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Isi Pengumuman</label>
                                    <textarea name="content" rows="3" class="form-control" required>{{ $a->content }}</textarea>
                                </div>
                                <div style="display: flex; gap: var(--space-5); flex-wrap: wrap;">
                                    <label style="display: inline-flex; align-items: center; gap: 0.4rem; font-size: 0.875rem;">
                                        <input type="checkbox" name="is_active" value="1" {{ $a->is_active ? 'checked' : '' }}>
                                        <span>Aktif</span>
                                    </label>
                                    <label style="display: inline-flex; align-items: center; gap: 0.4rem; font-size: 0.875rem;">
                                        <input type="checkbox" name="show_as_banner" value="1" {{ $a->show_as_banner ? 'checked' : '' }}>
                                        <span>Banner Atas</span>
                                    </label>
                                    <label style="display: inline-flex; align-items: center; gap: 0.4rem; font-size: 0.875rem;">
                                        <input type="checkbox" name="show_as_modal" value="1" {{ $a->show_as_modal ? 'checked' : '' }}>
                                        <span>Pop-up Modal</span>
                                    </label>
                                </div>
                                <div style="display: flex; justify-content: flex-end; gap: var(--space-2);">
                                    <button type="button" @click="editId = null" class="btn btn-secondary btn-sm">Batal</button>
                                    <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <div class="empty-state__icon"><x-icon name="megaphone" size="22" /></div>
                        <div class="empty-state__title">Belum ada pengumuman</div>
                        <p class="text-body-sm" style="margin: 0;">Klik tombol "Buat Pengumuman Baru" untuk mempublikasikan informasi resmi.</p>
                    </div>
                @endforelse

                @if(method_exists($announcements, 'hasPages') && $announcements->hasPages())
                    <div style="padding: var(--space-4) var(--space-5);">
                        {{ $announcements->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
