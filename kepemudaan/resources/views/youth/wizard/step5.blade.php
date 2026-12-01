@extends('youth.wizard.layout')

@section('step-content')
@php
    $orgOptions = ($organizations ?? collect())->map(function ($org) {
        $region = $org->localVillage
            ? (($org->localVillage->type === 'kelurahan' ? 'Kel. ' : 'Desa ') . $org->localVillage->name . ($org->localVillage->district ? ', Kec. ' . $org->localVillage->district->name : ''))
            : ($org->outside_region_text ?: 'Kabupaten Muara Enim');
        return [
            'id'     => (string) $org->id,
            'name'   => $org->name,
            'type'   => $org->type ?: 'OKP',
            'region' => $region,
        ];
    })->values();

    $activityOptions = ($activities ?? collect())->map(function ($act) {
        return [
            'id'       => (string) $act->id,
            'name'     => $act->name,
            'date'     => $act->start_date ? $act->start_date->translatedFormat('j M Y') : '',
            'year'     => $act->start_date ? (int) $act->start_date->format('Y') : null,
            'location' => $act->location ?: '',
        ];
    })->values();
@endphp

<div class="card-header">
    <h2 class="text-h3">Langkah 5: Organisasi &amp; Kegiatan</h2>
</div>

<div class="card-body">

    {{-- Info --}}
    <div style="background:var(--color-info-bg);border:1px solid #bcd4f0;border-radius:var(--radius-sm);padding:var(--space-4);margin-bottom:var(--space-6);display:flex;gap:var(--space-3);color:var(--color-info-fg);">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:2px" aria-hidden="true">
            <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
        </svg>
        <p class="text-body-sm" style="margin:0;">
            Langkah ini khusus untuk mendata <strong>organisasi kepemudaan (OKP/komunitas)</strong> serta <strong>kegiatan atau pelatihan</strong> yang pernah maupun sedang Anda ikuti (opsional). Anda dapat memilih dari daftar resmi Dispora atau memasukkan nama secara manual jika belum terdaftar, serta menambahkan lebih dari satu data.
        </p>
    </div>

    {{-- ===================================================================== --}}
    {{-- BAGIAN 1: ORGANISASI KEPEMUDAAN (OKP / KOMUNITAS)                     --}}
    {{-- ===================================================================== --}}
    <section aria-labelledby="judul-organisasi" style="margin-bottom:var(--space-8);">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:var(--space-3);flex-wrap:wrap;gap:var(--space-2);">
            <div>
                <h3 id="judul-organisasi" class="text-h3">Riwayat Organisasi</h3>
                <p class="text-body-sm" style="color:var(--color-ink-muted);margin:0;">
                    Pilih organisasi terdaftar di database Dispora atau ketik nama organisasi secara manual.
                </p>
            </div>
            @if(isset($memberships) && $memberships->count() > 0)
                <span class="badge badge-primary">{{ $memberships->count() }} Organisasi Tercatat</span>
            @endif
        </div>

        @if(session('org_success'))
            <div role="status" style="background:var(--color-success-bg);color:var(--color-success-fg);padding:var(--space-3) var(--space-4);border-radius:var(--radius-sm);margin-bottom:var(--space-4);font-size:0.875rem;">
                {{ session('org_success') }}
            </div>
        @endif

        {{-- Form Tambah Organisasi (Alpine Searchable Dropdown + Custom Input) --}}
        <div
            style="background:var(--color-surface-muted);border:1px solid var(--color-border);border-radius:var(--radius-sm);padding:var(--space-4);margin-bottom:var(--space-4);"
            x-data="orgPickerWidget({
                organizations: {{ $orgOptions->toJson() }},
                initialSource: @json(old('org_source', 'registered')),
                initialOrgId: @json((string) old('organization_id', '')),
                initialCustomName: @json((string) old('proposed_org_name', '')),
                initialStatus: @json(old('participation_status', 'active'))
            })"
        >
            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:var(--space-2);margin-bottom:var(--space-3);">
                <h4 style="font-size:0.95rem;font-weight:600;margin:0;color:var(--color-ink);">+ Tambah Riwayat Organisasi</h4>

                {{-- Switcher Sumber Organisasi --}}
                <div style="display:inline-flex;background:var(--color-surface);border:1px solid var(--color-border);border-radius:var(--radius-sm);padding:2px;gap:2px;" role="tablist" aria-label="Mode pemilihan organisasi">
                    <button
                        type="button"
                        @click="switchSource('registered')"
                        :style="orgSource === 'registered'
                            ? 'background:var(--color-brand-700);color:#fff;font-weight:600;'
                            : 'background:transparent;color:var(--color-ink-muted);'"
                        style="border:none;border-radius:calc(var(--radius-sm) - 2px);padding:4px 10px;font-size:0.75rem;cursor:pointer;transition:all 150ms;"
                    >
                        Daftar Dispora
                    </button>
                    <button
                        type="button"
                        @click="switchSource('manual')"
                        :style="orgSource === 'manual'
                            ? 'background:var(--color-brand-700);color:#fff;font-weight:600;'
                            : 'background:transparent;color:var(--color-ink-muted);'"
                        style="border:none;border-radius:calc(var(--radius-sm) - 2px);padding:4px 10px;font-size:0.75rem;cursor:pointer;transition:all 150ms;"
                    >
                        Input Manual
                    </button>
                </div>
            </div>

            <form action="{{ route('youth.membership.store') }}" method="POST">
                @csrf
                <input type="hidden" name="org_source" :value="orgSource">

                {{-- Mode 1: Searchable Dropdown Organisasi Terdaftar Dispora --}}
                <div x-show="orgSource === 'registered'" style="margin-bottom:var(--space-3);position:relative;" @click.outside="dropdownOpen = false">
                    <label for="org_search_input" class="form-label" style="font-size:0.8125rem;">
                        Cari &amp; Pilih Organisasi Terdaftar Dispora <span style="color:#e53e3e">*</span>
                    </label>
                    <input type="hidden" name="organization_id" :value="selectedOrgId">

                    <div style="position:relative;">
                        <input
                            type="text"
                            id="org_search_input"
                            x-model="searchQuery"
                            @focus="dropdownOpen = true"
                            @input="dropdownOpen = true; selectedOrgId = ''"
                            @keydown.escape="dropdownOpen = false"
                            class="form-control form-control-sm"
                            placeholder="Ketik nama organisasi (mis. Karang Taruna, KNPI, Pramuka, Ansor...)"
                            autocomplete="off"
                            style="padding-right:2.25rem;"
                        >
                        <button
                            type="button"
                            x-show="searchQuery.length > 0"
                            @click="clearSelection()"
                            aria-label="Hapus pencarian organisasi"
                            style="position:absolute;right:8px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--color-ink-muted);cursor:pointer;font-size:1rem;line-height:1;padding:2px 4px;"
                        >&times;</button>
                    </div>

                    {{-- Indikator organisasi terpilih --}}
                    <div x-show="selectedOrgId !== ''" style="margin-top:4px;font-size:0.75rem;color:var(--color-success-fg);display:flex;align-items:center;gap:4px;">
                        <x-icon name="check-circle" size="13" />
                        <span>Organisasi terpilih: <strong x-text="selectedOrgName"></strong></span>
                    </div>

                    {{-- Panel Hasil Pencarian Dropdown --}}
                    <div
                        x-show="dropdownOpen"
                        x-transition
                        style="position:absolute;z-index:30;left:0;right:0;top:100%;margin-top:4px;background:var(--color-surface);border:1px solid var(--color-border);border-radius:var(--radius-sm);box-shadow:0 10px 24px rgba(15,23,42,0.14);max-height:240px;overflow-y:auto;"
                    >
                        <template x-for="org in filteredOrganizations" :key="org.id">
                            <button
                                type="button"
                                @click="selectOrg(org)"
                                :style="selectedOrgId === org.id ? 'background:var(--color-info-bg);' : ''"
                                style="width:100%;text-align:left;padding:0.6rem 0.75rem;border:none;border-bottom:1px solid var(--color-border);background:transparent;cursor:pointer;display:flex;flex-direction:column;gap:2px;"
                            >
                                <div style="display:flex;align-items:center;justify-content:space-between;gap:0.5rem;">
                                    <span style="font-weight:600;font-size:0.875rem;color:var(--color-ink);" x-text="org.name"></span>
                                    <span class="badge badge-neutral" style="font-size:0.6875rem;" x-text="org.type"></span>
                                </div>
                                <span style="font-size:0.75rem;color:var(--color-ink-muted);" x-text="org.region"></span>
                            </button>
                        </template>

                        <div x-show="filteredOrganizations.length === 0" style="padding:0.75rem;font-size:0.8125rem;color:var(--color-ink-muted);text-align:center;">
                            Tidak ditemukan organisasi dengan kata kunci "<span x-text="searchQuery"></span>".
                        </div>

                        {{-- Tombol Cepat ke Input Manual --}}
                        <button
                            type="button"
                            @click="switchToManualWithQuery()"
                            style="width:100%;text-align:left;padding:0.65rem 0.75rem;border:none;background:var(--color-surface-muted);color:var(--color-brand-700);font-weight:600;font-size:0.8125rem;cursor:pointer;display:flex;align-items:center;gap:0.4rem;"
                        >
                            <span>+ Organisasi tidak ada di daftar? Masukkan nama secara manual</span>
                        </button>
                    </div>

                    @error('organization_id')
                        <span style="color:#e53e3e;font-size:0.75rem;display:block;margin-top:4px;">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Mode 2: Input Manual Nama Organisasi --}}
                <div x-show="orgSource === 'manual'" style="margin-bottom:var(--space-3);">
                    <label for="proposed_org_name" class="form-label" style="font-size:0.8125rem;">
                        Nama Organisasi (Input Manual) <span style="color:#e53e3e">*</span>
                    </label>
                    <input
                        type="text"
                        id="proposed_org_name"
                        name="proposed_org_name"
                        x-model="customOrgName"
                        class="form-control form-control-sm"
                        placeholder="Contoh: Ikatan Remaja Masjid Al-Ikhlas / Komunitas Pemuda Kreatif"
                        maxlength="200"
                    >
                    <p class="form-help" style="margin-top:4px;">
                        Organisasi yang diinput manual akan tetap tersimpan pada profil Anda dengan keterangan <em>Input Manual</em>.
                    </p>
                    @error('proposed_org_name')
                        <span style="color:#e53e3e;font-size:0.75rem;display:block;margin-top:4px;">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Status Keikutsertaan & Detail Organisasi --}}
                <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(min(100%, 170px), 1fr));gap:var(--space-3);margin-bottom:var(--space-3);">
                    <div>
                        <label for="org_participation_status" class="form-label" style="font-size:0.8125rem;">
                            Status Keikutsertaan <span style="color:#e53e3e">*</span>
                        </label>
                        <select
                            id="org_participation_status"
                            name="participation_status"
                            x-model="status"
                            class="form-control form-control-sm"
                            required
                        >
                            <option value="active">Sedang Aktif</option>
                            <option value="past">Pernah Mengikuti</option>
                        </select>
                        @error('participation_status')
                            <span style="color:#e53e3e;font-size:0.75rem;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="org_position" class="form-label" style="font-size:0.8125rem;">
                            Jabatan / Peran
                        </label>
                        <input
                            type="text"
                            id="org_position"
                            name="position"
                            class="form-control form-control-sm"
                            placeholder="Contoh: Anggota / Sekretaris / Ketua"
                            maxlength="100"
                            value="{{ old('position') }}"
                        >
                        @error('position')
                            <span style="color:#e53e3e;font-size:0.75rem;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="org_start_year" class="form-label" style="font-size:0.8125rem;">
                            Tahun Mulai <span style="color:#e53e3e">*</span>
                        </label>
                        <input
                            type="number"
                            id="org_start_year"
                            name="start_year"
                            class="form-control form-control-sm"
                            min="1995"
                            max="{{ date('Y') }}"
                            value="{{ old('start_year', date('Y')) }}"
                            required
                        >
                        @error('start_year')
                            <span style="color:#e53e3e;font-size:0.75rem;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div x-show="status === 'past'">
                        <label for="org_end_year" class="form-label" style="font-size:0.8125rem;">
                            Tahun Selesai (Opsional)
                        </label>
                        <input
                            type="number"
                            id="org_end_year"
                            name="end_year"
                            class="form-control form-control-sm"
                            min="1995"
                            max="{{ date('Y') }}"
                            value="{{ old('end_year') }}"
                            placeholder="Mis. {{ date('Y') }}"
                        >
                        @error('end_year')
                            <span style="color:#e53e3e;font-size:0.75rem;">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <button type="submit" class="btn btn-sm btn-primary">
                    Simpan Organisasi
                </button>
            </form>
        </div>

        {{-- Daftar Riwayat Organisasi yang Sudah Dicatat --}}
        @if(isset($memberships) && $memberships->count() > 0)
            <div style="display:flex;flex-direction:column;gap:var(--space-3);">
                @foreach($memberships as $m)
                    <div style="display:flex;align-items:flex-start;justify-content:space-between;padding:var(--space-3) var(--space-4);background:var(--color-surface);border:1px solid var(--color-border);border-radius:var(--radius-sm);gap:var(--space-3);flex-wrap:wrap;">
                        <div style="flex:1;min-width:200px;">
                            <div style="display:flex;align-items:center;gap:0.5rem;flex-wrap:wrap;margin-bottom:2px;">
                                <span style="font-weight:600;color:var(--color-ink);">{{ $m->org_display_name }}</span>
                                <span class="badge {{ $m->is_current ? 'badge-success' : 'badge-neutral' }}" style="font-size:0.72rem;">
                                    {{ $m->is_current ? 'Sedang Aktif' : 'Pernah Mengikuti' }}
                                </span>
                                @if($m->organization_id)
                                    <span class="badge badge-info" style="font-size:0.72rem;">Terdaftar Dispora</span>
                                @else
                                    <span class="badge badge-warning" style="font-size:0.72rem;">Input Manual</span>
                                @endif
                            </div>
                            <p class="text-body-sm" style="color:var(--color-ink-muted);margin:0;">
                                {{ $m->position ?: 'Anggota' }} ·
                                {{ $m->start_year }}{{ $m->is_current ? '–sekarang' : ($m->end_year ? '–' . $m->end_year : '') }}
                            </p>
                        </div>
                        <form action="{{ route('youth.membership.destroy', $m->id) }}" method="POST" onsubmit="return confirm('Hapus riwayat organisasi ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-link" style="color:#e53e3e;padding:0.2rem 0.5rem;font-size:0.8125rem;">Hapus</button>
                        </form>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state" style="padding:var(--space-5) var(--space-4);border:1px dashed var(--color-border);border-radius:var(--radius-sm);text-align:center;">
                <div class="empty-state__icon" style="margin:0 auto var(--space-2);">
                    <x-icon name="landmark" size="22" />
                </div>
                <p class="empty-state__title" style="font-size:0.9rem;font-weight:600;margin:0.25rem 0;">Belum ada riwayat organisasi</p>
                <p class="text-body-sm" style="color:var(--color-ink-muted);margin:0;">Pilih organisasi dari daftar Dispora atau masukkan secara manual di atas.</p>
            </div>
        @endif
    </section>

    <hr class="divider" style="margin:var(--space-6) 0;">

    {{-- ===================================================================== --}}
    {{-- BAGIAN 2: KEIKUTSERTAAN KEGIATAN & PELATIHAN                          --}}
    {{-- ===================================================================== --}}
    <section aria-labelledby="judul-kegiatan">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:var(--space-3);flex-wrap:wrap;gap:var(--space-2);">
            <div>
                <h3 id="judul-kegiatan" class="text-h3">Keikutsertaan Kegiatan &amp; Pelatihan</h3>
                <p class="text-body-sm" style="color:var(--color-ink-muted);margin:0;">
                    Catat pelatihan, jambore, seminar, atau kegiatan kepemudaan yang pernah atau sedang Anda ikuti.
                </p>
            </div>
            @if(isset($participations) && $participations->count() > 0)
                <span class="badge badge-primary">{{ $participations->count() }} Kegiatan Tercatat</span>
            @endif
        </div>

        @if(session('activity_success'))
            <div role="status" style="background:var(--color-success-bg);color:var(--color-success-fg);padding:var(--space-3) var(--space-4);border-radius:var(--radius-sm);margin-bottom:var(--space-4);font-size:0.875rem;">
                {{ session('activity_success') }}
            </div>
        @endif

        {{-- Form Tambah Kegiatan (Alpine Searchable Dropdown + Custom Input) --}}
        <div
            style="background:var(--color-surface-muted);border:1px solid var(--color-border);border-radius:var(--radius-sm);padding:var(--space-4);margin-bottom:var(--space-4);"
            x-data="activityPickerWidget({
                activities: {{ $activityOptions->toJson() }},
                initialSource: @json(old('activity_source', 'registered')),
                initialActivityId: @json((string) old('activity_id', '')),
                initialCustomName: @json((string) old('custom_activity_name', ''))
            })"
        >
            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:var(--space-2);margin-bottom:var(--space-3);">
                <h4 style="font-size:0.95rem;font-weight:600;margin:0;color:var(--color-ink);">+ Tambah Riwayat Kegiatan</h4>

                <div style="display:inline-flex;background:var(--color-surface);border:1px solid var(--color-border);border-radius:var(--radius-sm);padding:2px;gap:2px;" role="tablist" aria-label="Mode pemilihan kegiatan">
                    <button
                        type="button"
                        @click="switchSource('registered')"
                        :style="activitySource === 'registered'
                            ? 'background:var(--color-brand-700);color:#fff;font-weight:600;'
                            : 'background:transparent;color:var(--color-ink-muted);'"
                        style="border:none;border-radius:calc(var(--radius-sm) - 2px);padding:4px 10px;font-size:0.75rem;cursor:pointer;transition:all 150ms;"
                    >
                        Daftar Dispora
                    </button>
                    <button
                        type="button"
                        @click="switchSource('manual')"
                        :style="activitySource === 'manual'
                            ? 'background:var(--color-brand-700);color:#fff;font-weight:600;'
                            : 'background:transparent;color:var(--color-ink-muted);'"
                        style="border:none;border-radius:calc(var(--radius-sm) - 2px);padding:4px 10px;font-size:0.75rem;cursor:pointer;transition:all 150ms;"
                    >
                        Input Manual
                    </button>
                </div>
            </div>

            <form action="{{ route('youth.participation.store') }}" method="POST">
                @csrf
                <input type="hidden" name="activity_source" :value="activitySource">

                {{-- Mode 1: Searchable Dropdown Kegiatan Dispora --}}
                <div x-show="activitySource === 'registered'" style="margin-bottom:var(--space-3);position:relative;" @click.outside="dropdownOpen = false">
                    <label for="activity_search_input" class="form-label" style="font-size:0.8125rem;">
                        Cari &amp; Pilih Kegiatan Terdaftar Dispora <span style="color:#e53e3e">*</span>
                    </label>
                    <input type="hidden" name="activity_id" :value="selectedActivityId">

                    <div style="position:relative;">
                        <input
                            type="text"
                            id="activity_search_input"
                            x-model="searchQuery"
                            @focus="dropdownOpen = true"
                            @input="dropdownOpen = true; selectedActivityId = ''"
                            @keydown.escape="dropdownOpen = false"
                            class="form-control form-control-sm"
                            placeholder="Ketik nama kegiatan/pelatihan (mis. Jambore, Wirausaha, LKMO...)"
                            autocomplete="off"
                            style="padding-right:2.25rem;"
                        >
                        <button
                            type="button"
                            x-show="searchQuery.length > 0"
                            @click="clearSelection()"
                            aria-label="Hapus pencarian kegiatan"
                            style="position:absolute;right:8px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--color-ink-muted);cursor:pointer;font-size:1rem;line-height:1;padding:2px 4px;"
                        >&times;</button>
                    </div>

                    <div x-show="selectedActivityId !== ''" style="margin-top:4px;font-size:0.75rem;color:var(--color-success-fg);display:flex;align-items:center;gap:4px;">
                        <x-icon name="check-circle" size="13" />
                        <span>Kegiatan terpilih: <strong x-text="selectedActivityName"></strong></span>
                    </div>

                    <div
                        x-show="dropdownOpen"
                        x-transition
                        style="position:absolute;z-index:30;left:0;right:0;top:100%;margin-top:4px;background:var(--color-surface);border:1px solid var(--color-border);border-radius:var(--radius-sm);box-shadow:0 10px 24px rgba(15,23,42,0.14);max-height:240px;overflow-y:auto;"
                    >
                        <template x-for="act in filteredActivities" :key="act.id">
                            <button
                                type="button"
                                @click="selectActivity(act)"
                                :style="selectedActivityId === act.id ? 'background:var(--color-info-bg);' : ''"
                                style="width:100%;text-align:left;padding:0.6rem 0.75rem;border:none;border-bottom:1px solid var(--color-border);background:transparent;cursor:pointer;display:flex;flex-direction:column;gap:2px;"
                            >
                                <span style="font-weight:600;font-size:0.875rem;color:var(--color-ink);" x-text="act.name"></span>
                                <span style="font-size:0.75rem;color:var(--color-ink-muted);" x-text="[act.date, act.location].filter(Boolean).join(' · ')"></span>
                            </button>
                        </template>

                        <div x-show="filteredActivities.length === 0" style="padding:0.75rem;font-size:0.8125rem;color:var(--color-ink-muted);text-align:center;">
                            Tidak ditemukan kegiatan dengan kata kunci "<span x-text="searchQuery"></span>".
                        </div>

                        <button
                            type="button"
                            @click="switchToManualWithQuery()"
                            style="width:100%;text-align:left;padding:0.65rem 0.75rem;border:none;background:var(--color-surface-muted);color:var(--color-brand-700);font-weight:600;font-size:0.8125rem;cursor:pointer;display:flex;align-items:center;gap:0.4rem;"
                        >
                            <span>+ Kegiatan tidak ada di daftar? Masukkan nama kegiatan secara manual</span>
                        </button>
                    </div>

                    @error('activity_id')
                        <span style="color:#e53e3e;font-size:0.75rem;display:block;margin-top:4px;">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Mode 2: Input Manual Nama Kegiatan --}}
                <div x-show="activitySource === 'manual'" style="display:grid;grid-template-columns:repeat(auto-fit, minmax(min(100%, 210px), 1fr));gap:var(--space-3);margin-bottom:var(--space-3);">
                    <div>
                        <label for="custom_activity_name" class="form-label" style="font-size:0.8125rem;">
                            Nama Kegiatan / Pelatihan (Manual) <span style="color:#e53e3e">*</span>
                        </label>
                        <input
                            type="text"
                            id="custom_activity_name"
                            name="custom_activity_name"
                            x-model="customActivityName"
                            class="form-control form-control-sm"
                            placeholder="Contoh: Pelatihan Kewirausahaan Pemuda Desa"
                            maxlength="200"
                        >
                        @error('custom_activity_name')
                            <span style="color:#e53e3e;font-size:0.75rem;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label for="custom_organizer" class="form-label" style="font-size:0.8125rem;">
                            Penyelenggara (Opsional)
                        </label>
                        <input
                            type="text"
                            id="custom_organizer"
                            name="custom_organizer"
                            class="form-control form-control-sm"
                            placeholder="Contoh: Karang Taruna / Kemenpora / Kampus"
                            maxlength="150"
                            value="{{ old('custom_organizer') }}"
                        >
                    </div>
                </div>

                {{-- Status & Tahun Kegiatan --}}
                <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(min(100%, 190px), 1fr));gap:var(--space-3);margin-bottom:var(--space-3);">
                    <div>
                        <label for="activity_participation_status" class="form-label" style="font-size:0.8125rem;">
                            Status Keikutsertaan <span style="color:#e53e3e">*</span>
                        </label>
                        <select id="activity_participation_status" name="activity_participation_status" class="form-control form-control-sm" required>
                            <option value="pernah_mengikuti" {{ old('activity_participation_status', 'pernah_mengikuti') === 'pernah_mengikuti' ? 'selected' : '' }}>Pernah Mengikuti</option>
                            <option value="sedang_mengikuti" {{ old('activity_participation_status') === 'sedang_mengikuti' ? 'selected' : '' }}>Sedang Aktif / Mengikuti</option>
                        </select>
                        @error('activity_participation_status')
                            <span style="color:#e53e3e;font-size:0.75rem;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div x-show="activitySource === 'manual'">
                        <label for="activity_year" class="form-label" style="font-size:0.8125rem;">
                            Tahun Kegiatan (Opsional)
                        </label>
                        <input
                            type="number"
                            id="activity_year"
                            name="activity_year"
                            class="form-control form-control-sm"
                            min="1995"
                            max="{{ date('Y') }}"
                            value="{{ old('activity_year', date('Y')) }}"
                        >
                    </div>
                </div>

                <button type="submit" class="btn btn-sm btn-primary">
                    Simpan Kegiatan
                </button>
            </form>
        </div>

        {{-- Daftar Riwayat Kegiatan yang Sudah Dicatat --}}
        @if(isset($participations) && $participations->count() > 0)
            <div style="display:flex;flex-direction:column;gap:var(--space-3);">
                @foreach($participations as $p)
                    <div style="display:flex;align-items:flex-start;justify-content:space-between;padding:var(--space-3) var(--space-4);background:var(--color-surface);border:1px solid var(--color-border);border-radius:var(--radius-sm);gap:var(--space-3);flex-wrap:wrap;">
                        <div style="flex:1;min-width:200px;">
                            <div style="display:flex;align-items:center;gap:0.5rem;flex-wrap:wrap;margin-bottom:2px;">
                                <span style="font-weight:600;color:var(--color-ink);">{{ $p->activity_display_name }}</span>
                                <span class="badge {{ $p->participation_status === 'sedang_mengikuti' ? 'badge-success' : 'badge-neutral' }}" style="font-size:0.72rem;">
                                    {{ $p->participation_status_label }}
                                </span>
                                @if($p->activity_id)
                                    <span class="badge badge-info" style="font-size:0.72rem;">Terdaftar Dispora</span>
                                @else
                                    <span class="badge badge-warning" style="font-size:0.72rem;">Input Manual</span>
                                @endif
                            </div>
                            <p class="text-body-sm" style="color:var(--color-ink-muted);margin:0;">
                                @if($p->activity)
                                    {{ $p->activity->start_date?->translatedFormat('j M Y') ?? '—' }}
                                    @if($p->activity->location) · {{ $p->activity->location }} @endif
                                @else
                                    {{ $p->activity_year ? 'Tahun ' . $p->activity_year : '—' }}
                                    @if($p->custom_organizer) · {{ $p->custom_organizer }} @endif
                                @endif
                            </p>
                        </div>
                        <form action="{{ route('youth.participation.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Hapus riwayat kegiatan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-link" style="color:#e53e3e;padding:0.2rem 0.5rem;font-size:0.8125rem;">Hapus</button>
                        </form>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state" style="padding:var(--space-5) var(--space-4);border:1px dashed var(--color-border);border-radius:var(--radius-sm);text-align:center;">
                <div class="empty-state__icon" style="margin:0 auto var(--space-2);">
                    <x-icon name="calendar" size="22" />
                </div>
                <p class="empty-state__title" style="font-size:0.9rem;font-weight:600;margin:0.25rem 0;">Belum ada riwayat kegiatan</p>
                <p class="text-body-sm" style="color:var(--color-ink-muted);margin:0;">Pilih kegiatan dari daftar Dispora atau masukkan secara manual di atas.</p>
            </div>
        @endif
    </section>

</div>

<div class="card-footer" style="display:flex;align-items:center;justify-content:space-between;gap:var(--space-3);flex-wrap:wrap;">
    <a href="{{ route('youth.profile.step', ['step' => 4]) }}" class="btn btn-secondary">
        ← Kembali ke Prestasi
    </a>
    <a href="{{ route('youth.profile.step', ['step' => 6]) }}" class="btn btn-primary">
        Lanjut ke Review &amp; Kirim →
    </a>
</div>

@push('scripts')
<script>
function orgPickerWidget(config) {
    const preselected = config.organizations.find(o => o.id === config.initialOrgId) || null;
    return {
        organizations: config.organizations || [],
        orgSource: config.initialSource || 'registered',
        selectedOrgId: preselected ? preselected.id : '',
        selectedOrgName: preselected ? preselected.name : '',
        searchQuery: preselected ? preselected.name : '',
        customOrgName: config.initialCustomName || '',
        status: config.initialStatus || 'active',
        dropdownOpen: false,

        get filteredOrganizations() {
            const q = this.searchQuery.trim().toLowerCase();
            if (!q) return this.organizations;
            return this.organizations.filter(o =>
                o.name.toLowerCase().includes(q) ||
                o.type.toLowerCase().includes(q) ||
                o.region.toLowerCase().includes(q)
            );
        },

        selectOrg(org) {
            this.selectedOrgId = org.id;
            this.selectedOrgName = org.name;
            this.searchQuery = org.name;
            this.dropdownOpen = false;
        },

        clearSelection() {
            this.selectedOrgId = '';
            this.selectedOrgName = '';
            this.searchQuery = '';
            this.dropdownOpen = true;
        },

        switchSource(mode) {
            this.orgSource = mode;
            this.dropdownOpen = false;
        },

        switchToManualWithQuery() {
            if (this.searchQuery.trim() && !this.customOrgName.trim()) {
                this.customOrgName = this.searchQuery.trim();
            }
            this.orgSource = 'manual';
            this.dropdownOpen = false;
        }
    };
}

function activityPickerWidget(config) {
    const preselected = config.activities.find(a => a.id === config.initialActivityId) || null;
    return {
        activities: config.activities || [],
        activitySource: config.initialSource || 'registered',
        selectedActivityId: preselected ? preselected.id : '',
        selectedActivityName: preselected ? preselected.name : '',
        searchQuery: preselected ? preselected.name : '',
        customActivityName: config.initialCustomName || '',
        dropdownOpen: false,

        get filteredActivities() {
            const q = this.searchQuery.trim().toLowerCase();
            if (!q) return this.activities;
            return this.activities.filter(a =>
                a.name.toLowerCase().includes(q) ||
                (a.location && a.location.toLowerCase().includes(q)) ||
                (a.date && a.date.toLowerCase().includes(q))
            );
        },

        selectActivity(act) {
            this.selectedActivityId = act.id;
            this.selectedActivityName = act.name;
            this.searchQuery = act.name;
            this.dropdownOpen = false;
        },

        clearSelection() {
            this.selectedActivityId = '';
            this.selectedActivityName = '';
            this.searchQuery = '';
            this.dropdownOpen = true;
        },

        switchSource(mode) {
            this.activitySource = mode;
            this.dropdownOpen = false;
        },

        switchToManualWithQuery() {
            if (this.searchQuery.trim() && !this.customActivityName.trim()) {
                this.customActivityName = this.searchQuery.trim();
            }
            this.activitySource = 'manual';
            this.dropdownOpen = false;
        }
    };
}
</script>
@endpush
@endsection
