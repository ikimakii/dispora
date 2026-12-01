@extends('layouts.app')

@section('title', 'Daftar Organisasi Kepemudaan (OKP)')
@section('description', 'Formulir resmi pendaftaran Organisasi Kepemudaan (OKP) Kabupaten Muara Enim — Dispora Muara Enim')

@section('content')
@php
    $districts = $districts ?? \App\Models\District::with(['villages' => fn($q) => $q->orderBy('name')])->orderBy('name')->get();
    $districtVillagesJson = $districts->mapWithKeys(fn($d) => [
        $d->id => $d->villages->map(fn($v) => ['id' => $v->id, 'name' => $v->name])->values(),
    ]);
@endphp

<div style="padding: var(--space-8) var(--space-4); display: flex; justify-content: center;">
    <div style="width: 100%; max-width: 720px;" x-data="{
        selectedDistrict: '{{ old('district_id', '') }}',
        selectedVillage: '{{ old('local_village_id', '') }}',
        villagesByDistrict: {{ $districtVillagesJson->toJson() }},
        get availableVillages() {
            return this.selectedDistrict ? (this.villagesByDistrict[this.selectedDistrict] || []) : [];
        }
    }">
        {{-- Tombol Kembali --}}
        <div style="margin-bottom: var(--space-4);">
            <a href="{{ route('home') }}" class="btn-back">
                <x-icon name="arrow-left" size="14" />
                <span>Kembali ke Beranda</span>
            </a>
        </div>

        {{-- Header --}}
        <div style="text-align: center; margin-bottom: var(--space-6);">
            <div style="width: 56px; height: 56px; background: var(--color-brand-900); border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; margin: 0 auto var(--space-4); color: var(--color-accent-400);">
                <x-icon name="landmark" size="26" />
            </div>
            <h1 class="text-h1" style="color: var(--color-heading); margin-bottom: var(--space-1);">
                Pendaftaran Organisasi Kepemudaan (OKP)
            </h1>
            <p class="text-body" style="color: var(--color-ink-muted); margin: 0;">
                Daftarkan organisasi kepemudaan beserta legalitas SK dan akun pengurus utama untuk diverifikasi Dispora Muara Enim.
            </p>
        </div>

        {{-- Info Persetujuan --}}
        <div style="background: var(--color-warning-bg); border: 1px solid var(--color-warning-border); border-radius: var(--radius-md); padding: var(--space-4); margin-bottom: var(--space-6); display: flex; gap: var(--space-3); color: var(--color-warning-fg);">
            <x-icon name="alert-triangle" size="20" style="flex-shrink: 0; margin-top: 2px;" />
            <p class="text-body-sm" style="margin: 0;">
                <strong>Pendaftaran OKP memerlukan persetujuan Dispora.</strong>
                Setelah formulir dikirim, status organisasi adalah <em>menunggu persetujuan Dispora</em>. Akun pengurus utama otomatis aktif setelah Dispora menyetujui legalitas organisasi.
            </p>
        </div>

        {{-- Error Summary --}}
        @if($errors->any())
            <div role="alert" style="background: var(--color-danger-bg); border: 1px solid var(--color-danger-border); border-radius: var(--radius-md); padding: var(--space-4); margin-bottom: var(--space-6); color: var(--color-danger-fg);">
                <p style="font-weight: 600; margin: 0 0 0.5rem;">Periksa kembali isian berikut:</p>
                <ul style="margin: 0; padding-left: 1.25rem; font-size: 0.875rem;">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card">
            <form method="POST" action="{{ route('register.okp.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="card-body" style="display: flex; flex-direction: column; gap: var(--space-6);">

                    {{-- Bagian 1: Identitas Organisasi --}}
                    <div>
                        <h2 class="text-h3" style="color: var(--color-heading); margin: 0 0 var(--space-4); padding-bottom: var(--space-2); border-bottom: 1px solid var(--color-border);">
                            1. Identitas &amp; Legalitas Organisasi
                        </h2>

                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 260px), 1fr)); gap: var(--space-4);">
                            <div class="form-group">
                                <label for="org_name" class="form-label">Nama Resmi Organisasi <span class="form-required">(wajib)</span></label>
                                <input type="text" id="org_name" name="org_name" class="form-control" value="{{ old('org_name') }}" required placeholder="Contoh: Karang Taruna Tunas Muda">
                            </div>

                            <div class="form-group">
                                <label for="org_type" class="form-label">Jenis Organisasi <span class="form-required">(wajib)</span></label>
                                <select id="org_type" name="org_type" class="form-control" required>
                                    <option value="">Pilih jenis OKP...</option>
                                    <option value="karang_taruna" {{ old('org_type') === 'karang_taruna' ? 'selected' : '' }}>Karang Taruna</option>
                                    <option value="knpi" {{ old('org_type') === 'knpi' ? 'selected' : '' }}>KNPI</option>
                                    <option value="pramuka" {{ old('org_type') === 'pramuka' ? 'selected' : '' }}>Pramuka</option>
                                    <option value="keagamaan" {{ old('org_type') === 'keagamaan' ? 'selected' : '' }}>OKP Keagamaan</option>
                                    <option value="kemahasiswaan" {{ old('org_type') === 'kemahasiswaan' ? 'selected' : '' }}>Organisasi Kemahasiswaan</option>
                                    <option value="komunitas" {{ old('org_type') === 'komunitas' ? 'selected' : '' }}>Komunitas / Minat Bakat</option>
                                    <option value="lainnya" {{ old('org_type') === 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="legal_number" class="form-label">Nomor SK / Akta Legalitas <span class="form-required">(wajib)</span></label>
                                <input type="text" id="legal_number" name="legal_number" class="form-control" value="{{ old('legal_number') }}" required placeholder="Contoh: SK/012/KT-ME/2025">
                            </div>

                            <div class="form-group">
                                <label for="legal_date" class="form-label">Tanggal SK Legalitas</label>
                                <input type="date" id="legal_date" name="legal_date" class="form-control" value="{{ old('legal_date') }}" max="{{ now()->format('Y-m-d') }}">
                            </div>

                            <div class="form-group">
                                <label for="district_id" class="form-label">Kecamatan Kedudukan</label>
                                <select id="district_id" name="district_id" class="form-control" x-model="selectedDistrict" @change="selectedVillage = ''">
                                    <option value="">Pilih Kecamatan (opsional)...</option>
                                    @foreach($districts as $district)
                                        <option value="{{ $district->id }}">{{ $district->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="local_village_id" class="form-label">Desa / Kelurahan Kedudukan</label>
                                <select id="local_village_id" name="local_village_id" class="form-control" x-model="selectedVillage" :disabled="!selectedDistrict">
                                    <option value="">Pilih Desa / Kelurahan...</option>
                                    <template x-for="v in availableVillages" :key="v.id">
                                        <option :value="v.id" x-text="v.name"></option>
                                    </template>
                                </select>
                            </div>
                        </div>

                        <div class="form-group" style="margin-top: var(--space-4);">
                            <label for="description" class="form-label">Profil Singkat / Bidang Fokus Organisasi</label>
                            <textarea id="description" name="description" rows="3" class="form-control" placeholder="Jelaskan singkat fokus kegiatan dan ruang lingkup organisasi...">{{ old('description') }}</textarea>
                        </div>

                        <div class="form-group" style="margin-top: var(--space-4);">
                            <label for="legal_document" class="form-label">Unggah Scan SK / Bukti Legalitas (PDF / JPG / PNG, maks 3 MB)</label>
                            <input type="file" id="legal_document" name="legal_document" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                        </div>
                    </div>

                    {{-- Bagian 2: Akun Pengurus Utama --}}
                    <div>
                        <h2 class="text-h3" style="color: var(--color-heading); margin: 0 0 var(--space-4); padding-bottom: var(--space-2); border-bottom: 1px solid var(--color-border);">
                            2. Akun Pengurus Utama OKP
                        </h2>

                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 260px), 1fr)); gap: var(--space-4);">
                            <div class="form-group">
                                <label for="pic_name" class="form-label">Nama Pengurus / Penanggung Jawab <span class="form-required">(wajib)</span></label>
                                <input type="text" id="pic_name" name="pic_name" class="form-control" value="{{ old('pic_name') }}" required>
                            </div>

                            <div class="form-group">
                                <label for="username" class="form-label">Nama Pengguna (Username Login) <span class="form-required">(wajib)</span></label>
                                <input type="text" id="username" name="username" class="form-control" value="{{ old('username') }}" required autocomplete="username" placeholder="Contoh: kt_tunasmuda">
                            </div>

                            <div class="form-group">
                                <label for="phone" class="form-label">Nomor Telepon / WhatsApp</label>
                                <input type="text" id="phone" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx">
                            </div>

                            <div class="form-group">
                                <label for="email" class="form-label">Email Resmi Organisasi</label>
                                <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="organisasi@contoh.id">
                            </div>

                            <div class="form-group">
                                <label for="password" class="form-label">Kata Sandi <span class="form-required">(wajib, min. 8 karakter)</span></label>
                                <input type="password" id="password" name="password" class="form-control" required minlength="8" autocomplete="new-password">
                            </div>

                            <div class="form-group">
                                <label for="password_confirmation" class="form-label">Konfirmasi Kata Sandi <span class="form-required">(wajib)</span></label>
                                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required minlength="8" autocomplete="new-password">
                            </div>
                        </div>
                    </div>

                    <div style="display: flex; justify-content: flex-end; gap: var(--space-3); padding-top: var(--space-3); border-top: 1px solid var(--color-border); flex-wrap: wrap;">
                        <a href="{{ route('home') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 0.45rem;">
                            <x-icon name="check-circle" size="16" />
                            <span>Kirim Pendaftaran OKP</span>
                        </button>
                    </div>
                </div>
            </form>

            <div class="card-footer" style="text-align: center;">
                <p class="text-body-sm" style="color: var(--color-ink-muted); margin: 0;">
                    Sudah memiliki akun OKP terdaftar?
                    <a href="{{ route('login') }}" style="color: var(--color-brand-600); font-weight: 600;">Masuk di sini &rarr;</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
