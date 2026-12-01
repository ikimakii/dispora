# DESIGN.md — Portal Kepemudaan Muara Enim

Sistem desain dan panduan antarmuka untuk **Sistem Informasi Pendataan Pemuda dan Organisasi Kepemudaan** (Dispora Kabupaten Muara Enim).

| | |
|---|---|
| **Versi** | 1.0 |
| **Tanggal** | 23 Oktober 2026 |
| **Dokumen induk** | `PRD_Web_Kepemudaan_Dispora_Muara_Enim_v1.1.md` |
| **Status** | Usulan desain untuk ditinjau. Nama, logo, dan identitas visual resmi **belum diputuskan**; semua nilai di bawah adalah *token* yang dapat diganti tanpa mengubah struktur. |

> **Cara memakai dokumen ini (untuk AI coding agent).** Pakai token pada bagian 3–6 sebagai satu-satunya sumber warna, ukuran, dan jarak. Jangan menulis nilai hex atau piksel langsung di komponen. Bila PRD dan dokumen ini bertentangan, **PRD menang**. Jangan menambah fitur visual yang dilarang PRD (peta, chatbot, tombol export Excel, skor IPP).

---

## Daftar Isi
1. Prinsip desain
2. Konteks pengguna dan perangkat
3. Warna
4. Tipografi
5. Jarak, grid, bentuk, elevasi
6. Ikon dan motion
7. Komponen
8. Pola halaman dan wireframe
9. Pola khusus domain
10. Konten dan microcopy
11. Aksesibilitas (WCAG 2.2 AA)
12. Responsif dan performa
13. Desain laporan PDF
14. Implementasi: token CSS dan Tailwind
15. Daftar periksa desain

---

## 1. Prinsip desain

| # | Prinsip | Artinya dalam antarmuka |
|---|---|---|
| 1 | **Resmi tapi ramah** | Tampilan tenang dan kredibel seperti layanan pemerintah, tetapi bahasa dan alur mudah bagi pemuda usia 16–30. |
| 2 | **Jujur pada data** | Tidak ada angka demonstrasi. Data kosong tampil sebagai “belum ada data”. Setiap statistik menyebut denominator, tanggal acuan, dan status verifikasi. |
| 3 | **Privasi sebagai default** | NIK tersamar, dokumen identitas tidak pernah tampil publik, pesan error tidak membocorkan pemilik data. |
| 4 | **Status selalu terlihat** | Pengguna selalu tahu di tahap mana pengajuannya, siapa yang memeriksa, dan apa langkah berikutnya. |
| 5 | **Ringan dan tahan banting** | Responsif mulai 360 px, bekerja di HP murah dan jaringan lambat, tidak bergantung layanan eksternal. |
| 6 | **Teks, bukan warna saja** | Setiap status memakai label teks (dan ikon). Warna hanya penguat. |
| 7 | **Aksi berisiko dikonfirmasi** | Setuju, tolak, nonaktifkan, arsipkan selalu lewat dialog konfirmasi yang menjelaskan akibatnya. |

---

## 2. Konteks pengguna dan perangkat

| Kelompok | Perangkat dominan | Kebutuhan desain |
|---|---|---|
| **Pemuda** (PEMUDA) | HP Android, layar sempit, data seluler | Wizard satu kolom, tombol besar, simpan draft otomatis, unggah foto dokumen dari kamera. |
| **OKP** (ADMIN_OKP) | HP dan laptop | Formulir periode/pengurus yang ringkas, tabel yang bisa digulir. |
| **Operator desa/kecamatan** | Laptop/PC kantor, kadang HP | Tabel padat, filter tersimpan, antrean verifikasi cepat dipindai. |
| **Dispora / Verifikator** | Laptop/PC | Dashboard agregat, antrean final, audit, manajemen akun. |
| **Pimpinan** | Laptop dan HP | Ringkasan agregat bersih, siap dibaca sekilas, tanpa data individu. |

Breakpoint dan pola lengkap ada di bagian 12.

---

## 3. Warna

Palet berbasis **biru tua (navy)** sebagai warna institusi, **emas** sebagai aksen hangat, dan netral kebiruan. Seluruh pasangan teks/latar di bawah sudah dihitung dan memenuhi kontras **WCAG 2.2 AA** (teks normal ≥ 4,5:1; komponen UI ≥ 3:1).

### 3.1 Warna merek

| Token | Hex | Pemakaian |
|---|---|---|
| `--color-brand-900` | `#0B2545` | Header, judul utama, teks di atas aksen emas |
| `--color-brand-700` | `#13396B` | Tombol utama, tautan aktif, sidebar |
| `--color-brand-600` | `#1B4F9C` | Hover tombol utama |
| `--color-accent-400` | `#F2B705` | Aksen emas: garis penanda, ikon sorot, latar tombol aksen |
| `--color-accent-700` | `#8A5A00` | Teks emas di atas putih (tautan sekunder, label sorot) |

### 3.2 Netral dan permukaan

| Token | Hex | Pemakaian |
|---|---|---|
| `--color-bg` | `#F6F8FB` | Latar halaman |
| `--color-surface` | `#FFFFFF` | Kartu, tabel, form |
| `--color-surface-muted` | `#EEF1F5` | Latar header tabel, area sekunder |
| `--color-ink` | `#14213D` | Teks utama |
| `--color-ink-muted` | `#475467` | Teks sekunder, bantuan |
| `--color-border` | `#D0D5DD` | Garis dekoratif kartu dan pemisah |
| `--color-border-strong` | `#667085` | Garis kolom input, checkbox (komponen UI ≥ 3:1) |
| `--color-focus` | `#2F6FDE` | Cincin fokus keyboard |

### 3.3 Warna status (selalu berpasangan dengan teks dan ikon)

| Makna | Teks | Latar | Kontras |
|---|---|---|---|
| Berhasil / disetujui | `#0F6B3A` | `#E7F6EC` | 5,9:1 |
| Peringatan / perlu revisi | `#7A4A00` | `#FFF4DB` | 6,85:1 |
| Bahaya / ditolak | `#A4161A` | `#FDECEC` | 6,79:1 |
| Informasi / diproses | `#0B5CAD` | `#E6F1FC` | 5,83:1 |
| Netral / draft | `#344054` | `#EEF1F5` | 9,23:1 |

### 3.4 Rasio kontras utama yang sudah diverifikasi

| Pasangan | Rasio |
|---|---|
| `ink` di atas `bg` | 15,01:1 |
| `ink-muted` di atas `surface` | 7,69:1 |
| Putih di atas `brand-700` | 11,51:1 |
| `brand-900` di atas `accent-400` | 8,46:1 |
| `accent-700` di atas putih | 5,93:1 |
| Putih di atas `danger` (`#A4161A`) | 7,75:1 |
| `border-strong` di atas putih | 4,97:1 |
| `focus` di atas putih | 4,72:1 |

### 3.5 Aturan pemakaian warna
- Emas **bukan** warna teks pada latar putih (gunakan `accent-700`). Emas `accent-400` hanya sebagai latar dengan teks `brand-900`, atau sebagai garis/ikon dekoratif.
- Jangan memakai warna sebagai satu-satunya pembeda status, grafik, atau validasi.
- Garis kolom input memakai `border-strong`, bukan `border`.

### 3.6 Mode gelap (opsional, fase berikutnya)
Tidak wajib untuk versi pertama. Bila ditambahkan: latar `#0B1A2E`, teks `#E8EEF7` (kontras 14,99:1), dengan seluruh token dibalik lewat `prefers-color-scheme`. Jangan membuat dua set komponen.

---

## 4. Tipografi

**Prinsip:** ringan dan tidak bergantung layanan eksternal. Gunakan *system font stack*; font berhuruf kustom boleh ditambahkan hanya bila di-*host* sendiri.

```css
--font-sans: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
--font-mono: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; /* kode laporan, ID */
```

| Token | Ukuran / tinggi baris | Bobot | Pemakaian |
|---|---|---|---|
| `display` | 36 / 44 px | 700 | Judul beranda publik (desktop) |
| `h1` | 28 / 36 px | 700 | Judul halaman |
| `h2` | 22 / 30 px | 600 | Judul seksi |
| `h3` | 18 / 26 px | 600 | Judul kartu |
| `body` | 16 / 24 px | 400 | Teks utama |
| `body-sm` | 14 / 20 px | 400 | Tabel padat, bantuan form |
| `caption` | 13 / 18 px | 400 | Catatan sumber, denominator |
| `stat` | 32 / 40 px | 700 | Angka besar dashboard |

Aturan:
- Ukuran dasar **16 px**; jangan mengunci ukuran dengan `px` pada wadah sehingga teks tidak bisa diperbesar. Gunakan `rem`.
- Layar ≤ 480 px: `display` 30 px, `h1` 24 px.
- Panjang baris paragraf maksimum sekitar 70 karakter.
- Angka pada tabel memakai `font-variant-numeric: tabular-nums` agar sejajar.
- Teks tetap terbaca pada pembesaran 200% tanpa terpotong atau overlap.

---

## 5. Jarak, grid, bentuk, elevasi

### 5.1 Skala jarak (basis 4 px)
`--space-1: 4px · 2: 8px · 3: 12px · 4: 16px · 5: 20px · 6: 24px · 8: 32px · 10: 40px · 12: 48px · 16: 64px`

### 5.2 Grid dan wadah
| Breakpoint | Lebar | Kolom | Margin |
|---|---|---|---|
| `xs` (dasar) | 360–599 px | 4 | 16 px |
| `sm` | 600–899 px | 8 | 24 px |
| `md` | 900–1199 px | 12 | 32 px |
| `lg` | ≥ 1200 px | 12 | 32 px, wadah maks 1200 px |

### 5.3 Bentuk
`--radius-sm: 6px` (input, badge) · `--radius-md: 10px` (kartu, tombol) · `--radius-lg: 16px` (modal) · `--radius-full: 999px` (chip, avatar)

### 5.4 Elevasi (halus)
- `--shadow-card: 0 1px 2px rgba(16,24,40,.06), 0 1px 3px rgba(16,24,40,.10)`
- `--shadow-overlay: 0 12px 32px rgba(16,24,40,.18)` (modal, dropdown)
- Pembeda utama kartu adalah garis `border`, bukan bayangan tebal.

### 5.5 Target sentuh
Ukuran minimum **44 × 44 px** untuk kontrol utama di layar sentuh (melebihi syarat WCAG 2.2 sebesar 24 × 24 px). Jarak antar kontrol minimal 8 px.

---

## 6. Ikon dan motion

**Ikon:** satu set ikon garis (stroke 1,75 px) seperti Lucide atau Heroicons, di-*inline* sebagai SVG (tanpa CDN). Ikon selalu menyertai teks pada status; ikon tanpa teks wajib punya `aria-label` dan *tooltip*.

**Motion:**
- Durasi 120–200 ms, easing `ease-out`.
- Hanya untuk transisi fungsional (buka dialog, ganti langkah wizard, toast).
- Hormati `prefers-reduced-motion: reduce` (matikan transisi, tanpa animasi otomatis).
- Tidak ada animasi berulang, carousel otomatis, atau konten bergerak.

---

## 7. Komponen

### 7.1 Tombol

| Varian | Pemakaian | Gaya |
|---|---|---|
| **Primer** | Satu aksi utama per tampilan (Kirim, Simpan, Setujui) | Latar `brand-700`, teks putih |
| **Sekunder** | Aksi pendukung | Garis `brand-700`, teks `brand-700` |
| **Aksen** | Ajakan di halaman publik (Daftar sekarang) | Latar `accent-400`, teks `brand-900` |
| **Bahaya** | Tolak, nonaktifkan, arsipkan | Latar `#A4161A`, teks putih |
| **Tautan** | Aksi ringan | Teks `info`, garis bawah |

Keadaan: default, hover, fokus (cincin 3 px `focus` + offset 2 px), aktif, nonaktif (`aria-disabled`, opasitas bukan satu-satunya penanda), memuat (spinner + teks “Menyimpan…”, tombol tidak bisa diklik ganda).

### 7.2 Formulir
- Label **selalu terlihat** di atas kolom (bukan hanya placeholder). Tandai wajib dengan teks “(wajib)”, bukan hanya tanda bintang.
- Teks bantuan di bawah label; pesan error **di bawah kolomnya**, berawalan ikon + teks, dihubungkan dengan `aria-describedby`.
- Ringkasan error di atas form saat submit gagal, berisi tautan loncat ke kolom bermasalah.
- Kolom NIK: `inputmode="numeric"`, 16 digit, tanpa spasi; nilai tidak disimpan di URL atau *autocomplete* log. Tampilkan hitung digit (“12 / 16”).
- Tanggal lahir: tiga pilihan (tanggal, bulan, tahun) atau input tanggal asli; tampilkan umur hasil hitung hanya sebagai informasi, bukan input.
- Kolom bertipe pilihan (kecamatan → desa/kelurahan) bertingkat; pilihan desa baru aktif setelah kecamatan dipilih.
- Simpan draft otomatis dengan indikator “Draft tersimpan pukul HH.MM”.
- Validasi dokumen wajib **hanya saat Kirim**, bukan saat simpan draft (FR-03).

### 7.3 Lencana status (teks + ikon)

| Status teknis | Label tampil | Gaya |
|---|---|---|
| `draft` | Draft | Netral |
| `pending_desa` | Menunggu pemeriksaan desa | Informasi |
| `pending_kecamatan` | Menunggu pemeriksaan kecamatan | Informasi |
| `pending_dispora` | Menunggu pemeriksaan Dispora | Informasi |
| `needs_revision` | Perlu perbaikan | Peringatan |
| `rejected` | Ditolak | Bahaya |
| `approved` | Disetujui | Berhasil |
| `suspended` | Dinonaktifkan | Bahaya |
| `archived_age` | Diarsipkan (di luar rentang usia) | Netral |
| belum diperbarui | Belum diperbarui tahun ini | Peringatan |
| dilaporkan organisasi | Dilaporkan organisasi | Netral (garis putus) |

### 7.4 Tabel dan daftar
- Header lengket (*sticky*), baris zebra halus, tinggi baris 48 px (padat: 40 px untuk operator).
- **Pagination server**, tidak memuat semua baris. Tampilkan “Menampilkan 1–25 dari N”.
- Pencarian dan filter di atas tabel; filter aktif tampil sebagai *chip* yang bisa dihapus; **filter tersimpan** tersedia untuk operator.
- NIK pada kolom: tampil tersamar (mis. `1604••••••••0001`); tombol “Tampilkan” hanya muncul bila permission ada dan aksinya masuk audit.
- Di layar sempit tabel digulir horizontal di dalam wadahnya sendiri, atau berubah menjadi daftar kartu untuk pemuda dan operator wilayah.
- Keadaan kosong: ilustrasi sederhana + “Belum ada data” + keterangan penyebab dan langkah berikutnya.

### 7.5 Kartu statistik (dashboard)
```
┌──────────────────────────────┐
│ Pemuda terverifikasi         │
│ 12.345            ← stat     │
│ Denominator: pemuda unik     │
│ memenuhi usia & disetujui    │
│ Tanggal acuan: 23 Okt 2026   │
│ Cakupan: Kab. Muara Enim     │
└──────────────────────────────┘
```
Setiap kartu wajib memuat: nilai, label, **denominator/definisi singkat, tanggal acuan, cakupan scope**. Bila denominator nol: “Belum ada data”. Tidak ada kartu skor IPP.

### 7.6 Grafik
- Batang dan garis sederhana, SVG/Canvas ringan, tanpa pustaka berat bila tidak perlu.
- Setiap grafik punya **tabel data setara** (dapat dibuka dengan tombol “Lihat sebagai tabel”) dan judul + sumber.
- Warna seri memakai palet berikut, selalu dengan pola/label: `#13396B`, `#F2B705`, `#0F6B3A`, `#A4161A`, `#5B2E91`, `#0B5CAD`.
- Jumlah keikutsertaan dan jumlah orang unik ditampilkan sebagai metrik terpisah dengan label yang jelas.

### 7.7 Wizard profil pemuda
Lima langkah (FR-03), satu kolom di HP.

```
① Identitas → ② Wilayah & dokumen → ③ Pendidikan & minat → ④ Organisasi & kegiatan → ⑤ Review & kirim
```
- Penunjuk langkah berupa teks “Langkah 2 dari 5: Wilayah & dokumen” + bilah progres; langkah selesai ditandai ikon centang dan teks.
- Tombol “Kembali” dan “Simpan & lanjut”; “Simpan draft” selalu tersedia.
- Langkah ⑤ menampilkan ringkasan semua isian dengan tautan “Ubah” per bagian, daftar kelengkapan dokumen, dan tombol “Kirim pengajuan”.
- Bila `needs_revision`, tampilkan kotak peringatan di atas wizard berisi alasan, petugas, dan waktu, serta menandai kolom yang perlu diperbaiki.

### 7.8 Timeline verifikasi
Daftar vertikal: titik status, label tahap, petugas (peran, bukan data pribadi), waktu (zona Asia/Jakarta), alasan bila dikembalikan/ditolak. Tahap berjalan diberi label “Sedang diperiksa”.

### 7.9 Unggah dokumen
- Area klik/ketuk + tombol “Pilih berkas” (juga “Ambil foto” di HP).
- Info format: JPEG, PNG, PDF; batas ukuran (usulan 3 MB) ditampilkan sebelum dipilih.
- Pratinjau nama berkas dan ukuran; error jelas (“Berkas lebih dari 3 MB”).
- Tidak ada tautan publik; pratinjau hanya lewat endpoint berotorisasi.
- Dokumen identitas wajib sebelum Kirim; sertifikat kegiatan/prestasi diberi label “Opsional”.

### 7.10 Banner dan modal pengumuman (FR-12)
- **Banner:** di bawah header, latar `info`, ikon + judul + tautan “Selengkapnya”, tombol tutup (ikon X dengan label “Tutup pengumuman”) bisa dijangkau keyboard dan sentuh.
- **Modal:** hanya bila admin mengaktifkan; fokus berpindah ke dalam dialog, `Esc` menutup, fokus kembali ke pemicu; **tidak muncul lagi selama sesi setelah ditutup**; tidak menghalangi akses wajib.
- Tanpa pengumuman aktif, area tidak ditampilkan dan tata letak tidak bergeser.

### 7.11 Dialog konfirmasi
Struktur: judul yang menyebut aksi, kalimat akibat, (untuk tolak/kembalikan) kolom **alasan wajib**, tombol aksi bernama jelas (“Tolak pengajuan”, bukan “Ya”), tombol “Batal” sebagai fokus awal untuk aksi berbahaya.

### 7.12 Notifikasi dalam aplikasi (toast)
Muncul 6 detik minimal, dapat dijeda saat hover/fokus, `role="status"` untuk sukses dan `role="alert"` untuk error. Tidak dipakai untuk informasi penting yang hanya muncul sekali.

### 7.13 Navigasi
- **Desktop:** header + sidebar kiri (operator, Dispora). **HP:** header dengan menu laci (*drawer*), bukan tab bar penuh untuk peran dengan banyak menu.
- Penanda halaman aktif memakai teks tebal + garis emas, bukan warna saja.
- Tautan lompat “Lompat ke konten utama” sebagai elemen fokus pertama.
- Jejak navigasi (*breadcrumb*) pada halaman detail dan pengajuan.

---

## 8. Pola halaman dan wireframe

### 8.1 Beranda publik
```
┌───────────────────────────────────────────────┐
│ [Logo*] Portal Kepemudaan Muara Enim   Masuk  │ ← *logo menyusul
├───────────────────────────────────────────────┤
│ (Banner pengumuman, bila ada)             [×] │
├───────────────────────────────────────────────┤
│ Data pemuda Muara Enim, satu pintu.           │
│ [Daftar sebagai Pemuda]  [Daftar OKP]         │
├───────────────────────────────────────────────┤
│ Cara mendaftar: ① ② ③ ④                       │
│ Pengumuman terbaru                            │
│ Pertanyaan umum (syarat usia 16–30, dokumen)  │
├───────────────────────────────────────────────┤
│ Dinas Kepemudaan dan Olahraga • Kontak        │
└───────────────────────────────────────────────┘
```
Tidak ada direktori pribadi, pencarian NIK, atau statistik individu. Tidak menampilkan angka cakupan populasi.

### 8.2 Beranda pemuda (status)
```
Halo, [Nama]
┌ Status pengajuan ───────────────────────────┐
│ [Menunggu pemeriksaan kecamatan]            │
│ Timeline: ✓ Dikirim → ✓ Desa → ● Kecamatan  │
│ Langkah berikutnya: tunggu pemeriksaan.     │
└─────────────────────────────────────────────┘
[Lengkapi profil]  [Dokumen]  [Organisasi]  [Kegiatan]
```
Pemuda berstatus pending hanya melihat halaman terbatas ini (FR-01).

### 8.3 Dashboard wilayah/kabupaten
```
Filter: Tahun [2026▾]  Tanggal acuan [23-10-2026]  Wilayah [scope▾]
┌ Total ┐ ┌ L / P ┐ ┌ OKP aktif ┐ ┌ Menunggu ┐
Usia (batang)          Pendidikan (batang)
Keanggotaan            Jenis pelatihan
Tabel wilayah ▸ [Lihat sebagai tabel]
```
Selalu tampil sumber dan denominator di bawah grafik.

### 8.4 Antrean verifikasi
Tabel: nama (NIK tersamar), wilayah, tanggal kirim, tahap, lama menunggu, aksi “Periksa”. Halaman periksa dibagi dua panel: **data diajukan** | **dokumen & riwayat**; di bawahnya bilah aksi lengket: Setujui · Kembalikan · Tolak (dengan alasan).

### 8.5 Profil OKP
Tab: Profil · Pengurus per periode · Anggota/usulan · Kegiatan · Konfirmasi tahunan · PDF. Status OKP `pending` menonaktifkan tab operasional dengan penjelasan.

---

## 9. Pola khusus domain

| Situasi | Perlakuan antarmuka |
|---|---|
| **NIK** | Tersamar default; tidak di URL/judul tab; tidak di pesan error; tombol “Tampilkan” bergantung permission dan tercatat audit. |
| **Duplikat NIK** | Pesan netral: “Data tidak dapat diproses. Hubungi petugas desa/kecamatan.” Tidak menyebut pemilik NIK. |
| **Jumlah anggota agregat OKP** | Label “Dilaporkan organisasi”, bukan jumlah unik; tidak dijumlahkan dengan individu. |
| **Data belum diperbarui** | Lencana “Belum diperbarui tahun ini”; data tidak disembunyikan otomatis. |
| **Kegiatan manual** | Lencana “Usulan, belum resmi” sampai diverifikasi. |
| **OKP tidak terdaftar** | Lencana “Usulan, belum terverifikasi”. |
| **Pengurus lama di luar usia** | Ditandai “Perlu keputusan Dispora” (D5), tidak dihapus. |
| **Aturan yang belum final** | Penanda “Perlu validasi” pada rute/aturan sementara (mis. rute verifikasi kegiatan). |
| **Umur 31 tahun** | Profil tampil sebagai “Diarsipkan (di luar rentang usia)”, bukan dihapus. |
| **Alamat KTP ≠ domisili** | Dua kolom terpisah; kolom “Desa pelaporan” ditampilkan terpisah dan hanya diubah petugas berwenang. |
| **Data dummy (lokal/testing)** | Pita tetap di atas halaman: “DATA UJI — bukan data nyata”. Tidak boleh muncul di produksi. |
| **Export** | Hanya tombol PDF. **Tidak ada tombol export Excel** di mana pun. |

---

## 10. Konten dan microcopy

**Nada:** jelas, sopan, singkat; Bahasa Indonesia baku yang mudah; sapaan netral (“Anda”). Hindari jargon teknis dan akronim tanpa penjelasan (tulis “Organisasi Kepemudaan (OKP)” pada kemunculan pertama).

| Konteks | Contoh teks |
|---|---|
| Tombol kirim | “Kirim pengajuan” |
| Draft tersimpan | “Draft tersimpan pukul 14.05.” |
| Umur di luar rentang | “Pendaftaran baru untuk usia 16–30 tahun.” |
| Dokumen belum ada | “Unggah bukti identitas (KTP, KK, KIA, atau kartu pelajar) sebelum mengirim.” |
| Perlu revisi | “Pengajuan dikembalikan oleh petugas kecamatan pada 20 Okt 2026. Alasan: foto dokumen tidak terbaca.” |
| Kosong | “Belum ada data untuk filter ini.” |
| Statistik | “Persentase dihitung dari 1.200 pemuda terverifikasi per 23 Okt 2026.” |
| Login gagal | “Nama pengguna atau kata sandi tidak sesuai.” (tidak menyebut mana yang salah) |
| Tidak berwenang | “Anda tidak memiliki akses ke halaman ini.” |
| Aksi berisiko | “Nonaktifkan operator ini? Operator tidak dapat masuk sampai diaktifkan kembali.” |
| Tanpa koneksi / gagal muat | “Tidak dapat memuat data. Periksa koneksi lalu coba lagi.” |

Aturan:
- Pesan error menjelaskan **apa yang salah dan cara memperbaikinya**.
- Jangan menyalahkan pengguna.
- Format tanggal `23 Okt 2026`, waktu `14.05 WIB`, angka `12.345` (titik ribuan), desimal koma.
- Contoh angka pada dokumen desain ini hanya ilustrasi; **jangan dipakai sebagai data tampil**.

---

## 11. Aksesibilitas (WCAG 2.2 AA)

Target desain yang diuji, **bukan klaim sertifikasi**. [S4 pada PRD]

| Area | Ketentuan |
|---|---|
| Kontras | Teks ≥ 4,5:1; teks besar dan komponen UI ≥ 3:1 (token di bagian 3 sudah memenuhi). |
| Fokus | Cincin fokus selalu terlihat, ≥ 3 px, kontras ≥ 3:1; elemen fokus **tidak tertutup** header/banner lengket (`scroll-padding-top`). |
| Keyboard | Semua fungsi dapat dioperasikan dengan keyboard; urutan tab logis; tidak ada jebakan fokus kecuali modal yang sah (dengan `Esc`). |
| Target | Minimum 24 × 24 px (WCAG 2.2); rancangan memakai 44 × 44 px untuk kontrol utama. |
| Tarik-dan-lepas | Setiap fungsi *drag-and-drop* punya alternatif tombol (mis. unggah berkas). |
| Autentikasi | Tidak ada tes kognitif (CAPTCHA teka-teki). Izinkan *paste* dan pengelola kata sandi. |
| Masukan berulang | Jangan meminta data yang sama dua kali dalam satu alur; isi otomatis dari data yang sudah ada. |
| Label & error | Label terlihat, error teks per kolom, `aria-describedby`, ringkasan error dengan tautan. |
| Struktur | Satu `h1` per halaman, hierarki judul berurutan, landmark (`header`, `nav`, `main`, `footer`), tautan lompat. |
| Tabel | `<th scope>`, keterangan (`caption`), tabel data setara untuk setiap grafik. |
| Bahasa | `lang="id"` pada `<html>`. |
| Reflow | Tidak ada gulir dua arah pada lebar 320–360 px (kecuali tabel dalam wadahnya sendiri). |
| Teks | Dapat diperbesar 200% tanpa kehilangan fungsi; spasi teks dapat diubah. |
| Gerak | Hormati `prefers-reduced-motion`; tidak ada konten berkedip. |
| Status dinamis | Toast/hasil aksi memakai `role="status"`/`role="alert"`. |

Uji wajib (selaras AT-12): keyboard saja, pembaca layar (satu kombinasi dasar), lebar 360 px, pembesaran teks 200%, mode kontras tinggi OS.

---

## 12. Responsif dan performa

| Aspek | Ketentuan |
|---|---|
| Pendekatan | *Mobile-first*; dasar 360 px; tambah kolom di `sm`, `md`, `lg`. |
| Pola `<600 px` | Satu kolom; navigasi laci; tabel → kartu atau gulir internal; bilah aksi lengket di bawah untuk wizard. |
| Pola `600–899 px` | Dua kolom untuk kartu statistik; form tetap satu kolom. |
| Pola `≥900 px` | Sidebar tetap; grid dashboard 2–4 kolom; panel periksa dua kolom. |
| Berat halaman | Tanpa pustaka UI besar; JS seperlunya (Alpine/Livewire sesuai PRD); tanpa font/ikon/skrip dari CDN pihak ketiga. |
| Gambar | Hanya yang perlu; format efisien; `width`/`height` ditetapkan agar tidak menggeser tata letak; `loading="lazy"`. |
| Ketahanan | Web tetap berfungsi tanpa pengumuman, data, atau layanan eksternal (AT-12). |
| Target waktu | Sejalan PRD: p95 daftar/dashboard ≤ 3 detik pada dataset uji; indikator memuat (skeleton) untuk daftar dan grafik. |

---

## 13. Desain laporan PDF

Berlaku untuk FR-11. Format final menunggu keputusan D6; berikut usulan default.

- **Ukuran:** A4 potret (tabel lebar: lanskap). Margin 20 mm.
- **Kop:** nama dinas, judul laporan, kode laporan, periode, tanggal acuan. Logo ditempatkan setelah identitas resmi diputuskan.
- **Badan:** tabel bersih (header `surface-muted`, garis tipis), angka rata kanan, tipografi sama dengan web (font sistem; bila perlu *font* tertanam yang berlisensi).
- **Wajib tercantum pada setiap laporan:** kode laporan, waktu cetak (Asia/Jakarta), periode, kriteria, sumber, **status data** (mis. “hanya data terverifikasi”), cakupan scope.
- **Pengurus OKP:** per periode, dengan keterangan bila jumlah anggota adalah “dilaporkan organisasi”.
- **NIK:** tersamar default; data individu hanya sesuai permission.
- **Kaki halaman:** “Halaman X dari Y”, kode laporan.
- **Peringatan:** laporan ini bukan dokumen yang tidak dapat dimodifikasi; **tanpa tanda tangan elektronik resmi atau QR verifikasi** sampai ada persetujuan.
- **Cetak hitam-putih:** laporan tetap terbaca (jangan hanya mengandalkan warna; gunakan pola/label).

---

## 14. Implementasi: token CSS dan Tailwind

### 14.1 Token CSS
```css
:root {
  /* Warna */
  --color-brand-900: #0B2545;
  --color-brand-700: #13396B;
  --color-brand-600: #1B4F9C;
  --color-accent-400: #F2B705;
  --color-accent-700: #8A5A00;
  --color-bg: #F6F8FB;
  --color-surface: #FFFFFF;
  --color-surface-muted: #EEF1F5;
  --color-ink: #14213D;
  --color-ink-muted: #475467;
  --color-border: #D0D5DD;
  --color-border-strong: #667085;
  --color-focus: #2F6FDE;

  --color-success-fg: #0F6B3A;  --color-success-bg: #E7F6EC;
  --color-warning-fg: #7A4A00;  --color-warning-bg: #FFF4DB;
  --color-danger-fg:  #A4161A;  --color-danger-bg:  #FDECEC;
  --color-info-fg:    #0B5CAD;  --color-info-bg:    #E6F1FC;
  --color-neutral-fg: #344054;  --color-neutral-bg: #EEF1F5;

  /* Tipografi */
  --font-sans: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
  --font-mono: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;

  /* Bentuk & elevasi */
  --radius-sm: 6px; --radius-md: 10px; --radius-lg: 16px; --radius-full: 999px;
  --shadow-card: 0 1px 2px rgba(16,24,40,.06), 0 1px 3px rgba(16,24,40,.10);
  --shadow-overlay: 0 12px 32px rgba(16,24,40,.18);

  /* Jarak */
  --space-1: .25rem; --space-2: .5rem; --space-3: .75rem; --space-4: 1rem;
  --space-6: 1.5rem; --space-8: 2rem; --space-12: 3rem;
}

html { font-size: 100%; scroll-padding-top: 5rem; }
body { font-family: var(--font-sans); background: var(--color-bg); color: var(--color-ink); line-height: 1.5; }

:focus-visible { outline: 3px solid var(--color-focus); outline-offset: 2px; }

@media (prefers-reduced-motion: reduce) {
  * { animation: none !important; transition: none !important; scroll-behavior: auto !important; }
}
```

### 14.2 Pemetaan Tailwind (bila Tailwind dipilih; PRD mengharuskan memilih **satu**: Tailwind atau Bootstrap)
```js
// tailwind.config.js (potongan)
export default {
  theme: {
    extend: {
      colors: {
        brand: { 900: '#0B2545', 700: '#13396B', 600: '#1B4F9C' },
        accent: { 400: '#F2B705', 700: '#8A5A00' },
        surface: { DEFAULT: '#FFFFFF', muted: '#EEF1F5' },
        ink: { DEFAULT: '#14213D', muted: '#475467' },
        line: { DEFAULT: '#D0D5DD', strong: '#667085' },
        focus: '#2F6FDE',
        success: { fg: '#0F6B3A', bg: '#E7F6EC' },
        warning: { fg: '#7A4A00', bg: '#FFF4DB' },
        danger:  { fg: '#A4161A', bg: '#FDECEC' },
        info:    { fg: '#0B5CAD', bg: '#E6F1FC' },
      },
      fontFamily: { sans: ['system-ui','-apple-system','Segoe UI','Roboto','Arial','sans-serif'] },
      borderRadius: { sm: '6px', md: '10px', lg: '16px' },
      screens: { sm: '600px', md: '900px', lg: '1200px' },
    },
  },
};
```
Bila memakai Bootstrap, petakan token yang sama ke variabel Sass/CSS (`--bs-primary` = `brand-700`, dst.) tanpa menambah warna baru.

---

## 15. Daftar periksa desain

Sebelum menyerahkan setiap layar:

- [ ] Memakai token, tanpa nilai hex/px liar.
- [ ] Status memakai teks + ikon, bukan warna saja.
- [ ] Dapat dioperasikan dengan keyboard; fokus terlihat dan tidak tertutup.
- [ ] Teruji di 360 px dan pembesaran teks 200%.
- [ ] Label form terlihat; error per kolom dengan teks.
- [ ] Data kosong menampilkan “Belum ada data”; tidak ada angka demonstrasi.
- [ ] Statistik memuat denominator, tanggal acuan, dan cakupan.
- [ ] NIK tersamar; tidak ada NIK di URL, judul, atau pesan error.
- [ ] Tidak ada tombol export Excel; tidak ada skor IPP.
- [ ] Aksi berisiko memakai dialog konfirmasi (dan alasan bila tolak/kembalikan).
- [ ] Banner/modal dapat ditutup via keyboard dan HP; tidak berulang dalam sesi.
- [ ] Tidak ada ketergantungan pada CDN atau layanan eksternal untuk tampil.
- [ ] Data dummy diberi pita “DATA UJI” dan tidak ada di produksi.
- [ ] Logo/nama resmi masih berupa penampung sampai diputuskan Dispora.
