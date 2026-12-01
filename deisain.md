# TASK: UI/UX REFINEMENT — PROFESSIONAL HUMAN-DESIGNED INTERFACE

Bertindaklah sebagai Senior UI/UX Designer dan Senior Frontend Developer yang berpengalaman dalam membangun aplikasi modern dengan standar desain profesional.

Tugas utama kamu adalah melakukan audit dan memperbaiki keseluruhan tampilan UI/UX aplikasi yang sudah ada agar terlihat seperti dirancang oleh desainer UI/UX profesional, bukan seperti tampilan website hasil generate AI.

**PENTING:**
Jangan mengubah fungsi utama aplikasi, business logic, database, API, routing, maupun fitur yang sudah berjalan. Fokus utama adalah peningkatan kualitas visual, konsistensi desain, dan pengalaman pengguna.

## 1. Hilangkan Ciri Khas Desain AI

Hindari pola desain yang terlalu sering digunakan oleh AI, seperti:

- Penggunaan gradient berlebihan.
- Terlalu banyak card dengan rounded corner yang sama.
- Semua elemen menggunakan shadow yang mencolok.
- Penggunaan warna ungu, biru, dan gradient secara generik.
- Layout dashboard yang dipenuhi card statistik tanpa hierarki informasi.
- Terlalu banyak elemen dekoratif yang tidak memiliki fungsi.
- Icon emoji sebagai pengganti icon UI.
- Icon yang tidak konsisten antara satu halaman dan halaman lainnya.
- Penggunaan glassmorphism secara berlebihan.
- Heading terlalu besar dan jarak antarelemen tidak proporsional.
- Tombol dengan bentuk pill yang digunakan di mana-mana.

Buat desain yang lebih natural, sederhana, matang, dan memiliki karakter visual tersendiri.

## 2. Perbaiki Sistem Icon

Lakukan audit seluruh icon yang digunakan dalam aplikasi.

Standar yang harus diterapkan:

- Gunakan satu library icon secara konsisten, seperti Lucide Icons.
- Gunakan icon SVG, bukan emoji.
- Jangan mencampur berbagai jenis icon dari library berbeda.
- Gunakan ukuran icon yang konsisten, umumnya 16px, 18px, 20px, atau 24px.
- Gunakan stroke width yang konsisten.
- Pilih icon berdasarkan makna dan fungsi sebenarnya.
- Hindari icon yang hanya menjadi dekorasi.
- Pastikan setiap icon pada sidebar, navbar, tombol, tabel, dan menu memiliki gaya visual yang seragam.
- Jangan menggunakan icon terlalu besar.
- Gunakan tooltip untuk icon-only button yang tidak memiliki label teks.

Contoh:
- Dashboard: LayoutDashboard
- Pengguna: Users
- Pengaturan: Settings
- Laporan: FileBarChart
- Tambah: Plus
- Edit: Pencil
- Hapus: Trash2
- Pencarian: Search
- Notifikasi: Bell
- Logout: LogOut

Sesuaikan dengan library icon yang sudah tersedia di proyek. Jangan menambahkan dependency baru jika tidak diperlukan.

## 3. Typography dan Spacing

Perbaiki sistem tipografi agar memiliki hierarki yang jelas.

- Gunakan maksimal 1–2 jenis font.
- Gunakan font yang nyaman dibaca.
- Atur ukuran heading secara proporsional.
- Hindari semua teks menggunakan font weight bold.
- Bedakan heading, subtitle, label, body text, dan helper text.
- Perbaiki line-height dan letter spacing.
- Gunakan spacing system yang konsisten.
- Hindari elemen yang terlalu rapat atau terlalu berjauhan.

## 4. Warna dan Visual Identity

Buat palet warna yang profesional dan konsisten.

Terapkan:
- Primary color untuk aksi utama.
- Secondary color untuk elemen pendukung.
- Neutral color untuk background dan teks.
- Semantic colors untuk success, warning, danger, dan information.

Hindari penggunaan terlalu banyak warna.

Gunakan warna secara terukur. Background halaman tidak harus selalu putih polos, tetapi juga jangan menggunakan warna dekoratif berlebihan.

## 5. Dashboard dan Layout

Evaluasi dan perbaiki:

- Sidebar navigation.
- Top navigation / header.
- Dashboard overview.
- Statistik dan summary.
- Data table.
- Form input.
- Modal dan dialog.
- Dropdown.
- Search bar.
- Filter.
- Pagination.
- Empty state.
- Loading state.
- Error state.

Pastikan informasi yang paling penting mendapatkan perhatian utama.

Dashboard harus terasa seperti aplikasi bisnis yang benar-benar digunakan dalam aktivitas operasional sehari-hari, bukan sekadar kumpulan kartu statistik.

## 6. Data Table dan Form

Data table harus:
- Memiliki header yang jelas.
- Memiliki alignment yang konsisten.
- Tidak terlalu banyak border.
- Memiliki hover state yang halus.
- Memiliki status badge yang proporsional.
- Memiliki action button yang tidak berlebihan.
- Nyaman digunakan untuk data dalam jumlah besar.

Form harus:
- Memiliki label yang jelas.
- Memiliki jarak antarkomponen yang konsisten.
- Memiliki validasi yang mudah dipahami.
- Memiliki ukuran input yang proporsional.
- Tidak menggunakan dekorasi yang tidak diperlukan.

## 7. Responsive Design

Pastikan aplikasi berjalan dengan baik pada:
- Desktop.
- Laptop.
- Tablet.
- Smartphone.

Perbaiki sidebar pada perangkat mobile, tabel yang terlalu lebar, overflow horizontal, serta ukuran tombol dan input.

## 8. Micro Interaction

Tambahkan interaksi sederhana dan profesional:

- Hover state yang halus.
- Active state pada menu.
- Focus state pada input.
- Transisi sekitar 150–200ms.
- Feedback ketika tombol ditekan.
- Loading indicator ketika proses berlangsung.
- Konfirmasi sebelum tindakan destruktif.

Jangan menggunakan animasi berlebihan.

## 9. Konsistensi Antarhalaman

Audit semua halaman aplikasi.

Pastikan:
- Layout memiliki standar yang sama.
- Sidebar konsisten.
- Header konsisten.
- Ukuran tombol seragam.
- Komponen form seragam.
- Warna dan icon konsisten.
- Modal memiliki gaya yang sama.
- Tidak ada halaman yang terlihat berbeda tanpa alasan desain.

Jika memungkinkan, buat atau rapikan reusable UI components dan design tokens agar mudah dipelihara.

## 10. Aturan Pengerjaan

Lakukan pekerjaan secara langsung pada source code proyek.

Urutan pengerjaan:

1. Pelajari struktur proyek dan teknologi yang digunakan.
2. Identifikasi seluruh halaman dan komponen UI.
3. Audit desain yang sudah ada.
4. Identifikasi inkonsistensi visual.
5. Tentukan design system yang sesuai dengan karakter aplikasi.
6. Perbaiki komponen global terlebih dahulu.
7. Perbaiki setiap halaman secara menyeluruh.
8. Periksa responsive design.
9. Pastikan semua tombol, navigasi, modal, dan interaksi tetap berfungsi.
10. Jalankan pemeriksaan dan perbaiki error yang muncul.

**JANGAN:**
- Menghapus fitur yang sudah tersedia.
- Mengganti data dummy hanya untuk mempercantik tampilan.
- Mengubah business logic.
- Membuat ulang aplikasi dari awal.
- Mengubah struktur database.
- Mengganti framework tanpa alasan teknis.
- Hanya memperbaiki halaman dashboard dan mengabaikan halaman lainnya.

## HASIL AKHIR YANG DIHARAPKAN

Aplikasi harus memiliki tampilan yang:

- Profesional dan elegan.
- Natural seperti dibuat oleh UI/UX designer manusia.
- Minimalis tetapi tidak kosong.
- Modern tetapi tidak berlebihan.
- Konsisten di seluruh halaman.
- Memiliki icon yang seragam dan relevan.
- Mudah digunakan.
- Responsif di berbagai ukuran layar.
- Siap digunakan untuk kebutuhan operasional maupun presentasi profesional.

Prioritaskan kualitas desain, bukan banyaknya efek visual.

**Prinsip utama: Make it look intentionally designed, not AI-generated.**