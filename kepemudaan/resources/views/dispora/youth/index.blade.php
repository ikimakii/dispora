@extends('layouts.app')

@section('title', 'Data Pemuda Kabupaten Muara Enim')

@section('content')
@php
    $youths = $youths ?? \App\Models\Youth::with(['reportingVillage.district', 'identityVillage.district', 'educationLevel', 'achievements', 'memberships.organization'])->orderBy('name')->paginate(15);
    $districts = $districts ?? \App\Models\District::with(['villages' => fn($q) => $q->orderBy('name')])->orderBy('name')->get();
    $filters = $filters ?? [
        'q'           => request('q', ''),
        'district_id' => request('district_id', ''),
        'village_id'  => request('village_id', ''),
        'status'      => request('status', ''),
        'gender'      => request('gender', ''),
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
    $statusLabels = [
        'approved'          => ['label' => 'Disetujui', 'class' => 'badge-success'],
        'pending_desa'      => ['label' => 'Menunggu Desa', 'class' => 'badge-info'],
        'pending_kecamatan' => ['label' => 'Menunggu Kecamatan', 'class' => 'badge-info'],
        'pending_dispora'   => ['label' => 'Menunggu Dispora', 'class' => 'badge-warning'],
        'needs_revision'    => ['label' => 'Perlu Revisi', 'class' => 'badge-warning'],
        'rejected'          => ['label' => 'Ditolak', 'class' => 'badge-danger'],
        'draft'             => ['label' => 'Draft', 'class' => 'badge-neutral'],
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

    {{-- Header Halaman & Tombol Cetak Keseluruhan --}}
    <div style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: var(--space-4); margin-bottom: var(--space-6);">
        <div>
            <nav aria-label="Breadcrumb" style="font-size: 0.875rem; color: var(--color-ink-muted); margin-bottom: var(--space-2);">
                <a href="{{ route('dispora.dashboard') }}" style="color: var(--color-brand-600); text-decoration: none;">Dashboard</a> / <span>Data Pemuda</span>
            </nav>
            <h1 class="text-h1" style="color: var(--color-brand-900); margin-bottom: var(--space-1);">
                Data Seluruh Pemuda Kabupaten
            </h1>
            <p class="text-body" style="color: var(--color-ink-muted); margin: 0;">
                Daftar pemuda se-Kabupaten Muara Enim dilengkapi perhitungan umur real-time, rincian prestasi, organisasi, dan ekspor laporan.
            </p>
        </div>

        {{-- Tombol Cetak Semua Data Pemuda (PDF & Excel) --}}
        <div style="display: flex; gap: var(--space-2); flex-wrap: wrap;">
            <a href="{{ route('dispora.youth.export.all', array_merge(['format' => 'pdf'], request()->query())) }}"
               class="btn btn-primary"
               style="display: inline-flex; align-items: center; gap: 0.45rem;"
               title="Cetak seluruh data pemuda sesuai filter ke PDF">
                <x-icon name="printer" size="16" />
                <span>Cetak Semua (PDF)</span>
            </a>
            <a href="{{ route('dispora.youth.export.all', array_merge(['format' => 'excel'], request()->query())) }}"
               class="btn btn-secondary"
               style="display: inline-flex; align-items: center; gap: 0.45rem; border-color: #15803d; color: #15803d; font-weight: 600;"
               title="Unduh seluruh data pemuda sesuai filter ke Microsoft Excel">
                <x-icon name="file-spreadsheet" size="16" />
                <span>Unduh Semua (Excel)</span>
            </a>
        </div>
    </div>

    {{-- Panel Search Bar & Filter --}}
    <div class="card" style="padding: var(--space-5); margin-bottom: var(--space-6);">
        <form
            method="GET"
            action="{{ route('dispora.youth') }}"
            aria-label="Pencarian dan filter data pemuda"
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
                {{-- Input Pencarian Kata Kunci --}}
                <div style="grid-column: span 2 / span 2;">
                    <label for="search-q" class="form-label" style="font-size: 0.8125rem; margin-bottom: 0.25rem;">
                        Cari Nama Pemuda / Desa / Kecamatan / Prestasi / Organisasi
                    </label>
                    <div style="position: relative;">
                        <input
                            type="text"
                            id="search-q"
                            name="q"
                            value="{{ $filters['q'] }}"
                            class="form-control"
                            placeholder="Ketik nama pemuda, sekolah, desa, kecamatan, prestasi, atau OKP..."
                            style="padding-left: 2.25rem; min-height: 40px; font-size: 0.875rem;"
                        >
                        <span style="position: absolute; left: 0.75rem; top: 50%; transform: translateY(-50%); color: var(--color-ink-muted); pointer-events: none;">
                            <x-icon name="search" size="16" />
                        </span>
                    </div>
                </div>

                {{-- Filter Kecamatan --}}
                <div>
                    <label for="filter-district" class="form-label" style="font-size: 0.8125rem; margin-bottom: 0.25rem;">
                        Kecamatan
                    </label>
                    <select id="filter-district" name="district_id" class="form-control" x-model="districtId" @change="villageId = ''" style="min-height: 40px; font-size: 0.875rem;">
                        <option value="">Semua Kecamatan</option>
                        @foreach($districts as $district)
                            <option value="{{ $district->id }}" {{ (string) ($filters['district_id'] ?? '') === (string) $district->id ? 'selected' : '' }}>
                                {{ $district->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Filter Kelurahan / Desa (Dinamis mengikuti Kecamatan) --}}
                <div>
                    <label for="filter-village" class="form-label" style="font-size: 0.8125rem; margin-bottom: 0.25rem;">
                        Kelurahan / Desa
                    </label>
                    <select id="filter-village" name="village_id" class="form-control" x-model="villageId" style="min-height: 40px; font-size: 0.875rem;">
                        <option value="">Semua Kelurahan / Desa</option>
                        <template x-for="v in villageOptions" :key="v.id">
                            <option :value="v.id" x-text="v.name" :selected="v.id === villageId"></option>
                        </template>
                    </select>
                </div>

                {{-- Filter Status --}}
                <div>
                    <label for="filter-status" class="form-label" style="font-size: 0.8125rem; margin-bottom: 0.25rem;">
                        Status Verifikasi
                    </label>
                    <select id="filter-status" name="status" class="form-control" style="min-height: 40px; font-size: 0.875rem;">
                        <option value="">Semua Status</option>
                        <option value="approved" {{ $filters['status'] === 'approved' ? 'selected' : '' }}>Disetujui</option>
                        <option value="pending_dispora" {{ $filters['status'] === 'pending_dispora' ? 'selected' : '' }}>Menunggu Dispora</option>
                        <option value="pending_kecamatan" {{ $filters['status'] === 'pending_kecamatan' ? 'selected' : '' }}>Menunggu Kecamatan</option>
                        <option value="pending_desa" {{ $filters['status'] === 'pending_desa' ? 'selected' : '' }}>Menunggu Desa</option>
                        <option value="needs_revision" {{ $filters['status'] === 'needs_revision' ? 'selected' : '' }}>Perlu Revisi</option>
                        <option value="rejected" {{ $filters['status'] === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                        <option value="draft" {{ $filters['status'] === 'draft' ? 'selected' : '' }}>Draft</option>
                    </select>
                </div>

                {{-- Filter Jenis Kelamin --}}
                <div>
                    <label for="filter-gender" class="form-label" style="font-size: 0.8125rem; margin-bottom: 0.25rem;">
                        Jenis Kelamin
                    </label>
                    <select id="filter-gender" name="gender" class="form-control" style="min-height: 40px; font-size: 0.875rem;">
                        <option value="">Semua</option>
                        <option value="L" {{ $filters['gender'] === 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ $filters['gender'] === 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: var(--space-3); margin-top: var(--space-4); padding-top: var(--space-3); border-top: 1px solid var(--color-border);">
                <div style="font-size: 0.8125rem; color: var(--color-ink-muted);">
                    Menampilkan <strong>{{ $youths->count() }}</strong> dari total <strong>{{ method_exists($youths, 'total') ? $youths->total() : $youths->count() }}</strong> pemuda
                    <span style="margin-left: 0.5rem;">• Acuan Umur Real-time: <strong>{{ now()->translatedFormat('d F Y') }}</strong></span>
                </div>
                <div style="display: flex; gap: var(--space-2);">
                    @if(!empty($filters['q']) || !empty($filters['district_id']) || !empty($filters['village_id']) || !empty($filters['status']) || !empty($filters['gender']))
                        <a href="{{ route('dispora.youth') }}" class="btn btn-secondary btn-sm">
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

    {{-- Tabel Data Pemuda --}}
    <div class="card">
        <div class="table-wrap" style="border: none;">
            <table class="table" style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr>
                        <th style="width: 48px; text-align: center;">No</th>
                        <th>Nama Pemuda</th>
                        <th>NIK (Tersamar)</th>
                        <th>Tanggal Lahir</th>
                        <th>Umur (Real-time)</th>
                        <th>Wilayah (Kecamatan / Desa)</th>
                        <th>Rekam Jejak</th>
                        <th>Status</th>
                        <th style="text-align: right;">Aksi &amp; Cetak Peserta</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($youths as $index => $y)
                        @php
                            $rowNum = method_exists($youths, 'firstItem') ? $youths->firstItem() + $index : $index + 1;
                            $ageYears = $y->birth_date ? $y->getAgeOn() : null;
                            $ageDiff = $y->birth_date ? $y->birth_date->diff(now()) : null;
                            $isEligibleAge = $y->birth_date ? $y->isAgeEligibleOn() : false;
                            $village = $y->reportingVillage ?? $y->identityVillage;
                            $district = $village?->district;
                            $stInfo = $statusLabels[$y->submission_status] ?? ['label' => $y->submission_status, 'class' => 'badge-neutral'];
                            $achCount = $y->achievements?->count() ?? 0;
                            $orgCount = $y->memberships?->count() ?? 0;
                        @endphp
                        <tr>
                            <td style="text-align: center; color: var(--color-ink-muted); font-size: 0.8125rem;">
                                {{ $rowNum }}
                            </td>
                            <td>
                                <div style="font-weight: 600; color: var(--color-brand-900);">
                                    <a href="{{ route('dispora.youth.show', $y) }}" style="color: inherit; text-decoration: none;">
                                        {{ $y->name }}
                                    </a>
                                </div>
                                <div style="font-size: 0.75rem; color: var(--color-ink-muted); margin-top: 2px;">
                                    {{ $y->gender === 'L' ? 'Laki-laki' : ($y->gender === 'P' ? 'Perempuan' : '—') }}
                                    @if($y->educationLevel)
                                        • {{ $y->educationLevel->name }}
                                    @endif
                                </div>
                            </td>
                            <td style="font-family: var(--font-mono); font-size: 0.8125rem; color: var(--color-ink-muted);">
                                {{ $y->masked_nik }}
                            </td>
                            <td style="font-size: 0.875rem; white-space: nowrap;">
                                {{ $y->birth_date?->translatedFormat('d M Y') ?? '—' }}
                                @if($y->birth_place)
                                    <div style="font-size: 0.75rem; color: var(--color-ink-muted);">{{ $y->birth_place }}</div>
                                @endif
                            </td>
                            <td style="white-space: nowrap;">
                                @if(!is_null($ageYears))
                                    <div style="display: flex; align-items: center; gap: 0.375rem;">
                                        <span style="font-weight: 700; font-size: 0.9375rem; color: var(--color-brand-900); font-variant-numeric: tabular-nums;">
                                            {{ $ageYears }} Tahun
                                        </span>
                                        <span class="badge {{ $isEligibleAge ? 'badge-success' : 'badge-warning' }}" style="font-size: 0.6875rem; padding: 0.1rem 0.45rem;">
                                            {{ $isEligibleAge ? '16–30 Thn' : 'Di Luar Rentang' }}
                                        </span>
                                    </div>
                                    <div style="font-size: 0.75rem; color: var(--color-ink-muted); margin-top: 2px;">
                                        {{ $ageDiff->y }} thn, {{ $ageDiff->m }} bln, {{ $ageDiff->d }} hr
                                    </div>
                                @else
                                    <span style="color: var(--color-ink-muted);">—</span>
                                @endif
                            </td>
                            <td>
                                <div style="font-weight: 500; font-size: 0.875rem; color: var(--color-ink);">
                                    {{ $district?->name ?? '—' }}
                                </div>
                                <div style="font-size: 0.75rem; color: var(--color-ink-muted);">
                                    {{ $village?->name ?? '—' }}
                                </div>
                            </td>
                            <td>
                                <div style="display: flex; flex-wrap: wrap; gap: 0.25rem;">
                                    <span class="badge {{ $achCount > 0 ? 'badge-warning' : 'badge-neutral' }}" style="font-size: 0.72rem;">
                                        {{ $achCount }} Prestasi
                                    </span>
                                    <span class="badge {{ $orgCount > 0 ? 'badge-info' : 'badge-neutral' }}" style="font-size: 0.72rem;">
                                        {{ $orgCount }} OKP
                                    </span>
                                </div>
                            </td>
                            <td>
                                <span class="badge {{ $stInfo['class'] }}" style="font-size: 0.75rem;">
                                    {{ $stInfo['label'] }}
                                </span>
                            </td>
                            <td style="text-align: right; white-space: nowrap;">
                                <div style="display: inline-flex; align-items: center; gap: 0.35rem; justify-content: flex-end;">
                                    <a href="{{ route('dispora.youth.show', $y) }}"
                                       class="btn btn-primary btn-sm"
                                       style="display: inline-flex; align-items: center; gap: 0.3rem;"
                                       title="Lihat seluruh informasi detail pemuda">
                                        <x-icon name="eye" size="14" />
                                        <span>Lihat Detail</span>
                                    </a>
                                    <a href="{{ route('dispora.youth.export.single', ['youth' => $y->id, 'format' => 'pdf']) }}"
                                       class="btn btn-secondary btn-sm"
                                       style="display: inline-flex; align-items: center; gap: 0.25rem;"
                                       title="Cetak PDF data peserta {{ $y->name }}">
                                        <x-icon name="printer" size="14" />
                                        <span>PDF</span>
                                    </a>
                                    <a href="{{ route('dispora.youth.export.single', ['youth' => $y->id, 'format' => 'excel']) }}"
                                       class="btn btn-secondary btn-sm"
                                       style="display: inline-flex; align-items: center; gap: 0.25rem; color: #15803d; border-color: #bbf7d0;"
                                       title="Unduh Excel data peserta {{ $y->name }}">
                                        <x-icon name="file-spreadsheet" size="14" />
                                        <span>Excel</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" style="padding: var(--space-10); text-align: center; color: var(--color-ink-muted);">
                                <div style="max-width: 380px; margin: 0 auto;">
                                    <p style="font-weight: 600; color: var(--color-ink); margin-bottom: 0.25rem;">Data pemuda tidak ditemukan</p>
                                    <p style="font-size: 0.8125rem; margin: 0;">Belum ada data pemuda yang tersimpan atau sesuai dengan kata kunci pencarian Anda.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($youths, 'hasPages') && $youths->hasPages())
            <div style="padding: var(--space-4) var(--space-6); border-top: 1px solid var(--color-border);">
                {{ $youths->links() }}
            </div>
        @endif
    </div>
        </div>
    </div>
</div>
@endsection
