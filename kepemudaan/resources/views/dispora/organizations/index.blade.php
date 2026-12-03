@extends('layouts.app')

@section('title', 'Data Organisasi Kepemudaan (OKP)')

@section('content')
@php
    $orgs = $orgs ?? \App\Models\Organization::with(['localVillage.district', 'activePeriod.officers', 'memberships'])->orderBy('name')->paginate(15);
    $districts = $districts ?? \App\Models\District::with(['villages' => fn($q) => $q->orderBy('name')])->orderBy('name')->get();
    $filters = $filters ?? [
        'q'           => request('q', ''),
        'district_id' => request('district_id', ''),
        'village_id'  => request('village_id', ''),
        'type'        => request('type', ''),
        'status'      => request('status', ''),
        'active'      => request('active', ''),
    ];
    $villagesByDistrict = $districts->mapWithKeys(fn($d) => [
        (string) $d->id => $d->villages->map(fn($v) => [
            'id'   => (string) $v->id,
            'name' => ($v->type === 'kelurahan' ? 'Kel. ' : 'Desa ') . $v->name,
        ])->values(),
    ]);
    $allVillages = $districts->flatMap(fn($d) => $d->villages->map(fn($v) => [
        'id'   => (string) $v->id,
        'name' => ($v->type === 'kelurahan' ? 'Kel. ' : 'Desa ') . $v->name . ' (' . $d->name . ')',
    ]))->values();
    $orgTypes = [
        'karang_taruna' => 'Karang Taruna',
        'knpi'          => 'KNPI',
        'pramuka'       => 'Pramuka',
        'keagamaan'     => 'OKP Keagamaan',
        'kemahasiswaan' => 'Organisasi Kemahasiswaan',
        'komunitas'     => 'Komunitas / Minat Bakat',
        'lainnya'       => 'Lainnya',
    ];
    $statusLabels = [
        'approved'       => ['label' => 'Disetujui', 'class' => 'badge-success'],
        'pending'        => ['label' => 'Menunggu Verifikasi', 'class' => 'badge-warning'],
        'needs_revision' => ['label' => 'Perlu Revisi', 'class' => 'badge-warning'],
        'rejected'       => ['label' => 'Ditolak', 'class' => 'badge-danger'],
        'draft'          => ['label' => 'Draft', 'class' => 'badge-neutral'],
    ];
@endphp

<div style="max-width: 1280px; margin: var(--space-8) auto; padding: 0 var(--space-4);">
    <div class="profile-layout">
        <div>
            <x-role-sidebar />
        </div>
        <div style="min-width: 0;">
    {{-- Tombol Kembali --}}
    <div style="margin-bottom: var(--space-4);">
        <a href="{{ route('dispora.dashboard') }}" class="btn-back">
            <x-icon name="arrow-left" size="14" />
            <span>Kembali ke Dashboard Dispora</span>
        </a>
    </div>

    {{-- Header Halaman & Tombol Cetak Keseluruhan OKP --}}
    <div style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: var(--space-4); margin-bottom: var(--space-6);">
        <div>
            <nav aria-label="Breadcrumb" style="font-size: 0.875rem; color: var(--color-ink-muted); margin-bottom: var(--space-2);">
                <a href="{{ route('dispora.dashboard') }}" style="color: var(--color-brand-600); text-decoration: none;">Dashboard</a> / <span>Organisasi (OKP)</span>
            </nav>
            <h1 class="text-h1" style="color: var(--color-brand-900); margin-bottom: var(--space-1);">
                Organisasi Kepemudaan (OKP) Kabupaten
            </h1>
            <p class="text-body" style="color: var(--color-ink-muted); margin: 0;">
                Daftar seluruh Organisasi Kepemudaan (OKP) di Kabupaten Muara Enim beserta rincian legalitas, pengurus, anggota, dan cetak laporan.
            </p>
        </div>

        {{-- Tombol Cetak Semua Data OKP (PDF & Excel) --}}
        <div style="display: flex; gap: var(--space-2); flex-wrap: wrap;">
            <a href="{{ route('dispora.organizations.export.all', array_merge(['format' => 'pdf'], request()->query())) }}"
               class="btn btn-primary"
               style="display: inline-flex; align-items: center; gap: 0.45rem;"
               title="Cetak seluruh data OKP ke PDF">
                <x-icon name="printer" size="16" />
                <span>Cetak Semua OKP (PDF)</span>
            </a>
            <a href="{{ route('dispora.organizations.export.all', array_merge(['format' => 'excel'], request()->query())) }}"
               class="btn btn-secondary"
               style="display: inline-flex; align-items: center; gap: 0.45rem; border-color: #15803d; color: #15803d; font-weight: 600;"
               title="Unduh seluruh data OKP ke Microsoft Excel">
                <x-icon name="file-spreadsheet" size="16" />
                <span>Unduh Semua OKP (Excel)</span>
            </a>
        </div>
    </div>

    {{-- Panel Search Bar & Filter OKP --}}
    <div class="card" style="padding: var(--space-5); margin-bottom: var(--space-6);">
        <form
            method="GET"
            action="{{ route('dispora.organizations') }}"
            aria-label="Pencarian dan filter data organisasi"
            x-data="{
                districtId: '{{ (string) ($filters['district_id'] ?? '') }}',
                villageId: '{{ (string) ($filters['village_id'] ?? '') }}',
                byDistrict: {{ $villagesByDistrict->toJson() }},
                allList: {{ $allVillages->toJson() }},
                get villageOptions() {
                    return this.districtId ? (this.byDistrict[this.districtId] || []) : this.allList;
                }
            }"
        >
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 190px), 1fr)); gap: var(--space-3); align-items: end;">
                {{-- Kata Kunci --}}
                <div style="grid-column: span 2 / span 2;">
                    <label for="search-org-q" class="form-label" style="font-size: 0.8125rem; margin-bottom: 0.25rem;">
                        Cari Nama Organisasi / Nomor SK Legalitas / Desa / Kecamatan
                    </label>
                    <div style="position: relative;">
                        <input
                            type="text"
                            id="search-org-q"
                            name="q"
                            value="{{ $filters['q'] }}"
                            class="form-control"
                            placeholder="Ketik nama OKP, nomor SK, jenis organisasi, atau wilayah..."
                            style="padding-left: 2.25rem; min-height: 40px; font-size: 0.875rem;"
                        >
                        <span style="position: absolute; left: 0.75rem; top: 50%; transform: translateY(-50%); color: var(--color-ink-muted); pointer-events: none;">
                            <x-icon name="search" size="16" />
                        </span>
                    </div>
                </div>

                {{-- Filter Kecamatan --}}
                <div>
                    <label for="filter-org-district" class="form-label" style="font-size: 0.8125rem; margin-bottom: 0.25rem;">
                        Kecamatan
                    </label>
                    <select id="filter-org-district" name="district_id" class="form-control" x-model="districtId" @change="villageId = ''" style="min-height: 40px; font-size: 0.875rem;">
                        <option value="">Semua Kecamatan</option>
                        @foreach($districts as $d)
                            <option value="{{ $d->id }}" {{ (string) ($filters['district_id'] ?? '') === (string) $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Filter Kelurahan / Desa --}}
                <div>
                    <label for="filter-org-village" class="form-label" style="font-size: 0.8125rem; margin-bottom: 0.25rem;">
                        Kelurahan / Desa
                    </label>
                    <select id="filter-org-village" name="village_id" class="form-control" x-model="villageId" style="min-height: 40px; font-size: 0.875rem;">
                        <option value="">Semua Kelurahan / Desa</option>
                        <template x-for="v in villageOptions" :key="v.id">
                            <option :value="v.id" x-text="v.name" :selected="v.id === villageId"></option>
                        </template>
                    </select>
                </div>

                {{-- Filter Jenis --}}
                <div>
                    <label for="filter-org-type" class="form-label" style="font-size: 0.8125rem; margin-bottom: 0.25rem;">
                        Jenis Organisasi
                    </label>
                    <select id="filter-org-type" name="type" class="form-control" style="min-height: 40px; font-size: 0.875rem;">
                        <option value="">Semua Jenis</option>
                        @foreach($orgTypes as $key => $label)
                            <option value="{{ $key }}" {{ $filters['type'] === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Filter Status Verifikasi --}}
                <div>
                    <label for="filter-org-status" class="form-label" style="font-size: 0.8125rem; margin-bottom: 0.25rem;">
                        Status Verifikasi
                    </label>
                    <select id="filter-org-status" name="status" class="form-control" style="min-height: 40px; font-size: 0.875rem;">
                        <option value="">Semua Status</option>
                        <option value="approved" {{ $filters['status'] === 'approved' ? 'selected' : '' }}>Disetujui</option>
                        <option value="pending_dispora" {{ $filters['status'] === 'pending_dispora' ? 'selected' : '' }}>Menunggu Dispora</option>
                        <option value="needs_revision" {{ $filters['status'] === 'needs_revision' ? 'selected' : '' }}>Perlu Revisi</option>
                        <option value="rejected" {{ $filters['status'] === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>

                {{-- Filter Keaktifan --}}
                <div>
                    <label for="filter-org-active" class="form-label" style="font-size: 0.8125rem; margin-bottom: 0.25rem;">
                        Status Operasional
                    </label>
                    <select id="filter-org-active" name="active" class="form-control" style="min-height: 40px; font-size: 0.875rem;">
                        <option value="">Semua</option>
                        <option value="1" {{ $filters['active'] === '1' ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ $filters['active'] === '0' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                </div>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: var(--space-3); margin-top: var(--space-4); padding-top: var(--space-3); border-top: 1px solid var(--color-border);">
                <div style="font-size: 0.8125rem; color: var(--color-ink-muted);">
                    Menampilkan <strong>{{ $orgs->count() }}</strong> dari total <strong>{{ method_exists($orgs, 'total') ? $orgs->total() : $orgs->count() }}</strong> Organisasi Kepemudaan
                </div>
                <div style="display: flex; gap: var(--space-2);">
                    @if(!empty($filters['q']) || !empty($filters['district_id']) || !empty($filters['village_id']) || !empty($filters['type']) || !empty($filters['status']) || $filters['active'] !== '')
                        <a href="{{ route('dispora.organizations') }}" class="btn btn-secondary btn-sm">
                            Reset Filter
                        </a>
                    @endif
                    <button type="submit" class="btn btn-primary btn-sm" style="display: inline-flex; align-items: center; gap: 0.35rem;">
                        <x-icon name="search" size="14" />
                        <span>Terapkan Pencarian</span>
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- Tabel Organisasi --}}
    <div class="card">
        <div class="table-wrap" style="border: none;">
            <table class="table" style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr>
                        <th style="width: 48px; text-align: center;">No</th>
                        <th>Nama Organisasi &amp; SK</th>
                        <th>Jenis</th>
                        <th>Wilayah / Kedudukan</th>
                        <th>Kepengurusan &amp; Anggota</th>
                        <th>Status Verifikasi</th>
                        <th>Keaktifan</th>
                        <th style="text-align: right;">Aksi &amp; Cetak OKP</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orgs as $index => $org)
                        @php
                            $rowNum = method_exists($orgs, 'firstItem') ? $orgs->firstItem() + $index : $index + 1;
                            $stInfo = $statusLabels[$org->verification_status] ?? ['label' => $org->verification_status, 'class' => 'badge-neutral'];
                            $typeLabel = $orgTypes[$org->type] ?? ucfirst(str_replace('_', ' ', $org->type ?? '-'));
                            $memberCount = $org->memberships?->count() ?? 0;
                            $officerCount = $org->activePeriod?->officers?->count() ?? 0;
                        @endphp
                        <tr>
                            <td style="text-align: center; color: var(--color-ink-muted); font-size: 0.8125rem;">
                                {{ $rowNum }}
                            </td>
                            <td>
                                <div style="font-weight: 600; color: var(--color-brand-900);">
                                    <a href="{{ route('dispora.organizations.show', $org) }}" style="color: inherit; text-decoration: none;">
                                        {{ $org->name }}
                                    </a>
                                </div>
                                <div style="font-size: 0.75rem; color: var(--color-ink-muted); margin-top: 2px;">
                                    SK: {{ $org->legal_number ?: 'Belum dicantumkan' }}
                                    @if($org->legal_date)
                                        ({{ $org->legal_date->format('d/m/Y') }})
                                    @endif
                                </div>
                            </td>
                            <td>
                                <span class="badge badge-primary" style="font-size: 0.75rem;">{{ $typeLabel }}</span>
                            </td>
                            <td style="font-size: 0.875rem;">
                                @if($org->localVillage)
                                    <div style="font-weight: 500;">{{ $org->localVillage->district?->name ?? '—' }}</div>
                                    <div style="font-size: 0.75rem; color: var(--color-ink-muted);">{{ $org->localVillage->name }}</div>
                                @elseif($org->outside_region_text)
                                    <span style="color: var(--color-ink-muted);">{{ $org->outside_region_text }}</span>
                                @else
                                    <span>Kab. Muara Enim</span>
                                @endif
                            </td>
                            <td>
                                <div style="display: flex; flex-wrap: wrap; gap: 0.25rem;">
                                    <span class="badge badge-info" style="font-size: 0.72rem;">{{ $memberCount }} Anggota</span>
                                    <span class="badge badge-neutral" style="font-size: 0.72rem;">{{ $officerCount }} Pengurus</span>
                                </div>
                                @if($org->activePeriod)
                                    <div style="font-size: 0.72rem; color: var(--color-ink-muted); margin-top: 2px;">
                                        Periode: {{ $org->activePeriod->start_year }}–{{ $org->activePeriod->end_year ?? 'Sekarang' }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $stInfo['class'] }}" style="font-size: 0.75rem;">
                                    {{ $stInfo['label'] }}
                                </span>
                            </td>
                            <td>
                                <span class="badge {{ $org->is_operationally_active ? 'badge-success' : 'badge-neutral' }}" style="font-size: 0.75rem;">
                                    {{ $org->is_operationally_active ? 'Aktif' : 'Tidak Aktif' }}
                                </span>
                            </td>
                            <td style="text-align: right; white-space: nowrap;">
                                <div style="display: inline-flex; align-items: center; gap: 0.35rem; justify-content: flex-end;">
                                    <a href="{{ route('dispora.organizations.show', $org) }}"
                                       class="btn btn-primary btn-sm"
                                       style="display: inline-flex; align-items: center; gap: 0.3rem;"
                                       title="Lihat rincian lengkap organisasi {{ $org->name }}">
                                        <x-icon name="eye" size="14" />
                                        <span>Lihat Detail</span>
                                    </a>
                                    <a href="{{ route('dispora.organizations.export.single', ['organization' => $org->id, 'format' => 'pdf']) }}"
                                       class="btn btn-secondary btn-sm"
                                       style="display: inline-flex; align-items: center; gap: 0.25rem;"
                                       title="Cetak PDF data organisasi {{ $org->name }}">
                                        <x-icon name="printer" size="14" />
                                        <span>PDF</span>
                                    </a>
                                    <a href="{{ route('dispora.organizations.export.single', ['organization' => $org->id, 'format' => 'excel']) }}"
                                       class="btn btn-secondary btn-sm"
                                       style="display: inline-flex; align-items: center; gap: 0.25rem; color: #15803d; border-color: #bbf7d0;"
                                       title="Unduh Excel data organisasi {{ $org->name }}">
                                        <x-icon name="file-spreadsheet" size="14" />
                                        <span>Excel</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="padding: var(--space-10); text-align: center; color: var(--color-ink-muted);">
                                Belum ada organisasi kepemudaan terdaftar atau sesuai dengan pencarian Anda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($orgs, 'hasPages') && $orgs->hasPages())
            <div style="padding: var(--space-4) var(--space-6); border-top: 1px solid var(--color-border);">
                {{ $orgs->links() }}
            </div>
        @endif
    </div>
        </div>
    </div>
</div>
@endsection
