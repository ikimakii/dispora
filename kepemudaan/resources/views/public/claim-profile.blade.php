@extends('layouts.app')

@section('title', 'Klaim Profil Pemuda')
@section('description', 'Pengajuan klaim kepemilikan profil terdaftar untuk pemuda Kabupaten Muara Enim')

@section('content')
<main id="konten-utama" class="py-12 bg-gray-50 min-h-screen">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Tombol Kembali --}}
        <div style="margin-bottom: var(--space-4);">
            <a href="{{ route('nik.check.page') }}" class="btn-back">
                <x-icon name="arrow-left" size="14" />
                <span>Kembali ke Cek NIK</span>
            </a>
        </div>

        {{-- Breadcrumb --}}
        <nav class="flex mb-6 text-sm text-gray-500" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-primary-700">Beranda</a>
            <span class="mx-2">/</span>
            <a href="{{ route('nik.check.page') }}" class="hover:text-primary-700">Cek NIK</a>
            <span class="mx-2">/</span>
            <span class="text-gray-900 font-medium" aria-current="page">Klaim Profil</span>
        </nav>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden"
             x-data="claimForm({
                 nik: '{{ old('nik', $prefillNik) }}',
                 birth_date: '{{ old('birth_date', $prefillBirthDate) }}'
             })">

            {{-- Header card --}}
            <div class="p-6 sm:p-8 border-b border-gray-100 text-white" style="background: var(--color-brand-900);">
                <div class="flex items-center gap-3">
                    <div class="p-2.5 bg-white/10 rounded-lg">
                        <x-icon name="shield-check" size="24" class="text-amber-400" />
                    </div>
                    <div>
                        <h1 class="text-xl sm:text-2xl font-bold">Pengajuan Klaim Profil Pemuda</h1>
                        <p class="text-sm opacity-90 mt-1">
                            Ajukan permohonan kepemilikan akun jika data NIK Anda telah didaftarkan sebelumnya oleh operator desa/kelurahan.
                        </p>
                    </div>
                </div>
            </div>

            <div class="p-6 sm:p-8">
                {{-- Notifikasi Sukses --}}
                <div x-show="submitted" x-cloak class="mb-6 p-6 rounded-lg bg-green-50 border border-green-200">
                    <div class="flex items-start gap-3">
                        <svg class="w-6 h-6 text-green-600 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <div>
                            <h2 class="text-lg font-semibold text-green-900">Klaim Berhasil Diajukan</h2>
                            <p class="text-sm text-green-800 mt-1 leading-relaxed" x-text="successMessage"></p>
                            <div class="mt-4 flex gap-3">
                                <a href="{{ route('home') }}" class="btn btn-secondary btn-sm">Kembali ke Beranda</a>
                                <a href="{{ route('nik.check.page') }}" class="btn btn-primary btn-sm">Cek Status NIK</a>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Form Pengajuan Klaim --}}
                <form x-show="!submitted" @submit.prevent="submitForm">
                    {{-- Alert Error Umum --}}
                    <div x-show="errorMessage" x-cloak class="mb-6 p-4 rounded-lg bg-red-50 border border-red-200 text-sm text-red-800 flex items-start gap-2">
                        <svg class="w-5 h-5 text-red-600 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span x-text="errorMessage"></span>
                    </div>

                    {{-- Panduan Singkat --}}
                    <div class="mb-6 p-4 rounded-lg bg-blue-50 border border-blue-200 text-sm text-blue-900">
                        <h3 class="font-semibold mb-1">Informasi Penting Sebelum Mengajukan:</h3>
                        <ul class="list-disc list-inside space-y-1 text-blue-800 text-xs sm:text-sm">
                            <li>Siapkan foto atau scan <strong>KTP Elektronik</strong> atau <strong>Kartu Keluarga (KK)</strong> yang jelas.</li>
                            <li>Format yang didukung: JPG, PNG, atau PDF (maksimal 5 MB).</li>
                            <li>Klaim akan diverifikasi secara manual oleh verifikator Dispora Muara Enim.</li>
                        </ul>
                    </div>

                    <div class="space-y-6">
                        {{-- Field NIK --}}
                        <div>
                            <label for="claim-nik" class="block text-sm font-medium text-gray-700">
                                Nomor Induk Kependudukan (NIK) <span class="text-red-500">*</span>
                            </label>
                            <input type="text"
                                   id="claim-nik"
                                   name="nik"
                                   x-model="form.nik"
                                   maxlength="16"
                                   inputmode="numeric"
                                   pattern="[0-9]{16}"
                                   required
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 font-mono sm:text-sm"
                                   placeholder="16 digit NIK sesuai KTP">
                            <p class="mt-1 text-xs text-gray-500">16 digit angka sesuai KTP/KK.</p>
                        </div>

                        {{-- Field Tanggal Lahir --}}
                        <div>
                            <label for="claim-birth-date" class="block text-sm font-medium text-gray-700">
                                Tanggal Lahir <span class="text-red-500">*</span>
                            </label>
                            <input type="date"
                                   id="claim-birth-date"
                                   name="birth_date"
                                   x-model="form.birth_date"
                                   required
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                            <p class="mt-1 text-xs text-gray-500">Digunakan sebagai faktor kedua pencocokan data.</p>
                        </div>

                        {{-- Unggah Dokumen --}}
                        <div>
                            <label for="claim-document" class="block text-sm font-medium text-gray-700">
                                Unggah Dokumen KTP / KK Pendukung <span class="text-red-500">*</span>
                            </label>
                            <input type="file"
                                   id="claim-document"
                                   name="document"
                                   @change="handleFileChange($event)"
                                   accept=".jpg,.jpeg,.png,.pdf"
                                   required
                                   class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100">
                            <p class="mt-1 text-xs text-gray-500">File JPG, PNG, atau PDF (maks. 5 MB). Dokumen disimpan di media penyimpanan privat terenkripsi.</p>
                        </div>

                        {{-- Catatan Tambahan --}}
                        <div>
                            <label for="claim-notes" class="block text-sm font-medium text-gray-700">
                                Catatan Tambahan / Alasan Klaim <span class="text-gray-400 font-normal">(Opsional)</span>
                            </label>
                            <textarea id="claim-notes"
                                      name="notes"
                                      x-model="form.notes"
                                      rows="3"
                                      maxlength="1000"
                                      placeholder="Tuliskan keterangan jika ada perbedaan data atau riwayat pendataan sebelumnya..."
                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm"></textarea>
                        </div>

                        {{-- Tombol Kirim --}}
                        <div class="pt-4 border-t border-gray-200 flex items-center justify-between">
                            <a href="{{ route('nik.check.page') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">
                                &larr; Kembali ke Cek NIK
                            </a>
                            <button type="submit"
                                    :disabled="loading"
                                    class="btn btn-primary">
                                <svg x-show="loading" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                </svg>
                                <span x-text="loading ? 'Mengirim Pengajuan...' : 'Kirim Pengajuan Klaim'"></span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<script>
function claimForm(initialData) {
    return {
        form: {
            nik: initialData.nik || '',
            birth_date: initialData.birth_date || '',
            notes: '',
        },
        file: null,
        loading: false,
        submitted: false,
        errorMessage: '',
        successMessage: '',

        handleFileChange(event) {
            this.file = event.target.files[0] || null;
        },

        async submitForm() {
            this.errorMessage = '';

            if (this.form.nik.length !== 16 || !/^\d{16}$/.test(this.form.nik)) {
                this.errorMessage = 'NIK harus terdiri dari 16 digit angka.';
                return;
            }

            if (!this.form.birth_date) {
                this.errorMessage = 'Tanggal lahir wajib diisi.';
                return;
            }

            if (!this.file) {
                this.errorMessage = 'Berkas dokumen identitas wajib diunggah.';
                return;
            }

            this.loading = true;

            const formData = new FormData();
            formData.append('nik', this.form.nik);
            formData.append('birth_date', this.form.birth_date);
            formData.append('document', this.file);
            if (this.form.notes) {
                formData.append('notes', this.form.notes);
            }

            try {
                const response = await fetch('{{ route("api.v1.nik.claim") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const data = await response.json();

                if (!response.ok) {
                    this.errorMessage = data.message || 'Terjadi kesalahan saat memproses klaim.';
                    return;
                }

                this.submitted = true;
                this.successMessage = data.message || 'Klaim Anda telah berhasil dicatat.';
            } catch (err) {
                this.errorMessage = 'Gagal menghubungi server. Periksa koneksi internet Anda.';
            } finally {
                this.loading = false;
            }
        }
    }
}
</script>
@endsection

