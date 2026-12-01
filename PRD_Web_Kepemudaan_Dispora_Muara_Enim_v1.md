# PRODUCT REQUIREMENTS DOCUMENT (PRD)

## Sistem Informasi Pendataan Pemuda dan Organisasi Kepemudaan
### Portal Kepemudaan Muara Enim *(nama sementara)*

| | |
|---|---|
| **Versi** | 1.1 (penyempurnaan struktur dan keterbacaan dari v1.0) |
| **Tanggal** | 23 Oktober 2026 |
| **Pemilik kebutuhan** | Bidang Pengembangan Pemuda, Dinas Kepemudaan dan Olahraga (Dispora) Kabupaten Muara Enim |
| **Peruntukan** | Bahan implementasi AI coding agent dan bahan validasi Dispora |
| **Status dokumen** | Spesifikasi teknis **usulan** untuk ditinjau, bukan pengesahan kebijakan Dispora |
| **Nama dan logo resmi** | Belum diputuskan |
| **Dokumen pendamping** | `DESIGN.md` (sistem desain dan panduan antarmuka) |

> **Catatan versi 1.1.** Isi substansi v1.0 (aturan bisnis, role, alur, data, statistik, kriteria penerimaan, keputusan terbuka) dipertahankan. Perubahan hanya pada: struktur dan penomoran, penyajian dalam tabel, penambahan daftar isi, glosarium, diagram alur, matriks penelusuran, daftar risiko, dan perbaikan redaksi. Tidak ada kebijakan baru yang ditambahkan.

---

## Daftar Isi

1. [Instruksi wajib untuk AI coding agent](#1-instruksi-wajib-untuk-ai-coding-agent)
2. [Ringkasan dan masalah produk](#2-ringkasan-dan-masalah-produk)
3. [Status keputusan dan prioritas](#3-status-keputusan-dan-prioritas)
4. [Batasan dan bukan tujuan](#4-batasan-dan-bukan-tujuan)
5. [Pengguna, role, dan scope](#5-pengguna-role-dan-scope)
6. [Aturan bisnis inti](#6-aturan-bisnis-inti)
7. [Modul dan kebutuhan fungsional](#7-modul-dan-kebutuhan-fungsional)
8. [Alur dan state machine](#8-alur-dan-state-machine)
9. [Struktur data dan relasi](#9-struktur-data-dan-relasi)
10. [Definisi statistik](#10-definisi-statistik)
11. [Halaman dan pengalaman pengguna](#11-halaman-dan-pengalaman-pengguna)
12. [Arsitektur dan kebutuhan nonfungsional](#12-arsitektur-dan-kebutuhan-nonfungsional)
13. [Kriteria penerimaan dan pengujian wajib](#13-kriteria-penerimaan-dan-pengujian-wajib)
14. [Rencana pelaksanaan empat bulan](#14-rencana-pelaksanaan-empat-bulan)
15. [Keputusan yang perlu dikonfirmasi sebelum produksi](#15-keputusan-yang-perlu-dikonfirmasi-sebelum-produksi)
16. [Deliverables dan definition of done](#16-deliverables-dan-definition-of-done)
17. [Referensi teknis](#17-referensi-teknis)
- [Lampiran A. Glosarium](#lampiran-a-glosarium)
- [Lampiran B. Matriks penelusuran](#lampiran-b-matriks-penelusuran)
- [Lampiran C. Daftar risiko](#lampiran-c-daftar-risiko)

---

## 1. Instruksi wajib untuk AI coding agent

### 1.1 Prinsip pembangunan
- Bangun **aplikasi web fungsional**, bukan sekadar landing page, desain statis, atau demo berisi angka palsu.
- Gunakan PRD ini sebagai **batas ruang lingkup**.
- Semua fitur inti harus berjalan **tanpa layanan AI eksternal**.

### 1.2 Yang tidak boleh dilakukan
| Kategori | Larangan |
|---|---|
| **Fitur di luar lingkup versi pertama** | Machine learning, chatbot, export Excel, peta, integrasi Dukcapil, sistem absensi. |
| **Pengklaiman kebijakan** | Mengklaim aturan sementara sebagai kebijakan resmi. Aturan yang sudah dikonfirmasi harus dipisahkan dari keputusan teknis usulan. |
| **Data rekaan** | Membuat nama pejabat, daftar wilayah resmi, data pemuda, angka IPP, atau akun produksi palsu. Data dummy hanya untuk lokal/testing dan wajib diberi label. |
| **Tindakan tanpa persetujuan pemilik proyek** | Deploy publik, menghapus data, mengirim komunikasi eksternal. |
| **Klaim hasil uji** | Menyatakan tests pass tanpa benar-benar menjalankannya. |

### 1.3 Urutan kerja yang diwajibkan
1. **Sebelum implementasi:** periksa repository dan dependency, laporkan rencana, identifikasi keputusan penghambat, susun backlog.
2. **Jika belum ada repository:** buat monolit modular.
3. **Implementasi:** selesaikan **satu alur vertikal penuh** sebelum memperluas modul.
4. **Setelah tiap tahap:** jalankan pengujian dan laporkan hasil nyata.

---

## 2. Ringkasan dan masalah produk

### 2.1 Masalah
Dispora membutuhkan data seluruh pemuda yang **mutakhir** dari kecamatan. Data awal dinyatakan tersedia dan dapat dipecah sampai desa/kelurahan, tetapi berkas, format, dan kualitasnya **belum diperiksa**. Google Form dan pembagian tautan tidak memenuhi kebutuhan pendataan berkelanjutan.

### 2.2 Solusi
Aplikasi web yang menyatukan:
- profil pemuda dan riwayat organisasi,
- profil organisasi kepemudaan (OKP) dan pengurus per periode,
- kegiatan/pelatihan,
- verifikasi berjenjang,
- rekap dan laporan PDF.

OKP pada PRD ini berarti **Organisasi Kepemudaan**, mengikuti istilah narasumber.

### 2.3 Tujuan
1. Satu identitas untuk setiap pemuda.
2. Data diperbarui setiap tahun.
3. Rekap wilayah yang dapat dipercaya.
4. Laporan pendukung ke provinsi.

### 2.4 Catatan penting tentang cakupan
- Tidak ada target minimal pendaftar per wilayah.
- Jumlah data dalam aplikasi **bukan** jumlah seluruh populasi yang sudah pasti tercakup.

---

## 3. Status keputusan dan prioritas

### 3.1 Status keputusan

| Status | Arti | Isi |
|---|---|---|
| **CONFIRMED** | Sudah dikonfirmasi narasumber | Cakupan seluruh pemuda termasuk nonanggota organisasi; usia 16–30; 22 kecamatan (daftar resmi perlu diperiksa); input mandiri, input wilayah, dan usulan OKP; NIK wajib dan tidak boleh duplikat; tanpa Dukcapil; verifikasi pemuda desa → kecamatan → Dispora; organisasi langsung ke Dispora; satu akun operator per OKP; pembaruan tahunan; PDF saja; web responsif ringan; pengumuman/banner. |
| **PROPOSED** | Keputusan teknis usulan, bukan kutipan pejabat | Laravel + MySQL, rancangan status/verifikasi versi, log audit, mekanisme akun yang diinput operator, skema model, target performa. |
| **OPEN** | Belum diputuskan | Hosting, data impor, kebijakan retensi lampiran, penanggung jawab verifikasi per jabatan, format final PDF, aturan domisili berbeda, aturan pengurus di atas 30, koreksi NIK, migrasi wilayah, kanal login pemuda tanpa kontak. |

### 3.2 Prioritas implementasi

| Prioritas | Cakupan |
|---|---|
| **MUST** | Seluruh modul inti pada bagian 7, keamanan, dan pengujian akses. |
| **SHOULD** | Impor awal yang aman (setelah contoh berkas tersedia); pengingat pembaruan di dashboard. |
| **LATER** | Peta digital, integrasi antarsistem pemerintah, layanan AI, notifikasi eksternal. |

> Tidak ada ketergantungan pada layanan LATER untuk menyelesaikan MUST.

---

## 4. Batasan dan bukan tujuan

### 4.1 Bukan tujuan produk
Sistem ini **bukan** aplikasi untuk: olahraga/atlet, keuangan, bantuan dana, absensi, penilaian prestasi otomatis, atau seleksi penerima otomatis.

### 4.2 Batasan data dan laporan
| Topik | Ketentuan |
|---|---|
| **IPP** | Tidak menghitung IPP resmi. Dashboard hanya menyediakan statistik dan data pendukung IPP; tidak menampilkan skor indeks buatan. |
| **Umur** | Tidak membaca umur dari NIK sebagai sumber kebenaran. Umur dihitung dari tanggal lahir yang dicocokkan dengan bukti. |
| **Export** | Tidak ada export Excel. |
| **Keaslian PDF** | PDF tidak diasumsikan antimanipulasi. Simpan metadata, kode laporan, dan log pembuatan. |
| **Tanda tangan/QR** | Tanda tangan elektronik resmi dan QR verifikasi publik **bukan** fitur bawaan tanpa persetujuan. |

---

## 5. Pengguna, role, dan scope

### 5.1 Daftar role

| Role | Fungsi utama | Batasan penting |
|---|---|---|
| **ADMIN_DISPORA** | Manajemen operator wilayah, wilayah, organisasi, data kabupaten, verifikasi akhir, kegiatan, PDF, pengumuman. | Akses dokumen identitas berdasarkan **permission khusus**, bukan otomatis karena dapat membaca dashboard. |
| **VERIFIKATOR_DISPORA** | Pemeriksaan akhir pemuda dan langsung organisasi. | Tanpa hak manajemen akun jika tidak ditugaskan. Dapat digabung dengan ADMIN_DISPORA melalui permission untuk penyederhanaan. |
| **OPERATOR_KECAMATAN** | Input, melihat, memeriksa, dan melaporkan data. | Hanya dalam kecamatan penugasannya. |
| **OPERATOR_DESA** | Input, melihat, pemeriksaan awal, dan pelaporan. | Hanya desa/kelurahan penugasannya. |
| **ADMIN_OKP** | Satu akun utama untuk profil, pengurus, usulan anggota, dan kegiatan OKP sendiri. | Tidak boleh mengubah identitas utama pemuda terverifikasi; tidak boleh membaca seluruh dokumen KTP/KK anggota. |
| **PEMUDA** | Daftar, mengisi profil sendiri, bukti identitas, riwayat organisasi/kegiatan, melihat status, mengajukan koreksi. | Hanya data miliknya sendiri. |
| **PIMPINAN** *(usulan role)* | Baca ringkasan dan laporan agregat tingkat kabupaten. | Data individu dan lampiran identitas tidak dibuka secara default. |
| **PUBLIC** | Halaman masuk/daftar, informasi layanan, pengumuman aktif. | Tidak ada direktori pribadi, pencarian NIK publik, atau statistik individu publik. |

### 5.2 Rumus kewenangan
> **Kewenangan efektif = permission tindakan + scope (wilayah / organisasi / kepemilikan) + status workflow.**

Prinsip penegakan:
- Scope berlaku pada **daftar, detail, hitungan, pencarian, file, grafik, export, dan endpoint**.
- Menyembunyikan tombol saja **tidak cukup**.
- Parameter wilayah dari klien **bukan** sumber otoritas.
- Akun wilayah ditetapkan oleh Dispora.

### 5.3 Catatan lokasi OKP dan domisili
- OKP dapat berada di luar kabupaten; keanggotaannya tidak otomatis mengikuti hierarki desa → kecamatan.
- Lokasi organisasi dan domisili pemuda adalah dua hal berbeda.
- Keanggotaan **tidak** memberi akses operator luar wilayah ke profil lengkap pemuda.

---

## 6. Aturan bisnis inti

| Kode | Topik | Aturan |
|---|---|---|
| **BR-01** | Kelayakan usia | Pendaftaran baru diterima bila umur tahun penuh **≥ 16 dan < 31** pada tanggal pengajuan; periksa ulang saat persetujuan bila melewati batas. Simpan tanggal lahir, jangan simpan umur sebagai angka statis. Usia 30 tahun 11 bulan masih memenuhi syarat. Pemuda berusia 31 tidak masuk rekap pemuda aktif saat ini, tetapi riwayatnya tetap ada. |
| **BR-02** | Pemisahan status | Bedakan `active_age_eligible`, `account_status`, dan `verification_status`. Penuaan bukan alasan menghapus profil atau mengubah keputusan verifikasi lama. Umur pada laporan historis dihitung pada tanggal acuan laporan. |
| **BR-03** | NIK | NIK berupa string 16 digit; pertahankan angka nol awal. Pemeriksaan format/duplikasi **bukan** validasi Dukcapil. Gunakan *unique fingerprint* HMAC berkunci atas NIK ternormalisasi untuk deteksi duplikat; NIK asli disimpan terenkripsi. Jangan simpan NIK di log atau URL. |
| **BR-04** | Bukti identitas | Wajib salah satu dokumen yang diterima: KTP, KK, KIA, atau kartu pelajar (sesuai usia/kondisi narasumber). NIK tetap wajib walaupun memakai kartu pelajar. Jenis dokumen, status pemeriksaan, tahun, dan petugas tercatat. |
| **BR-05** | Kolom wajib dan opsional | **Wajib:** nama, NIK, tanggal lahir, jenis kelamin, kecamatan, desa/kelurahan, pendidikan terakhir. **Opsional:** kontak. Status sekolah/kuliah dan minat tersedia; status pekerjaan, wirausaha, prestasi, dan bukti prestasi dapat opsional. Daftar pilihan disepakati saat validasi formulir. |
| **BR-06** | Warga kabupaten dan domisili | Pendataan daerah mensyaratkan bukti KTP/KK warga Kabupaten Muara Enim. Alamat tinggal berbeda tetap dapat dicatat. Penentuan scope operator bila alamat KTP berbeda dari domisili harus dikonfirmasi; **jangan otomatis memberi akses dua wilayah**. Simpan keduanya terpisah beserta satu `reporting_village_id` yang telah diverifikasi. |
| **BR-07** | Keanggotaan organisasi | Pemuda dapat memiliki banyak keanggotaan aktif/selesai. Catat organisasi, jabatan, tahun mulai, dan tahun selesai bila keluar. Jika data hanya menyebut tahun, jangan mengarang tanggal 1 Januari sebagai tanggal nyata. OKP tidak terdaftar boleh ditulis manual sebagai entitas usulan, bukan otomatis terverifikasi. |
| **BR-08** | Verifikasi riwayat dan kegiatan | Riwayat organisasi diperiksa Dispora; konfirmasi organisasi dimungkinkan. Operator wilayah tidak perlu memverifikasi riwayat organisasi. Keikutsertaan kegiatan diverifikasi; rute detailnya sementara langsung Dispora dan **ditandai perlu validasi**. |
| **BR-09** | Anti-duplikasi anggota | Anggota/pengurus OKP dan profil pemuda tidak boleh digandakan. Jumlah anggota agregat yang diinput terpisah diberi label **“dilaporkan organisasi”**; jangan dijumlahkan dengan jumlah individu unik atau dipakai untuk mengklaim jumlah penduduk. |
| **BR-10** | Akun dan periode OKP | OKP punya satu akun utama, disetujui Dispora sebelum input anggota/pengurus secara operasional. Profil dan struktur per periode disimpan, tidak menimpa riwayat. Aturan usia pengurus 16–30 terkonfirmasi, tetapi penanganan pengurus lama di luar usia perlu keputusan tersendiri. |
| **BR-11** | Kemutakhiran data | Bedakan tahun data, `updated_at`, `verified_at`, dan tahun konfirmasi pembaruan. Tidak menghapus otomatis data yang belum diperbarui. Tampilkan label **“belum diperbarui”**; aturan pengeluaran dari statistik tahunan menunggu persetujuan Dispora. |

---

## 7. Modul dan kebutuhan fungsional

Semua modul FR-01 sampai FR-14 berprioritas **MUST**. FR-15 berprioritas **SHOULD** dan bersyarat.

### FR-01 Autentikasi `MUST`
- Login/logout, registrasi pemuda dan OKP, status pending, *rate limiting*, sesi aman.
- Pemuda/OKP berstatus pending boleh masuk **halaman terbatas** untuk melengkapi data, merevisi, dan memantau pengajuan. Mereka tidak mengakses dashboard operasional sebelum persetujuan.
- Keputusan akun dan profil pemuda adalah **satu workflow**, bukan dua antrean terpisah.

### FR-02 Akun wilayah `MUST`
- Dispora membuat/menonaktifkan operator desa dan kecamatan serta menetapkan scope; perubahan penugasan terekam.
- Role tidak dapat dipilih sendiri pada registrasi publik.
- Reset akun tanpa kontak melalui prosedur admin terverifikasi; pesan error tidak membocorkan identitas.

### FR-03 Profil pemuda `MUST`
- Wizard ringan: **identitas → wilayah/dokumen → pendidikan/minat → organisasi/kegiatan → review/kirim**.
- Simpan draft; validasi di server.
- Dokumen wajib sebelum *submit*, bukan saat menyimpan draft.
- Tampilkan progres dan alasan revisi.

### FR-04 Input operator `MUST`
- Operator dapat membuat profil tanpa memaksa email/telepon pemuda.
- Bedakan **record pemuda** dari **akun login**. Jangan membuat akun/password diam-diam.
- Klaim akun mandiri atas profil yang sudah ada memerlukan prosedur identitas oleh petugas dan audit, **bukan** membuat profil kedua.

### FR-05 OKP `MUST`
- Registrasi dengan legalitas; draf sebelum disetujui.
- Setelah aktif: kelola profil, periode pengurus, usulan keanggotaan, kegiatan, dan PDF profil.
- OKP luar kabupaten boleh dicatat sebagai afiliasi; persetujuan sebagai OKP binaan kabupaten tidak otomatis diberikan.

### FR-06 Riwayat organisasi `MUST`
- Tambah banyak organisasi, periode, jabatan, dan status; konfirmasi organisasi/Dispora.
- Histori tetap ada setelah keluar.
- Koreksi data yang sudah disetujui melalui pengajuan perubahan.

### FR-07 Kegiatan `MUST`
- Katalog kegiatan/pelatihan; jenis termasuk kewirausahaan dan kepemimpinan; instansi Dispora/OPD lain; tanggal, lokasi, penyelenggara.
- Pemuda dapat mengusulkan kegiatan masa lalu; lampiran sertifikat opsional.
- Relasi peserta **unik** per pemuda–kegiatan. Nama kegiatan manual tidak langsung menjadi kegiatan resmi.

### FR-08 Verifikasi `MUST`
- Antrean per role/scope; cek isian/dokumen; **setujui / kembalikan / tolak** dengan alasan; timeline.
- Data resmi terpisah dari versi yang diajukan.
- Tidak dapat melewati level atau menyetujui sendiri pengajuan yang dibuatnya tanpa kebijakan eksplisit.

### FR-09 Pemutakhiran `MUST`
- Konfirmasi data tahunan pemuda/OKP; indikator sudah/belum update; catatan revisi; riwayat versi.
- Perubahan material dikirim ulang; versi lama tetap menjadi versi resmi sampai perubahan disetujui.
- Pengingat pembaruan di dashboard berprioritas `SHOULD`.

### FR-10 Dashboard `MUST`
- Menampilkan: total pemuda unik yang memenuhi umur dan terverifikasi, gender, wilayah, usia, pendidikan, keanggotaan, jenis pelatihan, OKP aktif, status verifikasi.
- Filter tahun / tanggal acuan / scope.
- Bila tidak ada data, tampil **“belum ada data”**, bukan angka demonstrasi.

### FR-11 PDF `MUST`
- Jenis laporan: rekap pemuda per wilayah, jenis kelamin, usia, pendidikan; profil OKP dan pengurus per periode, jumlah anggota; kegiatan dan peserta agregat.
- Filter role/scope di sisi server.
- Mencantumkan: kode laporan, waktu cetak, periode, kriteria, sumber, status data.
- Data individu hanya sesuai permission; NIK **tersamar secara default**.

### FR-12 Pengumuman `MUST`
- Admin mengisi judul, isi aman, jadwal tayang, banner/modal opsional.
- Modal dapat ditutup dan tidak berulang terus selama sesi; tidak menutup akses wajib.
- Tidak ada fitur absensi tersirat.

### FR-13 Master wilayah `MUST`
- Kode resmi kecamatan/desa dengan relasi valid.
- Daftar 22 kecamatan diisi setelah sumber resmi tersedia. **Jangan** mengarang seeder wilayah produksi.

### FR-14 Audit `MUST`
- Tercatat: input, perubahan, pengajuan, keputusan, perubahan role/scope, akses dokumen, PDF, pengarsipan/penghapusan.
- Log **tanpa** isi identitas atau dokumen.

### FR-15 Impor awal bersyarat `SHOULD`
- Berlaku jika data lama diserahkan.
- Fitur: preview/dry run, mapping kolom, cek duplikat, laporan error, rollback batch, status default **“belum diverifikasi”**.
- Pernyataan wawancara tentang impor/download masih ambigu; **konfirmasi sebelum implementasi**. Impor Excel tidak berarti boleh export Excel.

---

## 8. Alur dan state machine

### 8.1 Pemuda mandiri
```mermaid
stateDiagram-v2
    [*] --> draft: registrasi
    draft --> pending_desa: kirim
    pending_desa --> pending_kecamatan: setujui desa
    pending_kecamatan --> pending_dispora: setujui kecamatan
    pending_dispora --> approved: setujui Dispora
    pending_desa --> needs_revision: kembalikan (alasan)
    pending_kecamatan --> needs_revision: kembalikan (alasan)
    pending_dispora --> needs_revision: kembalikan (alasan)
    pending_desa --> rejected: tolak (alasan)
    pending_kecamatan --> rejected: tolak (alasan)
    pending_dispora --> rejected: tolak (alasan)
    needs_revision --> pending_desa: kirim ulang (mulai dari level awal)
```
- `needs_revision` atau `rejected` memerlukan **alasan, waktu, dan petugas**.
- Kirim ulang setelah revisi memulai pemeriksaan dari **level awal** agar perubahan tidak lolos tanpa review.
- Timeline disimpan.

### 8.2 Input operator
- Default melewati alur yang sama, **tanpa auto-approval**.
- Bila penginput adalah petugas yang akan memeriksa, tugas dialihkan ke petugas lain/Dispora sesuai aturan yang disetujui.
- Jangan mengizinkan self-approval tanpa keputusan tertulis.
- Scope dan alasan pengalihan dicatat.

### 8.3 OKP
```mermaid
stateDiagram-v2
    [*] --> draft: registrasi dan legalitas
    draft --> pending_dispora: kirim
    pending_dispora --> approved: setujui
    pending_dispora --> needs_revision: kembalikan
    pending_dispora --> rejected: tolak
    needs_revision --> pending_dispora: kirim ulang
```
- `approved` membuka input pengurus/anggota; **tidak** membuka data organisasi lain.

### 8.4 Riwayat organisasi
`draft → submitted → konfirmasi organisasi (bila dipakai) → pemeriksaan Dispora → approved / revisi`

Pembaruan riwayat tidak membuat ulang seluruh identitas pemuda terverifikasi.

### 8.5 Pembaruan data
- Simpan **revisi payload baru**, bukan menimpa baris resmi.
- Persetujuan bersifat **atomik** dan mempromosikan revisi.
- Batasi satu pengajuan aktif untuk objek dan jenis perubahan yang sama.

### 8.6 Usulan pemisahan state

| Dimensi | Nilai |
|---|---|
| `account` | pending / active / suspended |
| `submission` | draft / pending_desa / pending_kecamatan / pending_dispora / needs_revision / rejected / approved |
| `age` | eligible / archived_age |
| OKP operasional | aktif / tidak aktif (terpisah dari verifikasi) |

---

## 9. Struktur data dan relasi

### 9.1 Entitas

| Kelompok | Tabel | Isi dan catatan |
|---|---|---|
| **Akun** | `users` | username unik, `password_hash`, status, email/phone nullable, scope FK. Jangan memakai NIK sebagai username publik. Satu pengguna operasional per OKP ditegakkan constraint. |
| | `roles`, `permissions`, `user_roles` | Mendukung tindakan granular; hindari multi-role di UI awal jika belum perlu. |
| **Wilayah** | `regions_districts`, `regions_villages` | Kode resmi, nama, relasi, status. Alamat OKP luar kabupaten disimpan terpisah dari scope lokal. |
| **Pemuda** | `youths` | id internal, `user_id` nullable unique, `encrypted_nik`, `nik_fingerprint` unique, nama, `birth_date`, gender, `education_id`, `student_status`, `employment_status`, `identity_address`, `domicile_address`, `reporting_village_id`, `residency_status`, `verification_status`, `created_by`, timestamps. Age eligibility **dihitung**. |
| | `interests`, `youth_interests` | Hubungan minat jamak. |
| | `youth_achievements`, `youth_businesses` | Opsional sesuai form. |
| **Organisasi** | `organizations` | nama, jenis/bidang, alamat/kedudukan, `local_village_id` nullable, `outside_region_text`, registrasi/legalitas, `active_status`, `verification_status`, `primary_user_id` unique nullable, timestamps. |
| | `organization_periods` | `organization_id`, label periode, `start_year`/`end_year`, status. |
| | `organization_officers` | `period_id`, `youth_id` nullable, nama historis (snapshot), jabatan, sumber. Jangan menciptakan profil pemuda terverifikasi hanya dari nama pengurus. |
| | `memberships` | `youth_id`, `organization_id` nullable, `proposed_org_name` nullable, `start_year`, `end_year` nullable, jabatan, `current_flag`, `verification_status`. Cegah periode ganda identik; satu pemuda boleh banyak OKP. |
| | `organization_annual_reports` | `organization_id`, year, `reported_members_total` dan gender nullable, `last_confirmed_at`. Agregat bukan pengganti data pemuda unik. |
| **Kegiatan** | `agencies`, `activity_types`, `activities` | Instansi, jenis, nama, waktu, tempat, `organization_id` nullable, sumber, `verification_status`. |
| | `participations` | `youth_id`, `activity_id`, `evidence_document_id` nullable, status. **Unique** `youth_id + activity_id`. |
| **Dokumen** | `documents` | `owner_type/id`, `storage_key` acak, jenis, MIME, ukuran, checksum, year, `verified_at`, `retention_status`. File privat; tidak ada path publik. |
| **Workflow** | `submissions` / `revisions` | `subject_type/id`, jenis, versi, payload terstruktur, `submitted_by`, status, stage, timestamps, `current_approved_revision_id` pada objek bila perlu. Batasi data sensitif dalam payload; gunakan referensi dokumen, bukan isi file. |
| | `verification_actions` | Keputusan per level, alasan, reviewer. |
| **Pendukung** | `annual_confirmations`, `announcements`, `audit_logs`, `report_runs` | Melengkapi proses. |
| | `import_batches`, `import_errors` | Opsional (FR-15). |
| **Snapshot** | Snapshot laporan tahunan | Menyimpan definisi, waktu cut-off, hasil agregat, dan versi sumber agar dapat direproduksi. |

### 9.2 Integritas
- Semua FK, unique index, dan transaksi ditetapkan dalam **migration**.
- Validasi scope tidak hanya bergantung pada FK.
- Panggilan serentak atas NIK yang sama harus tetap menghasilkan **satu profil**.

---

## 10. Definisi statistik

| Metrik | Definisi |
|---|---|
| **Jumlah pemuda saat ini** | `COUNT DISTINCT youth.id` yang *approved*, memenuhi usia pada tanggal acuan, terbukti warga kabupaten, dan masuk scope yang diizinkan. Rekap kabupaten **tidak** menjumlahkan jumlah anggota berbagai organisasi. |
| **Persentase laki-laki/perempuan** | Jumlah pemuda unik sesuai kategori ÷ seluruh pemuda unik dalam denominator laporan × 100. Tampilkan denominator, tanggal acuan, status verifikasi, dan kategori belum lengkap bila ada. Denominator nol menghasilkan **“belum ada data”**, bukan pembagian nol. |
| **Peserta pelatihan** | Bedakan **jumlah keikutsertaan** (satu orang beberapa kegiatan) dari **jumlah orang unik**. Status anggota aktif ditentukan periode/status yang telah diverifikasi. |
| **Laporan historis** | Memerlukan snapshot tahun yang ditutup atau rekonstruksi versi; jangan menghitung tahun lalu dengan profil terbaru saja. Cut-off tahun dan tanggal penutupan ditentukan Dispora. Data arsip umur tetap dapat muncul pada laporan tahun saat ia memenuhi usia. |
| **Klaim cakupan** | Dashboard tidak mengklaim error sensus kecil atau cakupan populasi penuh hanya karena aplikasi real-time. Tidak ada nilai IPP resmi tanpa formula, sumber, dan persetujuan terpisah. |

---

## 11. Halaman dan pengalaman pengguna

### 11.1 Peta halaman per kelompok pengguna

| Kelompok | Halaman |
|---|---|
| **Publik** | Beranda ringan, pengumuman, panduan pendaftaran, login, daftar pemuda/OKP. |
| **Pemuda** | Beranda status, wizard profil, dokumen, organisasi, kegiatan, pengajuan/perbaikan, riwayat. |
| **OKP** | Status akun, profil, pengurus per periode, anggota/usulan, kegiatan, PDF, konfirmasi tahunan. |
| **Wilayah** | Dashboard scoped, daftar pemuda, input, antrean verifikasi, revisi, laporan. |
| **Dispora** | Dashboard kabupaten, antrean final/OKP/riwayat, master wilayah/jenis/instansi, akun operator, pengumuman, PDF, audit. |

### 11.2 Standar antarmuka
- Semua daftar memakai **pagination server**, pencarian sesuai scope, dan filter tersimpan.
- Badge menggunakan **teks**, bukan warna saja.
- Form: label jelas, pesan error per kolom, navigasi keyboard, *focus* terlihat, konfirmasi sebelum aksi berisiko.
- **WCAG 2.2 AA** menjadi target desain yang diuji, bukan klaim sertifikasi. [S4]
- Spesifikasi visual dan komponen lengkap ada di `DESIGN.md`.

---

## 12. Arsitektur dan kebutuhan nonfungsional

### 12.1 Arsitektur usulan
- Laravel monolit modular, MySQL, Blade + Alpine/Livewire bila diperlukan, Tailwind **atau** Bootstrap (pilih satu), generator PDF yang kompatibel dengan server.
- Pin versi stabil yang didukung saat implementasi setelah memeriksa lingkungan; jangan menaikkan versi aplikasi yang sudah ada tanpa alasan.
- Gunakan autentikasi bawaan/komponen resmi dan Policies/Gates untuk otorisasi resource. [S1]
- **Service layer:** scope resolver, youth registration, submission workflow, document access, reporting, annual snapshot.
- Gunakan database transaction dan locking untuk persetujuan, revisi, dan duplikasi. Relasi dimodelkan eksplisit dan skema dalam migrations. [S2][S3]

### 12.2 Keamanan
- HTTPS di produksi; CSRF; *session regeneration*; cookie secure/HttpOnly/SameSite; password hashing; rate limit login/registrasi; validasi server-side; **deny by default**.
- NIK dan dokumen tidak boleh masuk Git, error logs, URL, atau analytics.
- Rahasia hanya di `.env`; sediakan `.env.example` tanpa nilai produksi.

### 12.3 Upload dokumen

| Aspek | Ketentuan |
|---|---|
| Format | Whitelist JPEG / PNG / PDF |
| Validasi | Verifikasi MIME nyata |
| Ukuran | Batas konfigurabel (usulan 3 MB per file) |
| Penyimpanan | Nama acak, private storage |
| Akses | Endpoint download berotorisasi; file tidak dapat diakses hanya dengan mengetahui URL |
| Perlindungan | Cegah traversal/executable. Scan malware bila infrastruktur memungkinkan; keterbatasan didokumentasikan |

### 12.4 Retensi data
- “Simpan per tahun” dari narasumber **bukan** persetujuan menghapus otomatis setelah 12 bulan.
- Klasifikasi per tahun, kebutuhan audit/arsip, dasar pemrosesan, dan retensi harus ditetapkan **sebelum** purge.
- Data usia 31 **diarsipkan, bukan dimusnahkan**.
- Perlakuan data usia 16–17 dan dokumen KK harus ditinjau Dispora sesuai kewajibannya; developer tidak menetapkan kebijakan hukum sendiri.

### 12.5 Performa dan operasional

| Aspek | Ketentuan (usulan) |
|---|---|
| Target performa | p95 daftar/dashboard umum **≤ 3 detik** pada dataset uji 10.000 pemuda dan 20 sesi serentak, di lingkungan tercatat; bukan janji produksi. |
| Teknik | Index wilayah/status/tanggal, eager loading, cache agregat dengan invalidasi saat approval. |
| PDF besar | Diproses async bila perlu; unduhan tetap scoped. |
| Zona waktu | Asia/Jakarta untuk tampilan dan cut-off; timestamp disimpan konsisten. |
| Backup | Harian (usulan); restore diuji di staging; RPO/RTO final mengikuti hosting. |
| Scheduler/jobs | Didokumentasikan dan memiliki fallback bila shared hosting terbatas. |
| Pembaruan dashboard | Refresh/polling ringan setelah approval; websocket tidak wajib. |

---

## 13. Kriteria penerimaan dan pengujian wajib

| Kode | Area | Kriteria |
|---|---|---|
| **AT-01** | Umur | Usia 15 ditolak; 16 diterima; 30 tahun 11 bulan diterima; tepat 31 ditolak untuk pendaftaran baru. Profil lama berusia 31 tetap tersimpan dan tidak masuk jumlah aktif hari ini. |
| **AT-02** | Duplikasi NIK | NIK duplikat dari registrasi mandiri dan input operator menghasilkan satu profil; pesan publik tidak membocorkan pemilik NIK. Uji dua request bersamaan. |
| **AT-03** | Pemuda pending | Pemuda pending dapat memperbaiki pengajuan dan tidak mengakses data orang lain. Akun dan profil memakai satu keputusan, bukan persetujuan terpisah yang bertentangan. |
| **AT-04** | Isolasi wilayah | Operator desa A tidak melihat data desa B di daftar, detail, file, hitungan, pencarian, dan PDF meski mengubah URL/ID/filter. Operator kecamatan tidak mengakses kecamatan lain. |
| **AT-05** | Isolasi OKP | OKP A tidak melihat anggota/dokumen/struktur privat OKP B; pengetahuan NIK tidak cukup untuk menarik profil seseorang. Keanggotaan lintas wilayah tidak memperluas scope operator. |
| **AT-06** | Alur verifikasi | Pemuda masuk urutan desa → kecamatan → Dispora; API tidak dapat melompat tahap. Pengembalian wajib beralasan, revisi mencatat timeline. Organisasi masuk langsung Dispora. |
| **AT-07** | Koreksi data | Koreksi terhadap profil approved tidak mengganti data resmi sebelum disetujui; approval dan promotion revision atomik. Tidak ada self-approval tanpa izin eksplisit. |
| **AT-08** | Keanggotaan | Pemuda boleh tanpa OKP dan boleh dua OKP aktif; dashboard tetap menghitung satu orang. Riwayat tahun mulai/selesai serta jabatan tersimpan. |
| **AT-09** | Akun OKP | Satu akun utama OKP; pending tidak dapat mengelola anggota/pengurus operasional; pengurus periode lama tetap ada setelah periode baru. |
| **AT-10** | Dokumen | Sertifikat kegiatan/prestasi opsional; bukti identitas wajib sebelum pengajuan. Tidak ada file identitas publik, termasuk setelah export PDF. |
| **AT-11** | PDF | Laporan PDF mengikuti scope dan periode; laporan tahun lama tidak berubah setelah koreksi profil tahun baru bila sudah ditutup snapshot. Tidak ada tombol export Excel. |
| **AT-12** | Aksesibilitas dan ketahanan | Banner dapat ditutup lewat keyboard/HP; web tetap berfungsi jika tidak ada pengumuman, data, atau layanan eksternal. Uji lebar 360 px dan pembesaran teks. |
| **AT-13** | Statistik | Agregat kosong menampilkan keterangan; statistik mencantumkan sumber/denominator; tidak ada angka IPP rekaan. NIK tersamar secara default. |
| **AT-14** | Retensi dan pemulihan | Draft dan data produksi tidak dihapus otomatis oleh job retensi yang belum disahkan. Restore backup dan disable operator diuji. |
| **AT-15** | Domisili | Penolakan pendaftar beridentitas luar kabupaten dan domisili berbeda diuji setelah aturan `reporting_village_id` disahkan; kasus ambigu tidak diluluskan diam-diam. |

### Jenis pengujian
| Jenis | Cakupan |
|---|---|
| Unit tests | Umur, statistik |
| Feature tests | Workflow, scope |
| Integration tests | PDF, upload |
| UAT | Pejabat, operator, pemuda, OKP |

Simpan **hasil aktual** lulus/gagal, bukan checklist kosong.

---

## 14. Rencana pelaksanaan empat bulan

| Bulan | Fokus |
|---|---|
| **1** | Tutup keputusan penghambat; validasi formulir/wilayah; fondasi auth/RBAC; data model; satu alur pemuda–verifikasi penuh. |
| **2** | Input operator, OKP, riwayat organisasi, kegiatan, pengajuan perubahan; uji isolasi wilayah sejak awal. |
| **3** | Pemutakhiran tahunan, snapshot/rekap/PDF, pengumuman, audit, UAT awal; impor hanya setelah berkas tersedia. |
| **4** | Perbaikan UAT, keamanan, performa, restore, uji lintas role, deployment yang disetujui, pelatihan, serah terima. |

> Semua modul MUST harus selesai. LATER tidak boleh menggeser waktu untuk keamanan.

---

## 15. Keputusan yang perlu dikonfirmasi sebelum produksi

| Kode | Keputusan | Pokok yang harus diputuskan |
|---|---|---|
| **D1** | Login pemuda tanpa kontak | Format login pemuda tanpa email/telepon (username tidak boleh mengekspos NIK); prosedur klaim profil operator dan pemulihan akses. |
| **D2** | Scope domisili | Scope mengikuti domisili atau alamat bukti; penanganan perpindahan desa/kecamatan; siapa yang menyetujui. |
| **D3** | Pemeriksa final | Pejabat final dan alternatif pemeriksa untuk mencegah self-approval saat operator membuat data. |
| **D4** | Dokumen dan data anak | Dokumen wajib per umur; dasar pengumpulan; akses data anak; retensi dokumen per tahun; prosedur pemusnahan yang disahkan. |
| **D5** | OKP luar kabupaten dan pengurus lama | Status OKP luar kabupaten; batas usia pengurus lama dan konsekuensinya pada profil organisasi/periode kepengurusan. |
| **D6** | Rekap dan pelaporan | Tanggal cut-off rekap tahunan; definisi aktif/mutakhir; template PDF; format pelaporan provinsi. PDF tidak boleh dianggap tidak bisa dimodifikasi. |
| **D7** | Data awal | Data awal asli; pemetaan kolom; apakah impor benar-benar diperlukan (wawancara sempat menyamakan impor dengan download). |
| **D8** | Hosting dan operasional | Hosting/domain, kapasitas, pengelola, backup, akses deploy, kapan web mulai dipakai resmi; surat penugasan operator setelah siap operasional. |

**Aturan kerja:** AI agent boleh membuat modul dengan konfigurasi/usulan aman untuk demo, tetapi **D1–D6 harus diputuskan sebelum produksi dengan data nyata**. Catat asumsi di `docs/ASSUMPTIONS.md` dan jangan mengunci kebijakan secara diam-diam.

---

## 16. Deliverables dan definition of done

### 16.1 Deliverables
- Source code yang dapat dijalankan
- Migrations dan seeders dummy (terpisah)
- README instalasi, `.env.example`, instruksi queue/scheduler/backup
- ERD dan kamus data
- Matriks role/permission/scope
- Diagram workflow
- Daftar routes
- Panduan per role
- Format PDF
- Test suite dan hasil UAT
- Catatan asumsi dan deployment checklist

### 16.2 Definition of done
- [ ] Semua MUST berfungsi end-to-end, bukan tombol palsu.
- [ ] Tests akses lintas wilayah dan umur lulus.
- [ ] Tidak ada data pribadi/rahasia di repository.
- [ ] Tidak ada seeder admin dengan password publik di produksi.
- [ ] Pemilik menerima prototipe dan menandatangani keputusan penting.

---

## 17. Referensi teknis

| Kode | Sumber |
|---|---|
| S1 | Laravel Authorization — Policies/Gates dan middleware: https://laravel.com/framework/docs/12.x/authorization |
| S2 | Laravel Database Migrations: https://laravel.com/framework/docs/12.x/migrations |
| S3 | Laravel Eloquent Relationships: https://laravel.com/framework/docs/12.x/eloquent-relationships |
| S4 | W3C WCAG 2.2 Quick Reference: https://www.w3.org/WAI/WCAG22/quickref/ |

**Sumber kebutuhan bisnis:** dua transkrip wawancara Dispora dan klarifikasi terbaru yang diberikan Rifki dalam percakapan. Kebijakan yang belum jelas tidak diubah menjadi fakta. PRD ini adalah spesifikasi teknis usulan untuk ditinjau, bukan pengesahan kebijakan Dispora.

---

## Lampiran A. Glosarium

| Istilah | Arti |
|---|---|
| **Dispora** | Dinas Kepemudaan dan Olahraga Kabupaten Muara Enim |
| **OKP** | Organisasi Kepemudaan |
| **OPD** | Organisasi Perangkat Daerah |
| **IPP** | Indeks Pembangunan Pemuda (statistik pendukung saja; sistem tidak menghitung nilai resminya) |
| **NIK** | Nomor Induk Kependudukan (16 digit, disimpan sebagai string) |
| **KTP / KK / KIA** | Kartu Tanda Penduduk / Kartu Keluarga / Kartu Identitas Anak |
| **Dukcapil** | Dinas Kependudukan dan Pencatatan Sipil (tidak diintegrasikan pada versi pertama) |
| **Scope** | Batas wilayah, organisasi, atau kepemilikan data yang boleh diakses suatu akun |
| **Fingerprint NIK** | Hasil HMAC berkunci atas NIK ternormalisasi, untuk deteksi duplikat tanpa menyimpan NIK terbaca |
| **Snapshot** | Rekaman tetap hasil rekap tahunan beserta definisi dan waktu cut-off |
| **Self-approval** | Petugas menyetujui pengajuan yang ia buat sendiri (dilarang tanpa kebijakan eksplisit) |
| **RBAC** | Role-Based Access Control |
| **RPO / RTO** | Batas kehilangan data / batas waktu pemulihan layanan |
| **UAT** | User Acceptance Testing |

## Lampiran B. Matriks penelusuran

Pemetaan ini disusun dari isi PRD untuk memudahkan pelacakan; tidak menambah persyaratan baru.

| Kriteria uji | Modul terkait | Aturan bisnis / bagian terkait |
|---|---|---|
| AT-01 | FR-01, FR-03 | BR-01, BR-02 |
| AT-02 | FR-03, FR-04 | BR-03, bagian 9.2 |
| AT-03 | FR-01, FR-03, FR-08 | BR-02, bagian 8.1 |
| AT-04 | FR-02, FR-10, FR-11 | BR-06, bagian 5.2 |
| AT-05 | FR-05, FR-06 | BR-09, BR-10, bagian 5.3 |
| AT-06 | FR-08 | bagian 8.1, 8.3 |
| AT-07 | FR-08, FR-09 | bagian 8.2, 8.5 |
| AT-08 | FR-06, FR-10 | BR-07 |
| AT-09 | FR-05 | BR-10, bagian 8.3 |
| AT-10 | FR-03, FR-07, FR-11 | BR-04, bagian 12.3 |
| AT-11 | FR-11 | bagian 10 (laporan historis) |
| AT-12 | FR-12 | bagian 11.2 |
| AT-13 | FR-10 | bagian 10, BR-09 |
| AT-14 | FR-14 | bagian 12.4, BR-11 |
| AT-15 | FR-03 | BR-06, D2 |

## Lampiran C. Daftar risiko

Disusun dari ketentuan dan keputusan terbuka dalam PRD.

| Risiko | Dampak | Mitigasi dalam PRD |
|---|---|---|
| Kebocoran data lintas wilayah/OKP | Pelanggaran privasi data pemuda | Scope server-side, deny by default, AT-04, AT-05 |
| Paparan NIK dan dokumen identitas | Pelanggaran privasi serius | NIK terenkripsi + fingerprint, private storage, NIK tersamar, log tanpa identitas |
| Self-approval oleh petugas | Verifikasi tidak independen | Pengalihan tugas, AT-07, keputusan D3 |
| Data awal berkualitas rendah atau tidak tersedia | Impor tertunda/salah | FR-15 bersyarat: dry run, rollback, status belum diverifikasi; keputusan D7 |
| Aturan domisili/alamat ambigu | Scope operator keliru | Dua alamat terpisah + `reporting_village_id`; keputusan D2; AT-15 |
| Retensi/pemusnahan data belum ditetapkan | Penghapusan keliru atau pelanggaran | Tidak ada purge otomatis; AT-14; keputusan D4 |
| Angka statistik disalahartikan sebagai populasi penuh | Keputusan kebijakan keliru | Denominator wajib, label “dilaporkan organisasi”, tanpa skor IPP rekaan |
| Keterbatasan hosting (scheduler, queue) | Job tidak berjalan | Fallback terdokumentasi; keputusan D8 |
| Kebijakan usulan dianggap resmi | Salah klaim kepada publik/pejabat | Pemisahan CONFIRMED/PROPOSED/OPEN; catatan asumsi |
