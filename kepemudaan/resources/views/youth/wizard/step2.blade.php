@extends('youth.wizard.layout')

@section('step-content')
<form method="POST" action="{{ route('youth.profile.save', ['step' => 2]) }}" enctype="multipart/form-data" data-no-confirm novalidate>
    @csrf
    <div class="card-header">
        <h2 class="text-h3">Langkah 2: Wilayah & Dokumen</h2>
    </div>
    <div class="card-body" style="display:flex;flex-direction:column;gap:var(--space-5);">

        {{-- ─ Alamat KTP ──────────────────────────────────────────── --}}
        <fieldset style="border:none;padding:0;margin:0;">
            <legend class="text-h3" style="margin-bottom:var(--space-4);color:var(--color-ink);">Alamat sesuai KTP/KK</legend>

            {{-- Kecamatan (pilih dulu, lalu desa aktif) --}}
            <div class="form-group" style="margin-bottom:var(--space-4);">
                <label for="identity_district_id" class="form-label">
                    Kecamatan
                    <span class="form-required">(wajib)</span>
                </label>
                <select
                    id="identity_district_id"
                    name="identity_district_id"
                    class="form-control {{ $errors->has('identity_district_id') ? 'is-invalid' : '' }}"
                    required
                    aria-describedby="{{ $errors->has('identity_district_id') ? 'district-error' : '' }}"
                    onchange="loadVillages(this.value, 'identity_village_id')"
                >
                    <option value="">— Pilih Kecamatan —</option>
                    @foreach($districts as $district)
                        <option value="{{ $district->id }}" {{ ($selected_identity_district_id ?? old('identity_district_id', $youth?->identityVillage?->district_id)) == $district->id ? 'selected' : '' }}>
                            {{ $district->name }}
                        </option>
                    @endforeach
                </select>
                @error('identity_district_id')
                    <div class="form-error" id="district-error" role="alert">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/></svg>
                        {{ $message }}
                    </div>
                @enderror
            </div>

            {{-- Desa/Kelurahan (bertingkat — aktif setelah kecamatan dipilih) --}}
            <div class="form-group" style="margin-bottom:var(--space-4);">
                <label for="identity_village_id" class="form-label">
                    Desa / Kelurahan
                    <span class="form-required">(wajib)</span>
                </label>
                <select
                    id="identity_village_id"
                    name="identity_village_id"
                    class="form-control {{ $errors->has('identity_village_id') ? 'is-invalid' : '' }}"
                    required
                    aria-describedby="village-help {{ $errors->has('identity_village_id') ? 'village-error' : '' }}"
                    {{ !($selected_identity_district_id ?? old('identity_district_id', $youth?->identityVillage?->district_id)) ? 'disabled' : '' }}
                >
                    <option value="">— Pilih Desa/Kelurahan —</option>
                    @foreach($villages as $village)
                        <option value="{{ $village->id }}" {{ ($selected_identity_village_id ?? old('identity_village_id', $youth?->identity_village_id)) == $village->id ? 'selected' : '' }}>
                            {{ ($village->type === 'kelurahan' ? 'Kel. ' : 'Desa ') . $village->name }}
                        </option>
                    @endforeach
                </select>
                <p class="form-help" id="village-help">Pilih kecamatan terlebih dahulu untuk mengaktifkan pilihan desa.</p>
                @error('identity_village_id')
                    <div class="form-error" id="village-error" role="alert">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/></svg>
                        {{ $message }}
                    </div>
                @enderror
            </div>

            {{-- Alamat lengkap --}}
            <div class="form-group">
                <label for="identity_address" class="form-label">Alamat Lengkap sesuai KTP</label>
                <textarea
                    id="identity_address"
                    name="identity_address"
                    class="form-control {{ $errors->has('identity_address') ? 'is-invalid' : '' }}"
                    rows="2"
                    maxlength="500"
                    style="resize:vertical;"
                >{{ old('identity_address', $staged['identity_address'] ?? $youth?->identity_address) }}</textarea>
            </div>
        </fieldset>

        <hr class="divider">

        {{-- ─ Alamat Domisili ──────────────────────────────────────── --}}
        <fieldset style="border:none;padding:0;margin:0;">
            <legend class="text-h3" style="margin-bottom:var(--space-2);color:var(--color-ink);">Alamat Domisili (bila berbeda)</legend>
            <p class="text-body-sm" style="color:var(--color-ink-muted);margin-bottom:var(--space-4);">
                Isi hanya jika berbeda dari alamat KTP. Dua alamat disimpan terpisah (§9.1 PRD).
            </p>

            <div class="form-group" style="margin-bottom:var(--space-4);">
                <label for="domicile_district_id" class="form-label">Kecamatan Domisili</label>
                <select
                    id="domicile_district_id"
                    name="domicile_district_id"
                    class="form-control"
                    onchange="loadVillages(this.value, 'domicile_village_id', '— Sama dengan alamat KTP —')"
                >
                    <option value="">— Sama dengan alamat KTP —</option>
                    @foreach($districts as $district)
                        <option value="{{ $district->id }}" {{ ($selected_domicile_district_id ?? old('domicile_district_id', $youth?->domicileVillage?->district_id)) == $district->id ? 'selected' : '' }}>
                            {{ $district->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group" style="margin-bottom:var(--space-4);">
                <label for="domicile_village_id" class="form-label">Desa / Kelurahan Domisili</label>
                <select
                    id="domicile_village_id"
                    name="domicile_village_id"
                    class="form-control"
                    {{ !($selected_domicile_district_id ?? old('domicile_district_id', $youth?->domicileVillage?->district_id)) ? 'disabled' : '' }}
                >
                    <option value="">— Sama dengan alamat KTP —</option>
                    @foreach(($domicile_villages ?? collect()) as $village)
                        <option value="{{ $village->id }}" {{ ($selected_domicile_village_id ?? old('domicile_village_id', $youth?->domicile_village_id)) == $village->id ? 'selected' : '' }}>
                            {{ ($village->type === 'kelurahan' ? 'Kel. ' : 'Desa ') . $village->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="domicile_address" class="form-label">Alamat Lengkap Domisili</label>
                <textarea
                    id="domicile_address"
                    name="domicile_address"
                    class="form-control"
                    rows="2"
                    maxlength="500"
                    style="resize:vertical;"
                    placeholder="Kosongkan jika sama dengan alamat KTP"
                >{{ old('domicile_address', $staged['domicile_address'] ?? $youth?->domicile_address) }}</textarea>
            </div>
        </fieldset>

        <hr class="divider">

        {{-- ─ Dokumen Identitas ────────────────────────────────────── --}}
        <div>
            <h3 class="text-h3" style="margin-bottom:var(--space-2);">Bukti Identitas</h3>
            <p class="text-body-sm" style="color:var(--color-ink-muted);margin-bottom:var(--space-4);">
                Unggah salah satu: KTP, KK (Kartu Keluarga), KIA (Kartu Identitas Anak), atau kartu pelajar.
                Format yang diterima: <strong>JPEG, PNG, atau PDF</strong>, ukuran maksimal <strong>3 MB</strong>.
                Dokumen wajib ada sebelum mengirim pengajuan.
            </p>

            {{-- Dokumen sementara yang siap disimpan pada Langkah 6 --}}
            @if(!empty($staged_document))
                <div style="display:flex;align-items:center;gap:var(--space-3);padding:var(--space-3);background:var(--color-info-bg);border:1px solid #bcd4f0;border-radius:var(--radius-sm);margin-bottom:var(--space-4);">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--color-info-fg)" stroke-width="2" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    <div style="flex:1;min-width:0;">
                        <p class="text-body-sm" style="font-weight:600;color:var(--color-info-fg);margin:0;">
                            {{ strtoupper($staged_document['document_type'] ?? 'DOKUMEN') }} — {{ $staged_document['original_name'] ?? 'Berkas terpilih' }}
                        </p>
                        <p class="text-caption" style="color:var(--color-ink-muted);margin:0;">
                            Berkas siap disimpan permanen saat Anda menekan tombol Simpan pada Langkah 6 (Review &amp; Kirim).
                        </p>
                    </div>
                    <span class="badge badge-info">Siap Disimpan</span>
                </div>
            @endif

            {{-- Dokumen yang sudah ada --}}
            @if($documents->count() > 0)
                <div style="margin-bottom:var(--space-4);">
                    @foreach($documents->whereIn('document_type', ['ktp','kk','kia','kartu_pelajar']) as $doc)
                        <div style="display:flex;align-items:center;gap:var(--space-3);padding:var(--space-3);background:var(--color-success-bg);border-radius:var(--radius-sm);margin-bottom:var(--space-2);">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--color-success-fg)" stroke-width="2" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><polyline points="9 15 12 18 15 15"/><line x1="12" y1="18" x2="12" y2="9"/></svg>
                            <div style="flex:1;min-width:0;">
                                <p class="text-body-sm" style="font-weight:500;color:var(--color-success-fg);">
                                    {{ strtoupper($doc->document_type) }}
                                </p>
                                <p class="text-caption" style="color:var(--color-ink-muted);">
                                    Diunggah {{ $doc->created_at->translatedFormat('j M Y') }}
                                </p>
                            </div>
                            <span class="badge badge-success">Tersimpan</span>
                        </div>
                    @endforeach
                </div>
            @endif

            {{-- Area unggah --}}
            <div class="form-group">
                <label for="identity_document" class="form-label">
                    {{ $documents->count() > 0 ? 'Ganti Dokumen Identitas' : 'Unggah Dokumen Identitas' }}
                </label>
                <div class="upload-area" onclick="document.getElementById('identity_document').click()">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="var(--color-ink-muted)" stroke-width="1.5" aria-hidden="true" style="margin:0 auto var(--space-3);">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                        <polyline points="17 8 12 3 7 8"/>
                        <line x1="12" y1="3" x2="12" y2="15"/>
                    </svg>
                    <p class="text-body-sm" style="color:var(--color-ink-muted);margin-bottom:var(--space-1);">
                        Klik untuk memilih berkas, atau seret ke sini
                    </p>
                    <p class="text-caption" style="color:var(--color-ink-muted);">
                        JPEG, PNG, PDF · Maks 3 MB
                    </p>
                </div>
                <input
                    type="file"
                    id="identity_document"
                    name="identity_document"
                    accept=".jpg,.jpeg,.png,.pdf"
                    class="sr-only"
                    aria-describedby="doc-help"
                    onchange="tampilkanNamaFile(this)"
                >
                <p class="form-help" id="doc-help" aria-live="polite">
                    Belum ada berkas terpilih
                </p>
                @error('identity_document')
                    <div class="form-error" role="alert">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/></svg>
                        {{ $message }}
                    </div>
                @enderror
            </div>

            {{-- Jenis dokumen --}}
            <div class="form-group" style="margin-top:var(--space-3);">
                <label for="document_type" class="form-label">
                    Jenis Dokumen
                    <span class="form-required">(wajib bila mengunggah)</span>
                </label>
                <select id="document_type" name="document_type" class="form-control {{ $errors->has('document_type') ? 'is-invalid' : '' }}">
                    <option value="">— Pilih Jenis —</option>
                    <option value="ktp" {{ old('document_type') === 'ktp' ? 'selected' : '' }}>KTP (Kartu Tanda Penduduk)</option>
                    <option value="kk" {{ old('document_type') === 'kk' ? 'selected' : '' }}>KK (Kartu Keluarga)</option>
                    <option value="kia" {{ old('document_type') === 'kia' ? 'selected' : '' }}>KIA (Kartu Identitas Anak)</option>
                    <option value="kartu_pelajar" {{ old('document_type') === 'kartu_pelajar' ? 'selected' : '' }}>Kartu Pelajar</option>
                </select>
                @error('document_type')
                    <div class="form-error" role="alert">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/></svg>
                        {{ $message }}
                    </div>
                @enderror
            </div>
        </div>

    </div>
    <div class="card-footer" style="display:flex;align-items:center;justify-content:space-between;gap:var(--space-3);flex-wrap:wrap;">
        <a href="{{ route('youth.profile.step', ['step' => 1]) }}" class="btn btn-secondary">
            ← Kembali
        </a>
        <div style="display:flex;align-items:center;gap:var(--space-3);">
            <span class="text-caption" style="color:var(--color-ink-muted);">Penyimpanan akhir dilakukan di Langkah 6</span>
            <button type="submit" class="btn btn-primary">
                Lanjut ke Pendidikan &amp; Minat →
            </button>
        </div>
    </div>
</form>

@push('scripts')
<script>
// Pilihan desa bertingkat (DESIGN.md §7.2)
const VILLAGES_ENDPOINT = @json(route('api.villages'));

function loadVillages(districtId, selectId, placeholder = '— Pilih Desa/Kelurahan —') {
    const sel = document.getElementById(selectId);
    if (!sel) return;

    sel.disabled = true;
    sel.innerHTML = '<option value="">Memuat…</option>';

    if (!districtId) {
        sel.innerHTML = `<option value="">${placeholder}</option>`;
        return;
    }

    fetch(`${VILLAGES_ENDPOINT}?district_id=${encodeURIComponent(districtId)}`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(r => {
        if (!r.ok) throw new Error(`HTTP ${r.status}`);
        return r.json();
    })
    .then(data => {
        sel.innerHTML = `<option value="">${placeholder}</option>`;
        if (Array.isArray(data) && data.length > 0) {
            data.forEach(v => {
                const opt = document.createElement('option');
                opt.value = v.id;
                opt.textContent = v.name;
                sel.appendChild(opt);
            });
            sel.disabled = false;
        } else {
            sel.innerHTML = '<option value="">Belum ada desa/kelurahan terdaftar</option>';
            sel.disabled = false;
        }
    })
    .catch(() => {
        sel.innerHTML = '<option value="">Gagal memuat. Coba lagi.</option>';
        sel.disabled = false;
    });
}

function tampilkanNamaFile(input) {
    const info = document.getElementById('doc-help');
    if (!info) return;
    if (input.files && input.files[0]) {
        const f = input.files[0];
        const ukuranMB = (f.size / 1048576).toFixed(2);
        info.textContent = `Terpilih: ${f.name} (${ukuranMB} MB)`;
        if (f.size > 3 * 1048576) {
            info.textContent += ' — (Peringatan: Berkas melebihi batas 3 MB)';
            info.style.color = 'var(--color-danger-fg)';
        } else {
            info.style.color = 'var(--color-success-fg)';
        }
    }
}
</script>
@endpush
@endsection
