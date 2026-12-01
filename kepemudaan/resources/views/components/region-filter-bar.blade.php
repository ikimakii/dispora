@props([
    'action',
    'districts' => null,
    'villages' => null,
    'selectedDistrict' => '',
    'selectedVillage' => '',
    'scopeLabel' => null,
    'mode' => 'kabupaten', // 'kabupaten' (Kecamatan + Kelurahan/Desa) atau 'kecamatan' (hanya Kelurahan/Desa)
])

@php
    if ($mode === 'kabupaten') {
        $districts = $districts ?? \App\Models\District::with(['villages' => fn($q) => $q->orderBy('name')])->orderBy('name')->get();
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
    } else {
        $villagesByDistrict = collect();
        $allVillages = collect();
    }
    $hasActiveFilter = ($mode === 'kabupaten' && ($selectedDistrict !== '' || $selectedVillage !== ''))
        || ($mode === 'kecamatan' && $selectedVillage !== '');
@endphp

<div class="card" style="padding: var(--space-4) var(--space-5); margin-bottom: var(--space-6); border-left: 4px solid var(--color-accent-400);">
    <form
        method="GET"
        action="{{ $action }}"
        aria-label="Filter Wilayah"
        @if($mode === 'kabupaten')
            x-data="{
                districtId: '{{ (string) $selectedDistrict }}',
                villageId: '{{ (string) $selectedVillage }}',
                byDistrict: {{ $villagesByDistrict->toJson() }},
                allList: {{ $allVillages->toJson() }},
                get options() {
                    return this.districtId ? (this.byDistrict[this.districtId] || []) : this.allList;
                }
            }"
        @endif
    >
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: var(--space-2); margin-bottom: var(--space-3);">
            <div style="display: inline-flex; align-items: center; gap: 0.45rem; font-size: 0.8125rem; font-weight: 700; color: var(--color-heading);">
                <x-icon name="map-pin" size="15" style="color: var(--color-accent-400);" />
                <span>Filter Wilayah (Kecamatan &amp; Kelurahan/Desa)</span>
            </div>
            @if($scopeLabel)
                <span class="badge badge-info" style="font-size: 0.75rem;">
                    Cakupan Aktif: {{ $scopeLabel }}
                </span>
            @endif
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 210px), 1fr)); gap: var(--space-3); align-items: end;">
            @if($mode === 'kabupaten')
                <div class="form-group">
                    <label class="form-label" style="font-size: 0.75rem;">Kecamatan</label>
                    <select
                        name="district_id"
                        class="form-control"
                        x-model="districtId"
                        @change="villageId = ''"
                        style="min-height: 38px; font-size: 0.875rem;"
                    >
                        <option value="">Semua Kecamatan (22 Kecamatan)</option>
                        @foreach($districts as $d)
                            <option value="{{ $d->id }}" {{ (string) $selectedDistrict === (string) $d->id ? 'selected' : '' }}>
                                {{ $d->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" style="font-size: 0.75rem;">Kelurahan / Desa</label>
                    <select
                        name="village_id"
                        class="form-control"
                        x-model="villageId"
                        style="min-height: 38px; font-size: 0.875rem;"
                    >
                        <option value="">Semua Kelurahan / Desa</option>
                        <template x-for="v in options" :key="v.id">
                            <option :value="v.id" x-text="v.name" :selected="v.id === villageId"></option>
                        </template>
                    </select>
                </div>
            @else
                <div class="form-group">
                    <label class="form-label" style="font-size: 0.75rem;">Kelurahan / Desa di Wilayah Kecamatan Anda</label>
                    <select name="village_id" class="form-control" style="min-height: 38px; font-size: 0.875rem;">
                        <option value="">Semua Kelurahan / Desa</option>
                        @foreach($villages as $v)
                            <option value="{{ $v->id }}" {{ (string) $selectedVillage === (string) $v->id ? 'selected' : '' }}>
                                {{ ($v->type === 'kelurahan' ? 'Kel. ' : 'Desa ') . $v->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div style="display: flex; gap: var(--space-2); flex-wrap: wrap;">
                <button type="submit" class="btn btn-primary btn-sm" style="display: inline-flex; align-items: center; gap: 0.35rem; min-height: 38px;">
                    <x-icon name="filter" size="14" />
                    <span>Terapkan Filter Wilayah</span>
                </button>
                @if($hasActiveFilter)
                    <a href="{{ $action }}" class="btn btn-secondary btn-sm" style="min-height: 38px;">
                        Reset
                    </a>
                @endif
            </div>
        </div>
    </form>
</div>

