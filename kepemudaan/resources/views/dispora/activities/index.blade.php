@extends('layouts.app')

@section('title', 'Data Kegiatan & Pelatihan Kepemudaan')

@section('content')
@php
    $activities = $activities ?? \App\Models\Activity::with(['activityType', 'agency', 'organization'])->withCount('participations')->orderByDesc('start_date')->paginate(15);
    $activityTypes = $activityTypes ?? \App\Models\ActivityType::orderBy('name')->get();
    $organizations = $organizations ?? \App\Models\Organization::where('verification_status', 'approved')->orderBy('name')->get();
    $filters = $filters ?? ['q' => request('q', ''), 'status' => request('status', '')];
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
                        <a href="{{ route('dispora.dashboard') }}">Dashboard</a> / <span>Kegiatan</span>
                    </nav>
                    <h1 class="text-h1" style="color: var(--color-heading); margin-bottom: var(--space-1);">
                        Kegiatan &amp; Pelatihan Kepemudaan
                    </h1>
                    <p class="text-body" style="color: var(--color-ink-muted); margin: 0;">
                        Kelola katalog kegiatan, workshop, jambore, pelatihan resmi Dispora, dan usulan kegiatan OKP.
                    </p>
                </div>
                <button type="button" @click="showCreate = !showCreate" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 0.45rem;">
                    <x-icon name="plus" size="16" />
                    <span x-text="showCreate ? 'Tutup Form' : 'Tambah Kegiatan Baru'"></span>
                </button>
            </div>

            {{-- Form Tambah Kegiatan --}}
            <div x-show="showCreate" x-cloak class="card" style="margin-bottom: var(--space-6); border-top: 3px solid var(--color-accent-400);">
                <div class="card-header">
                    <h2 class="text-h3" style="margin: 0; color: var(--color-heading);">Tambah Kegiatan Resmi / Pelatihan</h2>
                </div>
                <form method="POST" action="{{ route('dispora.activities.store') }}">
                    @csrf
                    <div class="card-body" style="display: flex; flex-direction: column; gap: var(--space-4);">
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 240px), 1fr)); gap: var(--space-4);">
                            <div class="form-group">
                                <label class="form-label">Nama Kegiatan <span class="form-required">(wajib)</span></label>
                                <input type="text" name="name" class="form-control" required placeholder="Contoh: Pelatihan Kewirausahaan Pemuda 2026">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Jenis Kegiatan</label>
                                <select name="activity_type_id" class="form-control">
                                    <option value="">Pilih jenis (opsional)...</option>
                                    @foreach($activityTypes as $at)
                                        <option value="{{ $at->id }}">{{ $at->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Tanggal Mulai <span class="form-required">(wajib)</span></label>
                                <input type="date" name="start_date" class="form-control" required value="{{ now()->format('Y-m-d') }}">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Tanggal Selesai</label>
                                <input type="date" name="end_date" class="form-control">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Lokasi Pelaksanaan <span class="form-required">(wajib)</span></label>
                                <input type="text" name="location" class="form-control" required placeholder="Contoh: Gedung Kesenian Putri Dayang Rindu">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Mitra OKP (Opsional)</label>
                                <select name="organization_id" class="form-control">
                                    <option value="">Dispora Kabupaten Muara Enim</option>
                                    @foreach($organizations as $org)
                                        <option value="{{ $org->id }}">{{ $org->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Status Kegiatan</label>
                                <select name="activity_status" class="form-control" required>
                                    <option value="official">Resmi (Official)</option>
                                    <option value="verified">Terverifikasi</option>
                                    <option value="proposed">Usulan (Proposed)</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Deskripsi Singkat</label>
                            <textarea name="description" rows="2" class="form-control" placeholder="Rincian agenda, target peserta, atau narasumber..."></textarea>
                        </div>
                    </div>
                    <div class="card-footer" style="display: flex; justify-content: flex-end; gap: var(--space-2);">
                        <button type="button" @click="showCreate = false" class="btn btn-secondary btn-sm">Batal</button>
                        <button type="submit" class="btn btn-primary btn-sm">Simpan Kegiatan</button>
                    </div>
                </form>
            </div>

            {{-- Filter & Search --}}
            <div class="card" style="padding: var(--space-4); margin-bottom: var(--space-5);">
                <form method="GET" action="{{ route('dispora.activities') }}" style="display: flex; gap: var(--space-3); flex-wrap: wrap; align-items: center;">
                    <input type="text" name="q" value="{{ $filters['q'] }}" class="form-control" placeholder="Cari nama kegiatan atau lokasi..." style="flex: 1; min-width: 200px; min-height: 38px;">
                    <select name="status" class="form-control" style="width: auto; min-width: 170px; min-height: 38px;">
                        <option value="">Semua Status</option>
                        <option value="official" {{ $filters['status'] === 'official' ? 'selected' : '' }}>Resmi (Official)</option>
                        <option value="verified" {{ $filters['status'] === 'verified' ? 'selected' : '' }}>Terverifikasi</option>
                        <option value="proposed" {{ $filters['status'] === 'proposed' ? 'selected' : '' }}>Usulan (Proposed)</option>
                        <option value="cancelled" {{ $filters['status'] === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                    @if($filters['q'] || $filters['status'])
                        <a href="{{ route('dispora.activities') }}" class="btn btn-secondary btn-sm">Reset</a>
                    @endif
                    <button type="submit" class="btn btn-primary btn-sm">Terapkan</button>
                </form>
            </div>

            {{-- Tabel Kegiatan --}}
            <div class="card">
                <div class="table-wrap" style="border: none;">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nama Kegiatan</th>
                                <th>Penyelenggara</th>
                                <th>Tanggal &amp; Lokasi</th>
                                <th>Peserta</th>
                                <th>Status</th>
                                <th style="text-align: right;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($activities as $act)
                                <tr>
                                    <td>
                                        <div style="font-weight: 600; color: var(--color-heading);">{{ $act->name }}</div>
                                        @if($act->activityType)
                                            <div style="font-size: 0.75rem; color: var(--color-ink-muted);">{{ $act->activityType->name }}</div>
                                        @endif
                                    </td>
                                    <td style="font-size: 0.875rem;">
                                        {{ $act->organization?->name ?? $act->agency?->name ?? 'Dispora Muara Enim' }}
                                    </td>
                                    <td style="font-size: 0.8125rem;">
                                        <div style="font-weight: 500;">{{ $act->start_date?->translatedFormat('d M Y') ?? '—' }}</div>
                                        <div style="color: var(--color-ink-muted);">{{ $act->location ?? '—' }}</div>
                                    </td>
                                    <td>
                                        <span class="badge badge-neutral">{{ $act->participations_count ?? 0 }} Peserta</span>
                                    </td>
                                    <td>
                                        <span class="badge {{ $act->activity_status === 'official' ? 'badge-success' : ($act->activity_status === 'cancelled' || $act->activity_status === 'rejected' ? 'badge-danger' : 'badge-warning') }}">
                                            {{ ucfirst($act->activity_status ?? $act->verification_status ?? 'draft') }}
                                        </span>
                                    </td>
                                    <td style="text-align: right; white-space: nowrap;">
                                        <div style="display: inline-flex; gap: 0.3rem;">
                                            <button type="button" @click="editId = (editId === {{ $act->id }} ? null : {{ $act->id }})" class="btn btn-secondary btn-sm">Edit</button>
                                            <form method="POST" action="{{ route('dispora.activities.destroy', $act) }}" style="margin: 0;"
                                                  data-confirm-title="Hapus Kegiatan"
                                                  data-confirm="Apakah Anda yakin ingin menghapus kegiatan '{{ $act->name }}' secara permanen?"
                                                  data-confirm-tone="danger"
                                                  data-confirm-label="Ya, Hapus">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                <tr x-show="editId === {{ $act->id }}" x-cloak>
                                    <td colspan="6" style="background: var(--color-surface-muted); padding: var(--space-4);">
                                        <form method="POST" action="{{ route('dispora.activities.update', $act) }}" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: var(--space-3); align-items: end;">
                                            @csrf
                                            @method('PUT')
                                            <div class="form-group">
                                                <label class="form-label" style="font-size: 0.75rem;">Nama Kegiatan</label>
                                                <input type="text" name="name" class="form-control" value="{{ $act->name }}" required style="min-height: 36px;">
                                            </div>
                                            <div class="form-group">
                                                <label class="form-label" style="font-size: 0.75rem;">Tanggal</label>
                                                <input type="date" name="start_date" class="form-control" value="{{ $act->start_date?->format('Y-m-d') }}" required style="min-height: 36px;">
                                            </div>
                                            <div class="form-group">
                                                <label class="form-label" style="font-size: 0.75rem;">Lokasi</label>
                                                <input type="text" name="location" class="form-control" value="{{ $act->location }}" required style="min-height: 36px;">
                                            </div>
                                            <div class="form-group">
                                                <label class="form-label" style="font-size: 0.75rem;">Status</label>
                                                <select name="activity_status" class="form-control" style="min-height: 36px;">
                                                    <option value="official" {{ $act->activity_status === 'official' ? 'selected' : '' }}>Resmi (Official)</option>
                                                    <option value="verified" {{ $act->activity_status === 'verified' ? 'selected' : '' }}>Terverifikasi</option>
                                                    <option value="proposed" {{ $act->activity_status === 'proposed' ? 'selected' : '' }}>Usulan</option>
                                                    <option value="cancelled" {{ $act->activity_status === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                                                </select>
                                            </div>
                                            <div style="display: flex; gap: 0.35rem;">
                                                <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                                                <button type="button" @click="editId = null" class="btn btn-secondary btn-sm">Tutup</button>
                                            </div>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" style="padding: var(--space-8); text-align: center; color: var(--color-ink-muted);">
                                        Belum ada kegiatan kepemudaan terdaftar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if(method_exists($activities, 'hasPages') && $activities->hasPages())
                    <div style="padding: var(--space-4) var(--space-5); border-top: 1px solid var(--color-border);">
                        {{ $activities->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
