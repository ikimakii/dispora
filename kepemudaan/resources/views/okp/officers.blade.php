@extends('layouts.app')

@section('title', 'Susunan Pengurus Organisasi')

@section('content')
@php
    $org = $org ?? auth()->user()->organization;
    $periods = $periods ?? ($org ? \App\Models\OrganizationPeriod::where('organization_id', $org->id)->with('officers')->orderByDesc('start_year')->get() : collect());
@endphp

<div style="max-width: 1280px; margin: var(--space-8) auto; padding: 0 var(--space-4);" x-data="{ showPeriodForm: false, showOfficerForm: false }">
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
                        <a href="{{ route('okp.dashboard') }}">Dashboard OKP</a> / <span>Pengurus</span>
                    </nav>
                    <h1 class="text-h1" style="color: var(--color-heading); margin-bottom: var(--space-1);">
                        Susunan Pengurus per Periode
                    </h1>
                    <p class="text-body" style="color: var(--color-ink-muted); margin: 0;">
                        Kelola masa bakti kepengurusan dan daftar pengurus inti organisasi kepemudaan Anda.
                    </p>
                </div>
                <div style="display: flex; gap: var(--space-2); flex-wrap: wrap;">
                    <button type="button" @click="showPeriodForm = !showPeriodForm" class="btn btn-secondary btn-sm">
                        <x-icon name="plus" size="14" />
                        <span>Tambah Periode</span>
                    </button>
                    @if($periods->count() > 0)
                        <button type="button" @click="showOfficerForm = !showOfficerForm" class="btn btn-primary btn-sm">
                            <x-icon name="user-plus" size="14" />
                            <span>Tambah Pengurus</span>
                        </button>
                    @endif
                </div>
            </div>

            {{-- Form Tambah Periode --}}
            <div x-show="showPeriodForm" x-cloak class="card" style="margin-bottom: var(--space-5); border-top: 3px solid var(--color-brand-700);">
                <div class="card-header"><h2 class="text-h3" style="margin: 0;">Buat Periode Kepengurusan Baru</h2></div>
                <form method="POST" action="{{ route('okp.periods.store') }}">
                    @csrf
                    <div class="card-body" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: var(--space-4);">
                        <div class="form-group">
                            <label class="form-label">Label Periode</label>
                            <input type="text" name="label" class="form-control" required placeholder="Contoh: Periode 2025–2028">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Tahun Mulai</label>
                            <input type="number" name="start_year" class="form-control" required value="{{ now()->year }}" min="1990" max="2100">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Tahun Berakhir</label>
                            <input type="number" name="end_year" class="form-control" value="{{ now()->year + 3 }}" min="1990" max="2100">
                        </div>
                    </div>
                    <div class="card-footer" style="display: flex; justify-content: flex-end; gap: var(--space-2);">
                        <button type="button" @click="showPeriodForm = false" class="btn btn-secondary btn-sm">Batal</button>
                        <button type="submit" class="btn btn-primary btn-sm">Simpan Periode</button>
                    </div>
                </form>
            </div>

            {{-- Form Tambah Pengurus --}}
            @if($periods->count() > 0)
                <div x-show="showOfficerForm" x-cloak class="card" style="margin-bottom: var(--space-5); border-top: 3px solid var(--color-accent-400);">
                    <div class="card-header"><h2 class="text-h3" style="margin: 0;">Tambah Pengurus Inti</h2></div>
                    <form method="POST" action="{{ route('okp.officers.store') }}">
                        @csrf
                        <div class="card-body" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: var(--space-4);">
                            <div class="form-group">
                                <label class="form-label">Periode Kepengurusan</label>
                                <select name="period_id" class="form-control" required>
                                    @foreach($periods as $p)
                                        <option value="{{ $p->id }}">{{ $p->label }} ({{ $p->start_year }}–{{ $p->end_year ?? 'Sekarang' }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Nama Lengkap Pengurus</label>
                                <input type="text" name="name_snapshot" class="form-control" required placeholder="Nama lengkap sesuai KTP">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Jabatan</label>
                                <input type="text" name="position" class="form-control" required placeholder="Contoh: Ketua Umum / Sekretaris">
                            </div>
                        </div>
                        <div class="card-footer" style="display: flex; justify-content: flex-end; gap: var(--space-2);">
                            <button type="button" @click="showOfficerForm = false" class="btn btn-secondary btn-sm">Batal</button>
                            <button type="submit" class="btn btn-primary btn-sm">Simpan Pengurus</button>
                        </div>
                    </form>
                </div>
            @endif

            {{-- Daftar Periode & Pengurus --}}
            @forelse($periods as $period)
                <div class="card" style="margin-bottom: var(--space-5);">
                    <div class="card-header">
                        <div>
                            <h2 class="text-h3" style="margin: 0; color: var(--color-heading);">{{ $period->label }}</h2>
                            <span style="font-size: 0.8125rem; color: var(--color-ink-muted);">{{ $period->start_year }} – {{ $period->end_year ?? 'Sekarang' }}</span>
                        </div>
                        <span class="badge {{ $period->status === 'active' ? 'badge-success' : 'badge-neutral' }}">
                            {{ $period->status === 'active' ? 'Periode Aktif' : 'Selesai' }}
                        </span>
                    </div>
                    <div class="table-wrap" style="border: none;">
                        <table class="table table-dense">
                            <thead>
                                <tr>
                                    <th>Nama Pengurus</th>
                                    <th>Jabatan</th>
                                    <th style="text-align: right;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($period->officers as $off)
                                    <tr>
                                        <td style="font-weight: 600;">{{ $off->youth?->name ?? $off->name_snapshot }}</td>
                                        <td>{{ $off->position }}</td>
                                        <td style="text-align: right;">
                                            <form method="POST" action="{{ route('okp.officers.destroy', $off) }}" style="margin: 0;"
                                                  data-confirm-title="Hapus Pengurus OKP"
                                                  data-confirm="Apakah Anda yakin ingin menghapus data pengurus ini dari periode kepengurusan?"
                                                  data-confirm-tone="danger"
                                                  data-confirm-label="Ya, Hapus">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" style="text-align: center; color: var(--color-ink-muted); padding: var(--space-5);">
                                            Belum ada pengurus ditambahkan untuk periode ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @empty
                <div class="card empty-state">
                    <div class="empty-state__icon"><x-icon name="users" size="22" /></div>
                    <div class="empty-state__title">Belum ada periode kepengurusan</div>
                    <p class="text-body-sm" style="margin: 0;">Tambahkan periode kepengurusan terlebih dahulu untuk mencatat susunan pengurus.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
