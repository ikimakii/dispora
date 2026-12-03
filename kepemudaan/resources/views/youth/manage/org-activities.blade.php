@extends('layouts.app')

@section('title', 'Edit Organisasi & Kegiatan — Dispora Muara Enim')

@section('content')
@php
    $orgOptions = ($organizations ?? collect())->map(function ($org) {
        $region = $org->localVillage
            ? (($org->localVillage->type === 'kelurahan' ? 'Kel. ' : 'Desa ') . $org->localVillage->name . ($org->localVillage->district ? ', Kec. ' . $org->localVillage->district->name : ''))
            : ($org->outside_region_text ?: 'Kabupaten Muara Enim');
        $words = preg_split('/\s+/', trim((string) $org->name));
        $initials = strtoupper(mb_substr($words[0] ?? 'O', 0, 1) . mb_substr($words[1] ?? ($words[0] ?? 'K'), 0, 1));
        return [
            'id'       => (string) $org->id,
            'name'     => $org->name,
            'type'     => strtoupper((string) ($org->type ?: 'OKP')),
            'region'   => $region,
            'approved' => $org->verification_status === 'approved',
            'initials' => $initials,
        ];
    })->values();

    $activityOptions = ($activities ?? collect())->map(fn ($act) => [
        'id'       => (string) $act->id,
        'name'     => $act->name,
        'date'     => $act->start_date ? $act->start_date->translatedFormat('j M Y') : '',
        'location' => $act->location ?: '',
    ])->values();

    $managePayload = [
        'organizations' => $orgOptions,
        'activities'    => $activityOptions,
    ];
@endphp

<div style="max-width: 1280px; margin: var(--space-8) auto; padding: 0 var(--space-4);">
    <div class="profile-layout">
        <div>
            <x-role-sidebar />
        </div>
        <div style="min-width: 0;" x-data="{ editOrgId: null, editActId: null }">
            <div style="margin-bottom: var(--space-5); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: var(--space-3);">
                <div>
                    <a href="{{ route('youth.dashboard') }}" class="btn-back" style="margin-bottom: var(--space-2);">
                        <x-icon name="arrow-left" size="14" />
                        <span>Kembali ke Dashboard</span>
                    </a>
                    <h1 class="text-h1" style="margin: 0; color: var(--color-brand-900);">Edit Organisasi &amp; Kegiatan</h1>
                    <p class="text-body-sm" style="color: var(--color-ink-muted); margin: 0.25rem 0 0;">
                        Kelola riwayat keanggotaan OKP/komunitas serta pelatihan atau kegiatan yang pernah dan sedang Anda ikuti.
                    </p>
                </div>
                <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                    <span class="badge badge-primary">{{ $memberships->count() }} Organisasi</span>
                    <span class="badge badge-info">{{ $participations->count() }} Kegiatan</span>
                </div>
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

            {{-- ============================================================= --}}
            {{-- BAGIAN 1: ORGANISASI KEPEMUDAAN                               --}}
            {{-- ============================================================= --}}
            <div class="card" style="margin-bottom: var(--space-6);">
                <div class="card-header">
                    <h2 class="text-h3" style="margin: 0;">1. Riwayat Organisasi Kepemudaan</h2>
                </div>
                <div class="card-body">
                    {{-- Form Tambah Organisasi --}}
                    <div style="background: var(--color-surface-muted); border: 1px solid var(--color-border); border-radius: 10px; padding: var(--space-4); margin-bottom: var(--space-5);" x-data="manageOrgAdder()">
                        <h3 style="font-size: 0.95rem; font-weight: 700; margin: 0 0 0.75rem;">+ Tambah Organisasi Baru</h3>

                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 210px), 1fr)); gap: 0.6rem; margin-bottom: 0.85rem;">
                            <button type="button" @click="orgSource = 'registered'; dropdownOpen = false"
                                style="padding: 0.65rem 0.85rem; border-radius: 9px; text-align: left; cursor: pointer; border: 1.5px solid;"
                                :style="orgSource === 'registered' ? 'border-color: var(--color-brand-700); background: color-mix(in srgb, var(--color-brand-700) 7%, var(--color-surface));' : 'border-color: var(--color-border); background: var(--color-surface);'">
                                <div style="font-weight: 700; font-size: 0.84rem; color: var(--color-ink);">Organisasi Terdaftar Dispora ({{ $orgOptions->count() }})</div>
                                <div style="font-size: 0.73rem; color: var(--color-ink-muted);">Pilih dari database resmi OKP</div>
                            </button>
                            <button type="button" @click="orgSource = 'manual'; dropdownOpen = false"
                                style="padding: 0.65rem 0.85rem; border-radius: 9px; text-align: left; cursor: pointer; border: 1.5px solid;"
                                :style="orgSource === 'manual' ? 'border-color: var(--color-brand-700); background: color-mix(in srgb, var(--color-brand-700) 7%, var(--color-surface));' : 'border-color: var(--color-border); background: var(--color-surface);'">
                                <div style="font-weight: 700; font-size: 0.84rem; color: var(--color-ink);">Ketik Manual (Formalitas)</div>
                                <div style="font-size: 0.73rem; color: var(--color-ink-muted);">Jika organisasi belum terdaftar</div>
                            </button>
                        </div>

                        <form method="POST" action="{{ route('youth.manage.memberships.store') }}" @submit="prepareSubmit($event)"
                              data-confirm-title="Simpan Riwayat Organisasi"
                              data-confirm="Apakah data organisasi yang Anda masukkan sudah benar?"
                              data-confirm-label="Ya, Simpan Organisasi">
                            @csrf
                            <input type="hidden" name="org_source" :value="orgSource">
                            <input type="hidden" name="organization_id" :value="selectedId">

                            <div x-show="orgSource === 'registered'" style="margin-bottom: var(--space-3); position: relative;" @click.outside="dropdownOpen = false">
                                <label class="form-label" style="font-size: 0.8125rem;">Cari &amp; Pilih Organisasi Dispora *</label>
                                <input type="text" x-model="searchQuery" @focus="dropdownOpen = true" @click="dropdownOpen = true" @input="onSearch()" class="form-control" placeholder="Ketik nama organisasi (Karang Taruna, KNPI, Pramuka...)" autocomplete="off">
                                <div x-show="selectedId !== ''" style="margin-top: 4px; font-size: 0.78rem; color: var(--color-success-fg);">
                                    Terpilih: <strong x-text="selectedName"></strong>
                                </div>
                                <div x-show="dropdownOpen" style="position: absolute; z-index: 40; left: 0; right: 0; top: calc(100% + 4px); background: var(--color-surface); border: 1px solid var(--color-border); border-radius: 10px; box-shadow: 0 14px 30px rgba(15,23,42,0.16); max-height: 230px; overflow-y: auto;">
                                    <template x-for="org in filteredOrgs" :key="org.id">
                                        <button type="button" @click="pick(org)" style="width: 100%; text-align: left; padding: 0.6rem 0.8rem; border: none; border-bottom: 1px solid var(--color-border); background: transparent; cursor: pointer;">
                                            <div style="font-weight: 600; font-size: 0.85rem; color: var(--color-ink);" x-text="org.name"></div>
                                            <div style="font-size: 0.74rem; color: var(--color-ink-muted);" x-text="org.type + ' · ' + org.region"></div>
                                        </button>
                                    </template>
                                    <button type="button" @click="toManual()" style="width: 100%; text-align: left; padding: 0.65rem 0.8rem; border: none; background: var(--color-surface-muted); color: var(--color-brand-700); font-weight: 600; font-size: 0.8125rem; cursor: pointer;">
                                        + Tidak ada di daftar? Ketik manual (formalitas) &rarr;
                                    </button>
                                </div>
                            </div>

                            <div x-show="orgSource === 'manual'" style="margin-bottom: var(--space-3);">
                                <label class="form-label" style="font-size: 0.8125rem;">Nama Organisasi (Input Manual) *</label>
                                <input type="text" name="proposed_org_name" x-model="customName" class="form-control" maxlength="200" placeholder="Contoh: Ikatan Remaja Masjid / Komunitas Pemuda">
                            </div>

                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 170px), 1fr)); gap: var(--space-3); margin-bottom: var(--space-3);">
                                <div class="form-group">
                                    <label class="form-label" style="font-size: 0.8125rem;">Status Keikutsertaan *</label>
                                    <select name="participation_status" x-model="status" class="form-control" required>
                                        <option value="active">Sedang Aktif</option>
                                        <option value="past">Pernah Mengikuti</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label" style="font-size: 0.8125rem;">Jabatan / Peran</label>
                                    <input type="text" name="position" class="form-control" maxlength="100" placeholder="Anggota / Sekretaris / Ketua">
                                </div>
                                <div class="form-group">
                                    <label class="form-label" style="font-size: 0.8125rem;">Tahun Mulai *</label>
                                    <input type="number" name="start_year" class="form-control" min="1995" max="{{ date('Y') }}" value="{{ date('Y') }}" required>
                                </div>
                                <div class="form-group" x-show="status === 'past'">
                                    <label class="form-label" style="font-size: 0.8125rem;">Tahun Selesai</label>
                                    <input type="number" name="end_year" class="form-control" min="1995" max="{{ date('Y') }}">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm">+ Simpan Organisasi</button>
                        </form>
                    </div>

                    {{-- Daftar Organisasi (Edit Inline & Hapus) --}}
                    @forelse($memberships as $m)
                        <div style="border: 1px solid var(--color-border); border-left: 4px solid {{ $m->is_current ? '#16a34a' : '#64748b' }}; border-radius: 10px; padding: var(--space-4); margin-bottom: var(--space-3);">
                            <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: var(--space-3); flex-wrap: wrap;">
                                <div>
                                    <div style="display: flex; align-items: center; gap: 0.45rem; flex-wrap: wrap;">
                                        <strong style="font-size: 0.95rem; color: var(--color-ink);">{{ $m->org_display_name }}</strong>
                                        <span class="badge {{ $m->is_current ? 'badge-success' : 'badge-neutral' }}" style="font-size: 0.7rem;">
                                            {{ $m->is_current ? 'Sedang Aktif' : 'Pernah Mengikuti' }}
                                        </span>
                                        @if($m->organization_id)
                                            <span class="badge badge-info" style="font-size: 0.7rem;">Terdaftar Dispora</span>
                                        @else
                                            <span class="badge badge-warning" style="font-size: 0.7rem;">Input Manual</span>
                                        @endif
                                    </div>
                                    <p class="text-body-sm" style="color: var(--color-ink-muted); margin: 0.25rem 0 0;">
                                        {{ $m->position ?: 'Anggota' }} · Periode {{ $m->start_year }}{{ $m->is_current ? ' – sekarang' : ($m->end_year ? ' – ' . $m->end_year : '') }}
                                    </p>
                                </div>
                                <div style="display: inline-flex; gap: 0.45rem;">
                                    <button type="button" class="btn btn-secondary btn-sm" @click="editOrgId = (editOrgId === {{ $m->id }} ? null : {{ $m->id }})">Edit</button>
                                    <form method="POST" action="{{ route('youth.manage.memberships.destroy', $m) }}" style="margin: 0;"
                                          data-confirm-title="Hapus Riwayat Organisasi"
                                          data-confirm="Hapus riwayat organisasi '{{ $m->org_display_name }}'?"
                                          data-confirm-tone="danger"
                                          data-confirm-label="Ya, Hapus">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </div>

                            <div x-show="editOrgId === {{ $m->id }}" x-cloak style="margin-top: var(--space-3); padding-top: var(--space-3); border-top: 1px dashed var(--color-border);">
                                <form method="POST" action="{{ route('youth.manage.memberships.update', $m) }}"
                                      data-confirm-title="Simpan Perubahan Organisasi"
                                      data-confirm="Simpan perubahan pada riwayat organisasi ini?"
                                      data-confirm-label="Ya, Simpan Perubahan">
                                    @csrf
                                    @method('PUT')
                                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 160px), 1fr)); gap: var(--space-3); margin-bottom: var(--space-3);">
                                        @if(is_null($m->organization_id))
                                            <div class="form-group">
                                                <label class="form-label" style="font-size: 0.78rem;">Nama Organisasi</label>
                                                <input type="text" name="proposed_org_name" class="form-control form-control-sm" value="{{ $m->proposed_org_name }}" required maxlength="200">
                                            </div>
                                        @endif
                                        <div class="form-group">
                                            <label class="form-label" style="font-size: 0.78rem;">Status</label>
                                            <select name="participation_status" class="form-control form-control-sm" required>
                                                <option value="active" {{ $m->is_current ? 'selected' : '' }}>Sedang Aktif</option>
                                                <option value="past" {{ !$m->is_current ? 'selected' : '' }}>Pernah Mengikuti</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label" style="font-size: 0.78rem;">Jabatan</label>
                                            <input type="text" name="position" class="form-control form-control-sm" value="{{ $m->position }}" maxlength="100">
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label" style="font-size: 0.78rem;">Tahun Mulai</label>
                                            <input type="number" name="start_year" class="form-control form-control-sm" value="{{ $m->start_year }}" required min="1995" max="{{ date('Y') }}">
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label" style="font-size: 0.78rem;">Tahun Selesai</label>
                                            <input type="number" name="end_year" class="form-control form-control-sm" value="{{ $m->end_year }}" min="1995" max="{{ date('Y') }}">
                                        </div>
                                    </div>
                                    <div style="display: flex; justify-content: flex-end; gap: 0.5rem;">
                                        <button type="button" class="btn btn-secondary btn-sm" @click="editOrgId = null">Batal</button>
                                        <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-body-sm" style="color: var(--color-ink-muted); margin: 0;">Belum ada riwayat organisasi tercatat.</p>
                    @endforelse
                </div>
            </div>

            {{-- ============================================================= --}}
            {{-- BAGIAN 2: KEGIATAN & PELATIHAN                                --}}
            {{-- ============================================================= --}}
            <div class="card">
                <div class="card-header">
                    <h2 class="text-h3" style="margin: 0;">2. Keikutsertaan Kegiatan &amp; Pelatihan</h2>
                </div>
                <div class="card-body">
                    {{-- Form Tambah Kegiatan --}}
                    <div style="background: var(--color-surface-muted); border: 1px solid var(--color-border); border-radius: 10px; padding: var(--space-4); margin-bottom: var(--space-5);" x-data="manageActAdder()">
                        <h3 style="font-size: 0.95rem; font-weight: 700; margin: 0 0 0.75rem;">+ Tambah Kegiatan Baru</h3>

                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 210px), 1fr)); gap: 0.6rem; margin-bottom: 0.85rem;">
                            <button type="button" @click="actSource = 'registered'; dropdownOpen = false"
                                style="padding: 0.65rem 0.85rem; border-radius: 9px; text-align: left; cursor: pointer; border: 1.5px solid;"
                                :style="actSource === 'registered' ? 'border-color: var(--color-brand-700); background: color-mix(in srgb, var(--color-brand-700) 7%, var(--color-surface));' : 'border-color: var(--color-border); background: var(--color-surface);'">
                                <div style="font-weight: 700; font-size: 0.84rem; color: var(--color-ink);">Katalog Dispora ({{ $activityOptions->count() }})</div>
                                <div style="font-size: 0.73rem; color: var(--color-ink-muted);">Pilih kegiatan resmi terdaftar</div>
                            </button>
                            <button type="button" @click="actSource = 'manual'; dropdownOpen = false"
                                style="padding: 0.65rem 0.85rem; border-radius: 9px; text-align: left; cursor: pointer; border: 1.5px solid;"
                                :style="actSource === 'manual' ? 'border-color: var(--color-brand-700); background: color-mix(in srgb, var(--color-brand-700) 7%, var(--color-surface));' : 'border-color: var(--color-border); background: var(--color-surface);'">
                                <div style="font-weight: 700; font-size: 0.84rem; color: var(--color-ink);">Ketik Manual</div>
                                <div style="font-size: 0.73rem; color: var(--color-ink-muted);">Kegiatan / pelatihan eksternal</div>
                            </button>
                        </div>

                        <form method="POST" action="{{ route('youth.manage.participations.store') }}" @submit="prepareSubmit($event)"
                              data-confirm-title="Simpan Riwayat Kegiatan"
                              data-confirm="Apakah data kegiatan yang Anda masukkan sudah benar?"
                              data-confirm-label="Ya, Simpan Kegiatan">
                            @csrf
                            <input type="hidden" name="activity_source" :value="actSource">
                            <input type="hidden" name="activity_id" :value="selectedId">

                            <div x-show="actSource === 'registered'" style="margin-bottom: var(--space-3); position: relative;" @click.outside="dropdownOpen = false">
                                <label class="form-label" style="font-size: 0.8125rem;">Cari &amp; Pilih Kegiatan Dispora *</label>
                                <input type="text" x-model="searchQuery" @focus="dropdownOpen = true" @click="dropdownOpen = true" @input="onSearch()" class="form-control" placeholder="Ketik nama kegiatan (Jambore, Wirausaha, LKMO...)" autocomplete="off">
                                <div x-show="selectedId !== ''" style="margin-top: 4px; font-size: 0.78rem; color: var(--color-success-fg);">
                                    Terpilih: <strong x-text="selectedName"></strong>
                                </div>
                                <div x-show="dropdownOpen" style="position: absolute; z-index: 40; left: 0; right: 0; top: calc(100% + 4px); background: var(--color-surface); border: 1px solid var(--color-border); border-radius: 10px; box-shadow: 0 14px 30px rgba(15,23,42,0.16); max-height: 230px; overflow-y: auto;">
                                    <template x-for="act in filteredActs" :key="act.id">
                                        <button type="button" @click="pick(act)" style="width: 100%; text-align: left; padding: 0.6rem 0.8rem; border: none; border-bottom: 1px solid var(--color-border); background: transparent; cursor: pointer;">
                                            <div style="font-weight: 600; font-size: 0.85rem; color: var(--color-ink);" x-text="act.name"></div>
                                            <div style="font-size: 0.74rem; color: var(--color-ink-muted);" x-text="[act.date, act.location].filter(Boolean).join(' · ')"></div>
                                        </button>
                                    </template>
                                    <button type="button" @click="toManual()" style="width: 100%; text-align: left; padding: 0.65rem 0.8rem; border: none; background: var(--color-surface-muted); color: var(--color-brand-700); font-weight: 600; font-size: 0.8125rem; cursor: pointer;">
                                        + Tidak ada di daftar? Ketik manual &rarr;
                                    </button>
                                </div>
                            </div>

                            <div x-show="actSource === 'manual'" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 210px), 1fr)); gap: var(--space-3); margin-bottom: var(--space-3);">
                                <div class="form-group">
                                    <label class="form-label" style="font-size: 0.8125rem;">Nama Kegiatan (Manual) *</label>
                                    <input type="text" name="custom_activity_name" x-model="customName" class="form-control" maxlength="200">
                                </div>
                                <div class="form-group">
                                    <label class="form-label" style="font-size: 0.8125rem;">Penyelenggara</label>
                                    <input type="text" name="custom_organizer" class="form-control" maxlength="150">
                                </div>
                            </div>

                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 190px), 1fr)); gap: var(--space-3); margin-bottom: var(--space-3);">
                                <div class="form-group">
                                    <label class="form-label" style="font-size: 0.8125rem;">Status Keikutsertaan *</label>
                                    <select name="activity_participation_status" class="form-control" required>
                                        <option value="pernah_mengikuti">Pernah Mengikuti</option>
                                        <option value="sedang_mengikuti">Sedang Aktif / Mengikuti</option>
                                    </select>
                                </div>
                                <div class="form-group" x-show="actSource === 'manual'">
                                    <label class="form-label" style="font-size: 0.8125rem;">Tahun Kegiatan</label>
                                    <input type="number" name="activity_year" class="form-control" min="1995" max="{{ date('Y') }}" value="{{ date('Y') }}">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm">+ Simpan Kegiatan</button>
                        </form>
                    </div>

                    {{-- Daftar Kegiatan (Edit Inline & Hapus) --}}
                    @forelse($participations as $p)
                        <div style="border: 1px solid var(--color-border); border-left: 4px solid {{ $p->participation_status === 'sedang_mengikuti' ? '#16a34a' : '#64748b' }}; border-radius: 10px; padding: var(--space-4); margin-bottom: var(--space-3);">
                            <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: var(--space-3); flex-wrap: wrap;">
                                <div>
                                    <div style="display: flex; align-items: center; gap: 0.45rem; flex-wrap: wrap;">
                                        <strong style="font-size: 0.95rem; color: var(--color-ink);">{{ $p->activity_display_name }}</strong>
                                        <span class="badge {{ $p->participation_status === 'sedang_mengikuti' ? 'badge-success' : 'badge-neutral' }}" style="font-size: 0.7rem;">{{ $p->participation_status_label }}</span>
                                        @if($p->activity_id)
                                            <span class="badge badge-info" style="font-size: 0.7rem;">Terdaftar Dispora</span>
                                        @else
                                            <span class="badge badge-warning" style="font-size: 0.7rem;">Input Manual</span>
                                        @endif
                                    </div>
                                    <p class="text-body-sm" style="color: var(--color-ink-muted); margin: 0.25rem 0 0;">
                                        @if($p->activity)
                                            {{ $p->activity->start_date?->translatedFormat('j M Y') ?? '—' }}
                                            @if($p->activity->location) · {{ $p->activity->location }} @endif
                                        @else
                                            {{ $p->activity_year ? 'Tahun ' . $p->activity_year : '—' }}
                                            @if($p->custom_organizer) · {{ $p->custom_organizer }} @endif
                                        @endif
                                    </p>
                                </div>
                                <div style="display: inline-flex; gap: 0.45rem;">
                                    <button type="button" class="btn btn-secondary btn-sm" @click="editActId = (editActId === {{ $p->id }} ? null : {{ $p->id }})">Edit</button>
                                    <form method="POST" action="{{ route('youth.manage.participations.destroy', $p) }}" style="margin: 0;"
                                          data-confirm-title="Hapus Riwayat Kegiatan"
                                          data-confirm="Hapus riwayat kegiatan '{{ $p->activity_display_name }}'?"
                                          data-confirm-tone="danger"
                                          data-confirm-label="Ya, Hapus">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </div>

                            <div x-show="editActId === {{ $p->id }}" x-cloak style="margin-top: var(--space-3); padding-top: var(--space-3); border-top: 1px dashed var(--color-border);">
                                <form method="POST" action="{{ route('youth.manage.participations.update', $p) }}"
                                      data-confirm-title="Simpan Perubahan Kegiatan"
                                      data-confirm="Simpan perubahan pada riwayat kegiatan ini?"
                                      data-confirm-label="Ya, Simpan Perubahan">
                                    @csrf
                                    @method('PUT')
                                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 170px), 1fr)); gap: var(--space-3); margin-bottom: var(--space-3);">
                                        @if(is_null($p->activity_id))
                                            <div class="form-group">
                                                <label class="form-label" style="font-size: 0.78rem;">Nama Kegiatan</label>
                                                <input type="text" name="custom_activity_name" class="form-control form-control-sm" value="{{ $p->custom_activity_name }}" required maxlength="200">
                                            </div>
                                            <div class="form-group">
                                                <label class="form-label" style="font-size: 0.78rem;">Penyelenggara</label>
                                                <input type="text" name="custom_organizer" class="form-control form-control-sm" value="{{ $p->custom_organizer }}" maxlength="150">
                                            </div>
                                            <div class="form-group">
                                                <label class="form-label" style="font-size: 0.78rem;">Tahun</label>
                                                <input type="number" name="activity_year" class="form-control form-control-sm" value="{{ $p->activity_year }}" min="1995" max="{{ date('Y') }}">
                                            </div>
                                        @endif
                                        <div class="form-group">
                                            <label class="form-label" style="font-size: 0.78rem;">Status</label>
                                            <select name="activity_participation_status" class="form-control form-control-sm" required>
                                                <option value="pernah_mengikuti" {{ $p->participation_status === 'pernah_mengikuti' ? 'selected' : '' }}>Pernah Mengikuti</option>
                                                <option value="sedang_mengikuti" {{ $p->participation_status === 'sedang_mengikuti' ? 'selected' : '' }}>Sedang Aktif / Mengikuti</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div style="display: flex; justify-content: flex-end; gap: 0.5rem;">
                                        <button type="button" class="btn btn-secondary btn-sm" @click="editActId = null">Batal</button>
                                        <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-body-sm" style="color: var(--color-ink-muted); margin: 0;">Belum ada riwayat kegiatan tercatat.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
window.__MANAGE_ORG_ACT__ = @json($managePayload);

function manageOrgAdder() {
    const orgs = (window.__MANAGE_ORG_ACT__ || {}).organizations || [];
    return {
        orgs,
        orgSource: 'registered',
        selectedId: '',
        selectedName: '',
        searchQuery: '',
        customName: '',
        status: 'active',
        dropdownOpen: false,
        get filteredOrgs() {
            const q = this.searchQuery.trim().toLowerCase();
            if (!q) return this.orgs;
            return this.orgs.filter(o => o.name.toLowerCase().includes(q) || o.type.toLowerCase().includes(q) || o.region.toLowerCase().includes(q));
        },
        onSearch() {
            this.dropdownOpen = true;
            const exact = this.orgs.find(o => o.name.toLowerCase() === this.searchQuery.trim().toLowerCase());
            this.selectedId = exact ? exact.id : '';
            this.selectedName = exact ? exact.name : '';
        },
        pick(org) {
            this.selectedId = org.id;
            this.selectedName = org.name;
            this.searchQuery = org.name;
            this.dropdownOpen = false;
        },
        toManual() {
            if (this.searchQuery.trim()) this.customName = this.searchQuery.trim();
            this.orgSource = 'manual';
            this.dropdownOpen = false;
        },
        prepareSubmit(e) {
            const form = e?.target;
            if (this.orgSource === 'registered' && !this.selectedId && this.searchQuery.trim()) {
                this.customName = this.searchQuery.trim();
                this.orgSource = 'manual';
                if (form) {
                    const s = form.querySelector('input[name="org_source"]');
                    const c = form.querySelector('input[name="proposed_org_name"]');
                    if (s) s.value = 'manual';
                    if (c) c.value = this.customName;
                }
            }
        }
    };
}

function manageActAdder() {
    const acts = (window.__MANAGE_ORG_ACT__ || {}).activities || [];
    return {
        acts,
        actSource: 'registered',
        selectedId: '',
        selectedName: '',
        searchQuery: '',
        customName: '',
        dropdownOpen: false,
        get filteredActs() {
            const q = this.searchQuery.trim().toLowerCase();
            if (!q) return this.acts;
            return this.acts.filter(a => a.name.toLowerCase().includes(q) || (a.location && a.location.toLowerCase().includes(q)));
        },
        onSearch() {
            this.dropdownOpen = true;
            const exact = this.acts.find(a => a.name.toLowerCase() === this.searchQuery.trim().toLowerCase());
            this.selectedId = exact ? exact.id : '';
            this.selectedName = exact ? exact.name : '';
        },
        pick(act) {
            this.selectedId = act.id;
            this.selectedName = act.name;
            this.searchQuery = act.name;
            this.dropdownOpen = false;
        },
        toManual() {
            if (this.searchQuery.trim()) this.customName = this.searchQuery.trim();
            this.actSource = 'manual';
            this.dropdownOpen = false;
        },
        prepareSubmit(e) {
            const form = e?.target;
            if (this.actSource === 'registered' && !this.selectedId && this.searchQuery.trim()) {
                this.customName = this.searchQuery.trim();
                this.actSource = 'manual';
                if (form) {
                    const s = form.querySelector('input[name="activity_source"]');
                    const c = form.querySelector('input[name="custom_activity_name"]');
                    if (s) s.value = 'manual';
                    if (c) c.value = this.customName;
                }
            }
        }
    };
}
</script>
@endpush
@endsection

