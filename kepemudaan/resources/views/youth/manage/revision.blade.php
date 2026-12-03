@extends('layouts.app')

@section('title', 'Perbaiki Pengajuan Profil — Dispora Muara Enim')

@section('content')
@php
    $isRejected = $youth->submission_status === 'rejected';
    $feedbackNote = $youth->revision_reason ?: ($latestFeedbackAction?->reason ?? 'Mohon periksa kembali kelengkapan dan kejelasan data/dokumen Anda.');
@endphp

<div style="max-width: 1280px; margin: var(--space-8) auto; padding: 0 var(--space-4);">
    <div class="profile-layout">
        <div>
            <x-role-sidebar />
        </div>
        <div style="min-width: 0;">
            <div style="margin-bottom: var(--space-4);">
                <a href="{{ route('youth.dashboard') }}" class="btn-back" style="margin-bottom: var(--space-2);">
                    <x-icon name="arrow-left" size="14" />
                    <span>Kembali ke Dashboard</span>
                </a>
                <h1 class="text-h1" style="margin: 0; color: var(--color-brand-900);">Perbaiki &amp; Ajukan Kembali Pengajuan</h1>
                <p class="text-body-sm" style="color: var(--color-ink-muted); margin: 0.25rem 0 0;">
                    Seluruh data yang sebelumnya sudah Anda isi tetap tersimpan utuh. Perbaiki hanya bagian yang diminta oleh verifikator, lalu ajukan kembali.
                </p>
            </div>

            {{-- Kotak Alasan / Catatan Perbaikan dari Verifikator / Admin --}}
            <div role="alert" style="background: {{ $isRejected ? 'var(--color-danger-bg)' : 'var(--color-warning-bg)' }}; border: 1px solid {{ $isRejected ? '#f0b8b9' : '#e0c070' }}; border-left: 5px solid {{ $isRejected ? 'var(--color-danger-fg)' : 'var(--color-warning-fg)' }}; border-radius: 10px; padding: var(--space-4) var(--space-5); margin-bottom: var(--space-5);">
                <div style="display: flex; align-items: flex-start; gap: var(--space-3); color: {{ $isRejected ? 'var(--color-danger-fg)' : 'var(--color-warning-fg)' }};">
                    <x-icon name="alert-triangle" size="22" style="flex-shrink: 0; margin-top: 2px;" />
                    <div>
                        <div style="font-weight: 700; font-size: 0.95rem; margin-bottom: 0.3rem;">
                            {{ $isRejected ? 'Status: Pengajuan Ditolak — Catatan Penolakan' : 'Status: Dikembalikan — Catatan Perbaikan dari Petugas' }}
                        </div>
                        <p style="margin: 0; font-size: 0.9rem; line-height: 1.55;">
                            {{ $feedbackNote }}
                        </p>
                        @if($latestFeedbackAction)
                            <div style="font-size: 0.78rem; margin-top: 0.45rem; opacity: 0.85;">
                                Dicatat pada {{ $latestFeedbackAction->acted_at?->translatedFormat('j M Y, H.i') }} WIB
                                @if($latestFeedbackAction->actor) oleh {{ $latestFeedbackAction->actor->name }} @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Tautan Cepat jika Perbaikan Menyangkut Prestasi / Organisasi --}}
            <div style="background: var(--color-surface-muted); border: 1px solid var(--color-border); border-radius: 10px; padding: var(--space-3) var(--space-4); margin-bottom: var(--space-5); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: var(--space-3);">
                <span class="text-body-sm" style="color: var(--color-ink-muted);">
                    Perlu memperbaiki data prestasi atau organisasi/kegiatan juga?
                </span>
                <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                    <a href="{{ route('youth.manage.achievements') }}" class="btn btn-secondary btn-sm">Edit Prestasi</a>
                    <a href="{{ route('youth.manage.org_activities') }}" class="btn btn-secondary btn-sm">Edit Organisasi &amp; Kegiatan</a>
                </div>
            </div>

            @if($errors->any())
                <div role="alert" style="background: var(--color-danger-bg); border: 1px solid #f0b8b9; color: var(--color-danger-fg); padding: var(--space-3) var(--space-4); border-radius: var(--radius-sm); margin-bottom: var(--space-5); font-size: 0.875rem;">
                    <ul style="margin: 0; padding-left: 1.25rem;">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Form Perbaikan Langsung (Pre-filled, Tidak Menghapus Data Lama) --}}
            <form method="POST" action="{{ route('youth.manage.revision.resubmit') }}" enctype="multipart/form-data"
                  data-confirm-title="Simpan Perbaikan & Ajukan Kembali"
                  data-confirm="Seluruh perbaikan akan disimpan dan pengajuan Anda akan dikirim kembali ke pihak Operator Kelurahan/Desa untuk verifikasi ulang. Lanjutkan?"
                  data-confirm-label="Ya, Ajukan Kembali">
                @csrf

                <div class="card" style="margin-bottom: var(--space-5);">
                    <div class="card-header">
                        <h2 class="text-h3" style="margin: 0;">Data Profil &amp; Dokumen (Perbaiki Bagian yang Diminta)</h2>
                    </div>
                    <div class="card-body" style="display: flex; flex-direction: column; gap: var(--space-4);">
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 210px), 1fr)); gap: var(--space-4);">
                            <div class="form-group">
                                <label for="birth_place" class="form-label">Tempat Lahir</label>
                                <input type="text" id="birth_place" name="birth_place" class="form-control" value="{{ old('birth_place', $youth->birth_place) }}" maxlength="100">
                            </div>
                            <div class="form-group">
                                <label for="phone" class="form-label">Nomor HP / WhatsApp</label>
                                <input type="tel" id="phone" name="phone" class="form-control" value="{{ old('phone', $youth->phone) }}" maxlength="20">
                            </div>
                            <div class="form-group">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $youth->email) }}" maxlength="150">
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 240px), 1fr)); gap: var(--space-4);">
                            <div class="form-group">
                                <label for="identity_district_id" class="form-label">Kecamatan (KTP) *</label>
                                <select id="identity_district_id" name="identity_district_id" class="form-control" onchange="loadRevVillages(this.value, 'identity_village_id', '— Pilih Desa/Kelurahan —')">
                                    <option value="">— Pilih Kecamatan —</option>
                                    @foreach($districts as $d)
                                        <option value="{{ $d->id }}" {{ old('identity_district_id', $youth->identityVillage?->district_id) == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="identity_village_id" class="form-label">Desa / Kelurahan (KTP) *</label>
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
                            <label for="identity_address" class="form-label">Alamat Lengkap KTP</label>
                            <textarea id="identity_address" name="identity_address" class="form-control" rows="2" maxlength="500">{{ old('identity_address', $youth->identity_address) }}</textarea>
                        </div>

                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 240px), 1fr)); gap: var(--space-4);">
                            <div class="form-group">
                                <label for="domicile_district_id" class="form-label">Kecamatan Domisili (Opsional)</label>
                                <select id="domicile_district_id" name="domicile_district_id" class="form-control" onchange="loadRevVillages(this.value, 'domicile_village_id', '— Sama dengan KTP —')">
                                    <option value="">— Sama dengan KTP —</option>
                                    @foreach($districts as $d)
                                        <option value="{{ $d->id }}" {{ old('domicile_district_id', $youth->domicileVillage?->district_id) == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="domicile_village_id" class="form-label">Desa / Kelurahan Domisili</label>
                                <select id="domicile_village_id" name="domicile_village_id" class="form-control" {{ !old('domicile_district_id', $youth->domicileVillage?->district_id) ? 'disabled' : '' }}>
                                    <option value="">— Sama dengan KTP —</option>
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
                            <textarea id="domicile_address" name="domicile_address" class="form-control" rows="2" maxlength="500">{{ old('domicile_address', $youth->domicile_address) }}</textarea>
                        </div>

                        <hr class="divider">

                        {{-- Unggah Ulang Bukti Identitas --}}
                        <div>
                            <h3 style="font-size: 0.95rem; font-weight: 700; margin: 0 0 0.5rem;">Bukti Identitas (Unggah Ulang Jika Diminta)</h3>
                            @php $idDocs = $youth->documents->whereIn('document_type', ['ktp', 'kk', 'kia', 'kartu_pelajar']); @endphp
                            @if($idDocs->count() > 0)
                                <div style="font-size: 0.84rem; color: var(--color-success-fg); background: var(--color-success-bg); padding: 0.6rem 0.85rem; border-radius: var(--radius-sm); margin-bottom: var(--space-3);">
                                    Dokumen tersimpan saat ini:
                                    @foreach($idDocs as $doc)
                                        <strong>{{ strtoupper($doc->document_type) }}</strong> ({{ $doc->created_at->translatedFormat('j M Y') }}){{ !$loop->last ? ', ' : '' }}
                                    @endforeach
                                </div>
                            @endif

                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 230px), 1fr)); gap: var(--space-3);">
                                <div class="form-group">
                                    <label for="identity_document" class="form-label">Unggah Dokumen Baru (JPEG/PNG/PDF, Maks 3 MB)</label>
                                    <input type="file" id="identity_document" name="identity_document" accept=".jpg,.jpeg,.png,.pdf" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label for="document_type" class="form-label">Jenis Dokumen Baru</label>
                                    <select id="document_type" name="document_type" class="form-control">
                                        <option value="">— Pilih Jenis —</option>
                                        <option value="ktp">KTP</option>
                                        <option value="kk">KK</option>
                                        <option value="kia">KIA</option>
                                        <option value="kartu_pelajar">Kartu Pelajar</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <hr class="divider">

                        {{-- Pendidikan & Pekerjaan --}}
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 210px), 1fr)); gap: var(--space-4);">
                            <div class="form-group">
                                <label for="education_level_id" class="form-label">Pendidikan Terakhir *</label>
                                <select id="education_level_id" name="education_level_id" class="form-control" required>
                                    <option value="">— Pilih Pendidikan —</option>
                                    @foreach($education_levels as $edu)
                                        <option value="{{ $edu->id }}" {{ old('education_level_id', $youth->education_level_id) == $edu->id ? 'selected' : '' }}>{{ $edu->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="school_name" class="form-label">Sekolah / Perguruan Tinggi</label>
                                <input type="text" id="school_name" name="school_name" class="form-control" value="{{ old('school_name', $youth->school_name) }}" maxlength="200">
                            </div>
                            <div class="form-group">
                                <label for="student_status" class="form-label">Status Pendidikan</label>
                                <select id="student_status" name="student_status" class="form-control">
                                    <option value="">— Pilih —</option>
                                    <option value="sekolah" {{ old('student_status', $youth->student_status) === 'sekolah' ? 'selected' : '' }}>Masih sekolah</option>
                                    <option value="kuliah" {{ old('student_status', $youth->student_status) === 'kuliah' ? 'selected' : '' }}>Masih kuliah</option>
                                    <option value="tidak" {{ old('student_status', $youth->student_status) === 'tidak' ? 'selected' : '' }}>Tidak sedang sekolah/kuliah</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="employment_status" class="form-label">Status Pekerjaan</label>
                                <select id="employment_status" name="employment_status" class="form-control">
                                    <option value="">— Pilih —</option>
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
                                <div style="display: flex; flex-wrap: wrap; gap: 0.45rem;">
                                    @foreach($interests as $interest)
                                        <label style="display: inline-flex; align-items: center; gap: 0.4rem; background: var(--color-surface-muted); border: 1px solid var(--color-border); padding: 0.35rem 0.7rem; border-radius: 999px; font-size: 0.82rem; cursor: pointer;">
                                            <input type="checkbox" name="interests[]" value="{{ $interest->id }}"
                                                {{ $selected_interests->contains($interest->id) || in_array($interest->id, old('interests', [])) ? 'checked' : '' }}>
                                            <span>{{ $interest->name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <hr class="divider">

                        {{-- Catatan Perbaikan Pemohon untuk Verifikator --}}
                        <div class="form-group">
                            <label for="resubmission_note" class="form-label">Catatan Perbaikan untuk Verifikator (Opsional)</label>
                            <textarea id="resubmission_note" name="resubmission_note" class="form-control" rows="2" maxlength="500" placeholder="Contoh: Sudah mengunggah ulang foto KTP yang lebih jelas dan memperbarui alamat RT/RW.">{{ old('resubmission_note') }}</textarea>
                        </div>
                    </div>
                    <div class="card-footer" style="display: flex; justify-content: space-between; align-items: center; gap: var(--space-3); flex-wrap: wrap;">
                        <a href="{{ route('youth.dashboard') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            Simpan Perbaikan &amp; Ajukan Kembali
                        </button>
                    </div>
                </div>
            </form>

            {{-- Riwayat Pengajuan & Verifikasi Sebelumnya (Tetap Terjaga) --}}
            @if($allSubmissions->count() > 0)
                <div class="card">
                    <div class="card-header">
                        <h2 class="text-h3" style="margin: 0;">Riwayat Pengajuan Sebelumnya</h2>
                    </div>
                    <div class="card-body">
                        @foreach($allSubmissions as $sub)
                            <div style="padding: 0.75rem 0; border-bottom: 1px solid var(--color-border);">
                                <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem;">
                                    <strong style="font-size: 0.9rem;">Pengajuan Versi #{{ $sub->version ?? 1 }}</strong>
                                    <span class="badge badge-neutral" style="font-size: 0.72rem;">{{ $sub->status_label }}</span>
                                </div>
                                @foreach($sub->verificationActions->sortByDesc('acted_at') as $act)
                                    <div style="font-size: 0.8125rem; color: var(--color-ink-muted); margin-top: 0.35rem; padding-left: 0.75rem; border-left: 2px solid var(--color-border);">
                                        <strong>{{ ucfirst($act->action) }}</strong> ({{ $act->stage }}) · {{ $act->acted_at?->translatedFormat('j M Y, H.i') }} WIB
                                        @if($act->reason)
                                            <div style="color: var(--color-ink); margin-top: 2px;">Catatan: {{ $act->reason }}</div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
const REV_VILLAGES_ENDPOINT = @json(route('api.villages'));
function loadRevVillages(districtId, selectId, placeholder) {
    const sel = document.getElementById(selectId);
    if (!sel) return;
    sel.disabled = true;
    sel.innerHTML = '<option value="">Memuat…</option>';
    if (!districtId) {
        sel.innerHTML = `<option value="">${placeholder}</option>`;
        return;
    }
    fetch(`${REV_VILLAGES_ENDPOINT}?district_id=${encodeURIComponent(districtId)}`, {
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

