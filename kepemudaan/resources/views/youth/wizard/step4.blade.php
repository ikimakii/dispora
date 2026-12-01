@extends('youth.wizard.layout')

@section('step-content')
@php
    $initialAchRows = old('achievements', $staged_achievements ?? []);
    if (!is_array($initialAchRows) || count($initialAchRows) === 0) {
        $initialAchRows = [[
            'title'       => '',
            'level'       => '',
            'year'        => (int) date('Y'),
            'description' => '',
        ]];
    }
@endphp

<div class="card-header">
    <h2 class="text-h3">Langkah 4: Prestasi</h2>
</div>

{{-- Prestasi yang sudah tersimpan permanen di database (di luar form utama agar tidak ada nested form) --}}
@if(isset($achievements) && $achievements->count() > 0)
    <div class="card-body" style="border-bottom:1px solid var(--color-border);background:var(--color-surface-muted);">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:var(--space-3);flex-wrap:wrap;gap:var(--space-2);">
            <h3 style="font-size:0.95rem;font-weight:700;margin:0;color:var(--color-ink);">Prestasi Tersimpan di Profil</h3>
            <span class="badge badge-success">{{ $achievements->count() }} Tersimpan</span>
        </div>

        @if(session('achievement_success'))
            <div role="status" style="background:var(--color-success-bg);color:var(--color-success-fg);padding:var(--space-2) var(--space-3);border-radius:var(--radius-sm);margin-bottom:var(--space-3);font-size:0.85rem;">
                {{ session('achievement_success') }}
            </div>
        @endif

        <div style="display:flex;flex-direction:column;gap:0.6rem;">
            @foreach($achievements as $ach)
                <div style="display:flex;align-items:flex-start;justify-content:space-between;padding:var(--space-3) var(--space-4);background:var(--color-surface);border:1px solid var(--color-border);border-radius:var(--radius-sm);gap:var(--space-3);">
                    <div>
                        <div style="display:flex;align-items:center;gap:0.5rem;flex-wrap:wrap;">
                            <span style="font-weight:600;color:var(--color-ink);">{{ $ach->title }}</span>
                            <span class="badge badge-primary" style="font-size:0.72rem;text-transform:capitalize;">{{ $ach->level }}</span>
                            <span style="font-size:0.8125rem;color:var(--color-ink-muted);">({{ $ach->year }})</span>
                        </div>
                        @if($ach->description)
                            <p class="text-body-sm" style="color:var(--color-ink-muted);margin:0.2rem 0 0;">{{ $ach->description }}</p>
                        @endif
                    </div>
                    <form action="{{ route('youth.achievement.destroy', $ach->id) }}" method="POST"
                          data-confirm-title="Hapus Data Prestasi"
                          data-confirm="Apakah Anda yakin ingin menghapus data prestasi '{{ $ach->title }}'?"
                          data-confirm-tone="danger"
                          data-confirm-label="Ya, Hapus">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-link" style="color:#dc2626;padding:0.2rem 0.5rem;font-size:0.8125rem;">Hapus</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
@endif

<form method="POST" action="{{ route('youth.profile.save', ['step' => 4]) }}" data-no-confirm novalidate>
    @csrf
    <div class="card-body" x-data="step4AchievementsApp()">

        {{-- Info --}}
        <div style="background:var(--color-info-bg);border:1px solid #bcd4f0;border-radius:10px;padding:var(--space-4);margin-bottom:var(--space-5);display:flex;gap:var(--space-3);color:var(--color-info-fg);">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:2px" aria-hidden="true">
                <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            <p class="text-body-sm" style="margin:0;line-height:1.55;">
                Langkah ini khusus untuk mencatat <strong>prestasi, kejuaraan, inovasi, atau penghargaan</strong> yang pernah Anda raih (opsional). Anda dapat menambahkan lebih dari satu baris prestasi; seluruh isian akan ditinjau dan disimpan sekaligus pada <strong>Langkah 6: Review &amp; Kirim</strong>.
            </p>
        </div>

        <section aria-labelledby="judul-prestasi">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:var(--space-4);flex-wrap:wrap;gap:var(--space-2);">
                <div>
                    <h3 id="judul-prestasi" class="text-h3" style="margin:0;">Input Prestasi &amp; Penghargaan</h3>
                    <p class="text-body-sm" style="color:var(--color-ink-muted);margin:0;">
                        Kosongkan bila belum memiliki prestasi, lalu langsung klik <strong>Lanjut</strong>.
                    </p>
                </div>
            </div>

            {{-- Repeatable Rows Prestasi --}}
            <div style="display:flex;flex-direction:column;gap:1rem;margin-bottom:1rem;">
                <template x-for="(row, index) in rows" :key="row._key">
                    <div style="background:var(--color-surface-muted);border:1px solid var(--color-border);border-radius:12px;padding:1.1rem;">
                        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:0.85rem;gap:0.5rem;">
                            <span style="font-size:0.85rem;font-weight:700;color:var(--color-ink);">
                                Prestasi #<span x-text="index + 1"></span>
                            </span>
                            <button
                                type="button"
                                x-show="rows.length > 1"
                                @click="removeRow(index)"
                                style="background:none;border:1px solid color-mix(in srgb, #dc2626 30%, var(--color-border));color:#dc2626;border-radius:7px;padding:3px 9px;font-size:0.75rem;font-weight:600;cursor:pointer;"
                            >
                                &times; Hapus Baris
                            </button>
                        </div>

                        <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(min(100%, 200px), 1fr));gap:0.85rem;margin-bottom:0.85rem;">
                            <div>
                                <label :for="'ach_title_' + index" class="form-label" style="font-size:0.8125rem;font-weight:600;">
                                    Nama / Judul Prestasi
                                </label>
                                <input
                                    type="text"
                                    :id="'ach_title_' + index"
                                    :name="'achievements[' + index + '][title]'"
                                    x-model="row.title"
                                    class="form-control form-control-sm"
                                    placeholder="Contoh: Juara 1 Lomba Inovasi Pemuda"
                                    maxlength="200"
                                >
                            </div>

                            <div>
                                <label :for="'ach_level_' + index" class="form-label" style="font-size:0.8125rem;font-weight:600;">
                                    Tingkat Kejuaraan
                                </label>
                                <select
                                    :id="'ach_level_' + index"
                                    :name="'achievements[' + index + '][level]'"
                                    x-model="row.level"
                                    class="form-control form-control-sm"
                                >
                                    <option value="">— Pilih Tingkat —</option>
                                    <option value="desa">Tingkat Desa / Kelurahan</option>
                                    <option value="kecamatan">Tingkat Kecamatan</option>
                                    <option value="kabupaten">Tingkat Kabupaten</option>
                                    <option value="provinsi">Tingkat Provinsi</option>
                                    <option value="nasional">Tingkat Nasional</option>
                                    <option value="internasional">Tingkat Internasional</option>
                                </select>
                            </div>

                            <div>
                                <label :for="'ach_year_' + index" class="form-label" style="font-size:0.8125rem;font-weight:600;">
                                    Tahun Perolehan
                                </label>
                                <input
                                    type="number"
                                    :id="'ach_year_' + index"
                                    :name="'achievements[' + index + '][year]'"
                                    x-model="row.year"
                                    class="form-control form-control-sm"
                                    min="2000"
                                    max="{{ date('Y') }}"
                                >
                            </div>
                        </div>

                        <div>
                            <label :for="'ach_desc_' + index" class="form-label" style="font-size:0.8125rem;font-weight:600;">
                                Penyelenggara / Keterangan (Opsional)
                            </label>
                            <input
                                type="text"
                                :id="'ach_desc_' + index"
                                :name="'achievements[' + index + '][description]'"
                                x-model="row.description"
                                class="form-control form-control-sm"
                                placeholder="Contoh: Dispora Provinsi Sumatera Selatan"
                                maxlength="500"
                            >
                        </div>
                    </div>
                </template>
            </div>

            <button
                type="button"
                @click="addRow()"
                style="width:100%;padding:0.7rem 1rem;border-radius:10px;border:1.5px dashed color-mix(in srgb, var(--color-brand-700, #163a63) 45%, var(--color-border));background:var(--color-surface);color:var(--color-brand-700, #163a63);font-size:0.85rem;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;gap:0.45rem;"
            >
                <x-icon name="plus" size="15" />
                <span>Tambah Baris Prestasi Lainnya</span>
            </button>
        </section>

    </div>

    <div class="card-footer" style="display:flex;align-items:center;justify-content:space-between;gap:var(--space-3);flex-wrap:wrap;">
        <a href="{{ route('youth.profile.step', ['step' => 3]) }}" class="btn btn-secondary">
            ← Kembali
        </a>
        <div style="display:flex;align-items:center;gap:var(--space-3);flex-wrap:wrap;">
            <span class="text-caption" style="color:var(--color-ink-muted);">Penyimpanan akhir dilakukan di Langkah 6</span>
            <button type="submit" class="btn btn-primary">
                Lanjut ke Organisasi &amp; Kegiatan →
            </button>
        </div>
    </div>
</form>

@push('scripts')
<script>
window.__STEP4_ACHIEVEMENTS__ = @json($initialAchRows);

function step4AchievementsApp() {
    const seed = Array.isArray(window.__STEP4_ACHIEVEMENTS__) ? window.__STEP4_ACHIEVEMENTS__ : [];
    const currentYear = {{ (int) date('Y') }};
    let seq = 1;

    const mapRow = (item) => ({
        _key: 'ach_' + (seq++),
        title: item?.title || '',
        level: item?.level || '',
        year: item?.year || currentYear,
        description: item?.description || '',
    });

    return {
        rows: seed.length > 0 ? seed.map(mapRow) : [mapRow({})],

        addRow() {
            this.rows.push(mapRow({}));
        },

        removeRow(index) {
            if (this.rows.length > 1) {
                this.rows.splice(index, 1);
            }
        }
    };
}
</script>
@endpush
@endsection
