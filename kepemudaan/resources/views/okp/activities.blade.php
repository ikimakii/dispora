@extends('layouts.app')

@section('title', 'Kegiatan Organisasi (OKP)')

@section('content')
@php
    $org = $org ?? auth()->user()->organization;
    $activities = $activities ?? ($org ? \App\Models\Activity::where('organization_id', $org->id)->orderByDesc('start_date')->paginate(15) : collect());
    $activityTypes = $activityTypes ?? \App\Models\ActivityType::orderBy('name')->get();
@endphp

<div style="max-width: 1280px; margin: var(--space-8) auto; padding: 0 var(--space-4);" x-data="{ showCreate: false }">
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
            <div style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: var(--space-4); margin-bottom: var(--space-6);">
                <div>
                    <nav aria-label="Breadcrumb" class="page-header__breadcrumb">
                        <a href="{{ route('okp.dashboard') }}">Dashboard OKP</a> / <span>Kegiatan</span>
                    </nav>
                    <h1 class="text-h1" style="color: var(--color-heading); margin-bottom: var(--space-1);">
                        Kegiatan &amp; Program Kerja OKP
                    </h1>
                    <p class="text-body" style="color: var(--color-ink-muted); margin: 0;">
                        Laporkan atau ajukan kegiatan organisasi untuk dicatat dalam katalog resmi kepemudaan Dispora.
                    </p>
                </div>
                <button type="button" @click="showCreate = !showCreate" class="btn btn-primary btn-sm">
                    <x-icon name="plus" size="14" />
                    <span x-text="showCreate ? 'Tutup Form' : 'Ajukan Kegiatan Baru'"></span>
                </button>
            </div>

            <div x-show="showCreate" x-cloak class="card" style="margin-bottom: var(--space-5); border-top: 3px solid var(--color-accent-400);">
                <div class="card-header"><h2 class="text-h3" style="margin: 0;">Usulkan Kegiatan Organisasi</h2></div>
                <form method="POST" action="{{ route('okp.activities.store') }}">
                    @csrf
                    <div class="card-body" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: var(--space-4);">
                        <div class="form-group">
                            <label class="form-label">Nama Kegiatan <span class="form-required">(wajib)</span></label>
                            <input type="text" name="name" class="form-control" required placeholder="Contoh: Bakti Sosial Pemuda Desa">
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
                            <label class="form-label">Lokasi <span class="form-required">(wajib)</span></label>
                            <input type="text" name="location" class="form-control" required placeholder="Lokasi pelaksanaan kegiatan">
                        </div>
                        <div class="form-group" style="grid-column: 1 / -1;">
                            <label class="form-label">Deskripsi Singkat</label>
                            <textarea name="description" rows="2" class="form-control"></textarea>
                        </div>
                    </div>
                    <div class="card-footer" style="display: flex; justify-content: flex-end; gap: var(--space-2);">
                        <button type="button" @click="showCreate = false" class="btn btn-secondary btn-sm">Batal</button>
                        <button type="submit" class="btn btn-primary btn-sm">Kirim Usulan Kegiatan</button>
                    </div>
                </form>
            </div>

            <div class="card">
                <div class="table-wrap" style="border: none;">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nama Kegiatan</th>
                                <th>Tanggal</th>
                                <th>Lokasi</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($activities as $act)
                                <tr>
                                    <td style="font-weight: 600;">{{ $act->name }}</td>
                                    <td>{{ $act->start_date?->translatedFormat('d M Y') ?? '—' }}</td>
                                    <td>{{ $act->location ?: '—' }}</td>
                                    <td>
                                        <span class="badge {{ $act->activity_status === 'official' ? 'badge-success' : 'badge-warning' }}">
                                            {{ ucfirst($act->activity_status ?? 'proposed') }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" style="padding: var(--space-8); text-align: center; color: var(--color-ink-muted);">
                                        Belum ada kegiatan yang diajukan oleh organisasi ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
