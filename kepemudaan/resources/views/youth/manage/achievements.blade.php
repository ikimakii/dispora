@extends('layouts.app')

@section('title', 'Edit Prestasi Pemuda — Dispora Muara Enim')

@section('content')
<div style="max-width: 1280px; margin: var(--space-8) auto; padding: 0 var(--space-4);">
    <div class="profile-layout">
        <div>
            <x-role-sidebar />
        </div>
        <div style="min-width: 0;" x-data="{ editId: null }">
            <div style="margin-bottom: var(--space-5); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: var(--space-3);">
                <div>
                    <a href="{{ route('youth.dashboard') }}" class="btn-back" style="margin-bottom: var(--space-2);">
                        <x-icon name="arrow-left" size="14" />
                        <span>Kembali ke Dashboard</span>
                    </a>
                    <h1 class="text-h1" style="margin: 0; color: var(--color-brand-900);">Edit Prestasi &amp; Penghargaan</h1>
                    <p class="text-body-sm" style="color: var(--color-ink-muted); margin: 0.25rem 0 0;">
                        Tambah, perbarui, atau hapus data prestasi Anda secara mandiri kapan saja.
                    </p>
                </div>
                <span class="badge badge-primary" style="font-size: 0.8125rem;">{{ $achievements->count() }} Prestasi Tercatat</span>
            </div>

            @if(session('success'))
                <div role="status" style="background: var(--color-success-bg); color: var(--color-success-fg); padding: var(--space-3) var(--space-4); border-radius: var(--radius-sm); margin-bottom: var(--space-5); font-size: 0.875rem; display: flex; align-items: center; gap: 0.5rem;">
                    <x-icon name="check-circle" size="16" />
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div role="alert" style="background: var(--color-danger-bg); border: 1px solid #f0b8b9; color: var(--color-danger-fg); padding: var(--space-3) var(--space-4); border-radius: var(--radius-sm); margin-bottom: var(--space-5); font-size: 0.875rem;">
                    <ul style="margin: 0; padding-left: 1.25rem;">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Form Tambah Prestasi Baru --}}
            <div class="card" style="margin-bottom: var(--space-6);">
                <div class="card-header">
                    <h2 class="text-h3" style="margin: 0;">+ Tambah Prestasi Baru</h2>
                </div>
                <form method="POST" action="{{ route('youth.manage.achievements.store') }}"
                      data-confirm-title="Simpan Prestasi Baru"
                      data-confirm="Apakah data prestasi baru yang Anda masukkan sudah benar?"
                      data-confirm-label="Ya, Simpan Prestasi">
                    @csrf
                    <div class="card-body">
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 210px), 1fr)); gap: var(--space-4); margin-bottom: var(--space-4);">
                            <div class="form-group">
                                <label for="title" class="form-label">Nama / Judul Prestasi <span class="form-required">*</span></label>
                                <input type="text" id="title" name="title" class="form-control" required maxlength="200" value="{{ old('title') }}" placeholder="Contoh: Juara 1 Pemuda Pelopor">
                            </div>
                            <div class="form-group">
                                <label for="level" class="form-label">Tingkat Kejuaraan <span class="form-required">*</span></label>
                                <select id="level" name="level" class="form-control" required>
                                    <option value="">— Pilih Tingkat —</option>
                                    @foreach(['desa' => 'Desa / Kelurahan', 'kecamatan' => 'Kecamatan', 'kabupaten' => 'Kabupaten', 'provinsi' => 'Provinsi', 'nasional' => 'Nasional', 'internasional' => 'Internasional'] as $val => $lbl)
                                        <option value="{{ $val }}" {{ old('level') === $val ? 'selected' : '' }}>Tingkat {{ $lbl }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="year" class="form-label">Tahun Perolehan <span class="form-required">*</span></label>
                                <input type="number" id="year" name="year" class="form-control" required min="2000" max="{{ date('Y') }}" value="{{ old('year', date('Y')) }}">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="description" class="form-label">Penyelenggara / Keterangan (Opsional)</label>
                            <input type="text" id="description" name="description" class="form-control" maxlength="500" value="{{ old('description') }}" placeholder="Contoh: Dispora Kabupaten Muara Enim">
                        </div>
                    </div>
                    <div class="card-footer" style="display: flex; justify-content: flex-end;">
                        <button type="submit" class="btn btn-primary btn-sm">+ Simpan Prestasi</button>
                    </div>
                </form>
            </div>

            {{-- Daftar Prestasi Tercatat (dengan Inline Edit & Hapus) --}}
            <div class="card">
                <div class="card-header">
                    <h2 class="text-h3" style="margin: 0;">Daftar Prestasi Anda</h2>
                </div>
                <div class="card-body">
                    @if($achievements->count() > 0)
                        <div style="display: flex; flex-direction: column; gap: var(--space-3);">
                            @foreach($achievements as $ach)
                                <div style="border: 1px solid var(--color-border); border-radius: 10px; padding: var(--space-4); background: var(--color-surface);">
                                    <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: var(--space-3); flex-wrap: wrap;">
                                        <div>
                                            <div style="display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
                                                <strong style="font-size: 0.95rem; color: var(--color-ink);">{{ $ach->title }}</strong>
                                                <span class="badge badge-primary" style="font-size: 0.72rem; text-transform: capitalize;">{{ $ach->level }}</span>
                                                <span style="font-size: 0.8125rem; color: var(--color-ink-muted);">({{ $ach->year }})</span>
                                            </div>
                                            @if($ach->description)
                                                <p class="text-body-sm" style="color: var(--color-ink-muted); margin: 0.3rem 0 0;">{{ $ach->description }}</p>
                                            @endif
                                        </div>
                                        <div style="display: inline-flex; gap: 0.45rem;">
                                            <button type="button" class="btn btn-secondary btn-sm" @click="editId = (editId === {{ $ach->id }} ? null : {{ $ach->id }})">
                                                <x-icon name="pencil" size="13" />
                                                <span>Edit</span>
                                            </button>
                                            <form method="POST" action="{{ route('youth.manage.achievements.destroy', $ach) }}" style="margin: 0;"
                                                  data-confirm-title="Hapus Data Prestasi"
                                                  data-confirm="Apakah Anda yakin ingin menghapus prestasi '{{ $ach->title }}'?"
                                                  data-confirm-tone="danger"
                                                  data-confirm-label="Ya, Hapus">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                            </form>
                                        </div>
                                    </div>

                                    {{-- Inline Edit Form --}}
                                    <div x-show="editId === {{ $ach->id }}" x-cloak style="margin-top: var(--space-4); padding-top: var(--space-4); border-top: 1px dashed var(--color-border);">
                                        <form method="POST" action="{{ route('youth.manage.achievements.update', $ach) }}"
                                              data-confirm-title="Simpan Perubahan Prestasi"
                                              data-confirm="Simpan perubahan pada prestasi '{{ $ach->title }}'?"
                                              data-confirm-label="Ya, Simpan Perubahan">
                                            @csrf
                                            @method('PUT')
                                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 190px), 1fr)); gap: var(--space-3); margin-bottom: var(--space-3);">
                                                <div class="form-group">
                                                    <label class="form-label" style="font-size: 0.78rem;">Judul Prestasi *</label>
                                                    <input type="text" name="title" class="form-control form-control-sm" value="{{ $ach->title }}" required maxlength="200">
                                                </div>
                                                <div class="form-group">
                                                    <label class="form-label" style="font-size: 0.78rem;">Tingkat *</label>
                                                    <select name="level" class="form-control form-control-sm" required>
                                                        @foreach(['desa' => 'Desa / Kelurahan', 'kecamatan' => 'Kecamatan', 'kabupaten' => 'Kabupaten', 'provinsi' => 'Provinsi', 'nasional' => 'Nasional', 'internasional' => 'Internasional'] as $val => $lbl)
                                                            <option value="{{ $val }}" {{ $ach->level === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label class="form-label" style="font-size: 0.78rem;">Tahun *</label>
                                                    <input type="number" name="year" class="form-control form-control-sm" value="{{ $ach->year }}" required min="2000" max="{{ date('Y') }}">
                                                </div>
                                            </div>
                                            <div class="form-group" style="margin-bottom: var(--space-3);">
                                                <label class="form-label" style="font-size: 0.78rem;">Penyelenggara / Keterangan</label>
                                                <input type="text" name="description" class="form-control form-control-sm" value="{{ $ach->description }}" maxlength="500">
                                            </div>
                                            <div style="display: flex; justify-content: flex-end; gap: 0.5rem;">
                                                <button type="button" class="btn btn-secondary btn-sm" @click="editId = null">Batal</button>
                                                <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="empty-state" style="padding: var(--space-6) var(--space-4); text-align: center;">
                            <div class="empty-state__icon" style="margin: 0 auto var(--space-2);">
                                <x-icon name="trophy" size="24" />
                            </div>
                            <p class="empty-state__title" style="margin: 0.25rem 0;">Belum ada prestasi tercatat</p>
                            <p class="text-body-sm" style="color: var(--color-ink-muted); margin: 0;">Gunakan formulir di atas untuk menambahkan prestasi Anda.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

