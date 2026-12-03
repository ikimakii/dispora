@extends('layouts.app')

@section('title', 'Edit Profil Pemuda — Dispora Muara Enim')

@section('content')
<div style="max-width: 1280px; margin: var(--space-8) auto; padding: 0 var(--space-4);">
    <div class="profile-layout">
        <div>
            <x-role-sidebar />
        </div>
        <div style="min-width: 0;">
            <div style="margin-bottom: var(--space-4); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: var(--space-3);">
                <div>
                    <a href="{{ route('youth.dashboard') }}" class="btn-back" style="margin-bottom: var(--space-2);">
                        <x-icon name="arrow-left" size="14" />
                        <span>Kembali ke Dashboard</span>
                    </a>
                    <h1 class="text-h1" style="margin: 0; color: var(--color-brand-900);">Edit Profil Pemuda</h1>
                    <p class="text-body-sm" style="color: var(--color-ink-muted); margin: 0.25rem 0 0;">
                        Perbarui informasi pribadi, alamat KTP/domisili, bukti identitas, pendidikan, dan minat tanpa mengulang formulir pendaftaran awal.
                    </p>
                </div>
                <span class="badge {{ ($completeness['percentage'] ?? 0) === 100 ? 'badge-success' : 'badge-warning' }}" style="font-size: 0.8125rem; padding: 0.4rem 0.8rem;">
                    Kelengkapan Profil: {{ $completeness['percentage'] ?? 0 }}%
                </span>
            </div>

            @if(session('success'))
                <div role="status" style="background: var(--color-success-bg); color: var(--color-success-fg); padding: var(--space-3) var(--space-4); border-radius: var(--radius-sm); margin-bottom: var(--space-5); font-size: 0.875rem; display: flex; align-items: center; gap: 0.5rem;">
                    <x-icon name="check-circle" size="16" />
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div role="alert" style="background: var(--color-danger-bg); border: 1px solid #f0b8b9; color: var(--color-danger-fg); padding: var(--space-3) var(--space-4); border-radius: var(--radius-sm); margin-bottom: var(--space-5); font-size: 0.875rem;">
                    <strong>Periksa kembali isian berikut:</strong>
                    <ul style="margin: 0.35rem 0 0; padding-left: 1.25rem;">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('youth.manage.profile.update') }}" enctype="multipart/form-data"
                  data-confirm-title="Simpan Perubahan Profil"
                  data-confirm="Apakah Anda yakin ingin menyimpan perubahan data profil pemuda ini?"
                  data-confirm-label="Ya, Simpan Profil">
                @csrf
                @method('PUT')

                {{-- 1. Identitas & Kontak --}}
                <div class="card" style="margin-bottom: var(--space-5);">
                    <div class="card-header">
                        <h2 class="text-h3" style="margin: 0;">1. Identitas Dasar &amp; Kontak</h2>
                    </div>
                    <div class="card-body" style="display: flex; flex-direction: column; gap: var(--space-4);">
                        <div style="background: var(--color-surface-muted); border-radius: var(--radius-sm); padding: var(--space-4); display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 170px), 1fr)); gap: var(--space-4);">
                            <div>
                                <div class="text-caption" style="color: var(--color-ink-muted);">Nama Lengkap</div>
                                <div style="font-weight: 600; color: var(--color-ink);">{{ $youth->name }}</div>
                            </div>
                            <div>
                                <div class="text-caption" style="color: var(--color-ink-muted);">NIK (Tersamar)</div>
                                <div style="font-weight: 600; font-family: monospace; color: var(--color-ink);">{{ $youth->encrypted_nik ? $youth->masked_nik : '••••••••••••••••' }}</div>
                            </div>
                            <div>
                                <div class="text-caption" style="color: var(--color-ink-muted);">Tanggal Lahir &amp; Usia</div>
                                <div style="font-weight: 600; color: var(--color-ink);">
                                    {{ $youth->birth_date?->translatedFormat('j F Y') ?? '—' }}
                                    @if($youth->birth_date) ({{ $youth->getAgeOn() }} thn) @endif
                                </div>
                            </div>
                            <div>
                                <div class="text-caption" style="color: var(--color-ink-muted);">Jenis Kelamin</div>
                                <div style="font-weight: 600; color: var(--color-ink);">{{ $youth->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</div>
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 220px), 1fr)); gap: var(--space-4);">
                            <div class="form-group">
                                <label for="birth_place" class="form-label">Tempat Lahir</label>
                                <input type="text" id="birth_place" name="birth_place" class="form-control" value="{{ old('birth_place', $youth->birth_place) }}" maxlength="100">
                            </div>
                            <div class="form-group">
                                <label for="phone" class="form-label">Nomor HP / WhatsApp</label>
                                <input type="tel" id="phone" name="phone" class="form-control" value="{{ old('phone', $youth->phone) }}" maxlength="20">
                            </div>
                            <div class="form-group">
                                <label for="email" class="form-label">Alamat Email</label>
                                <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $youth->email) }}" maxlength="150">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 2. Wilayah KTP, Domisili & Dokumen --}}
                <div class="card" style="margin-bottom: var(--space-5);">
                    <div class="card-header">
                        <h2 class="text-h3" style="margin: 0;">2. Wilayah &amp; Bukti Identitas</h2>
                    </div>
                    <div class="card-body" style="display: flex; flex-direction: column; gap: var(--space-4);">
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 240px), 1fr)); gap: var(--space-4);">
                            <div class="form-group">
                                <label for="identity_district_id" class="form-label">Kecamatan (KTP) <span class="form-required">(wajib)</span></label>
                                <select id="identity_district_id" name="identity_district_id" class="form-control" onchange="loadEditVillages(this.value, 'identity_village_id', '— Pilih Desa/Kelurahan —')">
                                    <option value="">— Pilih Kecamatan —</option>
                                    @foreach($districts as $d)
                                        <option value="{{ $d->id }}" {{ old('identity_district_id', $youth->identityVillage?->district_id) == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="identity_village_id" class="form-label">Desa / Kelurahan (KTP) <span class="form-required">(wajib)</span></label>
                                <select id="identity_village_id" name="identity_village_id" class="form-control" required>
                                    <option value="">— Pilih Desa/Kelurahan —</option>
                                    @foreach($villages as $v)
                                        <option value="{{ $v->id }}" {{ old('identity_village_id', $youth->identity_village_id) == $v->id ? 'selected' : '' }}>
                                            {{ ($v->type === 'kelurahan' ? 'Kel. ' : 'Desa ') . $v->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="identity_address" class="form-label">Alamat Lengkap sesuai KTP</label>
                            <textarea id="identity_address" name="identity_address" class="form-control" rows="2" maxlength="500">{{ old('identity_address', $youth->identity_address) }}</textarea>
                        </div>

                        <hr class="divider">

                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 240px), 1fr)); gap: var(--space-4);">
                            <div class="form-group">
                                <label for="domicile_district_id" class="form-label">Kecamatan Domisili (Bila Berbeda)</label>
                                <select id="domicile_district_id" name="domicile_district_id" class="form-control" onchange="loadEditVillages(this.value, 'domicile_village_id', '— Sama dengan alamat KTP —')">
                                    <option value="">— Sama dengan alamat KTP —</option>
                                    @foreach($districts as $d)
                                        <option value="{{ $d->id }}" {{ old('domicile_district_id', $youth->domicileVillage?->district_id) == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="domicile_village_id" class="form-label">Desa / Kelurahan Domisili</label>
                                <select id="domicile_village_id" name="domicile_village_id" class="form-control" {{ !old('domicile_district_id', $youth->domicileVillage?->district_id) ? 'disabled' : '' }}>
                                    <option value="">— Sama dengan alamat KTP —</option>
                                    @foreach($domicile_villages as $v)
                                        <option value="{{ $v->id }}" {{ old('domicile_village_id', $youth->domicile_village_id) == $v->id ? 'selected' : '' }}>
                                            {{ ($v->type === 'kelurahan' ? 'Kel. ' : 'Desa ') . $v->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="domicile_address" class="form-label">Alamat Lengkap Domisili</label>
                            <textarea id="domicile_address" name="domicile_address" class="form-control" rows="2" maxlength="500" placeholder="Kosongkan jika sama dengan KTP">{{ old('domicile_address', $youth->domicile_address) }}</textarea>
                        </div>

                        <hr class="divider">

                        {{-- Bukti Identitas --}}
                        <div>
                            <h3 style="font-size: 0.95rem; font-weight: 700; margin: 0 0 0.5rem;">Dokumen Bukti Identitas</h3>
                            @php $idDocs = $youth->documents->whereIn('document_type', ['ktp', 'kk', 'kia', 'kartu_pelajar']); @endphp
                            @if($idDocs->count() > 0)
                                <div style="display: flex; flex-direction: column; gap: 0.5rem; margin-bottom: var(--space-3);">
                                    @foreach($idDocs as $doc)
                                        <div style="display: flex; align-items: center; justify-content: space-between; padding: 0.65rem 0.9rem; background: var(--color-success-bg); border-radius: var(--radius-sm); gap: 0.75rem;">
                                            <div style="font-size: 0.85rem; color: var(--color-success-fg);">
                                                <strong>{{ strtoupper($doc->document_type) }}</strong> · Diunggah {{ $doc->created_at->translatedFormat('j M Y') }}
                                            </div>
                                            <span class="badge badge-success">Tersimpan</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 230px), 1fr)); gap: var(--space-3);">
                                <div class="form-group">
                                    <label for="identity_document" class="form-label">{{ $idDocs->count() > 0 ? 'Unggah / Ganti Dokumen (Opsional)' : 'Unggah Bukti Identitas' }}</label>
                                    <input type="file" id="identity_document" name="identity_document" accept=".jpg,.jpeg,.png,.pdf" class="form-control">
                                    <p class="form-help">JPEG, PNG, atau PDF · Maks 3 MB</p>
                                </div>
                                <div class="form-group">
                                    <label for="document_type" class="form-label">Jenis Dokumen (wajib bila mengunggah)</label>
                                    <select id="document_type" name="document_type" class="form-control">
                                        <option value="">— Pilih Jenis —</option>
                                        <option value="ktp" {{ old('document_type') === 'ktp' ? 'selected' : '' }}>KTP</option>
                                        <option value="kk" {{ old('document_type') === 'kk' ? 'selected' : '' }}>Kartu Keluarga (KK)</option>
                                        <option value="kia" {{ old('document_type') === 'kia' ? 'selected' : '' }}>KIA</option>
                                        <option value="kartu_pelajar" {{ old('document_type') === 'kartu_pelajar' ? 'selected' : '' }}>Kartu Pelajar</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 3. Pendidikan & Minat --}}
                <div class="card" style="margin-bottom: var(--space-5);">
                    <div class="card-header">
                        <h2 class="text-h3" style="margin: 0;">3. Pendidikan, Pekerjaan &amp; Minat</h2>
                    </div>
                    <div class="card-body" style="display: flex; flex-direction: column; gap: var(--space-4);">
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 240px), 1fr)); gap: var(--space-4);">
                            <div class="form-group">
                                <label for="education_level_id" class="form-label">Pendidikan Terakhir <span class="form-required">(wajib)</span></label>
                                <select id="education_level_id" name="education_level_id" class="form-control" required>
                                    <option value="">— Pilih Pendidikan —</option>
                                    @foreach($education_levels as $edu)
                                        <option value="{{ $edu->id }}" {{ old('education_level_id', $youth->education_level_id) == $edu->id ? 'selected' : '' }}>{{ $edu->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="school_name" class="form-label">Nama Sekolah / Perguruan Tinggi</label>
                                <input type="text" id="school_name" name="school_name" class="form-control" value="{{ old('school_name', $youth->school_name) }}" maxlength="200">
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 240px), 1fr)); gap: var(--space-4);">
                            <div class="form-group">
                                <label for="student_status" class="form-label">Status Pendidikan Saat Ini</label>
                                <select id="student_status" name="student_status" class="form-control">
                                    <option value="">— Pilih Status —</option>
                                    <option value="sekolah" {{ old('student_status', $youth->student_status) === 'sekolah' ? 'selected' : '' }}>Masih sekolah</option>
                                    <option value="kuliah" {{ old('student_status', $youth->student_status) === 'kuliah' ? 'selected' : '' }}>Masih kuliah</option>
                                    <option value="tidak" {{ old('student_status', $youth->student_status) === 'tidak' ? 'selected' : '' }}>Tidak sedang sekolah/kuliah</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="employment_status" class="form-label">Status Pekerjaan</label>
                                <select id="employment_status" name="employment_status" class="form-control">
                                    <option value="">— Pilih Status —</option>
                                    <option value="bekerja" {{ old('employment_status', $youth->employment_status) === 'bekerja' ? 'selected' : '' }}>Bekerja</option>
                                    <option value="wirausaha" {{ old('employment_status', $youth->employment_status) === 'wirausaha' ? 'selected' : '' }}>Wirausaha</option>
                                    <option value="tidak_bekerja" {{ old('employment_status', $youth->employment_status) === 'tidak_bekerja' ? 'selected' : '' }}>Tidak bekerja</option>
                                    <option value="pelajar" {{ old('employment_status', $youth->employment_status) === 'pelajar' ? 'selected' : '' }}>Pelajar / Mahasiswa</option>
                                </select>
                            </div>
                        </div>

                        @if($interests->count() > 0)
                            <div class="form-group">
                                <label class="form-label">Bidang Minat</label>
                                <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; margin-top: 0.25rem;">
                                    @foreach($interests as $interest)
                                        <label style="display: inline-flex; align-items: center; gap: 0.45rem; background: var(--color-surface-muted); border: 1px solid var(--color-border); padding: 0.4rem 0.75rem; border-radius: 999px; font-size: 0.85rem; cursor: pointer;">
                                            <input type="checkbox" name="interests[]" value="{{ $interest->id }}"
                                                {{ $selected_interests->contains($interest->id) || in_array($interest->id, old('interests', [])) ? 'checked' : '' }}
                                                style="accent-color: var(--color-brand-700);">
                                            <span>{{ $interest->name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="card-footer" style="display: flex; justify-content: flex-end; gap: var(--space-3); flex-wrap: wrap;">
                        <a href="{{ route('youth.dashboard') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan Profil</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
const EDIT_VILLAGES_ENDPOINT = @json(route('api.villages'));
function loadEditVillages(districtId, selectId, placeholder) {
    const sel = document.getElementById(selectId);
    if (!sel) return;
    sel.disabled = true;
    sel.innerHTML = '<option value="">Memuat…</option>';
    if (!districtId) {
        sel.innerHTML = `<option value="">${placeholder}</option>`;
        return;
    }
    fetch(`${EDIT_VILLAGES_ENDPOINT}?district_id=${encodeURIComponent(districtId)}`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
    })
    .then(r => r.json())
    .then(data => {
        sel.innerHTML = `<option value="">${placeholder}</option>`;
        (Array.isArray(data) ? data : []).forEach(v => {
            const opt = document.createElement('option');
            opt.value = v.id;
            opt.textContent = v.name;
            sel.appendChild(opt);
        });
        sel.disabled = false;
    })
    .catch(() => {
        sel.innerHTML = '<option value="">Gagal memuat</option>';
        sel.disabled = false;
    });
}
</script>
@endpush
@endsection

