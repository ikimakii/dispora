# PRD v2.2 — Sistem Informasi Pendataan Pemuda dan Organisasi Kepemudaan
## Portal Kepemudaan Muara Enim *(nama sementara)*

> **Cara pakai:** Salin seluruh isi blok di bawah ini ke file `PRD.md` di root repository. Dokumen ini menggabungkan PRD v2.0 (revisi penuh) dengan adendum v2.1 (Cek NIK, Dashboard per Role, Grafik) serta revisi v2.2 (Modul Prestasi Pemuda & Dashboard Dispora) menjadi satu dokumen utuh.

---

```markdown
# PRODUCT REQUIREMENTS DOCUMENT (PRD)

## Sistem Informasi Pendataan Pemuda dan Organisasi Kepemudaan
### Portal Kepemudaan Muara Enim *(nama sementara)*

| | |
|---|---|
| **Versi** | 2.2 (gabungan v2.0 + adendum v2.1 + revisi v2.2: Modul Prestasi Pemuda & Dashboard Dispora) |
| **Tanggal** | 13 November 2026 |
| **Pemilik kebutuhan** | Bidang Pengembangan Pemuda, Dinas Kepemudaan dan Olahraga (Dispora) Kabupaten Muara Enim |
| **Peruntukan** | Bahan implementasi AI coding agent dan bahan validasi Dispora |
| **Status dokumen** | Spesifikasi teknis **usulan** untuk ditinjau, bukan pengesahan kebijakan Dispora |
| **Nama dan logo resmi** | Belum diputuskan |
| **Dokumen pendamping** | `DESIGN.md` (sistem desain dan panduan antarmuka) |

> **Catatan versi 2.2.** Menggabungkan seluruh ketentuan v2.1 dengan pembaruan v2.2: (a) Pengayaan FR-03 & BR-05 sehingga pemuda dapat mencatat riwayat prestasi/penghargaan secara mandiri (judul prestasi, tingkat kompetisi: desa s/d internasional, tahun perolehan, deskripsi/penyelenggara, dan upload sertifikat opsional); (b) Pengayaan FR-18.1 dan FR-18.2 pada Dashboard Dispora dengan widget dan sorotan prestasi pemuda terverifikasi lokal (*youth achievement highlights*); (c) Penegasan skema `youth_achievements` pada bagian 9.1; (d) Penambahan kriteria pengujian AT-24 (Modul Prestasi & Dashboard Dispora) pada bagian 13; (e) Pembaruan matriks penelusuran Lampiran B. Ketentuan anti-duplikasi, perlindungan NIK, dan isolasi role tetap berlaku penuh.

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
- [Lampiran D. Whitelist field audit](#lampiran-d-whitelist-field-audit)
- [Lampiran E. Matriks transisi state akun](#lampiran-e-matriks-transisi-state-akun)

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
1. **Sebelum implementasi:** periksa repository dan dependency, laporkan rencana, identifikasi keputusan penghambat (lihat 3.3), susun backlog.
2. **Jika belum ada repository:** buat monolit modular.
3. **Implementasi:** selesaikan **satu alur vertikal penuh** sebelum memperluas modul. Alur vertikal pertama yang diwajibkan: **pemuda mandiri → verifikasi desa → kecamatan → Dispora → approved → tampil di dashboard**.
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

OKP pada PRD ini berarti **Organisasi Kepemudaan**. Cakupan OKP mencakup organisasi berbadan hukum **maupun** komunitas kepemudaan yang belum berbadan hukum, kecuali dinyatakan lain pada keputusan Dispora.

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

### 3.1 Status keputusan — sudah dikonfirmasi (CONFIRMED)

| Topik | Isi |
|---|---|
| Cakupan | Seluruh pemuda termasuk nonanggota organisasi |
| Usia | 16–30 tahun |
| Wilayah | 22 kecamatan (daftar resmi perlu diperiksa) |
| Jalur input | Input mandiri, input wilayah, dan usulan OKP |
| NIK | Wajib dan tidak boleh duplikat |
| Integrasi | Tanpa Dukcapil |
| Alur verifikasi pemuda | Desa → Kecamatan → Dispora |
| Alur verifikasi organisasi | Langsung ke Dispora |
| Akun OKP | Satu akun operator utama per OKP |
| Kemutakhiran | Pembaruan tahunan |
| Format laporan | PDF saja |
| Platform | Web responsif ringan |
| Pengumuman | Banner/pengumuman didukung |

### 3.2 Status keputusan — usulan teknis (PROPOSED, bukan kutipan pejabat)

| Topik | Usulan |
|---|---|
| Stack | Laravel + MySQL |
| Rancangan status/verifikasi | Versi (revision-based) |
| Log audit | Whitelist field (Lampiran D) |
| Mekanisme akun yang diinput operator | Tanpa pembuatan password diam-diam |
| Skema model | Bagian 9 |
| Target performa | Bagian 12.5 |
| Cek NIK | Endpoint publik dengan faktor kedua, rate limit, CAPTCHA (FR-17) |
| Dashboard per role | FR-18 |
| Grafik | FR-19, Chart.js atau ApexCharts |

### 3.3 Status keputusan — belum diputuskan (OPEN)

Dikelompokkan berdasarkan **kapan harus diputuskan** agar tidak menghambat development.

#### 3.3.1 Pemblokir fondasi (harus diputuskan **sebelum coding modul terkait**, target Bulan 1)

| Kode | Keputusan | Modul yang terblokir |
|---|---|---|
| **D1** | Format login pemuda tanpa kontak (username tidak boleh mengekspos NIK); prosedur klaim profil operator dan pemulihan akses. | FR-01, FR-03, FR-04, FR-17 |
| **D2** | Scope domisili: mengikuti domisili atau alamat bukti; penanganan perpindahan desa/kecamatan; siapa yang menyetujui. | FR-02, FR-03, FR-10 |
| **D3** | Pejabat final dan alternatif pemeriksa untuk mencegah self-approval. | FR-08 |

#### 3.3.2 Pemblokir produksi (harus diputuskan **sebelum data nyata masuk**, target Bulan 3–4)

| Kode | Keputusan | Modul yang terblokir |
|---|---|---|
| **D4** | Dokumen dan data anak: dokumen wajib per umur, dasar pengumpulan, akses data anak, retensi, prosedur pemusnahan. Termasuk retensi `nik_check_logs`. | FR-03, FR-11, FR-17, 12.4 |
| **D5** | OKP luar kabupaten dan batas usia pengurus lama. | FR-05, FR-06 |
| **D6** | Tanggal cut-off rekap tahunan; definisi aktif/mutakhir; template PDF; format pelaporan provinsi. | FR-09, FR-11, Bagian 10 |
| **D7** | Data awal asli; pemetaan kolom; apakah impor benar-benar diperlukan. | FR-15 |
| **D8** | Hosting/domain, kapasitas, pengelola, backup, akses deploy, kapan web mulai dipakai resmi. | 12.5, 14 |

**Aturan kerja:** AI agent boleh membuat modul dengan konfigurasi/usulan aman untuk demo. **D1–D3 harus diputuskan sebelum coding modul terkait**; **D4–D8 sebelum produksi dengan data nyata**. Catat asumsi di `docs/ASSUMPTIONS.md` dan jangan mengunci kebijakan secara diam-diam.

### 3.4 Prioritas implementasi

| Prioritas | Cakupan |
|---|---|
| **MUST** | Seluruh modul inti pada bagian 7 (FR-01 s/d FR-14, FR-17, FR-18, FR-19), keamanan, dan pengujian akses. |
| **SHOULD** | Impor awal yang aman (setelah contoh berkas tersedia); pengingat pembaruan di dashboard; notifikasi internal antrean (badge counter). |
| **LATER** | Peta digital, integrasi antarsistem pemerintah, layanan AI, notifikasi eksternal, multi-user per OKP, ekspor grafik sebagai gambar. |

> Tidak ada ketergantungan pada layanan LATER untuk menyelesaikan MUST.

---

## 4. Batasan dan bukan tujuan

### 4.1 Bukan tujuan produk
Sistem ini **bukan** aplikasi untuk: olahraga prestasi atlet teknis KONI, modul akuntansi/keuangan, penyaluran bantuan dana, presensi/absensi harian, penilaian skor prestasi otomatis, atau seleksi penerima otomatis.

*Catatan pencatatan prestasi:* Sistem mendukung perekaman capaian prestasi dan penghargaan kepemudaan (sains/teknologi, seni-budaya, keagamaan, kepemimpinan, wirausaha muda, maupun kompetisi kepemudaan) secara mandiri oleh pemuda untuk inventarisasi potensi daerah dan ditampilkan sebagai sorotan (*highlights*) pada Dashboard Dispora tanpa memberi nilai angka kelayakan otomatis.

### 4.2 Batasan data dan laporan
| Topik | Ketentuan |
|---|---|
| **IPP** | Tidak menghitung IPP resmi. Dashboard hanya menyediakan statistik dan data pendukung IPP; tidak menampilkan skor indeks buatan. |
| **Umur** | Tidak membaca umur dari NIK sebagai sumber kebenaran. Umur dihitung dari tanggal lahir yang dicocokkan dengan bukti. |
| **Export** | Tidak ada export Excel. |
| **Keaslian PDF** | PDF tidak diasumsikan antimanipulasi. Simpan metadata, kode laporan, dan log pembuatan. |
| **Tanda tangan/QR** | Tanda tangan elektronik resmi dan QR verifikasi publik **bukan** fitur bawaan tanpa persetujuan. |
| **Grafik** | Grafik bukan pengganti tabel resmi di PDF. Tidak ada ekspor grafik sebagai gambar di versi pertama. |

---

## 5. Pengguna, role, dan scope

### 5.1 Daftar role

| Role | Fungsi utama | Batasan penting |
|---|---|---|
| **ADMIN_DISPORA** | Manajemen operator wilayah, wilayah, organisasi, data kabupaten, verifikasi akhir, kegiatan, PDF, pengumuman, rotasi akun OKP. | Akses dokumen identitas berdasarkan **permission khusus**, bukan otomatis karena dapat membaca dashboard. |
| **VERIFIKATOR_DISPORA** | Pemeriksaan akhir pemuda dan langsung organisasi. | Tanpa hak manajemen akun jika tidak ditugaskan. Dapat digabung dengan ADMIN_DISPORA melalui permission untuk penyederhanaan. |
| **OPERATOR_KECAMATAN** | Input, melihat, memeriksa, dan melaporkan data. | Hanya dalam kecamatan penugasannya. |
| **OPERATOR_DESA** | Input, melihat, pemeriksaan awal, dan pelaporan. | Hanya desa/kelurahan penugasannya. |
| **ADMIN_OKP** | Satu akun utama untuk profil, pengurus, usulan anggota, dan kegiatan OKP sendiri. | Tidak boleh mengubah identitas utama pemuda terverifikasi; tidak boleh membaca seluruh dokumen KTP/KK anggota. |
| **PEMUDA** | Daftar, mengisi profil sendiri, bukti identitas, riwayat organisasi/kegiatan, melihat status, mengajukan koreksi. | Hanya data miliknya sendiri. |
| **PIMPINAN** *(usulan role)* | Baca ringkasan dan laporan agregat tingkat kabupaten. | Data individu dan lampiran identitas tidak dibuka secara default. |
| **PUBLIC** | Halaman masuk/daftar, cek NIK, informasi layanan, pengumuman aktif. | Tidak ada direktori pribadi, pencarian NIK publik, atau statistik individu publik. |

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
| **BR-01** | Kelayakan usia | Pendaftaran baru diterima bila umur tahun penuh **≥ 16 dan < 31** pada tanggal pengajuan; **periksa ulang saat persetujuan** — bila pada tanggal approval usia sudah ≥ 31, pengajuan **dikembalikan** (`needs_revision`) dengan alasan "usia melewati batas saat persetujuan", **bukan** otomatis ditolak, agar pemohon dapat mengajukan banding administratif. Simpan tanggal lahir, jangan simpan umur sebagai angka statis. Usia 30 tahun 11 bulan masih memenuhi syarat. Pemuda berusia 31 tidak masuk rekap pemuda aktif saat ini, tetapi riwayatnya tetap ada. |
| **BR-02** | Pemisahan status | Bedakan `active_age_eligible`, `account_status`, dan `verification_status`. Penuaan bukan alasan menghapus profil atau mengubah keputusan verifikasi lama. Umur pada laporan historis dihitung pada tanggal acuan laporan. |
| **BR-03** | NIK | NIK berupa string 16 digit; pertahankan angka nol awal. Pemeriksaan format/duplikasi **bukan** validasi Dukcapil. Gunakan *unique fingerprint* HMAC berkunci atas NIK ternormalisasi untuk deteksi duplikat; NIK asli disimpan terenkripsi. Jangan simpan NIK di log atau URL. **Endpoint cek NIK publik mengikuti FR-17**: hanya mengembalikan status generik, wajib faktor kedua (tanggal lahir), rate limit ketat, dan CAPTCHA setelah 3 percobaan. NIK tidak pernah dikembalikan, bahkan tersamar, di respons cek. |
| **BR-04** | Bukti identitas | Wajib salah satu dokumen yang diterima: KTP, KK, KIA, atau kartu pelajar (sesuai usia/kondisi narasumber). NIK tetap wajib walaupun memakai kartu pelajar. Jenis dokumen, status pemeriksaan, tahun, dan petugas tercatat. **Kartu pelajar tidak dengan sendirinya membuktikan kewarganegaraan kabupaten** — lihat BR-06 dan 6.1. |
| **BR-05** | Kolom wajib dan opsional | **Wajib:** nama, NIK, tanggal lahir, jenis kelamin, kecamatan, desa/kelurahan, pendidikan terakhir. **Opsional:** kontak. Status sekolah/kuliah dan minat tersedia; status pekerjaan, wirausaha, riwayat prestasi (`youth_achievements`), dan bukti prestasi opsional. Setiap entri prestasi yang ditambahkan wajib memuat: judul/nama prestasi, tingkat (desa, kecamatan, kabupaten, provinsi, nasional, internasional), dan tahun perolehan (≤ tahun berjalan); deskripsi kegiatan/penyelenggara dan unggah sertifikat bukti bersifat opsional. |
| **BR-06** | Warga kabupaten dan domisili | Pendataan daerah mensyaratkan bukti KTP/KK warga Kabupaten Muara Enim. Alamat tinggal berbeda tetap dapat dicatat. Penentuan scope operator bila alamat KTP berbeda dari domisili harus dikonfirmasi (D2); **jangan otomatis memberi akses dua wilayah**. Simpan keduanya terpisah beserta satu `reporting_village_id` yang telah diverifikasi. **Status residensi** didefinisikan operasional pada 6.1. |
| **BR-07** | Keanggotaan organisasi | Pemuda dapat memiliki banyak keanggotaan aktif/selesai. Catat organisasi, jabatan, tahun mulai, dan tahun selesai bila keluar. Jika data hanya menyebut tahun, jangan mengarang tanggal 1 Januari sebagai tanggal nyata. OKP tidak terdaftar boleh ditulis manual sebagai entitas usulan, bukan otomatis terverifikasi. |
| **BR-08** | Verifikasi riwayat dan kegiatan | Riwayat organisasi diperiksa Dispora; konfirmasi organisasi dimungkinkan. Operator wilayah tidak perlu memverifikasi riwayat organisasi. Keikutsertaan kegiatan diverifikasi; rute detailnya sementara langsung Dispora dan **ditandai perlu validasi**. |
| **BR-09** | Anti-duplikasi anggota | Anggota/pengurus OKP dan profil pemuda tidak boleh digandakan. Jumlah anggota agregat yang diinput terpisah diberi label **"dilaporkan organisasi"**; jangan dijumlahkan dengan jumlah individu unik atau dipakai untuk mengklaim jumlah penduduk. |
| **BR-10** | Akun dan periode OKP | OKP punya satu akun utama, disetujui Dispora sebelum input anggota/pengurus secara operasional. Profil dan struktur per periode disimpan, tidak menimpa riwayat. Aturan usia pengurus 16–30 terkonfirmasi, tetapi penanganan pengurus lama di luar usia perlu keputusan tersendiri (D5). **Rotasi `primary_user_id`** hanya oleh Dispora, tercatat di audit (lihat 6.2). |
| **BR-11** | Kemutakhiran data | Bedakan tahun data, `updated_at`, `verified_at`, dan tahun konfirmasi pembaruan. Tidak menghapus otomatis data yang belum diperbarui. Tampilkan label **"belum diperbarui"**; aturan pengeluaran dari statistik tahunan menunggu persetujuan Dispora. |
| **BR-12** | Prestasi pemuda dan dashboard Dispora | Pemuda dapat menambahkan lebih dari satu riwayat prestasi secara mandiri. Prestasi yang berasal dari pemuda yang berstatus `residency_status = verified_local` dan profil `approved` secara otomatis diagregasikan ke dalam metrik sorotan potensi daerah pada Dashboard Dispora (total capaian, sebaran per tingkat penghargaan: kabupaten/provinsi/nasional/internasional, dan daftar prestasi terbaru). Prestasi dari pemuda luar wilayah atau belum terverifikasi tidak dimasukkan dalam agregat kabupaten. |

### 6.1 Definisi operasional status residensi

`youths.residency_status` memiliki nilai:

| Nilai | Arti | Masuk denominator statistik? |
|---|---|---|
| `verified_local` | Bukti KTP/KK menunjukkan alamat di Kabupaten Muara Enim, dan telah diperiksa petugas. | **Ya** |
| `claimed_local` | Pemohon menyatakan warga lokal, tetapi bukti belum diperiksa atau hanya kartu pelajar. | **Tidak** (ditampilkan terpisah sebagai "belum terverifikasi residensi") |
| `outside_region` | Bukti menunjukkan alamat di luar Kabupaten Muara Enim. | **Tidak** (dicatat sebagai afiliasi, lihat 5.3) |
| `pending_review` | Sedang dalam pemeriksaan. | **Tidak** |

**Aturan:** `residency_status` berubah menjadi `verified_local` **hanya** setelah petugas memeriksa bukti KTP/KK dan menandai di antrean verifikasi. Kartu pelajar **tidak** dapat menaikkan status ke `verified_local` tanpa bukti KTP/KK tambahan.

### 6.2 Rotasi akun utama OKP

- `organizations.primary_user_id` hanya dapat diubah oleh **ADMIN_DISPORA**.
- Setiap perubahan tercatat di `audit_logs` dengan `action = org_primary_user_rotated`, `old_user_id`, `new_user_id`, `reason_code`, `actor_user_id`.
- Multi-user per OKP **ditunda ke LATER**; pada versi pertama, satu OKP = satu akun utama.
- Jika akun utama hilang akses, prosedur pemulihan mengikuti D1 (reset via admin terverifikasi).

---

## 7. Modul dan kebutuhan fungsional

Semua modul FR-01 sampai FR-14 dan FR-17 sampai FR-19 berprioritas **MUST**. FR-15 dan FR-16 berprioritas **SHOULD** dengan komponen badge counter berprioritas **MUST**.

### FR-01 Autentikasi `MUST`
- Login/logout, registrasi pemuda dan OKP, status pending, *rate limiting*, sesi aman.
- Pemuda/OKP berstatus pending boleh masuk **halaman terbatas** untuk melengkapi data, merevisi, dan memantau pengajuan. Mereka tidak mengakses dashboard operasional sebelum persetujuan.
- Keputusan akun dan profil pemuda adalah **satu workflow**: `users.status` berubah menjadi `active` **hanya** ketika `submissions.status = approved` (lihat Lampiran E).
- **Kebijakan sesi:** sesi operator dengan akses dokumen identitas memiliki idle timeout **30 menit** (konfigurabel); sesi pemuda **2 jam**. Regenerasi session ID saat login dan saat perubahan privilege.
- **Login pemuda tanpa kontak** mengikuti D1. Sampai D1 diputuskan, implementasi demo boleh memakai username + password yang dibuatkan admin, dengan label jelas di UI bahwa ini konfigurasi demo.

### FR-02 Akun wilayah `MUST`
- Dispora membuat/menonaktifkan operator desa dan kecamatan serta menetapkan scope; perubahan penugasan terekam.
- Role tidak dapat dipilih sendiri pada registrasi publik.
- Reset akun tanpa kontak melalui prosedur admin terverifikasi; pesan error tidak membocorkan identitas.

### FR-03 Profil pemuda `MUST`
- Wizard ringan: **identitas → wilayah/dokumen → pendidikan/minat → prestasi/organisasi/kegiatan → review/kirim**.
- Simpan draft; validasi di server.
- Dokumen wajib sebelum *submit*, bukan saat menyimpan draft.
- Tampilkan progres dan alasan revisi.
- **Pencatatan Prestasi Pemuda:**
  - Pemuda dapat menambahkan satu atau lebih rekaman riwayat prestasi (`youth_achievements`) secara mandiri melalui form dinamis.
  - Atribut prestasi mencakup: **judul/nama kejuaraan atau penghargaan** (maksimal 200 karakter, wajib jika entri dibuat), **tingkat penghargaan** (dropdown: desa/kelurahan, kecamatan, kabupaten, provinsi, nasional, internasional), **tahun perolehan** (format 4 digit, validasi integer $\le$ tahun berjalan), dan **deskripsi/keterangan penyelenggara** (teks opsional).
  - Pemuda dapat melampirkan berkas sertifikat/piagam bukti pendukung opsional dengan format yang diizinkan (PDF/JPEG/PNG) dan tervalidasi magic bytes sesuai Bagian 12.3.
  - Pemuda dapat mengelola (tambah, perbarui, hapus) daftar prestasinya melalui profil mandiri dan saat mengajukan pemutakhiran tahunan (FR-09).
- **Draft lokal:** wizard menyimpan draft di `localStorage` (tanpa NIK/dokumen) dan menyinkronkan saat koneksi tersedia, untuk mengakomodasi koneksi lambat di desa.

### FR-04 Input operator `MUST`
- Operator dapat membuat profil tanpa memaksa email/telepon pemuda.
- Bedakan **record pemuda** dari **akun login**. Jangan membuat akun/password diam-diam.
- Klaim akun mandiri atas profil yang sudah ada memerlukan prosedur identitas oleh petugas dan audit, **bukan** membuat profil kedua.
- **Pengajuan yang dibuat operator tidak boleh disetujui oleh operator yang sama** (self-approval dilarang); tugas dialihkan ke petugas lain/Dispora (lihat D3).

### FR-05 OKP `MUST`
- Registrasi dengan legalitas; draf sebelum disetujui.
- Setelah aktif: kelola profil, periode pengurus, usulan keanggotaan, kegiatan, dan PDF profil.
- OKP luar kabupaten boleh dicatat sebagai afiliasi; persetujuan sebagai OKP binaan kabupaten tidak otomatis diberikan.
- Rotasi akun utama mengikuti 6.2.

### FR-06 Riwayat organisasi `MUST`
- Tambah banyak organisasi, periode, jabatan, dan status; konfirmasi organisasi/Dispora.
- Histori tetap ada setelah keluar.
- Koreksi data yang sudah disetujui melalui pengajuan perubahan.

### FR-07 Kegiatan `MUST`
- Katalog kegiatan/pelatihan; jenis termasuk kewirausahaan dan kepemimpinan; instansi Dispora/OPD lain; tanggal, lokasi, penyelenggara.
- Pemuda dapat mengusulkan kegiatan masa lalu; lampiran sertifikat opsional.
- Relasi peserta **unik** per pemuda–kegiatan. Nama kegiatan manual tidak langsung menjadi kegiatan resmi.
- **State machine kegiatan** didefinisikan pada 8.6 (usulan → verifikasi → resmi/ditolak; kegiatan resmi yang dibatalkan ditandai `cancelled` dan tidak masuk statistik).

### FR-08 Verifikasi `MUST`
- Antrean per role/scope; cek isian/dokumen; **setujui / kembalikan / tolak** dengan alasan; timeline.
- Data resmi terpisah dari versi yang diajukan.
- Tidak dapat melewati level atau menyetujui sendiri pengajuan yang dibuatnya tanpa kebijakan eksplisit.
- **Batas pengajuan ulang:** setelah pengajuan berstatus `rejected` final, pemohon hanya dapat mengajukan **satu** pengajuan baru untuk objek dan jenis perubahan yang sama dalam 30 hari, kecuali ADMIN_DISPORA membuka blokir. Status `closed` dicatat.

### FR-09 Pemutakhiran `MUST`
- Konfirmasi data tahunan pemuda/OKP; indikator sudah/belum update; catatan revisi; riwayat versi.
- Perubahan material dikirim ulang; versi lama tetap menjadi versi resmi sampai perubahan disetujui.
- Pengingat pembaruan di dashboard berprioritas `SHOULD`.

### FR-10 Dashboard `MUST`
- Menampilkan: total pemuda unik yang memenuhi umur dan terverifikasi (**termasuk `residency_status = verified_local`**), gender, wilayah, usia, pendidikan, keanggotaan, jenis pelatihan, OKP aktif, status verifikasi.
- Filter tahun / tanggal acuan / scope.
- Bila tidak ada data, tampil **"belum ada data"**, bukan angka demonstrasi.
- **Statistik residensi:** tampilkan jumlah `claimed_local` dan `pending_review` secara terpisah, bukan digabung ke total utama.
- **Dashboard per role** mengikuti FR-18.

### FR-11 PDF `MUST`
- Jenis laporan: rekap pemuda per wilayah, jenis kelamin, usia, pendidikan; profil OKP dan pengurus per periode, jumlah anggota; kegiatan dan peserta agregat.
- Filter role/scope di sisi server.
- Mencantumkan: kode laporan, waktu cetak, periode, kriteria, sumber, status data, dan **definisi residensi** yang dipakai.
- Data individu hanya sesuai permission; NIK **tersamar secara default**.

### FR-12 Pengumuman `MUST`
- Admin mengisi judul, isi aman, jadwal tayang, banner/modal opsional.
- Modal dapat ditutup dan tidak berulang terus selama sesi; tidak menutup akses wajib.
- Tidak ada fitur absensi tersirat.

### FR-13 Master wilayah `MUST`
- Kode resmi kecamatan/desa dengan relasi valid.
- Daftar 22 kecamatan diisi setelah sumber resmi tersedia. **Jangan** mengarang seeder wilayah produksi.

### FR-14 Audit `MUST`
- Tercatat: input, perubahan, pengajuan, keputusan, perubahan role/scope, akses dokumen, PDF, pengarsipan/penghapusan, rotasi akun utama OKP.
- Log **tanpa** isi identitas atau dokumen. Field yang diizinkan mengikuti **Lampiran D**.
- **Setiap akses file dokumen identitas** (view/download) dicatat sebagai entri audit terpisah dengan `document_id` (bukan nama file asli).

### FR-15 Impor awal bersyarat `SHOULD`
- Berlaku jika data lama diserahkan.
- Fitur: preview/dry run, mapping kolom, cek duplikat, laporan error, rollback batch, status default **"belum diverifikasi"**.
- Pernyataan wawancara tentang impor/download masih ambigu; **konfirmasi sebelum implementasi** (D7). Impor Excel tidak berarti boleh export Excel.

### FR-16 Notifikasi internal `SHOULD` (badge counter `MUST`)
- Badge counter pada menu antrean verifikasi menunjukkan jumlah pengajuan `pending_*` dalam scope pengguna.
- Refresh ringan setelah approval (polling atau reload on focus); websocket tidak wajib.
- Notifikasi eksternal (email/WA) **bukan** fitur versi pertama.

### FR-17 Cek NIK Pra-Registrasi & Deteksi Otomatis `MUST`

#### FR-17.1 Latar belakang
Pengguna perlu tahu **sebelum** mengisi wizard panjang apakah NIK-nya sudah terdaftar. Ini mengurangi frustrasi dan duplikasi. Namun endpoint publik yang mengecek NIK adalah **vektor enumerasi** yang serius — harus dirancang hati-hati.

#### FR-17.2 Perilaku

| Skenario | Perilaku |
|---|---|
| **Sebelum daftar** — pengguna membuka halaman "Cek NIK" | Form input NIK (16 digit) + tanggal lahir (faktor kedua). Sistem mengembalikan **status generik**, bukan data pribadi. |
| **Saat mengisi wizard** — pengguna mengetik NIK di field identitas | Setelah blur / debounce 800 ms, sistem memanggil endpoint cek. Jika NIK sudah terdaftar, tampilkan **inline notice** dan tawarkan jalur "Klaim profil" (jika pemilik) atau "Hubungi Dispora" (jika bukan). |
| **Saat input operator** — operator memasukkan NIK | Sama seperti wizard, tetapi operator mendapat info tambahan **sesuai permission**: apakah NIK sudah ada di scope-nya, dan tautan ke profil (jika dalam scope). |

#### FR-17.3 Status respons endpoint cek NIK

Endpoint **tidak boleh** mengembalikan data pribadi apa pun. Hanya salah satu dari status berikut:

| Status | Arti | Pesan UI |
|---|---|---|
| `not_found` | NIK belum terdaftar | "NIK belum terdaftar. Silakan lanjutkan pendaftaran." |
| `registered_unclaimed` | Terdaftar, belum ada akun login | "NIK sudah terdata. Ajukan klaim profil dengan menghubungi Dispora." |
| `registered_claimed` | Terdaftar dan sudah punya akun | "NIK sudah terdaftar dan memiliki akun. Gunakan menu masuk atau pemulihan akses." |
| `registered_pending` | Terdaftar, pengajuan sedang diproses | "NIK sudah terdaftar dan sedang dalam proses verifikasi." |
| `registered_age_archived` | Terdaftar tetapi sudah diarsipkan karena usia | "NIK tercatat sebagai data arsip. Hubungi Dispora untuk informasi lebih lanjut." |
| `invalid_format` | Format NIK tidak valid | "NIK harus 16 digit angka." |
| `rate_limited` | Terlalu banyak percobaan | "Terlalu banyak percobaan. Coba lagi dalam X menit." |

**Aturan wajib:**
- **Tidak ada** nama, tanggal lahir, alamat, desa, atau status verifikasi detail yang dikembalikan.
- **Faktor kedua wajib**: NIK + tanggal lahir harus cocok. Jika NIK ada tetapi tanggal lahir tidak cocok, kembalikan `not_found` (jangan bocorkan bahwa NIK ada).
- Respons seragam dalam waktu: delay minimal 300 ms untuk mengurangi timing attack.

#### FR-17.4 Rate limit & anti-enumerasi (WAJIB)

| Aspek | Ketentuan |
|---|---|
| Rate limit per IP | Maksimal **5 percobaan / 15 menit**; setelah itu `429` dengan retry-after. |
| Rate limit per NIK | Maksimal **3 percobaan / jam** per NIK (hash-based counter, bukan NIK plaintext). |
| CAPTCHA | **Wajib** pada percobaan ke-3 dan seterusnya (turnstile/hCaptcha — bukan layanan AI). |
| Logging | Setiap panggilan dicatat di `nik_check_logs` (lihat 9.1) **tanpa NIK plaintext**; hanya fingerprint hash dan hasil status. |
| Alert | Jika dalam 1 jam ada > 50 panggilan `not_found` dari IP yang sama → tandai untuk review admin. |

#### FR-17.5 Integrasi dengan alur klaim

Jika hasil `registered_unclaimed` dan pengguna ingin mengklaim:
1. Pengguna mengisi form klaim (NIK + tanggal lahir + dokumen identitas).
2. Sistem membuat **tiket klaim** (bukan profil baru), masuk antrean Dispora.
3. Dispora memverifikasi identitas, lalu menautkan akun login ke profil yang sudah ada.
4. **Tidak boleh** membuat profil kedua (BR-03, AT-02).

Jika hasil `registered_claimed`, arahkan ke alur pemulihan akses (D1).

### FR-18 Dashboard per Role `MUST`

Dashboard **tidak boleh** seragam. Setiap role melihat widget yang relevan dengan tugasnya, dan **hanya** data dalam scope-nya.

#### FR-18.1 Komposisi widget per role

| Role | Widget wajib | Widget opsional (SHOULD) | Data yang **tidak** boleh tampil |
|---|---|---|---|
| **PEMUDA** | Status pengajuan (timeline), kelengkapan profil (%), pengingat pembaruan tahunan, kegiatan yang diikuti, status keanggotaan OKP, daftar riwayat prestasi pribadi | Rekomendasi kegiatan mendatang | Data pemuda lain, agregat wilayah |
| **ADMIN_OKP** | Status verifikasi OKP, jumlah pengurus per periode, jumlah usulan anggota (pending/approved), kegiatan OKP, konfirmasi tahunan | Grafik pertumbuhan anggota yang dilaporkan | Data pemuda di luar OKP-nya, dokumen KTP/KK anggota |
| **OPERATOR_DESA** | Antrean verifikasi desa (badge), jumlah pemuda terverifikasi desa, progres input bulan ini, daftar revisi | Grafik gender & usia desa | Data desa lain, data OKP pusat |
| **OPERATOR_KECAMATAN** | Antrean verifikasi kecamatan, agregat per desa dalam kecamatan, progres, daftar revisi | Grafik tren bulanan kecamatan | Data kecamatan lain |
| **VERIFIKATOR_DISPORA** | Antrean final pemuda, antrean OKP, antrean riwayat, antrean kegiatan | Grafik beban antrean per hari | Data di luar scope verifikasi |
| **ADMIN_DISPORA** | Semua antrean, total pemuda unik, cakupan residensi, **Sorotan Prestasi Pemuda Kabupaten** (total prestasi, rincian per tingkat kompetisi, daftar prestasi terbaru pemuda terverifikasi lokal), aktivitas operator, log audit terbaru, pengumuman aktif | Semua grafik kabupaten (termasuk sebaran tingkat prestasi) | NIK penuh, dokumen identitas (kecuali permission khusus) |
| **PIMPINAN** | Ringkasan agregat kabupaten (kartu angka + grafik tren), ringkasan prestasi pemuda daerah, status verifikasi keseluruhan, cakupan per kecamatan | Ekspor PDF ringkasan | Data individu, lampiran identitas |

#### FR-18.2 Prinsip dashboard
- **Scope-first**: setiap query dashboard melewati scope resolver yang sama dengan daftar/PDF. Tidak ada query "global" yang tidak melalui policy.
- **"Belum ada data"**: jika widget tidak punya data, tampilkan placeholder informatif — **bukan** angka nol yang menyesatkan atau data dummy.
- **Sorotan Prestasi Pemuda (Dispora)**: widget prestasi pada Dashboard Dispora mengagregasi data pemuda dengan kriteria ketat: hanya dari pemuda dengan `residency_status = verified_local` dan `verification_status = approved`. Menampilkan total capaian, breakdown per tingkat (kabupaten/provinsi/nasional/internasional), dan daftar prestasi terbaru untuk pemantauan potensi talenta daerah.
- **Drill-down**: setiap kartu/grafik harus bisa diklik menuju daftar terfilter (dengan scope yang sama). Ini memudahkan verifikasi bahwa angka dashboard konsisten dengan daftar.
- **Refresh ringan**: polling 30–60 detik untuk badge antrean; grafik berat di-cache dengan invalidasi saat approval.
- **Mobile-first**: kartu ditumpuk vertikal di 360 px; grafik dapat di-scroll horizontal atau diubah ke tampilan tabel.

### FR-19 Visualisasi Grafik `MUST`

Grafik adalah fitur yang paling mudah menyesatkan. Berikut ketentuan yang harus dipatuhi.

#### FR-19.1 Jenis grafik yang diizinkan

| Tujuan | Jenis grafik | Catatan |
|---|---|---|
| Komposisi gender | Donut / bar horizontal | Sertakan angka absolut + persentase |
| Distribusi usia | Bar chart (bin 5 tahun) | Sumbu Y mulai dari 0 |
| Sebaran per kecamatan/desa | Bar chart horizontal (diurutkan) | Maksimal 22 kecamatan; desa di-paginate |
| Tren pendaftaran/verifikasi | Line chart bulanan | Tampilkan tahun acuan |
| Pendidikan terakhir | Bar chart | Kategori "belum diisi" ditampilkan terpisah |
| Status verifikasi | Stacked bar | Warna + label teks |
| Keikutsertaan kegiatan | Bar chart per jenis | Bedakan "keikutsertaan" vs "orang unik" (Bagian 10) |
| Sebaran tingkat prestasi | Bar horizontal / Donut | Agregasi prestasi pemuda terverifikasi lokal per tingkat (kabupaten, provinsi, nasional, internasional) |

#### FR-19.2 Aturan anti-misleading (WAJIB)

| Aturan | Alasan |
|---|---|
| **Sumbu Y selalu mulai dari 0** untuk bar chart | Memotong sumbu Y membuat perbedaan kecil terlihat dramatis. |
| **Denominator selalu ditampilkan** di tooltip dan caption | Sesuai Bagian 10. |
| **Kategori "belum diisi" / "belum terverifikasi" ditampilkan**, bukan disembunyikan | Menghindari klaim cakupan berlebih. |
| **Tidak ada pie chart > 5 kategori** | Sulit dibaca; gunakan bar. |
| **Tidak ada grafik 3D atau efek dekoratif** | Mengurangi akurasi persepsi. |
| **Periode acuan eksplisit** di judul/caption (mis. "per 31 Des 2026"). | Mencegah interpretasi salah. |
| **Data historis memakai snapshot**, bukan data terkini (Bagian 10). | Konsistensi laporan. |
| **Warna tidak boleh menjadi satu-satunya pembeda**; gunakan pola/teks. | Aksesibilitas. |
| **Grafik harus punya alternatif tabel** (toggle "Lihat tabel" atau `<table>` tersembunyi untuk screen reader). | WCAG 2.2 AA. |

#### FR-19.3 Aksesibilitas grafik
- Setiap grafik memiliki `aria-label` yang merangkum isi (mis. "Grafik distribusi usia pemuda terverifikasi, total 1.234 orang").
- Data grafik tersedia dalam `<table>` alternatif atau tombol "Lihat tabel".
- Kontras warna memenuhi WCAG 2.2 AA (≥ 4.5:1 untuk teks, ≥ 3:1 untuk elemen grafis).
- Navigasi keyboard: grafik dapat difokuskan, dan tabel alternatif dapat dibuka via keyboard.

#### FR-19.4 Library dan performa

| Aspek | Ketentuan |
|---|---|
| Library | Chart.js atau ApexCharts (pilih satu, pin versi, tanpa dependensi AI). |
| Render | Server-side aggregation + client-side render; data grafik di-cache (TTL 5 menit) dan di-invalidasi saat approval. |
| Ukuran | Bundle grafik ≤ 100 KB gzipped (lazy-load hanya di halaman dashboard). |
| Data volume | Agregasi dilakukan di DB (GROUP BY), bukan di client. |
| Export | Grafik **tidak** diekspor sebagai gambar di versi pertama; PDF laporan tetap memakai tabel (FR-11). |

#### FR-19.5 Batasan eksplisit
- Grafik **tidak** menampilkan data individu.
- Grafik **tidak** menggantikan tabel resmi di PDF.
- Grafik **tidak** menghitung IPP atau skor indeks apa pun.
- Grafik **tidak** menampilkan NIK (bahkan tersamar) di tooltip.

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
    rejected --> closed: final (batas pengajuan ulang 30 hari)
    closed --> [*]
    approved --> [*]
```
- `needs_revision` atau `rejected` memerlukan **alasan, waktu, dan petugas**.
- Kirim ulang setelah revisi memulai pemeriksaan dari **level awal** agar perubahan tidak lolos tanpa review.
- Timeline disimpan.
- **Kasus tepi usia:** jika saat approval ditemukan usia ≥ 31, pengajuan dikembalikan (`needs_revision`) dengan alasan eksplisit (BR-01), bukan `rejected` otomatis.

### 8.2 Input operator
- Default melewati alur yang sama, **tanpa auto-approval**.
- Bila penginput adalah petugas yang akan memeriksa, tugas dialihkan ke petugas lain/Dispora sesuai aturan yang disetujui (D3).
- Jangan mengizinkan self-approval tanpa keputusan tertulis.
- Scope dan alasan pengalihan dicatat.
- **Restart setelah revisi untuk input operator** mengikuti aturan yang sama dengan 8.1 (level awal), kecuali Dispora menetapkan aturan berbeda (dicatat sebagai asumsi di `docs/ASSUMPTIONS.md`).

### 8.3 OKP
```mermaid
stateDiagram-v2
    [*] --> draft: registrasi dan legalitas
    draft --> pending_dispora: kirim
    pending_dispora --> approved: setujui
    pending_dispora --> needs_revision: kembalikan
    pending_dispora --> rejected: tolak
    needs_revision --> pending_dispora: kirim ulang
    approved --> [*]
    rejected --> [*]
```
- `approved` membuka input pengurus/anggota; **tidak** membuka data organisasi lain.

### 8.4 Riwayat organisasi
`draft → submitted → konfirmasi organisasi (bila dipakai) → pemeriksaan Dispora → approved / needs_revision / rejected`

Pembaruan riwayat tidak membuat ulang seluruh identitas pemuda terverifikasi.

### 8.5 Pembaruan data
- Simpan **revisi payload baru**, bukan menimpa baris resmi.
- Persetujuan bersifat **atomik** dan mempromosikan revisi.
- Batasi satu pengajuan aktif untuk objek dan jenis perubahan yang sama.
- **Penolakan final** mengikuti batas pengajuan ulang FR-08.

### 8.6 Kegiatan
```mermaid
stateDiagram-v2
    [*] --> proposed: usulan pemuda/OKP/operator
    proposed --> verified: verifikasi Dispora
    proposed --> rejected: tolak (alasan)
    proposed --> needs_revision: kembalikan
    needs_revision --> proposed: kirim ulang
    verified --> official: kegiatan resmi
    official --> cancelled: dibatalkan
    official --> [*]
    cancelled --> [*]
```
- Hanya `official` yang masuk katalog resmi dan statistik.
- `cancelled` tetap tersimpan untuk audit, tetapi tidak masuk hitungan peserta.

### 8.7 Usulan pemisahan state

| Dimensi | Nilai |
|---|---|
| `account` | pending / active / suspended |
| `submission` | draft / pending_desa / pending_kecamatan / pending_dispora / needs_revision / rejected / closed / approved |
| `age` | eligible / archived_age |
| `residency` | pending_review / claimed_local / verified_local / outside_region |
| OKP operasional | aktif / tidak aktif (terpisah dari verifikasi) |
| Kegiatan | proposed / needs_revision / rejected / verified / official / cancelled |

Matriks transisi `account` ada di **Lampiran E**.

---

## 9. Struktur data dan relasi

### 9.1 Entitas

#### 9.1.1 Skema kolom (ringkas)

| Tabel | Kolom utama |
|---|---|
| `users` | id, username (unique), password_hash, status, email/phone nullable, scope_type, scope_id, primary_organization_id nullable, timestamps |
| `roles`, `permissions`, `user_roles` | id, name, pivot |
| `regions_districts` | id, code (unique), name, status |
| `regions_villages` | id, district_id, code (unique), name, status |
| `youths` | id, user_id nullable unique, encrypted_nik, nik_fingerprint unique, name, birth_date, gender, education_id, student_status, employment_status, identity_address, domicile_address, reporting_village_id, residency_status, verification_status, created_by, timestamps |
| `interests`, `youth_interests` | id, name; pivot youth_id, interest_id |
| `youth_achievements` | id, youth_id, title, level, year, description, timestamps |
| `youth_businesses` | id, youth_id, business_name, type, description, established_year, timestamps |
| `organizations` | id, name, type, address, local_village_id nullable, outside_region_text nullable, legality_number, active_status, verification_status, primary_user_id unique nullable, timestamps |
| `organization_periods` | id, organization_id, label, start_year, end_year, status |
| `organization_officers` | id, period_id, youth_id nullable, historical_name, position, source |
| `memberships` | id, youth_id, organization_id nullable, proposed_org_name nullable, start_year, end_year nullable, position, current_flag, verification_status |
| `organization_annual_reports` | id, organization_id, year, reported_members_total nullable, reported_members_male nullable, reported_members_female nullable, last_confirmed_at |
| `agencies`, `activity_types`, `activities` | id, name, …; activities: name, start_at, end_at, location, organization_id nullable, source, verification_status, cancelled_at nullable |
| `participations` | id, youth_id, activity_id, evidence_document_id nullable, status; unique (youth_id, activity_id) |
| `documents` | id, owner_type, owner_id, storage_key, kind, mime, size, checksum, year, verified_at, retention_status |
| `submissions` | id, subject_type, subject_id, kind, version, payload, submitted_by, status, stage, timestamps, current_approved_revision_id nullable |
| `verification_actions` | id, submission_id, level, action, reason_code, reason_text, reviewer_id, created_at |
| `annual_confirmations` | id, subject_type, subject_id, year, confirmed_at, confirmed_by |
| `announcements` | id, title, body, starts_at, ends_at, banner_enabled |
| `audit_logs` | lihat Lampiran D |
| `report_runs` | id, code, generated_by, criteria, period, created_at, storage_key |
| `import_batches`, `import_errors` | opsional (FR-15) |
| `annual_snapshots` | id, year, definition_version, cut_off_at, payload_checksum, created_at |
| `nik_check_logs` | id, nik_fingerprint_hash, result_status, ip_hash, user_agent_hash nullable, created_at (lihat 9.1.3) |
| `claim_requests` | id, youth_id, requested_by, status, documents_id nullable, reviewed_by, reviewed_at, timestamps (untuk FR-17.5) |

#### 9.1.2 Aturan bisnis per tabel (dipisah dari skema)

| Tabel | Aturan |
|---|---|
| `users` | `username` tidak boleh NIK. `primary_organization_id` unik per organisasi (ditegakkan constraint). |
| `youths` | `nik_fingerprint` unik; `encrypted_nik` tidak pernah dikembalikan di API list. Age eligibility dihitung, bukan disimpan. |
| `organizations` | `primary_user_id` unik nullable; rotasi via 6.2. |
| `youth_achievements` | Relasi cascade ke `youths.id`. `title` wajib ($\le 200$ karakter); `level` tervalidasi pilihan resmi; `year` $\le$ tahun berjalan. Diagregasikan ke Dashboard Dispora hanya jika profil pemuda `approved` dan residensi `verified_local`. |
| `memberships` | Cegah periode ganda identik; satu pemuda boleh banyak OKP. |
| `participations` | Unique (youth_id, activity_id); hanya status `verified` masuk statistik peserta. |
| `documents` | File privat; `storage_key` acak; akses via endpoint berotorisasi; setiap akses dicatat (FR-14). |
| `submissions` | Satu pengajuan aktif per (subject, kind); payload menyimpan referensi dokumen, bukan isi file. |
| `annual_snapshots` | Tidak dapat diubah setelah `cut_off_at`; laporan historis memakai snapshot. |
| `nik_check_logs` | Tidak menyimpan NIK, tanggal lahir, atau data pribadi. Retensi 90 hari (konfigurabel), dihapus oleh job yang disahkan (D4). |
| `claim_requests` | Satu tiket klaim aktif per youth_id; verifikasi oleh Dispora; tidak membuat profil baru. |

#### 9.1.3 Skema `nik_check_logs`

| Kolom | Keterangan |
|---|---|
| `id` | PK |
| `nik_fingerprint_hash` | Hash dari fingerprint NIK (bukan NIK) |
| `result_status` | Salah satu status di FR-17.3 |
| `ip_hash` | Hash IP pemanggil |
| `user_agent_hash` | Hash UA (opsional) |
| `created_at` | UTC |

**Aturan:** tabel ini **tidak** menyimpan NIK, tanggal lahir, atau data pribadi. Tabel ini **bukan** audit log utama; audit log tetap di `audit_logs`.

### 9.2 Integritas
- Semua FK, unique index, dan transaksi ditetapkan dalam **migration**.
- Validasi scope tidak hanya bergantung pada FK.
- Panggilan serentak atas NIK yang sama harus tetap menghasilkan **satu profil** (uji AT-02).
- Approval dan promosi revisi menggunakan transaksi + row lock (`SELECT ... FOR UPDATE`) untuk mencegah race condition.

---

## 10. Definisi statistik

| Metrik | Definisi |
|---|---|
| **Jumlah pemuda saat ini** | `COUNT DISTINCT youth.id` yang `verification_status = approved`, memenuhi usia pada tanggal acuan, `residency_status = verified_local`, dan masuk scope yang diizinkan. Rekap kabupaten **tidak** menjumlahkan jumlah anggota berbagai organisasi. `claimed_local` dan `pending_review` dilaporkan terpisah. |
| **Persentase laki-laki/perempuan** | Jumlah pemuda unik sesuai kategori ÷ seluruh pemuda unik dalam denominator laporan × 100. Tampilkan denominator, tanggal acuan, status verifikasi, dan kategori belum lengkap bila ada. Denominator nol menghasilkan **"belum ada data"**, bukan pembagian nol. |
| **Peserta pelatihan** | Hanya `participations.status = verified` pada `activities.status = official`. Bedakan **jumlah keikutsertaan** (satu orang beberapa kegiatan) dari **jumlah orang unik**. Kegiatan `cancelled` tidak dihitung. |
| **Laporan historis** | Memerlukan snapshot tahun yang ditutup (`annual_snapshots`) atau rekonstruksi versi; jangan menghitung tahun lalu dengan profil terbaru saja. Cut-off tahun dan tanggal penutupan ditentukan Dispora (D6). Data arsip umur tetap dapat muncul pada laporan tahun saat ia memenuhi usia. |
| **Klaim cakupan** | Dashboard tidak mengklaim error sensus kecil atau cakupan populasi penuh hanya karena aplikasi real-time. Tidak ada nilai IPP resmi tanpa formula, sumber, dan persetujuan terpisah. |

---

## 11. Halaman dan pengalaman pengguna

### 11.1 Peta halaman per kelompok pengguna

| Kelompok | Halaman |
|---|---|
| **Publik** | Beranda ringan, pengumuman, panduan pendaftaran, **cek NIK (`/cek-nik`)**, login, daftar pemuda/OKP. |
| **Pemuda** | Dashboard personal (FR-18), status pengajuan, wizard profil (identitas, domisili, pendidikan, prestasi & wirausaha, organisasi, kegiatan), kelola prestasi pribadi, dokumen, pengajuan/perbaikan, riwayat. |
| **OKP** | Dashboard OKP, status akun, profil, pengurus per periode, anggota/usulan, kegiatan, PDF, konfirmasi tahunan. |
| **Wilayah** | Dashboard scoped dengan grafik (FR-18, FR-19), daftar pemuda, input, antrean verifikasi (dengan badge counter), revisi, laporan. |
| **Dispora** | Dashboard kabupaten dengan grafik & widget sorotan prestasi pemuda terverifikasi, antrean final/OKP/riwayat, master wilayah/jenis/instansi, akun operator, pengumuman, PDF, audit, rotasi akun OKP, review tiket klaim. |

### 11.2 Standar antarmuka
- Semua daftar memakai **pagination server**, pencarian sesuai scope, dan filter tersimpan.
- **Spesifikasi pencarian:** field yang dapat dicari adalah **nama** (parsial, case-insensitive), **desa/kecamatan** (dropdown), **status verifikasi**, **tahun**. **NIK tidak dapat dicari penuh** oleh role apa pun melalui UI; pencarian NIK hanya via fingerprint exact-match untuk deteksi duplikat saat input (lihat FR-17). Operator tidak dapat melakukan enumerasi NIK.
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
- **Service layer:** scope resolver, youth registration, submission workflow, document access, reporting, annual snapshot, nik check service, dashboard aggregator, chart data provider.
- Gunakan database transaction dan locking untuk persetujuan, revisi, dan duplikasi. Relasi dimodelkan eksplisit dan skema dalam migrations. [S2][S3]
- **API versioning:** semua endpoint (termasuk yang dipakai internal) di-prefix `/api/v1` sejak awal untuk mencegah breaking change liar di masa depan.

### 12.2 Keamanan
- HTTPS di produksi; CSRF; *session regeneration*; cookie secure/HttpOnly/SameSite; password hashing; rate limit login/registrasi; validasi server-side; **deny by default**.
- Sesi: idle timeout operator dengan akses dokumen **30 menit**; pemuda **2 jam** (FR-01).
- NIK dan dokumen tidak boleh masuk Git, error logs, URL, atau analytics.
- Rahasia hanya di `.env`; sediakan `.env.example` tanpa nilai produksi.
- **Endpoint `/api/v1/nik/check`** memiliki rate limit terpisah (5/15 menit per IP, 3/jam per NIK-hash), CAPTCHA wajib setelah percobaan ke-3, dan respons waktu diseragamkan (delay minimal 300 ms) untuk mengurangi timing attack. Log akses masuk `nik_check_logs`, bukan `audit_logs`.

### 12.3 Upload dokumen

| Aspek | Ketentuan |
|---|---|
| Format | Whitelist JPEG / PNG / PDF |
| Validasi | **MUST:** verifikasi **magic bytes** (bukan hanya header MIME), tolak PDF dengan JavaScript/embedded action, re-encode gambar untuk strip EXIF (termasuk GPS) |
| Ukuran | Batas konfigurabel (usulan 3 MB per file) |
| Penyimpanan | Nama acak, private storage |
| Akses | Endpoint download berotorisasi; file tidak dapat diakses hanya dengan mengetahui URL; setiap akses dicatat (FR-14) |
| Perlindungan | Cegah traversal/executable. Scan malware **SHOULD** bila infrastruktur memungkinkan; keterbatasan didokumentasikan di `docs/ASSUMPTIONS.md` |

### 12.4 Retensi data
- "Simpan per tahun" dari narasumber **bukan** persetujuan menghapus otomatis setelah 12 bulan.
- Klasifikasi per tahun, kebutuhan audit/arsip, dasar pemrosesan, dan retensi harus ditetapkan **sebelum** purge (D4).
- Data usia 31 **diarsipkan, bukan dimusnahkan**.
- Perlakuan data usia 16–17 dan dokumen KK harus ditinjau Dispora sesuai kewajibannya; developer tidak menetapkan kebijakan hukum sendiri.
- `nik_check_logs` memiliki retensi 90 hari (konfigurabel) dan dihapus oleh job yang disahkan (D4).

### 12.5 Performa, aksesibilitas ringan, dan operasional

| Aspek | Ketentuan (usulan) |
|---|---|
| Target performa | p95 daftar/dashboard umum **≤ 3 detik** pada dataset uji 10.000 pemuda dan 20 sesi serentak, di lingkungan tercatat; bukan janji produksi. |
| Ukuran halaman | Initial load halaman form utama **≤ 300 KB gzipped**; gambar dikompres; font sistem prioritas. Bundle grafik ≤ 100 KB gzipped, lazy-load. |
| Koneksi lambat | Draft lokal wizard (FR-03); progressive enhancement; fallback non-JS untuk form kritis bila memungkinkan. |
| Perangkat minimum | Layar 360 px, browser modern 2 versi terakhir; uji pembesaran teks 200%. |
| Teknik | Index wilayah/status/tanggal, eager loading, cache agregat dengan invalidasi saat approval. Agregasi grafik di DB (GROUP BY). |
| PDF besar | Diproses async bila perlu; unduhan tetap scoped. |
| Zona waktu | Asia/Jakarta untuk tampilan dan cut-off; timestamp disimpan konsisten (UTC di DB). |
| Backup | Harian (usulan); restore diuji di staging; RPO/RTO final mengikuti hosting (D8). |
| Scheduler/jobs | Didokumentasikan dan memiliki fallback bila shared hosting terbatas (D8). |
| Pembaruan dashboard | Refresh/polling ringan (30–60 detik) setelah approval; websocket tidak wajib. |

---

## 13. Kriteria penerimaan dan pengujian wajib

Kriteria kritis ditulis dalam format **Given/When/Then** agar dapat langsung menjadi test case. Kriteria lain tetap dalam format tabel.

### 13.1 Kriteria kritis (Given/When/Then)

**AT-01 — Umur**
- **Given** pemohon dengan tanggal lahir yang membuat usia 15 tahun pada tanggal pengajuan, **When** mengirim pengajuan, **Then** ditolak validasi dengan pesan yang jelas.
- **Given** usia 16 tahun pada tanggal pengajuan, **When** mengirim, **Then** diterima ke `pending_desa`.
- **Given** usia 30 tahun 11 bulan pada tanggal pengajuan, **When** mengirim, **Then** diterima.
- **Given** usia tepat 31 tahun pada tanggal pengajuan, **When** mengirim, **Then** ditolak validasi.
- **Given** pengajuan dibuat saat usia 30y11m, **When** disetujui setelah pemohon berusia 31y1m, **Then** pengajuan dikembalikan (`needs_revision`) dengan alasan "usia melewati batas saat persetujuan", dan status tercatat di timeline.
- **Given** profil lama berusia 31, **When** dashboard dimuat, **Then** profil tidak masuk jumlah aktif hari ini tetapi tetap tersimpan.

**AT-02 — Duplikasi NIK**
- **Given** NIK sudah terdaftar, **When** registrasi mandiri dengan NIK sama, **Then** sistem menolak dengan pesan yang tidak membocorkan pemilik NIK.
- **Given** NIK sudah terdaftar, **When** operator input dengan NIK sama, **Then** sistem menawarkan klaim profil, bukan membuat profil kedua.
- **Given** dua request bersamaan dengan NIK sama, **When** keduanya diproses, **Then** hanya satu profil terbentuk (uji dengan transaksi/lock).

**AT-04 — Isolasi wilayah**
- **Given** operator desa A, **When** mengubah URL/ID/filter untuk mengakses data desa B, **Then** daftar, detail, file, hitungan, pencarian, dan PDF semuanya menolak akses.
- **Given** operator kecamatan X, **When** mengakses kecamatan Y, **Then** ditolak di semua endpoint.

**AT-06 — Alur verifikasi**
- **Given** pengajuan `pending_desa`, **When** API dipanggil untuk melompat ke `pending_dispora`, **Then** ditolak.
- **Given** pengembalian (`needs_revision`), **When** disimpan tanpa alasan, **Then** ditolak validasi.
- **Given** organisasi baru, **When** mengirim, **Then** masuk langsung `pending_dispora`.

**AT-07 — Koreksi data**
- **Given** profil approved, **When** koreksi diajukan, **Then** data resmi tidak berubah sampai disetujui.
- **Given** approval dan promosi revisi, **When** terjadi kegagalan di tengah, **Then** transaksi rollback dan data resmi tetap konsisten.
- **Given** petugas membuat pengajuan, **When** mencoba menyetujui pengajuannya sendiri, **Then** ditolak kecuali ada izin eksplisit yang tercatat.

**AT-21 — Cek NIK**
- **Given** NIK belum terdaftar, **When** pengguna memanggil `/api/v1/nik/check` dengan NIK + tanggal lahir yang cocok, **Then** respons `not_found` tanpa data pribadi.
- **Given** NIK terdaftar tetapi tanggal lahir salah, **When** dipanggil, **Then** respons `not_found` (tidak membocorkan keberadaan NIK).
- **Given** NIK terdaftar dan tanggal lahir cocok, **When** dipanggil, **Then** respons `registered_*` tanpa nama/alamat/status detail.
- **Given** 6 percobaan dalam 15 menit dari IP yang sama, **When** percobaan ke-6, **Then** `429` dengan retry-after.
- **Given** 3 percobaan dari IP yang sama, **When** percobaan ke-4, **Then** CAPTCHA wajib dan tidak bisa dilewati.
- **Given** dua request bersamaan dengan NIK sama, **When** diproses, **Then** tidak ada kebocoran status berbeda (konsisten).
- **Given** respons `not_found` vs `registered_*`, **When** diukur, **Then** selisih waktu < 100 ms (seragam).

**AT-22 — Dashboard per Role**
- **Given** OPERATOR_DESA login, **When** membuka dashboard, **Then** hanya widget desanya yang tampil, dan tidak ada data desa lain di kartu, grafik, tooltip, atau drill-down.
- **Given** PIMPINAN login, **When** membuka dashboard, **Then** hanya agregat kabupaten; tidak ada data individu atau lampiran identitas.
- **Given** widget tanpa data, **When** dimuat, **Then** tampil "belum ada data", bukan angka nol atau data dummy.

**AT-23 — Grafik**
- **Given** grafik distribusi usia, **When** dirender, **Then** sumbu Y mulai dari 0 dan tooltip menampilkan angka absolut + persentase + denominator.
- **Given** grafik apa pun, **When** diakses via screen reader, **Then** `aria-label` merangkum isi dan tabel alternatif tersedia.
- **Given** grafik dengan data historis, **When** tahun acuan dipilih, **Then** data diambil dari snapshot, bukan data terkini.
- **Given** grafik, **When** dibuka di 360 px, **Then** tetap terbaca (tabel alternatif atau scroll horizontal).
- **Given** simulasi buta warna, **When** grafik dirender, **Then** kategori tetap dapat dibedakan via pola/teks.

**AT-24 — Prestasi Pemuda & Dashboard Dispora**
- **Given** pemuda membuka formulir profil / kelola prestasi, **When** menambahkan data prestasi dengan judul, tingkat penghargaan (desa/kelurahan s/d internasional), tahun ($\le$ tahun berjalan), dan keterangan, **Then** entri berhasil disimpan pada tabel `youth_achievements` dan terhubung dengan relasi pemuda.
- **Given** pemuda melampirkan sertifikat bukti prestasi, **When** berkas diunggah, **Then** sistem memvalidasi magic bytes dokumen dan menyimpannya secara terisolasi tanpa akses publik langsung.
- **Given** pemuda berstatus `residency_status = verified_local` dan `verification_status = approved` memiliki prestasi, **When** ADMIN_DISPORA membuka Dashboard Dispora, **Then** widget Prestasi Pemuda Kabupaten menampilkan total prestasi terverifikasi, komposisi per tingkat penghargaan, serta tabel daftar capaian prestasi terkini.
- **Given** pemuda berstatus belum terverifikasi (`pending_*` atau `outside_region`), **When** ia memiliki prestasi, **Then** data prestasi miliknya tidak diikutsertakan dalam agregat kabupaten pada Dashboard Dispora.
- **Given** belum ada entri prestasi dari pemuda yang disetujui, **When** widget prestasi di Dashboard Dispora dimuat, **Then** antarmuka menampilkan status informatif "Belum ada prestasi terverifikasi", bukan angka nol palsu atau eror sistem.

### 13.2 Kriteria lain (tabel)

| Kode | Area | Kriteria |
|---|---|---|
| **AT-03** | Pemuda pending | Pemuda pending dapat memperbaiki pengajuan dan tidak mengakses data orang lain. Akun dan profil memakai satu keputusan (Lampiran E). |
| **AT-05** | Isolasi OKP | OKP A tidak melihat anggota/dokumen/struktur privat OKP B; pengetahuan NIK tidak cukup untuk menarik profil seseorang. Keanggotaan lintas wilayah tidak memperluas scope operator. |
| **AT-08** | Keanggotaan | Pemuda boleh tanpa OKP dan boleh dua OKP aktif; dashboard tetap menghitung satu orang. Riwayat tahun mulai/selesai serta jabatan tersimpan. |
| **AT-09** | Akun OKP | Satu akun utama OKP; pending tidak dapat mengelola anggota/pengurus operasional; pengurus periode lama tetap ada setelah periode baru; rotasi akun utama tercatat di audit. |
| **AT-10** | Dokumen | Sertifikat kegiatan/prestasi opsional; bukti identitas wajib sebelum pengajuan. Tidak ada file identitas publik, termasuk setelah export PDF. Setiap akses file tercatat. |
| **AT-11** | PDF | Laporan PDF mengikuti scope dan periode; laporan tahun lama tidak berubah setelah koreksi profil tahun baru bila sudah ditutup snapshot. Tidak ada tombol export Excel. Definisi residensi tercantum. |
| **AT-12** | Aksesibilitas dan ketahanan | Banner dapat ditutup lewat keyboard/HP; web tetap berfungsi jika tidak ada pengumuman, data, atau layanan eksternal. Uji lebar 360 px dan pembesaran teks. |
| **AT-13** | Statistik | Agregat kosong menampilkan keterangan; statistik mencantumkan sumber/denominator; `claimed_local` dan `pending_review` terpisah; tidak ada angka IPP rekaan; NIK tersamar secara default. |
| **AT-14** | Retensi dan pemulihan | Draft dan data produksi tidak dihapus otomatis oleh job retensi yang belum disahkan. Restore backup dan disable operator diuji. |
| **AT-15** | Domisili | Penolakan pendaftar beridentitas luar kabupaten dan domisili berbeda diuji setelah aturan `reporting_village_id` disahkan (D2); kasus ambigu tidak diluluskan diam-diam. |
| **AT-16** | Sesi | Sesi operator idle 30 menit berakhir dan meminta login ulang; sesi pemuda 2 jam. |
| **AT-17** | Upload | File dengan MIME palsu (magic bytes tidak cocok) ditolak; PDF dengan JavaScript ditolak; gambar dengan EXIF GPS di-reencode. |
| **AT-18** | Audit | Entri audit tidak memuat NIK, nama, alamat, isi file, atau nama file asli; hanya field whitelist (Lampiran D). Akses file tercatat dengan `document_id`. |
| **AT-19** | Kegiatan | Kegiatan `cancelled` tidak masuk statistik peserta; kegiatan manual tidak menjadi `official` tanpa verifikasi. |
| **AT-20** | Pencarian | Pencarian NIK penuh via UI ditolak untuk semua role; exact-match fingerprint hanya tersedia di alur input untuk deteksi duplikat. |

### 13.3 Jenis pengujian
| Jenis | Cakupan |
|---|---|
| Unit tests | Umur, statistik, fingerprint NIK |
| Feature tests | Workflow, scope, sesi, rate limit, cek NIK |
| Integration tests | PDF, upload (magic bytes, EXIF, PDF aktif), snapshot, grafik |
| Security tests | Isolasi wilayah/OKP, self-approval, enumerasi NIK, akses file, timing cek NIK |
| UAT | Pejabat, operator, pemuda, OKP |

Simpan **hasil aktual** lulus/gagal, bukan checklist kosong.

---

## 14. Rencana pelaksanaan empat bulan

### 14.1 Prasyarat dan keputusan per fase

| Fase | Keputusan yang harus selesai sebelum fase dimulai |
|---|---|
| Bulan 1 | **D1, D2, D3** (pemblokir fondasi) |
| Bulan 2 | — (lanjutan; tidak ada keputusan baru yang memblokir) |
| Bulan 3 | **D4, D5, D6, D7** (pemblokir produksi; D7 untuk impor) |
| Bulan 4 | **D8** (hosting/operasional) |

### 14.2 Fokus per bulan

| Bulan | Fokus |
|---|---|
| **1** | Tutup D1–D3; validasi formulir/wilayah; fondasi auth/RBAC; data model; **satu alur vertikal penuh pemuda mandiri → verifikasi desa → kecamatan → Dispora → approved → dashboard**; endpoint cek NIK dasar (FR-17) dengan rate limit; uji isolasi wilayah sejak awal. |
| **2** | Input operator, OKP, riwayat organisasi, kegiatan (termasuk state machine 8.6), pengajuan perubahan; uji isolasi OKP; uji self-approval; dashboard per role (FR-18) dasar. |
| **3** | Pemutakhiran tahunan, snapshot/rekap/PDF, pengumuman, audit (whitelist), notifikasi internal, grafik (FR-19), UAT awal; impor hanya setelah D7 dan berkas tersedia. |
| **4** | Perbaikan UAT, keamanan (upload, sesi, audit, cek NIK), performa, restore, uji lintas role, **pelatihan pengguna**, deployment yang disetujui, serah terima. |

### 14.3 Rencana pelatihan pengguna (Bulan 4)

| Sasaran | Materi | Durasi | Bukti |
|---|---|---|---|
| Operator desa/kecamatan | Input, draft, antrean, revisi, laporan scoped, grafik desa/kecamatan | 2 sesi × 2 jam | Daftar hadir, skor kuis singkat |
| Admin/Verifikator Dispora | Verifikasi final, master data, PDF, audit, rotasi akun OKP, review tiket klaim, grafik kabupaten | 2 sesi × 2 jam | Daftar hadir, skenario UAT |
| Admin OKP | Profil, periode, anggota, kegiatan, konfirmasi tahunan, dashboard OKP | 1 sesi × 2 jam | Daftar hadir, panduan tertulis |
| Pemuda (perwakilan) | Wizard, cek NIK, unggah dokumen, status, koreksi, dashboard personal | 1 sesi × 1 jam | Umpan balik tertulis |

> Semua modul MUST harus selesai. LATER tidak boleh menggeser waktu untuk keamanan.

---

## 15. Keputusan yang perlu dikonfirmasi sebelum produksi

Lihat **3.3.1** (pemblokir fondasi: D1–D3) dan **3.3.2** (pemblokir produksi: D4–D8). Tabel di bawah merangkum pokok yang harus diputuskan.

| Kode | Keputusan | Pokok yang harus diputuskan | Target |
|---|---|---|---|
| **D1** | Login pemuda tanpa kontak | Format login (username tidak mengekspos NIK); prosedur klaim profil operator; pemulihan akses; alur klaim dari cek NIK | Bulan 1 |
| **D2** | Scope domisili | Scope mengikuti domisili atau alamat bukti; penanganan perpindahan; siapa yang menyetujui | Bulan 1 |
| **D3** | Pemeriksa final | Pejabat final dan alternatif pemeriksa untuk mencegah self-approval | Bulan 1 |
| **D4** | Dokumen dan data anak | Dokumen wajib per umur; dasar pengumpulan; akses data anak; retensi; prosedur pemusnahan; retensi `nik_check_logs` | Bulan 3 |
| **D5** | OKP luar kabupaten dan pengurus lama | Status OKP luar kabupaten; batas usia pengurus lama dan konsekuensinya | Bulan 3 |
| **D6** | Rekap dan pelaporan | Tanggal cut-off; definisi aktif/mutakhir; template PDF; format pelaporan provinsi | Bulan 3 |
| **D7** | Data awal | Data awal asli; pemetaan kolom; apakah impor benar-benar diperlukan | Bulan 3 |
| **D8** | Hosting dan operasional | Hosting/domain, kapasitas, pengelola, backup, akses deploy, kapan web mulai dipakai resmi; surat penugasan operator | Bulan 4 |

**Aturan kerja:** AI agent boleh membuat modul dengan konfigurasi/usulan aman untuk demo, tetapi **D1–D3 harus diputuskan sebelum coding modul terkait** dan **D4–D8 sebelum produksi dengan data nyata**. Catat asumsi di `docs/ASSUMPTIONS.md` dan jangan mengunci kebijakan secara diam-diam.

---

## 16. Deliverables dan definition of done

### 16.1 Deliverables
- Source code yang dapat dijalankan
- Migrations dan seeders dummy (terpisah)
- README instalasi, `.env.example`, instruksi queue/scheduler/backup
- ERD dan kamus data
- Matriks role/permission/scope
- Diagram workflow (termasuk 8.6 kegiatan)
- Daftar routes (dengan prefix `/api/v1`)
- Panduan per role (termasuk dashboard dan grafik)
- Format PDF
- Test suite dan hasil UAT
- Catatan asumsi (`docs/ASSUMPTIONS.md`) dan deployment checklist
- Materi pelatihan dan daftar hadir

### 16.2 Definition of done

| Kriteria | PIC | Bukti |
|---|---|---|
| Semua MUST berfungsi end-to-end, bukan tombol palsu | Tech lead | Demo recording + test run |
| Tests akses lintas wilayah dan umur lulus | QA | Link test report (bukan checklist kosong) |
| Tidak ada data pribadi/rahasia di repository | Tech lead | `git secrets` scan / manual review |
| Tidak ada seeder admin dengan password publik di produksi | DevOps | Konfigurasi produksi + audit |
| Pemilik menerima prototipe dan menandatangani keputusan penting | Project owner | Berita acara |
| Audit whitelist diverifikasi | QA | Test AT-18 |
| Upload security diverifikasi | QA | Test AT-17 |
| Sesi dan rate limit diverifikasi | QA | Test AT-16, AT-21 |
| Snapshot tahunan dapat direproduksi | Backend | Test AT-11 + checksum |
| Dashboard per role terisolasi | QA | Test AT-22 |
| Grafik aksesibel dan tidak misleading | QA + UX | Test AT-23 |
| Cek NIK tahan enumerasi | Security | Test AT-21 |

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
| **OKP** | Organisasi Kepemudaan (termasuk berbadan hukum dan komunitas yang belum berbadan hukum, kecuali dinyatakan lain) |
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
| **Residensi** | Status keterbukti kewargaan kabupaten (`pending_review`, `claimed_local`, `verified_local`, `outside_region`) |
| **Magic bytes** | Signature biner awal file yang menunjukkan format sebenarnya, terlepas dari ekstensi/MIME header |
| **Cek NIK** | Endpoint publik terkontrol untuk mengetahui status pendaftaran NIK tanpa membocorkan data pribadi (FR-17) |
| **Tiket klaim** | Permintaan menautkan akun login ke profil pemuda yang sudah ada, diverifikasi Dispora (FR-17.5) |

## Lampiran B. Matriks penelusuran

Pemetaan ini disusun dari isi PRD untuk memudahkan pelacakan; tidak menambah persyaratan baru.

| Kriteria uji | Modul terkait | Aturan bisnis / bagian terkait | Keputusan terkait |
|---|---|---|---|
| AT-01 | FR-01, FR-03 | BR-01, BR-02 | — |
| AT-02 | FR-03, FR-04, FR-17 | BR-03, 9.2 | D1 |
| AT-03 | FR-01, FR-03, FR-08 | BR-02, 8.1, Lampiran E | D1 |
| AT-04 | FR-02, FR-10, FR-11, FR-18 | BR-06, 5.2, 6.1 | D2 |
| AT-05 | FR-05, FR-06 | BR-09, BR-10, 5.3 | D5 |
| AT-06 | FR-08 | 8.1, 8.3 | D3 |
| AT-07 | FR-08, FR-09 | 8.2, 8.5 | D3 |
| AT-08 | FR-06, FR-10 | BR-07 | — |
| AT-09 | FR-05 | BR-10, 6.2, 8.3 | D5 |
| AT-10 | FR-03, FR-07, FR-11 | BR-04, 12.3 | D4 |
| AT-11 | FR-11 | 10 (laporan historis) | D6 |
| AT-12 | FR-12 | 11.2 | — |
| AT-13 | FR-10 | 10, BR-09, 6.1 | — |
| AT-14 | FR-14 | 12.4, BR-11 | D4 |
| AT-15 | FR-03 | BR-06, 6.1 | D2 |
| AT-16 | FR-01 | 12.2 | D1 |
| AT-17 | FR-03, FR-07 | 12.3 | — |
| AT-18 | FR-14 | Lampiran D | — |
| AT-19 | FR-07 | 8.6, 10 | — |
| AT-20 | FR-10, FR-11 | 11.2, BR-03 | — |
| AT-21 | FR-17 | BR-03, FR-17, 12.2 | D1, D4 |
| AT-22 | FR-18 | FR-18, 5.2 | — |
| AT-23 | FR-19 | FR-19, 10 | — |
| AT-24 | FR-03, FR-18 | BR-05, BR-12, 9.1 | — |

## Lampiran C. Daftar risiko

Disusun dari ketentuan dan keputusan terbuka dalam PRD.

| Risiko | Dampak | Mitigasi dalam PRD |
|---|---|---|
| Kebocoran data lintas wilayah/OKP | Pelanggaran privasi data pemuda | Scope server-side, deny by default, AT-04, AT-05 |
| Paparan NIK dan dokumen identitas | Pelanggaran privasi serius | NIK terenkripsi + fingerprint, private storage, NIK tersamar, log whitelist (Lampiran D) |
| Enumerasi NIK via cek NIK publik | Kebocoran data massal | Faktor kedua (tanggal lahir), rate limit per IP & per NIK-hash, CAPTCHA, respons seragam, AT-21 |
| Timing attack pada cek NIK | Kebocoran keberadaan NIK | Delay minimal 300 ms, respons seragam, AT-21 |
| Self-approval oleh petugas | Verifikasi tidak independen | Pengalihan tugas, AT-07, D3 |
| Data awal berkualitas rendah atau tidak tersedia | Impor tertunda/salah | FR-15 bersyarat: dry run, rollback, status belum diverifikasi; D7 |
| Aturan domisili/alamat ambigu | Scope operator keliru | Dua alamat terpisah + `reporting_village_id`; `residency_status` (6.1); D2; AT-15 |
| Retensi/pemusnahan data belum ditetapkan | Penghapusan keliru atau pelanggaran | Tidak ada purge otomatis; AT-14; D4 (termasuk `nik_check_logs`) |
| Angka statistik disalahartikan sebagai populasi penuh | Keputusan kebijakan keliru | Denominator wajib, label "dilaporkan organisasi", residensi terpisah, tanpa skor IPP rekaan |
| Grafik menyesatkan | Keputusan kebijakan keliru | Aturan anti-misleading FR-19.2, AT-23 |
| Keterbatasan hosting (scheduler, queue) | Job tidak berjalan | Fallback terdokumentasi; D8 |
| Kebijakan usulan dianggap resmi | Salah klaim kepada publik/pejabat | Pemisahan CONFIRMED/PROPOSED/OPEN; `docs/ASSUMPTIONS.md` |
| Race condition pada approval/duplikasi NIK | Data ganda atau status tidak konsisten | Transaksi + row lock (9.2), AT-02, AT-07 |
| Upload berbahaya (malware/PDF aktif/EXIF GPS) | Kompromi server atau kebocoran lokasi | Magic bytes, tolak PDF aktif, re-encode EXIF (12.3), AT-17 |
| Sesi operator tidak berakhir | Akses tidak sah pada perangkat bersama | Idle timeout 30 menit (12.2), AT-16 |
| Adopsi rendah karena pelatihan kurang | Data tidak masuk | Rencana pelatihan (14.3), bukti daftar hadir |
| Dashboard per role membocorkan data | Pelanggaran privasi | Scope-first FR-18.2, AT-22 |

## Lampiran D. Whitelist field audit

Entri `audit_logs` **hanya** boleh memuat field berikut:

| Field | Keterangan |
|---|---|
| `id` | Primary key |
| `actor_user_id` | ID internal pengguna |
| `actor_role` | Snapshot role saat aksi |
| `action` | Kode aksi (mis. `youth_submitted`, `submission_approved`, `document_accessed`, `org_primary_user_rotated`, `nik_checked`) |
| `subject_type` | Tipe objek (mis. `youth`, `organization`, `submission`, `document`) |
| `subject_id` | ID internal objek |
| `old_status` / `new_status` | Status sebelum/sesudah (jika relevan) |
| `reason_code` | Kode alasan terstandar (bukan teks bebas) |
| `nik_check_result` | **Hanya** status generik (mis. `not_found`, `registered_claimed`); **tidak** NIK atau tanggal lahir |
| `ip_address` | Alamat IP pemanggil (disimpan terenkripsi/hash bila kebijakan privasi mengharuskan) |
| `user_agent_hash` | Hash user agent (opsional) |
| `created_at` | Timestamp UTC |

**Dilarang masuk log:** NIK (asli/terenkripsi/fingerprint), nama, alamat, tanggal lahir, isi file, nama file asli, path storage, token sesi, password.

Akses dokumen dicatat dengan `action = document_accessed`, `subject_type = document`, `subject_id = documents.id` — **bukan** nama file.

Entri audit untuk `action = nik_checked` hanya boleh memuat `nik_fingerprint_hash` (bukan NIK), `result_status`, dan `ip_hash`.

## Lampiran E. Matriks transisi state akun

| State awal | Event | State akhir | Syarat |
|---|---|---|---|
| `pending` | Registrasi pemuda/OKP | `pending` | Akun dibuat, submission `draft` |
| `pending` | Submission `approved` | `active` | Satu-satunya jalur aktivasi |
| `pending` | Submission `rejected` final | `pending` | Akun tetap pending; boleh ajukan ulang sesuai FR-08 |
| `active` | Dispora suspend | `suspended` | Alasan tercatat di audit |
| `suspended` | Dispora aktifkan | `active` | Alasan tercatat |
| `active` | Penghapusan oleh pemilik (jika diizinkan D4) | `suspended` / arsip | Menunggu D4 |
| `pending` | Klaim profil (FR-17.5) disetujui | `active` | Profil sudah ada, akun login ditautkan |

**Aturan:** `account.status` **tidak** berubah karena usia (BR-02). Usia hanya memengaruhi `active_age_eligible` dan keikutsertaan dalam statistik, bukan status akun.
```

---