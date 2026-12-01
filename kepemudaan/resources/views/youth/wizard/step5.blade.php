@extends('youth.wizard.layout')

@section('step-content')
@php
    $orgOptions = ($organizations ?? collect())->map(function ($org) {
        $region = $org->localVillage
            ? (($org->localVillage->type === 'kelurahan' ? 'Kel. ' : 'Desa ') . $org->localVillage->name . ($org->localVillage->district ? ', Kec. ' . $org->localVillage->district->name : ''))
            : ($org->outside_region_text ?: 'Kabupaten Muara Enim');

        $typeLabel = match (strtolower((string) $org->type)) {
            'karang_taruna' => 'Karang Taruna',
            'knpi'          => 'KNPI',
            'pramuka'       => 'Pramuka',
            'keagamaan'     => 'Keagamaan',
            'komunitas'     => 'Komunitas',
            'olahraga'      => 'Olahraga',
            'seni_budaya'   => 'Seni & Budaya',
            default         => strtoupper((string) ($org->type ?: 'OKP')),
        };

        $words = preg_split('/\s+/', trim((string) $org->name));
        $initials = strtoupper(mb_substr($words[0] ?? 'O', 0, 1) . mb_substr($words[1] ?? ($words[0] ?? 'K'), 0, 1));

        return [
            'id'       => (string) $org->id,
            'name'     => $org->name,
            'type'     => $typeLabel,
            'region'   => $region,
            'approved' => $org->verification_status === 'approved',
            'initials' => $initials,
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

    $initialOrgRows = old('organizations', $staged_memberships ?? []);
    if (!is_array($initialOrgRows) || count($initialOrgRows) === 0) {
        $initialOrgRows = [[
            'org_source'           => 'registered',
            'organization_id'      => '',
            'proposed_org_name'    => '',
            'participation_status' => 'active',
            'position'             => '',
            'start_year'           => (int) date('Y'),
            'end_year'             => '',
        ]];
    }

    $initialActRows = old('activities', $staged_participations ?? []);
    if (!is_array($initialActRows) || count($initialActRows) === 0) {
        $initialActRows = [[
            'activity_source'               => 'registered',
            'activity_id'                   => '',
            'custom_activity_name'          => '',
            'custom_organizer'              => '',
            'activity_year'                 => (int) date('Y'),
            'activity_participation_status' => 'pernah_mengikuti',
        ]];
    }

    $step5Payload = [
        'organizations'   => $orgOptions,
        'activities'      => $activityOptions,
        'initialOrgRows'  => array_values($initialOrgRows),
        'initialActRows'  => array_values($initialActRows),
        'currentYear'     => (int) date('Y'),
    ];
@endphp

<style>
.s5-panel {
    background: var(--color-surface-muted);
    border: 1px solid var(--color-border);
    border-radius: 12px;
    padding: 1.15rem;
}
.s5-mode-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 0.65rem;
    margin-bottom: 1rem;
}
@media (max-width: 540px) {
    .s5-mode-grid {
        grid-template-columns: 1fr;
    }
}
.s5-mode-card {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    width: 100%;
    text-align: left;
    padding: 0.7rem 0.85rem;
    border-radius: 10px;
    border: 1.5px solid var(--color-border);
    background: var(--color-surface);
    color: var(--color-ink);
    cursor: pointer;
    transition: border-color 160ms ease, box-shadow 160ms ease, background-color 160ms ease;
}
.s5-mode-card:hover {
    border-color: var(--color-brand-500, #3b6ea5);
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.06);
}
.s5-mode-card.is-active {
    border-color: var(--color-brand-700, #163a63);
    background: color-mix(in srgb, var(--color-brand-700, #163a63) 6%, var(--color-surface));
    box-shadow: 0 0 0 3px color-mix(in srgb, var(--color-brand-700, #163a63) 12%, transparent);
}
.s5-mode-card__icon {
    width: 34px;
    height: 34px;
    border-radius: 9px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    background: var(--color-surface-muted);
    color: var(--color-ink-muted);
    transition: background-color 160ms ease, color 160ms ease;
}
.s5-mode-card.is-active .s5-mode-card__icon {
    background: var(--color-brand-700, #163a63);
    color: #fff;
}
.s5-mode-card__radio {
    width: 18px;
    height: 18px;
    border-radius: 999px;
    border: 2px solid var(--color-border);
    margin-left: auto;
    flex-shrink: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}
.s5-mode-card.is-active .s5-mode-card__radio {
    border-color: var(--color-brand-700, #163a63);
}
.s5-mode-card.is-active .s5-mode-card__radio::after {
    content: "";
    width: 8px;
    height: 8px;
    border-radius: 999px;
    background: var(--color-brand-700, #163a63);
}
.s5-search-wrap { position: relative; }
.s5-search-input {
    width: 100%;
    min-height: 44px;
    padding: 0.6rem 4.25rem 0.6rem 2.55rem;
    border: 1.5px solid var(--color-border);
    border-radius: 10px;
    background: var(--color-surface);
    color: var(--color-ink);
    font-size: 0.875rem;
    transition: border-color 150ms ease, box-shadow 150ms ease;
}
.s5-search-input:focus {
    outline: none;
    border-color: var(--color-brand-700, #163a63);
    box-shadow: 0 0 0 3px color-mix(in srgb, var(--color-brand-700, #163a63) 14%, transparent);
}
.s5-search-icon {
    position: absolute;
    left: 0.8rem;
    top: 50%;
    transform: translateY(-50%);
    color: var(--color-ink-muted);
    pointer-events: none;
    display: inline-flex;
}
.s5-search-actions {
    position: absolute;
    right: 0.45rem;
    top: 50%;
    transform: translateY(-50%);
    display: inline-flex;
    align-items: center;
    gap: 2px;
}
.s5-icon-btn {
    width: 28px;
    height: 28px;
    border-radius: 7px;
    border: none;
    background: transparent;
    color: var(--color-ink-muted);
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: background-color 140ms ease, color 140ms ease, transform 180ms ease;
}
.s5-icon-btn:hover { background: var(--color-surface-muted); color: var(--color-ink); }
.s5-dropdown {
    position: absolute;
    z-index: 45;
    left: 0;
    right: 0;
    top: calc(100% + 6px);
    background: var(--color-surface);
    border: 1px solid var(--color-border);
    border-radius: 12px;
    box-shadow: 0 18px 40px -10px rgba(15, 23, 42, 0.2), 0 4px 12px rgba(15, 23, 42, 0.08);
    overflow: hidden;
}
.s5-dropdown__head {
    padding: 0.55rem 0.9rem;
    background: var(--color-surface-muted);
    border-bottom: 1px solid var(--color-border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 0.72rem;
    font-weight: 600;
    color: var(--color-ink-muted);
    letter-spacing: 0.02em;
}
.s5-dropdown__list {
    max-height: 265px;
    overflow-y: auto;
    padding: 0.35rem;
}
.s5-option {
    width: 100%;
    text-align: left;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.65rem 0.75rem;
    border: 1px solid transparent;
    border-radius: 9px;
    background: transparent;
    cursor: pointer;
    transition: background-color 130ms ease, border-color 130ms ease;
}
.s5-option:hover { background: var(--color-surface-muted); border-color: var(--color-border); }
.s5-option.is-selected {
    background: color-mix(in srgb, var(--color-brand-700, #163a63) 9%, var(--color-surface));
    border-color: color-mix(in srgb, var(--color-brand-700, #163a63) 35%, var(--color-border));
}
.s5-option__avatar {
    width: 36px;
    height: 36px;
    border-radius: 9px;
    background: linear-gradient(135deg, #163a63, #27588c);
    color: #fff;
    font-size: 0.75rem;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.s5-option__avatar--act { background: linear-gradient(135deg, #9a6b12, #d4a024); }
.s5-dropdown__footer {
    padding: 0.5rem;
    border-top: 1px solid var(--color-border);
    background: var(--color-surface-muted);
}
.s5-manual-cta {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.5rem;
    padding: 0.6rem 0.8rem;
    border-radius: 8px;
    border: 1.5px dashed color-mix(in srgb, var(--color-brand-700, #163a63) 40%, var(--color-border));
    background: var(--color-surface);
    color: var(--color-brand-700, #163a63);
    font-size: 0.8125rem;
    font-weight: 600;
    cursor: pointer;
}
.s5-manual-cta:hover {
    background: color-mix(in srgb, var(--color-brand-700, #163a63) 7%, var(--color-surface));
    border-color: var(--color-brand-700, #163a63);
}
.s5-selected-banner {
    margin-top: 0.55rem;
    padding: 0.55rem 0.8rem;
    border-radius: 9px;
    background: var(--color-success-bg);
    border: 1px solid color-mix(in srgb, var(--color-success-fg) 25%, transparent);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.5rem;
    font-size: 0.8125rem;
    color: var(--color-success-fg);
}
.s5-status-pills {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 0.45rem;
}
.s5-status-pill {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.4rem;
    min-height: 38px;
    padding: 0.4rem 0.65rem;
    border-radius: 8px;
    border: 1.5px solid var(--color-border);
    background: var(--color-surface);
    color: var(--color-ink-muted);
    font-size: 0.8rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 140ms ease;
}
.s5-status-pill.is-active-green { border-color: #15803d; background: #f0fdf4; color: #166534; }
.s5-status-pill.is-active-slate {
    border-color: var(--color-brand-700, #163a63);
    background: color-mix(in srgb, var(--color-brand-700, #163a63) 8%, var(--color-surface));
    color: var(--color-brand-900, #0f2947);
}
.dark .s5-status-pill.is-active-green { background: rgba(22, 163, 74, 0.18); color: #86efac; border-color: #22c55e; }
.dark .s5-status-pill.is-active-slate { background: rgba(59, 130, 246, 0.16); color: #e2e8f0; border-color: #60a5fa; }
.s5-item-card {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.9rem;
    padding: 0.8rem 1rem;
    background: var(--color-surface);
    border: 1px solid var(--color-border);
    border-left: 4px solid var(--color-border);
    border-radius: 10px;
    flex-wrap: wrap;
}
.s5-item-card--active { border-left-color: #16a34a; }
.s5-item-card--past { border-left-color: #64748b; }
.s5-delete-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    padding: 0.35rem 0.7rem;
    border-radius: 7px;
    border: 1px solid color-mix(in srgb, #dc2626 28%, var(--color-border));
    background: transparent;
    color: #dc2626;
    font-size: 0.78rem;
    font-weight: 600;
    cursor: pointer;
}
.s5-add-row-btn {
    width: 100%;
    padding: 0.7rem 1rem;
    border-radius: 10px;
    border: 1.5px dashed color-mix(in srgb, var(--color-brand-700, #163a63) 45%, var(--color-border));
    background: var(--color-surface);
    color: var(--color-brand-700, #163a63);
    font-size: 0.84rem;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.45rem;
}
</style>

<div class="card-header">
    <h2 class="text-h3">Langkah 5: Organisasi &amp; Kegiatan</h2>
</div>

{{-- Data Organisasi & Kegiatan yang SUDAH tersimpan permanen di database (di luar form utama) --}}
@if((isset($memberships) && $memberships->count() > 0) || (isset($participations) && $participations->count() > 0))
    <div class="card-body" style="border-bottom:1px solid var(--color-border);background:var(--color-surface-muted);">
        <h3 style="font-size:0.95rem;font-weight:700;margin:0 0 0.75rem 0;color:var(--color-ink);">
            Data Organisasi &amp; Kegiatan Tersimpan di Profil
        </h3>

        @if(session('org_success') || session('activity_success'))
            <div role="status" style="background:var(--color-success-bg);color:var(--color-success-fg);padding:var(--space-2) var(--space-3);border-radius:8px;margin-bottom:0.75rem;font-size:0.85rem;">
                {{ session('org_success') ?? session('activity_success') }}
            </div>
        @endif

        @if(isset($memberships) && $memberships->count() > 0)
            <div style="display:flex;flex-direction:column;gap:0.55rem;margin-bottom:{{ (isset($participations) && $participations->count() > 0) ? '0.9rem' : '0' }};">
                @foreach($memberships as $m)
                    <div class="s5-item-card {{ $m->is_current ? 's5-item-card--active' : 's5-item-card--past' }}">
                        <div style="flex:1;min-width:200px;">
                            <div style="display:flex;align-items:center;gap:0.45rem;flex-wrap:wrap;margin-bottom:2px;">
                                <span style="font-weight:700;font-size:0.9rem;color:var(--color-ink);">{{ $m->org_display_name }}</span>
                                <span class="badge {{ $m->is_current ? 'badge-success' : 'badge-neutral' }}" style="font-size:0.7rem;">
                                    {{ $m->is_current ? 'Sedang Aktif' : 'Pernah Mengikuti' }}
                                </span>
                                @if($m->organization_id)
                                    <span class="badge badge-info" style="font-size:0.7rem;">Terdaftar Dispora</span>
                                @else
                                    <span class="badge badge-warning" style="font-size:0.7rem;">Input Manual (Formalitas)</span>
                                @endif
                            </div>
                            <p class="text-body-sm" style="color:var(--color-ink-muted);margin:0;">
                                {{ $m->position ?: 'Anggota' }} ·
                                {{ $m->start_year }}{{ $m->is_current ? ' – sekarang' : ($m->end_year ? ' – ' . $m->end_year : '') }}
                            </p>
                        </div>
                        <form action="{{ route('youth.membership.destroy', $m->id) }}" method="POST"
                              data-confirm-title="Hapus Riwayat Organisasi"
                              data-confirm="Apakah Anda yakin ingin menghapus riwayat organisasi '{{ $m->org_display_name }}'?"
                              data-confirm-tone="danger"
                              data-confirm-label="Ya, Hapus">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="s5-delete-btn">
                                <x-icon name="trash-2" size="13" />
                                <span>Hapus</span>
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif

        @if(isset($participations) && $participations->count() > 0)
            <div style="display:flex;flex-direction:column;gap:0.55rem;">
                @foreach($participations as $p)
                    <div class="s5-item-card {{ $p->participation_status === 'sedang_mengikuti' ? 's5-item-card--active' : 's5-item-card--past' }}">
                        <div style="flex:1;min-width:200px;">
                            <div style="display:flex;align-items:center;gap:0.45rem;flex-wrap:wrap;margin-bottom:2px;">
                                <span style="font-weight:700;font-size:0.9rem;color:var(--color-ink);">{{ $p->activity_display_name }}</span>
                                <span class="badge {{ $p->participation_status === 'sedang_mengikuti' ? 'badge-success' : 'badge-neutral' }}" style="font-size:0.7rem;">
                                    {{ $p->participation_status_label }}
                                </span>
                                @if($p->activity_id)
                                    <span class="badge badge-info" style="font-size:0.7rem;">Terdaftar Dispora</span>
                                @else
                                    <span class="badge badge-warning" style="font-size:0.7rem;">Input Manual</span>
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
                        <form action="{{ route('youth.participation.destroy', $p->id) }}" method="POST"
                              data-confirm-title="Hapus Riwayat Kegiatan"
                              data-confirm="Apakah Anda yakin ingin menghapus riwayat kegiatan '{{ $p->activity_display_name }}'?"
                              data-confirm-tone="danger"
                              data-confirm-label="Ya, Hapus">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="s5-delete-btn">
                                <x-icon name="trash-2" size="13" />
                                <span>Hapus</span>
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endif

<form method="POST" action="{{ route('youth.profile.save', ['step' => 5]) }}" data-no-confirm novalidate x-data="step5WizardApp()">
    @csrf
    <div class="card-body">

        {{-- Info --}}
        <div style="background:var(--color-info-bg);border:1px solid #bcd4f0;border-radius:10px;padding:var(--space-4);margin-bottom:var(--space-6);display:flex;gap:var(--space-3);color:var(--color-info-fg);">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:2px" aria-hidden="true">
                <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            <p class="text-body-sm" style="margin:0;line-height:1.55;">
                Langkah ini khusus untuk mendata <strong>organisasi kepemudaan (OKP/komunitas)</strong> serta <strong>kegiatan atau pelatihan</strong> (opsional). Pilih dari database Dispora atau ketik manual sebagai catatan formalitas. Seluruh data akan ditinjau dan disimpan sekaligus pada <strong>Langkah 6: Review &amp; Kirim</strong>.
            </p>
        </div>

        {{-- ===================================================================== --}}
        {{-- BAGIAN 1: ORGANISASI KEPEMUDAAN (REPEATABLE ROWS)                     --}}
        {{-- ===================================================================== --}}
        <section aria-labelledby="judul-organisasi" style="margin-bottom:var(--space-8);">
            <div style="display:flex;align-items:center;gap:0.65rem;margin-bottom:var(--space-4);">
                <div style="width:38px;height:38px;border-radius:10px;background:color-mix(in srgb, var(--color-brand-700, #163a63) 10%, var(--color-surface));color:var(--color-brand-700, #163a63);display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <x-icon name="landmark" size="19" />
                </div>
                <div>
                    <h3 id="judul-organisasi" class="text-h3" style="margin:0;">Riwayat Organisasi Kepemudaan</h3>
                    <p class="text-body-sm" style="color:var(--color-ink-muted);margin:0;">
                        Tersedia <strong>{{ $orgOptions->count() }} organisasi</strong> di database Dispora Muara Enim. Kosongkan bila tidak ada.
                    </p>
                </div>
            </div>

            <div style="display:flex;flex-direction:column;gap:1rem;margin-bottom:0.85rem;">
                <template x-for="(row, idx) in orgRows" :key="row._key">
                    <div class="s5-panel">
                        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:0.85rem;gap:0.5rem;">
                            <span style="font-size:0.85rem;font-weight:700;color:var(--color-ink);">
                                Organisasi #<span x-text="idx + 1"></span>
                            </span>
                            <button
                                type="button"
                                x-show="orgRows.length > 1"
                                @click="removeOrgRow(idx)"
                                style="background:none;border:1px solid color-mix(in srgb, #dc2626 30%, var(--color-border));color:#dc2626;border-radius:7px;padding:3px 9px;font-size:0.75rem;font-weight:600;cursor:pointer;"
                            >
                                &times; Hapus Baris
                            </button>
                        </div>

                        <input type="hidden" :name="'organizations[' + idx + '][org_source]'" :value="row.org_source">
                        <input type="hidden" :name="'organizations[' + idx + '][organization_id]'" :value="row.organization_id">
                        <input type="hidden" :name="'organizations[' + idx + '][participation_status]'" :value="row.participation_status">

                        {{-- Card Switcher Sumber Organisasi --}}
                        <div class="s5-mode-grid" role="radiogroup">
                            <button
                                type="button"
                                @click="row.org_source = 'registered'; row.dropdownOpen = false"
                                class="s5-mode-card"
                                :class="{ 'is-active': row.org_source === 'registered' }"
                            >
                                <span class="s5-mode-card__icon" aria-hidden="true">
                                    <x-icon name="landmark" size="16" />
                                </span>
                                <span style="min-width:0;">
                                    <span style="display:flex;align-items:center;gap:0.4rem;font-size:0.84rem;font-weight:700;">
                                        <span>Organisasi Terdaftar</span>
                                        <span class="badge badge-info" style="font-size:0.66rem;padding:1px 6px;">{{ $orgOptions->count() }}</span>
                                    </span>
                                    <span style="display:block;font-size:0.73rem;color:var(--color-ink-muted);">Pilih dari tabel OKP Dispora</span>
                                </span>
                                <span class="s5-mode-card__radio" aria-hidden="true"></span>
                            </button>

                            <button
                                type="button"
                                @click="row.org_source = 'manual'; row.dropdownOpen = false"
                                class="s5-mode-card"
                                :class="{ 'is-active': row.org_source === 'manual' }"
                            >
                                <span class="s5-mode-card__icon" aria-hidden="true">
                                    <x-icon name="pencil" size="16" />
                                </span>
                                <span style="min-width:0;">
                                    <span style="display:block;font-size:0.84rem;font-weight:700;">Ketik Manual (Formalitas)</span>
                                    <span style="display:block;font-size:0.73rem;color:var(--color-ink-muted);">Jika organisasi belum terdaftar</span>
                                </span>
                                <span class="s5-mode-card__radio" aria-hidden="true"></span>
                            </button>
                        </div>

                        {{-- Mode 1: Searchable Dropdown --}}
                        <div x-show="row.org_source === 'registered'" style="margin-bottom:0.9rem;position:relative;" @click.outside="row.dropdownOpen = false">
                            <label :for="'org_search_' + idx" class="form-label" style="font-size:0.8125rem;font-weight:600;">
                                Cari &amp; Pilih Organisasi Kepemudaan
                            </label>
                            <div class="s5-search-wrap">
                                <span class="s5-search-icon" aria-hidden="true"><x-icon name="search" size="16" /></span>
                                <input
                                    type="text"
                                    :id="'org_search_' + idx"
                                    :name="'organizations[' + idx + '][search_query]'"
                                    x-model="row.search_query"
                                    @focus="row.dropdownOpen = true"
                                    @click="row.dropdownOpen = true"
                                    @input="onOrgSearchInput(row)"
                                    @keydown.escape="row.dropdownOpen = false"
                                    class="s5-search-input"
                                    placeholder="Ketik nama, jenis, atau wilayah organisasi (mis. Karang Taruna, KNPI, Pramuka...)"
                                    autocomplete="off"
                                >
                                <div class="s5-search-actions">
                                    <button type="button" x-show="row.search_query.length > 0" @click="clearOrgSelection(row)" class="s5-icon-btn" aria-label="Hapus pencarian">&times;</button>
                                    <button type="button" @click="row.dropdownOpen = !row.dropdownOpen" class="s5-icon-btn" :style="row.dropdownOpen ? 'transform:rotate(180deg);' : ''" aria-label="Buka daftar">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                                    </button>
                                </div>
                            </div>

                            <div x-show="row.organization_id !== ''" class="s5-selected-banner">
                                <div style="display:flex;align-items:center;gap:0.5rem;min-width:0;">
                                    <x-icon name="check-circle" size="15" style="flex-shrink:0;" />
                                    <span style="min-width:0;">
                                        <strong x-text="row.selected_name"></strong>
                                        <span style="opacity:0.85;font-size:0.75rem;" x-show="row.selected_region"> · <span x-text="row.selected_region"></span></span>
                                    </span>
                                </div>
                                <button type="button" @click="clearOrgSelection(row)" style="background:none;border:none;color:inherit;font-weight:700;font-size:0.75rem;text-decoration:underline;cursor:pointer;">Ganti</button>
                            </div>

                            <div x-show="row.dropdownOpen" x-transition.opacity.duration.150ms class="s5-dropdown">
                                <div class="s5-dropdown__head">
                                    <span>DAFTAR ORGANISASI KEPEMUDAAN DISPORA</span>
                                    <span x-text="filterOrgs(row.search_query).length + ' dari ' + organizations.length + ' ditemukan'"></span>
                                </div>
                                <div class="s5-dropdown__list">
                                    <template x-for="org in filterOrgs(row.search_query)" :key="org.id">
                                        <button type="button" @click="selectOrg(row, org)" class="s5-option" :class="{ 'is-selected': row.organization_id === org.id }">
                                            <span class="s5-option__avatar" x-text="org.initials" aria-hidden="true"></span>
                                            <span style="flex:1;min-width:0;">
                                                <span style="display:flex;align-items:center;gap:0.45rem;flex-wrap:wrap;">
                                                    <span style="font-weight:600;font-size:0.875rem;color:var(--color-ink);" x-text="org.name"></span>
                                                    <span x-show="org.approved" class="badge badge-success" style="font-size:0.65rem;padding:1px 6px;">Resmi Dispora</span>
                                                    <span x-show="!org.approved" class="badge badge-warning" style="font-size:0.65rem;padding:1px 6px;">Terdaftar</span>
                                                </span>
                                                <span style="display:flex;align-items:center;gap:0.65rem;flex-wrap:wrap;margin-top:3px;font-size:0.74rem;color:var(--color-ink-muted);">
                                                    <span x-text="org.type"></span>
                                                    <span>·</span>
                                                    <span x-text="org.region"></span>
                                                </span>
                                            </span>
                                            <span x-show="row.organization_id === org.id" style="color:var(--color-brand-700, #163a63);flex-shrink:0;">
                                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                                            </span>
                                        </button>
                                    </template>

                                    <div x-show="filterOrgs(row.search_query).length === 0" style="padding:1rem 0.75rem;text-align:center;">
                                        <p style="font-size:0.84rem;font-weight:600;color:var(--color-ink);margin:0 0 4px 0;">
                                            "<span x-text="row.search_query"></span>" belum terdaftar di Dispora
                                        </p>
                                        <p style="font-size:0.75rem;color:var(--color-ink-muted);margin:0;">Klik tombol di bawah untuk mencatatnya secara manual.</p>
                                    </div>
                                </div>
                                <div class="s5-dropdown__footer">
                                    <button type="button" @click="switchOrgToManual(row)" class="s5-manual-cta">
                                        <span>
                                            + <span x-show="row.search_query.trim().length > 0">Catat "<span x-text="row.search_query.trim()"></span>" secara manual (formalitas)</span>
                                            <span x-show="row.search_query.trim().length === 0">Organisasi tidak ada di daftar? Ketik manual (formalitas)</span>
                                        </span>
                                        <span aria-hidden="true">&rarr;</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- Mode 2: Input Manual --}}
                        <div x-show="row.org_source === 'manual'" style="margin-bottom:0.9rem;">
                            <label :for="'org_manual_' + idx" class="form-label" style="font-size:0.8125rem;font-weight:600;">
                                Nama Organisasi (Input Manual / Formalitas)
                            </label>
                            <input
                                type="text"
                                :id="'org_manual_' + idx"
                                :name="'organizations[' + idx + '][proposed_org_name]'"
                                x-model="row.proposed_org_name"
                                class="form-control"
                                style="min-height:42px;border-radius:10px;font-size:0.875rem;"
                                placeholder="Contoh: Ikatan Remaja Masjid Al-Ikhlas / Komunitas Pemuda Desa"
                                maxlength="200"
                            >
                        </div>

                        {{-- Status & Detail --}}
                        <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(min(100%, 200px), 1fr));gap:0.85rem;margin-bottom:0.85rem;">
                            <div>
                                <label class="form-label" style="font-size:0.8125rem;font-weight:600;">Status Keikutsertaan</label>
                                <div class="s5-status-pills">
                                    <button type="button" @click="row.participation_status = 'active'" class="s5-status-pill" :class="{ 'is-active-green': row.participation_status === 'active' }">
                                        <span style="width:7px;height:7px;border-radius:999px;background:currentColor;"></span>
                                        <span>Sedang Aktif</span>
                                    </button>
                                    <button type="button" @click="row.participation_status = 'past'" class="s5-status-pill" :class="{ 'is-active-slate': row.participation_status === 'past' }">
                                        <x-icon name="clock" size="13" />
                                        <span>Pernah Mengikuti</span>
                                    </button>
                                </div>
                            </div>

                            <div>
                                <label :for="'org_pos_' + idx" class="form-label" style="font-size:0.8125rem;font-weight:600;">Jabatan / Peran</label>
                                <input type="text" :id="'org_pos_' + idx" :name="'organizations[' + idx + '][position]'" x-model="row.position" class="form-control form-control-sm" style="min-height:38px;border-radius:8px;" placeholder="Contoh: Anggota / Sekretaris" maxlength="100">
                            </div>
                        </div>

                        <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(min(100%, 160px), 1fr));gap:0.85rem;">
                            <div>
                                <label :for="'org_start_' + idx" class="form-label" style="font-size:0.8125rem;font-weight:600;">Tahun Mulai</label>
                                <input type="number" :id="'org_start_' + idx" :name="'organizations[' + idx + '][start_year]'" x-model="row.start_year" class="form-control form-control-sm" style="min-height:38px;border-radius:8px;" min="1995" max="{{ date('Y') }}">
                            </div>
                            <div x-show="row.participation_status === 'past'">
                                <label :for="'org_end_' + idx" class="form-label" style="font-size:0.8125rem;font-weight:600;">Tahun Selesai (Opsional)</label>
                                <input type="number" :id="'org_end_' + idx" :name="'organizations[' + idx + '][end_year]'" x-model="row.end_year" class="form-control form-control-sm" style="min-height:38px;border-radius:8px;" min="1995" max="{{ date('Y') }}" placeholder="Mis. {{ date('Y') }}">
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <button type="button" @click="addOrgRow()" class="s5-add-row-btn">
                <x-icon name="plus" size="15" />
                <span>Tambah Baris Organisasi Lainnya</span>
            </button>
        </section>

        <hr class="divider" style="margin:var(--space-6) 0;">

        {{-- ===================================================================== --}}
        {{-- BAGIAN 2: KEGIATAN & PELATIHAN (REPEATABLE ROWS)                      --}}
        {{-- ===================================================================== --}}
        <section aria-labelledby="judul-kegiatan">
            <div style="display:flex;align-items:center;gap:0.65rem;margin-bottom:var(--space-4);">
                <div style="width:38px;height:38px;border-radius:10px;background:color-mix(in srgb, var(--color-accent-400, #d4a024) 16%, var(--color-surface));color:#9a6b12;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <x-icon name="calendar" size="19" />
                </div>
                <div>
                    <h3 id="judul-kegiatan" class="text-h3" style="margin:0;">Keikutsertaan Kegiatan &amp; Pelatihan</h3>
                    <p class="text-body-sm" style="color:var(--color-ink-muted);margin:0;">
                        Pilih dari katalog Dispora atau ketik manual. Kosongkan bila tidak ada.
                    </p>
                </div>
            </div>

            <div style="display:flex;flex-direction:column;gap:1rem;margin-bottom:0.85rem;">
                <template x-for="(row, idx) in actRows" :key="row._key">
                    <div class="s5-panel">
                        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:0.85rem;gap:0.5rem;">
                            <span style="font-size:0.85rem;font-weight:700;color:var(--color-ink);">
                                Kegiatan #<span x-text="idx + 1"></span>
                            </span>
                            <button
                                type="button"
                                x-show="actRows.length > 1"
                                @click="removeActRow(idx)"
                                style="background:none;border:1px solid color-mix(in srgb, #dc2626 30%, var(--color-border));color:#dc2626;border-radius:7px;padding:3px 9px;font-size:0.75rem;font-weight:600;cursor:pointer;"
                            >
                                &times; Hapus Baris
                            </button>
                        </div>

                        <input type="hidden" :name="'activities[' + idx + '][activity_source]'" :value="row.activity_source">
                        <input type="hidden" :name="'activities[' + idx + '][activity_id]'" :value="row.activity_id">
                        <input type="hidden" :name="'activities[' + idx + '][activity_participation_status]'" :value="row.activity_participation_status">

                        {{-- Card Switcher Sumber Kegiatan --}}
                        <div class="s5-mode-grid" role="radiogroup">
                            <button
                                type="button"
                                @click="row.activity_source = 'registered'; row.dropdownOpen = false"
                                class="s5-mode-card"
                                :class="{ 'is-active': row.activity_source === 'registered' }"
                            >
                                <span class="s5-mode-card__icon" aria-hidden="true"><x-icon name="calendar" size="16" /></span>
                                <span style="min-width:0;">
                                    <span style="display:flex;align-items:center;gap:0.4rem;font-size:0.84rem;font-weight:700;">
                                        <span>Katalog Dispora</span>
                                        <span class="badge badge-info" style="font-size:0.66rem;padding:1px 6px;">{{ $activityOptions->count() }}</span>
                                    </span>
                                    <span style="display:block;font-size:0.73rem;color:var(--color-ink-muted);">Pilih kegiatan resmi terdaftar</span>
                                </span>
                                <span class="s5-mode-card__radio" aria-hidden="true"></span>
                            </button>

                            <button
                                type="button"
                                @click="row.activity_source = 'manual'; row.dropdownOpen = false"
                                class="s5-mode-card"
                                :class="{ 'is-active': row.activity_source === 'manual' }"
                            >
                                <span class="s5-mode-card__icon" aria-hidden="true"><x-icon name="pencil" size="16" /></span>
                                <span style="min-width:0;">
                                    <span style="display:block;font-size:0.84rem;font-weight:700;">Ketik Manual</span>
                                    <span style="display:block;font-size:0.73rem;color:var(--color-ink-muted);">Pelatihan / kegiatan lainnya</span>
                                </span>
                                <span class="s5-mode-card__radio" aria-hidden="true"></span>
                            </button>
                        </div>

                        {{-- Mode 1: Searchable Dropdown Kegiatan --}}
                        <div x-show="row.activity_source === 'registered'" style="margin-bottom:0.9rem;position:relative;" @click.outside="row.dropdownOpen = false">
                            <label :for="'act_search_' + idx" class="form-label" style="font-size:0.8125rem;font-weight:600;">
                                Cari &amp; Pilih Kegiatan Dispora
                            </label>
                            <div class="s5-search-wrap">
                                <span class="s5-search-icon" aria-hidden="true"><x-icon name="search" size="16" /></span>
                                <input
                                    type="text"
                                    :id="'act_search_' + idx"
                                    :name="'activities[' + idx + '][search_query]'"
                                    x-model="row.search_query"
                                    @focus="row.dropdownOpen = true"
                                    @click="row.dropdownOpen = true"
                                    @input="onActSearchInput(row)"
                                    @keydown.escape="row.dropdownOpen = false"
                                    class="s5-search-input"
                                    placeholder="Ketik nama kegiatan, tanggal, atau lokasi (mis. Jambore, Wirausaha, LKMO...)"
                                    autocomplete="off"
                                >
                                <div class="s5-search-actions">
                                    <button type="button" x-show="row.search_query.length > 0" @click="clearActSelection(row)" class="s5-icon-btn" aria-label="Hapus pencarian">&times;</button>
                                    <button type="button" @click="row.dropdownOpen = !row.dropdownOpen" class="s5-icon-btn" :style="row.dropdownOpen ? 'transform:rotate(180deg);' : ''" aria-label="Buka daftar">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                                    </button>
                                </div>
                            </div>

                            <div x-show="row.activity_id !== ''" class="s5-selected-banner">
                                <div style="display:flex;align-items:center;gap:0.5rem;min-width:0;">
                                    <x-icon name="check-circle" size="15" style="flex-shrink:0;" />
                                    <span style="min-width:0;">
                                        <strong x-text="row.selected_name"></strong>
                                        <span style="opacity:0.85;font-size:0.75rem;" x-show="row.selected_meta"> · <span x-text="row.selected_meta"></span></span>
                                    </span>
                                </div>
                                <button type="button" @click="clearActSelection(row)" style="background:none;border:none;color:inherit;font-weight:700;font-size:0.75rem;text-decoration:underline;cursor:pointer;">Ganti</button>
                            </div>

                            <div x-show="row.dropdownOpen" x-transition.opacity.duration.150ms class="s5-dropdown">
                                <div class="s5-dropdown__head">
                                    <span>KATALOG KEGIATAN &amp; PELATIHAN DISPORA</span>
                                    <span x-text="filterActs(row.search_query).length + ' dari ' + activities.length + ' ditemukan'"></span>
                                </div>
                                <div class="s5-dropdown__list">
                                    <template x-for="act in filterActs(row.search_query)" :key="act.id">
                                        <button type="button" @click="selectAct(row, act)" class="s5-option" :class="{ 'is-selected': row.activity_id === act.id }">
                                            <span class="s5-option__avatar s5-option__avatar--act" aria-hidden="true">
                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                            </span>
                                            <span style="flex:1;min-width:0;">
                                                <span style="display:block;font-weight:600;font-size:0.875rem;color:var(--color-ink);" x-text="act.name"></span>
                                                <span style="display:block;font-size:0.74rem;color:var(--color-ink-muted);margin-top:2px;" x-text="[act.date, act.location].filter(Boolean).join(' · ')"></span>
                                            </span>
                                            <span x-show="row.activity_id === act.id" style="color:var(--color-brand-700, #163a63);flex-shrink:0;">
                                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                                            </span>
                                        </button>
                                    </template>

                                    <div x-show="filterActs(row.search_query).length === 0" style="padding:1rem 0.75rem;text-align:center;">
                                        <p style="font-size:0.84rem;font-weight:600;color:var(--color-ink);margin:0 0 4px 0;">
                                            "<span x-text="row.search_query"></span>" belum ada di katalog Dispora
                                        </p>
                                        <p style="font-size:0.75rem;color:var(--color-ink-muted);margin:0;">Klik tombol di bawah untuk mencatatnya secara manual.</p>
                                    </div>
                                </div>
                                <div class="s5-dropdown__footer">
                                    <button type="button" @click="switchActToManual(row)" class="s5-manual-cta">
                                        <span>
                                            + <span x-show="row.search_query.trim().length > 0">Catat "<span x-text="row.search_query.trim()"></span>" secara manual</span>
                                            <span x-show="row.search_query.trim().length === 0">Kegiatan tidak ada di daftar? Ketik manual</span>
                                        </span>
                                        <span aria-hidden="true">&rarr;</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- Mode 2: Input Manual Kegiatan --}}
                        <div x-show="row.activity_source === 'manual'" style="display:grid;grid-template-columns:repeat(auto-fit, minmax(min(100%, 200px), 1fr));gap:0.85rem;margin-bottom:0.85rem;">
                            <div>
                                <label :for="'act_manual_' + idx" class="form-label" style="font-size:0.8125rem;font-weight:600;">Nama Kegiatan / Pelatihan (Manual)</label>
                                <input type="text" :id="'act_manual_' + idx" :name="'activities[' + idx + '][custom_activity_name]'" x-model="row.custom_activity_name" class="form-control form-control-sm" style="min-height:40px;border-radius:8px;" placeholder="Contoh: Pelatihan Kewirausahaan Pemuda Desa" maxlength="200">
                            </div>
                            <div>
                                <label :for="'act_org_' + idx" class="form-label" style="font-size:0.8125rem;font-weight:600;">Penyelenggara (Opsional)</label>
                                <input type="text" :id="'act_org_' + idx" :name="'activities[' + idx + '][custom_organizer]'" x-model="row.custom_organizer" class="form-control form-control-sm" style="min-height:40px;border-radius:8px;" placeholder="Contoh: Karang Taruna / Kampus" maxlength="150">
                            </div>
                        </div>

                        {{-- Status & Tahun --}}
                        <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(min(100%, 200px), 1fr));gap:0.85rem;">
                            <div>
                                <label class="form-label" style="font-size:0.8125rem;font-weight:600;">Status Keikutsertaan</label>
                                <div class="s5-status-pills">
                                    <button type="button" @click="row.activity_participation_status = 'pernah_mengikuti'" class="s5-status-pill" :class="{ 'is-active-slate': row.activity_participation_status === 'pernah_mengikuti' }">
                                        <x-icon name="clock" size="13" />
                                        <span>Pernah Mengikuti</span>
                                    </button>
                                    <button type="button" @click="row.activity_participation_status = 'sedang_mengikuti'" class="s5-status-pill" :class="{ 'is-active-green': row.activity_participation_status === 'sedang_mengikuti' }">
                                        <span style="width:7px;height:7px;border-radius:999px;background:currentColor;"></span>
                                        <span>Sedang Aktif</span>
                                    </button>
                                </div>
                            </div>
                            <div x-show="row.activity_source === 'manual'">
                                <label :for="'act_year_' + idx" class="form-label" style="font-size:0.8125rem;font-weight:600;">Tahun Kegiatan (Opsional)</label>
                                <input type="number" :id="'act_year_' + idx" :name="'activities[' + idx + '][activity_year]'" x-model="row.activity_year" class="form-control form-control-sm" style="min-height:38px;border-radius:8px;" min="1995" max="{{ date('Y') }}">
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <button type="button" @click="addActRow()" class="s5-add-row-btn">
                <x-icon name="plus" size="15" />
                <span>Tambah Baris Kegiatan Lainnya</span>
            </button>
        </section>

    </div>

    <div class="card-footer" style="display:flex;align-items:center;justify-content:space-between;gap:var(--space-3);flex-wrap:wrap;">
        <a href="{{ route('youth.profile.step', ['step' => 4]) }}" class="btn btn-secondary">
            ← Kembali ke Prestasi
        </a>
        <div style="display:flex;align-items:center;gap:var(--space-3);flex-wrap:wrap;">
            <span class="text-caption" style="color:var(--color-ink-muted);">Penyimpanan akhir dilakukan di Langkah 6</span>
            <button type="submit" class="btn btn-primary">
                Lanjut ke Review &amp; Kirim →
            </button>
        </div>
    </div>
</form>

@push('scripts')
<script>
window.__STEP5_PAYLOAD__ = @json($step5Payload);

function step5WizardApp() {
    const p = window.__STEP5_PAYLOAD__ || { organizations: [], activities: [], initialOrgRows: [], initialActRows: [], currentYear: 2026 };
    const orgs = p.organizations || [];
    const acts = p.activities || [];
    const currentYear = p.currentYear || 2026;
    let seq = 1;

    const buildOrgRow = (raw) => {
        const oid = String(raw?.organization_id || '');
        const found = orgs.find(o => o.id === oid) || null;
        return {
            _key: 'org_' + (seq++),
            org_source: raw?.org_source === 'manual' ? 'manual' : 'registered',
            organization_id: found ? found.id : '',
            selected_name: found ? found.name : '',
            selected_region: found ? found.region : '',
            search_query: found ? found.name : (raw?.search_query || ''),
            proposed_org_name: raw?.proposed_org_name || '',
            participation_status: raw?.participation_status === 'past' ? 'past' : 'active',
            position: raw?.position || '',
            start_year: raw?.start_year || currentYear,
            end_year: raw?.end_year || '',
            dropdownOpen: false,
        };
    };

    const buildActRow = (raw) => {
        const aid = String(raw?.activity_id || '');
        const found = acts.find(a => a.id === aid) || null;
        return {
            _key: 'act_' + (seq++),
            activity_source: raw?.activity_source === 'manual' ? 'manual' : 'registered',
            activity_id: found ? found.id : '',
            selected_name: found ? found.name : '',
            selected_meta: found ? [found.date, found.location].filter(Boolean).join(' · ') : '',
            search_query: found ? found.name : (raw?.search_query || ''),
            custom_activity_name: raw?.custom_activity_name || '',
            custom_organizer: raw?.custom_organizer || '',
            activity_year: raw?.activity_year || currentYear,
            activity_participation_status: raw?.activity_participation_status === 'sedang_mengikuti'
                ? 'sedang_mengikuti'
                : (raw?.participation_status === 'sedang_mengikuti' ? 'sedang_mengikuti' : 'pernah_mengikuti'),
            dropdownOpen: false,
        };
    };

    return {
        organizations: orgs,
        activities: acts,
        orgRows: (p.initialOrgRows && p.initialOrgRows.length > 0) ? p.initialOrgRows.map(buildOrgRow) : [buildOrgRow({})],
        actRows: (p.initialActRows && p.initialActRows.length > 0) ? p.initialActRows.map(buildActRow) : [buildActRow({})],

        addOrgRow() { this.orgRows.push(buildOrgRow({})); },
        removeOrgRow(idx) { if (this.orgRows.length > 1) this.orgRows.splice(idx, 1); },

        addActRow() { this.actRows.push(buildActRow({})); },
        removeActRow(idx) { if (this.actRows.length > 1) this.actRows.splice(idx, 1); },

        filterOrgs(q) {
            const term = (q || '').trim().toLowerCase();
            if (!term) return this.organizations;
            return this.organizations.filter(o =>
                o.name.toLowerCase().includes(term) ||
                o.type.toLowerCase().includes(term) ||
                o.region.toLowerCase().includes(term)
            );
        },

        onOrgSearchInput(row) {
            row.dropdownOpen = true;
            const exact = this.organizations.find(o => o.name.toLowerCase() === row.search_query.trim().toLowerCase());
            if (exact) {
                row.organization_id = exact.id;
                row.selected_name = exact.name;
                row.selected_region = exact.region;
            } else {
                row.organization_id = '';
                row.selected_name = '';
                row.selected_region = '';
            }
        },

        selectOrg(row, org) {
            row.organization_id = org.id;
            row.selected_name = org.name;
            row.selected_region = org.region;
            row.search_query = org.name;
            row.dropdownOpen = false;
        },

        clearOrgSelection(row) {
            row.organization_id = '';
            row.selected_name = '';
            row.selected_region = '';
            row.search_query = '';
            row.dropdownOpen = true;
        },

        switchOrgToManual(row) {
            if (row.search_query.trim()) {
                row.proposed_org_name = row.search_query.trim();
            }
            row.org_source = 'manual';
            row.dropdownOpen = false;
        },

        filterActs(q) {
            const term = (q || '').trim().toLowerCase();
            if (!term) return this.activities;
            return this.activities.filter(a =>
                a.name.toLowerCase().includes(term) ||
                (a.location && a.location.toLowerCase().includes(term)) ||
                (a.date && a.date.toLowerCase().includes(term))
            );
        },

        onActSearchInput(row) {
            row.dropdownOpen = true;
            const exact = this.activities.find(a => a.name.toLowerCase() === row.search_query.trim().toLowerCase());
            if (exact) {
                row.activity_id = exact.id;
                row.selected_name = exact.name;
                row.selected_meta = [exact.date, exact.location].filter(Boolean).join(' · ');
            } else {
                row.activity_id = '';
                row.selected_name = '';
                row.selected_meta = '';
            }
        },

        selectAct(row, act) {
            row.activity_id = act.id;
            row.selected_name = act.name;
            row.selected_meta = [act.date, act.location].filter(Boolean).join(' · ');
            row.search_query = act.name;
            row.dropdownOpen = false;
        },

        clearActSelection(row) {
            row.activity_id = '';
            row.selected_name = '';
            row.selected_meta = '';
            row.search_query = '';
            row.dropdownOpen = true;
        },

        switchActToManual(row) {
            if (row.search_query.trim()) {
                row.custom_activity_name = row.search_query.trim();
            }
            row.activity_source = 'manual';
            row.dropdownOpen = false;
        }
    };
}
</script>
@endpush
@endsection
