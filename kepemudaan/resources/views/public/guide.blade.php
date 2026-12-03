@extends('layouts.app')

@section('title', 'Panduan Pendaftaran & Alur Verifikasi — Dispora Muara Enim')
@section('description', 'Panduan resmi pendataan pemuda 6 langkah, alur verifikasi berjenjang, pendaftaran OKP, Cek NIK, dan keamanan data di Portal Kepemudaan Dispora Kabupaten Muara Enim.')

@section('content')
<style>
.gd-wrap {
    max-width: 1120px;
    margin: 0 auto;
    padding: 1.75rem 1.25rem 4rem;
}
.gd-hero {
    position: relative;
    overflow: hidden;
    border-radius: 20px;
    padding: clamp(1.75rem, 4vw, 3rem);
    background: linear-gradient(135deg, #0b1f3a 0%, #12315a 55%, #194579 100%);
    color: #fff;
    box-shadow: 0 22px 48px -18px rgba(11, 31, 58, 0.45);
    margin-bottom: 2.25rem;
}
.gd-hero::before {
    content: "";
    position: absolute;
    inset: 0;
    background:
        radial-gradient(circle at 88% 18%, rgba(234, 179, 8, 0.24), transparent 42%),
        radial-gradient(circle at 12% 90%, rgba(56, 189, 248, 0.16), transparent 45%);
    pointer-events: none;
}
.gd-hero__inner {
    position: relative;
    z-index: 1;
    display: grid;
    grid-template-columns: minmax(0, 1.45fr) minmax(0, 0.85fr);
    gap: 2rem;
    align-items: center;
}
@media (max-width: 860px) {
    .gd-hero__inner {
        grid-template-columns: 1fr;
    }
}
.gd-pill {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    padding: 0.35rem 0.85rem;
    border-radius: 999px;
    background: rgba(250, 204, 21, 0.16);
    border: 1px solid rgba(250, 204, 21, 0.38);
    color: #fde047;
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    margin-bottom: 1rem;
}
.gd-hero__title {
    font-size: clamp(1.65rem, 3.2vw, 2.45rem);
    line-height: 1.2;
    font-weight: 800;
    color: #fff;
    margin: 0 0 0.85rem 0;
    letter-spacing: -0.02em;
}
.gd-hero__desc {
    font-size: 0.975rem;
    line-height: 1.65;
    color: rgba(241, 245, 249, 0.88);
    margin: 0 0 1.4rem 0;
    max-width: 60ch;
}
.gd-hero__actions {
    display: flex;
    flex-wrap: wrap;
    gap: 0.75rem;
}
.gd-btn-gold {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    padding: 0.7rem 1.25rem;
    border-radius: 10px;
    background: linear-gradient(135deg, #eab308, #f59e0b);
    color: #0b1f3a;
    font-weight: 700;
    font-size: 0.875rem;
    text-decoration: none;
    box-shadow: 0 8px 20px -6px rgba(234, 179, 8, 0.55);
    transition: transform 150ms ease, filter 150ms ease;
}
.gd-btn-gold:hover { transform: translateY(-1px); filter: brightness(1.05); }
.gd-btn-ghost {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    padding: 0.7rem 1.15rem;
    border-radius: 10px;
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.24);
    color: #fff;
    font-weight: 600;
    font-size: 0.875rem;
    text-decoration: none;
    transition: background-color 150ms ease;
}
.gd-btn-ghost:hover { background: rgba(255, 255, 255, 0.18); }

.gd-summary-box {
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.16);
    border-radius: 16px;
    padding: 1.25rem;
    backdrop-filter: blur(8px);
}
.gd-summary-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 0.75rem;
}
.gd-stat-tile {
    background: rgba(11, 31, 58, 0.45);
    border: 1px solid rgba(255, 255, 255, 0.12);
    border-radius: 12px;
    padding: 0.85rem 0.9rem;
}
.gd-stat-tile__val {
    font-size: 1.35rem;
    font-weight: 800;
    color: #fde047;
    line-height: 1.15;
}
.gd-stat-tile__lbl {
    font-size: 0.74rem;
    color: rgba(226, 232, 240, 0.85);
    margin-top: 0.25rem;
}

.gd-toc {
    display: flex;
    flex-wrap: wrap;
    gap: 0.55rem;
    margin-bottom: 2.25rem;
    padding: 0.85rem 1rem;
    background: var(--color-surface);
    border: 1px solid var(--color-border);
    border-radius: 14px;
    align-items: center;
}
.gd-toc__label {
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: var(--color-ink-muted);
    margin-right: 0.35rem;
}
.gd-toc__link {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    padding: 0.4rem 0.8rem;
    border-radius: 999px;
    background: var(--color-surface-muted);
    border: 1px solid var(--color-border);
    color: var(--color-ink);
    font-size: 0.8125rem;
    font-weight: 600;
    text-decoration: none;
    transition: all 150ms ease;
}
.gd-toc__link:hover {
    border-color: var(--color-brand-700, #163a63);
    color: var(--color-brand-700, #163a63);
    background: color-mix(in srgb, var(--color-brand-700, #163a63) 8%, var(--color-surface));
}

.gd-section {
    margin-bottom: 2.75rem;
    scroll-margin-top: 5.5rem;
}
.gd-sec-head {
    margin-bottom: 1.35rem;
}
.gd-sec-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: var(--color-accent-600, #b45309);
    margin-bottom: 0.35rem;
}
.dark .gd-sec-eyebrow { color: #fbbf24; }
.gd-sec-title {
    font-size: clamp(1.25rem, 2.2vw, 1.65rem);
    font-weight: 800;
    color: var(--color-heading, var(--color-brand-900));
    margin: 0 0 0.35rem 0;
}
.gd-sec-sub {
    font-size: 0.925rem;
    color: var(--color-ink-muted);
    margin: 0;
    max-width: 68ch;
    line-height: 1.6;
}

.gd-grid-4 {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(min(100%, 240px), 1fr));
    gap: 1rem;
}
.gd-grid-3 {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(min(100%, 290px), 1fr));
    gap: 1.15rem;
}
.gd-grid-2 {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(min(100%, 340px), 1fr));
    gap: 1.25rem;
}

.gd-card {
    background: var(--color-surface);
    border: 1px solid var(--color-border);
    border-radius: 14px;
    padding: 1.35rem;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
    transition: transform 160ms ease, box-shadow 160ms ease, border-color 160ms ease;
}
.gd-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 26px -10px rgba(15, 23, 42, 0.12);
    border-color: color-mix(in srgb, var(--color-brand-700, #163a63) 35%, var(--color-border));
}
.gd-icon-badge {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 0.9rem;
    background: color-mix(in srgb, var(--color-brand-700, #163a63) 10%, var(--color-surface));
    color: var(--color-brand-700, #163a63);
}
.gd-icon-badge--gold {
    background: rgba(234, 179, 8, 0.15);
    color: #b45309;
}
.dark .gd-icon-badge--gold { color: #fbbf24; }
.gd-icon-badge--green {
    background: rgba(22, 163, 74, 0.14);
    color: #15803d;
}
.dark .gd-icon-badge--green { color: #4ade80; }

.gd-step-card {
    position: relative;
    background: var(--color-surface);
    border: 1px solid var(--color-border);
    border-radius: 14px;
    padding: 1.3rem;
    display: flex;
    flex-direction: column;
    gap: 0.65rem;
}
.gd-step-card--final {
    border-color: color-mix(in srgb, #eab308 55%, var(--color-border));
    background: color-mix(in srgb, #eab308 5%, var(--color-surface));
}
.gd-step-num {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border-radius: 10px;
    background: linear-gradient(135deg, #0b1f3a, #1d4e89);
    color: #fde047;
    font-weight: 800;
    font-size: 0.875rem;
    flex-shrink: 0;
}
.gd-step-card--final .gd-step-num {
    background: linear-gradient(135deg, #ca8a04, #eab308);
    color: #0b1f3a;
}

.gd-tier-card {
    background: var(--color-surface);
    border: 1px solid var(--color-border);
    border-top: 4px solid var(--color-brand-700, #163a63);
    border-radius: 14px;
    padding: 1.4rem;
    display: flex;
    flex-direction: column;
    gap: 0.65rem;
}
.gd-tier-card--2 { border-top-color: #2563eb; }
.gd-tier-card--3 { border-top-color: #eab308; }

.gd-status-legend {
    margin-top: 1.25rem;
    background: var(--color-surface-muted);
    border: 1px solid var(--color-border);
    border-radius: 14px;
    padding: 1.15rem 1.25rem;
}
.gd-status-chips {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(min(100%, 240px), 1fr));
    gap: 0.7rem;
    margin-top: 0.75rem;
}
.gd-status-row {
    display: flex;
    align-items: flex-start;
    gap: 0.6rem;
    font-size: 0.8125rem;
    color: var(--color-ink-muted);
    line-height: 1.45;
}

.gd-checklist {
    list-style: none;
    padding: 0;
    margin: 0.75rem 0 0;
    display: flex;
    flex-direction: column;
    gap: 0.65rem;
}
.gd-checklist li {
    display: flex;
    align-items: flex-start;
    gap: 0.6rem;
    font-size: 0.875rem;
    line-height: 1.55;
    color: var(--color-ink-muted);
}
.gd-checklist li strong { color: var(--color-ink); }

.gd-faq-item {
    background: var(--color-surface);
    border: 1px solid var(--color-border);
    border-radius: 12px;
    overflow: hidden;
    transition: border-color 150ms ease;
}
.gd-faq-item.is-open {
    border-color: color-mix(in srgb, var(--color-brand-700, #163a63) 45%, var(--color-border));
}
.gd-faq-btn {
    width: 100%;
    text-align: left;
    padding: 1.05rem 1.25rem;
    background: transparent;
    border: none;
    color: var(--color-ink);
    font-weight: 700;
    font-size: 0.9375rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    cursor: pointer;
}
.gd-faq-body {
    padding: 0 1.25rem 1.15rem;
    font-size: 0.8875rem;
    line-height: 1.65;
    color: var(--color-ink-muted);
}

.gd-cta-banner {
    border-radius: 18px;
    padding: clamp(1.5rem, 3.5vw, 2.5rem);
    background: linear-gradient(135deg, #0b1f3a 0%, #163a63 100%);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 1.5rem;
    box-shadow: 0 18px 40px -16px rgba(11, 31, 58, 0.4);
}
</style>

<div class="gd-wrap">

    {{-- Top Navigation / Breadcrumb --}}
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:0.75rem;margin-bottom:1.15rem;">
        <a href="{{ route('home') }}" class="btn-back">
            <x-icon name="arrow-left" size="14" />
            <span>Kembali ke Beranda</span>
        </a>
        <nav aria-label="Breadcrumb" style="font-size:0.8125rem;color:var(--color-ink-muted);">
            <a href="{{ route('home') }}" style="color:var(--color-brand-600);text-decoration:none;font-weight:600;">Beranda</a>
            <span style="margin:0 0.4rem;">/</span>
            <span aria-current="page">Panduan Pendaftaran &amp; Verifikasi</span>
        </nav>
    </div>

    {{-- ===================================================================== --}}
    {{-- HERO BANNER                                                           --}}
    {{-- ===================================================================== --}}
    <section class="gd-hero" aria-labelledby="judul-panduan">
        <div class="gd-hero__inner">
            <div>
                <div class="gd-pill">
                    <x-icon name="sparkles" size="13" />
                    <span>Panduan Resmi · Dispora Kab. Muara Enim</span>
                </div>
                <h1 id="judul-panduan" class="gd-hero__title">
                    Panduan Pendataan Pemuda &amp; Organisasi Kepemudaan (OKP)
                </h1>
                <p class="gd-hero__desc">
                    Pelajari syarat pendaftaran, alur pengisian formulir 6 langkah yang terstruktur, mekanisme verifikasi berjenjang 3 tingkat, hingga layanan Cek NIK dan Pusat Bantuan Akun secara lengkap.
                </p>
                <div class="gd-hero__actions">
                    @guest
                        <a href="{{ route('register') }}" class="gd-btn-gold">
                            <x-icon name="user-plus" size="16" />
                            <span>Daftar Akun Pemuda</span>
                        </a>
                        <a href="{{ route('register.okp') }}" class="gd-btn-ghost">
                            <x-icon name="landmark" size="16" />
                            <span>Daftar Organisasi (OKP)</span>
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}" class="gd-btn-gold">
                            <x-icon name="layout-dashboard" size="16" />
                            <span>Buka Dashboard Saya</span>
                        </a>
                    @endguest
                    <a href="{{ route('nik.check.page') }}" class="gd-btn-ghost">
                        <x-icon name="search" size="16" />
                        <span>Cek Status NIK</span>
                    </a>
                </div>
            </div>

            <div class="gd-summary-box" aria-label="Ringkasan cakupan layanan">
                <div style="font-size:0.75rem;font-weight:700;letter-spacing:0.05em;text-transform:uppercase;color:rgba(253,224,71,0.92);margin-bottom:0.75rem;">
                    Ringkasan Sistem Portal
                </div>
                <div class="gd-summary-grid">
                    <div class="gd-stat-tile">
                        <div class="gd-stat-tile__val">16–30 Thn</div>
                        <div class="gd-stat-tile__lbl">Usia Pemuda (UU 40/2009)</div>
                    </div>
                    <div class="gd-stat-tile">
                        <div class="gd-stat-tile__val">6 Langkah</div>
                        <div class="gd-stat-tile__lbl">Formulir Profil Terstruktur</div>
                    </div>
                    <div class="gd-stat-tile">
                        <div class="gd-stat-tile__val">22 Kec.</div>
                        <div class="gd-stat-tile__lbl">&amp; 256 Kel./Desa Resmi</div>
                    </div>
                    <div class="gd-stat-tile">
                        <div class="gd-stat-tile__val">3 Tingkat</div>
                        <div class="gd-stat-tile__lbl">Verifikasi Berjenjang</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Navigasi Cepat (Quick Jump) --}}
    <nav class="gd-toc" aria-label="Daftar isi panduan">
        <span class="gd-toc__label">Loncat ke:</span>
        <a href="#syarat-kriteria" class="gd-toc__link">1. Syarat &amp; Dokumen</a>
        <a href="#alur-6-langkah" class="gd-toc__link">2. Formulir 6 Langkah</a>
        <a href="#verifikasi-berjenjang" class="gd-toc__link">3. Verifikasi 3 Tingkat</a>
        <a href="#panduan-okp-klaim" class="gd-toc__link">4. OKP &amp; Cek NIK</a>
        <a href="#faq-panduan" class="gd-toc__link">5. Tanya Jawab (FAQ)</a>
    </nav>

    {{-- ===================================================================== --}}
    {{-- 1. SYARAT KELAYAKAN & DOKUMEN PERSIAPAN                               --}}
    {{-- ===================================================================== --}}
    <section id="syarat-kriteria" class="gd-section" aria-labelledby="sec-1">
        <div class="gd-sec-head">
            <div class="gd-sec-eyebrow">Bagian 01 · Persiapan Awal</div>
            <h2 id="sec-1" class="gd-sec-title">Syarat Kelayakan &amp; Berkas yang Perlu Disiapkan</h2>
            <p class="gd-sec-sub">
                Pastikan Anda memenuhi kriteria berikut dan menyiapkan berkas identitas yang terbaca jelas sebelum memulai pengisian profil.
            </p>
        </div>

        <div class="gd-grid-4">
            <article class="gd-card">
                <div class="gd-icon-badge gd-icon-badge--gold">
                    <x-icon name="calendar" size="21" />
                </div>
                <h3 style="font-size:1rem;font-weight:700;color:var(--color-ink);margin:0 0 0.4rem 0;">Usia 16 s.d. 30 Tahun</h3>
                <p style="font-size:0.86rem;line-height:1.6;color:var(--color-ink-muted);margin:0;">
                    Mengacu pada <strong>UU No. 40 Tahun 2009</strong> tentang Kepemudaan. Sistem menghitung usia secara otomatis dan real-time berdasarkan tanggal lahir Anda.
                </p>
            </article>

            <article class="gd-card">
                <div class="gd-icon-badge">
                    <x-icon name="map-pin" size="21" />
                </div>
                <h3 style="font-size:1rem;font-weight:700;color:var(--color-ink);margin:0 0 0.4rem 0;">Warga / Domisili Muara Enim</h3>
                <p style="font-size:0.86rem;line-height:1.6;color:var(--color-ink-muted);margin:0;">
                    Memiliki NIK 16 digit yang sah dan tercatat pada salah satu dari <strong>22 Kecamatan &amp; 256 Kelurahan/Desa</strong> di Kabupaten Muara Enim (alamat KTP dan domisili disimpan terpisah).
                </p>
            </article>

            <article class="gd-card">
                <div class="gd-icon-badge gd-icon-badge--green">
                    <x-icon name="file-check" size="21" />
                </div>
                <h3 style="font-size:1rem;font-weight:700;color:var(--color-ink);margin:0 0 0.4rem 0;">Bukti Identitas (Maks 3 MB)</h3>
                <p style="font-size:0.86rem;line-height:1.6;color:var(--color-ink-muted);margin:0;">
                    Siapkan foto/scan <strong>salah satu</strong>: KTP, Kartu Keluarga (KK), KIA, atau Kartu Pelajar dalam format <strong>JPEG, PNG, atau PDF</strong> yang terang dan tidak buram.
                </p>
            </article>

            <article class="gd-card">
                <div class="gd-icon-badge">
                    <x-icon name="shield-check" size="21" />
                </div>
                <h3 style="font-size:1rem;font-weight:700;color:var(--color-ink);margin:0 0 0.4rem 0;">Satu NIK Satu Profil Aman</h3>
                <p style="font-size:0.86rem;line-height:1.6;color:var(--color-ink-muted);margin:0;">
                    NIK dienkripsi dengan standar <strong>AES-256</strong> dan dilindungi sidik jari HMAC untuk mencegah data ganda. Dokumen identitas disimpan di ruang privat dan setiap aksesnya diaudit.
                </p>
            </article>
        </div>
    </section>

    {{-- ===================================================================== --}}
    {{-- 2. ALUR PENGISIAN FORMULIR PROFIL PEMUDA (6 LANGKAH)                  --}}
    {{-- ===================================================================== --}}
    <section id="alur-6-langkah" class="gd-section" aria-labelledby="sec-2">
        <div class="gd-sec-head">
            <div class="gd-sec-eyebrow">Bagian 02 · Alur Pengisian Formulir Pemuda</div>
            <h2 id="sec-2" class="gd-sec-title">6 Langkah Pengisian Profil yang Rapi &amp; Terstruktur</h2>
            <p class="gd-sec-sub">
                Setelah mendaftar akun dan masuk ke portal, Anda akan dipandu melewati 6 tahap singkat. Data pada Langkah 1–5 ditampung sementara agar tidak hilang saat berpindah langkah, lalu <strong>disimpan permanen satu kali di Langkah 6 (Review &amp; Kirim)</strong>.
            </p>
        </div>

        <div class="gd-grid-3">
            <article class="gd-step-card">
                <div style="display:flex;align-items:center;justify-content:space-between;gap:0.5rem;">
                    <span class="gd-step-num">1</span>
                    <span class="badge badge-info" style="font-size:0.7rem;">Wajib</span>
                </div>
                <h3 style="font-size:1rem;font-weight:700;color:var(--color-ink);margin:0;">Identitas Dasar</h3>
                <p style="font-size:0.855rem;line-height:1.6;color:var(--color-ink-muted);margin:0;">
                    Periksa data awal hasil pendaftaran (Nama Lengkap, NIK tersamar, Tanggal Lahir, Jenis Kelamin), lalu lengkapi <strong>Tempat Lahir</strong> serta <strong>Nomor HP &amp; Email</strong> (opsional).
                </p>
            </article>

            <article class="gd-step-card">
                <div style="display:flex;align-items:center;justify-content:space-between;gap:0.5rem;">
                    <span class="gd-step-num">2</span>
                    <span class="badge badge-info" style="font-size:0.7rem;">Wajib</span>
                </div>
                <h3 style="font-size:1rem;font-weight:700;color:var(--color-ink);margin:0;">Wilayah &amp; Dokumen</h3>
                <p style="font-size:0.855rem;line-height:1.6;color:var(--color-ink-muted);margin:0;">
                    Pilih <strong>Kecamatan &amp; Kelurahan/Desa</strong> sesuai KTP (terintegrasi kode resmi Kemendagri), isi alamat domisili bila berbeda, dan unggah <strong>Bukti Identitas</strong> (KTP/KK/KIA/Kartu Pelajar).
                </p>
            </article>

            <article class="gd-step-card">
                <div style="display:flex;align-items:center;justify-content:space-between;gap:0.5rem;">
                    <span class="gd-step-num">3</span>
                    <span class="badge badge-info" style="font-size:0.7rem;">Wajib</span>
                </div>
                <h3 style="font-size:1rem;font-weight:700;color:var(--color-ink);margin:0;">Pendidikan &amp; Minat</h3>
                <p style="font-size:0.855rem;line-height:1.6;color:var(--color-ink-muted);margin:0;">
                    Pilih <strong>Pendidikan Terakhir</strong>, isi nama sekolah/kampus, status sekolah/kuliah, status pekerjaan (bekerja/wirausaha/pelajar), serta pilih <strong>Bidang Minat</strong> Anda.
                </p>
            </article>

            <article class="gd-step-card">
                <div style="display:flex;align-items:center;justify-content:space-between;gap:0.5rem;">
                    <span class="gd-step-num">4</span>
                    <span class="badge badge-neutral" style="font-size:0.7rem;">Opsional · Multi-Entri</span>
                </div>
                <h3 style="font-size:1rem;font-weight:700;color:var(--color-ink);margin:0;">Prestasi &amp; Penghargaan</h3>
                <p style="font-size:0.855rem;line-height:1.6;color:var(--color-ink-muted);margin:0;">
                    Catat satu atau lebih prestasi kejuaraan, inovasi, atau penghargaan (tingkat Desa hingga Internasional). Prestasi terverifikasi akan disorot sebagai potensi pemuda daerah di Dashboard Dispora.
                </p>
            </article>

            <article class="gd-step-card">
                <div style="display:flex;align-items:center;justify-content:space-between;gap:0.5rem;">
                    <span class="gd-step-num">5</span>
                    <span class="badge badge-neutral" style="font-size:0.7rem;">Opsional · Multi-Entri</span>
                </div>
                <h3 style="font-size:1rem;font-weight:700;color:var(--color-ink);margin:0;">Organisasi &amp; Kegiatan</h3>
                <p style="font-size:0.855rem;line-height:1.6;color:var(--color-ink-muted);margin:0;">
                    Cari &amp; pilih organisasi dari <strong>database OKP Dispora</strong> atau gunakan <strong>Ketik Manual (Formalitas)</strong> bila belum terdaftar, tentukan status (<em>Sedang Aktif</em> / <em>Pernah Mengikuti</em>), dan catat pelatihan/kegiatan.
                </p>
            </article>

            <article class="gd-step-card gd-step-card--final">
                <div style="display:flex;align-items:center;justify-content:space-between;gap:0.5rem;">
                    <span class="gd-step-num">6</span>
                    <span class="badge badge-success" style="font-size:0.7rem;">Simpan &amp; Kirim Final</span>
                </div>
                <h3 style="font-size:1rem;font-weight:700;color:var(--color-ink);margin:0;">Review &amp; Kirim Pengajuan</h3>
                <p style="font-size:0.855rem;line-height:1.6;color:var(--color-ink-muted);margin:0;">
                    Periksa seluruh ringkasan data dari Langkah 1–5 dan indikator kelengkapan. Pilih <strong>Simpan Data (Draft)</strong> bila masih ingin melengkapi, atau klik <strong>Simpan &amp; Kirim Pengajuan</strong> untuk masuk antrean verifikasi.
                </p>
            </article>
        </div>
    </section>

    {{-- ===================================================================== --}}
    {{-- 3. ALUR VERIFIKASI BERJENJANG (3 TINGKAT)                             --}}
    {{-- ===================================================================== --}}
    <section id="verifikasi-berjenjang" class="gd-section" aria-labelledby="sec-3">
        <div class="gd-sec-head">
            <div class="gd-sec-eyebrow">Bagian 03 · Proses Validasi Resmi</div>
            <h2 id="sec-3" class="gd-sec-title">Alur Verifikasi Berjenjang 3 Tingkat</h2>
            <p class="gd-sec-sub">
                Setiap pengajuan profil pemuda diperiksa secara berjenjang untuk menjamin keakuratan data di tingkat kelurahan/desa, kecamatan, hingga kabupaten.
            </p>
        </div>

        <div class="gd-grid-3">
            <article class="gd-tier-card">
                <div style="display:flex;align-items:center;justify-content:space-between;">
                    <span class="badge badge-info">Tahap 1</span>
                    <x-icon name="map-pin" size="18" style="color:var(--color-brand-700);" />
                </div>
                <h3 style="font-size:1.05rem;font-weight:700;color:var(--color-ink);margin:0;">Operator Kelurahan / Desa</h3>
                <p style="font-size:0.865rem;line-height:1.6;color:var(--color-ink-muted);margin:0;">
                    Pihak <strong>Operator Kelurahan/Desa</strong> memeriksa kesesuaian data diri, alamat KTP/domisili, serta kejelasan dokumen bukti identitas yang diunggah pada wilayah tugasnya.
                </p>
            </article>

            <article class="gd-tier-card gd-tier-card--2">
                <div style="display:flex;align-items:center;justify-content:space-between;">
                    <span class="badge badge-primary">Tahap 2</span>
                    <x-icon name="clipboard-check" size="18" style="color:#2563eb;" />
                </div>
                <h3 style="font-size:1.05rem;font-weight:700;color:var(--color-ink);margin:0;">Operator Kecamatan</h3>
                <p style="font-size:0.865rem;line-height:1.6;color:var(--color-ink-muted);margin:0;">
                    Pengajuan yang lolos dari tingkat Kelurahan/Desa diteruskan otomatis ke pihak <strong>Operator Kecamatan</strong> untuk validasi lintas kelurahan/desa di wilayah kecamatan.
                </p>
            </article>

            <article class="gd-tier-card gd-tier-card--3">
                <div style="display:flex;align-items:center;justify-content:space-between;">
                    <span class="badge badge-success">Tahap 3 · Pengesahan</span>
                    <x-icon name="award" size="18" style="color:#b45309;" />
                </div>
                <h3 style="font-size:1.05rem;font-weight:700;color:var(--color-ink);margin:0;">Verifikator Dispora (Final)</h3>
                <p style="font-size:0.865rem;line-height:1.6;color:var(--color-ink-muted);margin:0;">
                    <strong>Dispora Kabupaten Muara Enim</strong> mengesahkan profil secara resmi. Setelah disetujui, Anda tercatat di database resmi kabupaten dan dapat mengunduh <strong>Kartu Digital Pemuda (E-Card PDF)</strong>.
                </p>
            </article>
        </div>

        {{-- Legenda Status Pengajuan --}}
        <div class="gd-status-legend">
            <div style="font-size:0.85rem;font-weight:700;color:var(--color-ink);">Arti Status pada Halaman "Status Pengajuan":</div>
            <div class="gd-status-chips">
                <div class="gd-status-row">
                    <span class="badge badge-neutral" style="flex-shrink:0;">Draft</span>
                    <span>Data tersimpan sementara, belum dikirim ke pihak Operator Kelurahan/Desa.</span>
                </div>
                <div class="gd-status-row">
                    <span class="badge badge-info" style="flex-shrink:0;">Menunggu</span>
                    <span>Sedang dalam antrean pemeriksaan Operator Kelurahan/Desa, Kecamatan, atau Dispora.</span>
                </div>
                <div class="gd-status-row">
                    <span class="badge badge-warning" style="flex-shrink:0;">Perlu Perbaikan</span>
                    <span>Dikembalikan petugas beserta catatan revisi. Perbaiki data lalu kirim ulang.</span>
                </div>
                <div class="gd-status-row">
                    <span class="badge badge-success" style="flex-shrink:0;">Disetujui</span>
                    <span>Profil sah terdaftar di Dispora Muara Enim &amp; E-Card Digital aktif.</span>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================================================================== --}}
    {{-- 4. PANDUAN OKP, CEK NIK / KLAIM PROFIL, & PUSAT BANTUAN               --}}
    {{-- ===================================================================== --}}
    <section id="panduan-okp-klaim" class="gd-section" aria-labelledby="sec-4">
        <div class="gd-sec-head">
            <div class="gd-sec-eyebrow">Bagian 04 · Layanan OKP &amp; Bantuan Mandiri</div>
            <h2 id="sec-4" class="gd-sec-title">Pendaftaran Organisasi (OKP), Cek NIK &amp; Pusat Bantuan</h2>
            <p class="gd-sec-sub">
                Selain pendataan individu pemuda, portal juga memfasilitasi organisasi kepemudaan serta layanan klaim profil dan pemulihan akun.
            </p>
        </div>

        <div class="gd-grid-2">
            {{-- Kartu OKP --}}
            <article class="gd-card" style="display:flex;flex-direction:column;justify-content:space-between;gap:1.15rem;">
                <div>
                    <div class="gd-icon-badge">
                        <x-icon name="landmark" size="21" />
                    </div>
                    <h3 style="font-size:1.1rem;font-weight:700;color:var(--color-ink);margin:0 0 0.4rem 0;">
                        Alur Pendaftaran Organisasi Kepemudaan (OKP)
                    </h3>
                    <p style="font-size:0.875rem;color:var(--color-ink-muted);margin:0;line-height:1.55;">
                        Diperuntukkan bagi Karang Taruna, KNPI, Pramuka, OKP keagamaan, maupun komunitas kepemudaan di Muara Enim.
                    </p>
                    <ul class="gd-checklist">
                        <li>
                            <x-icon name="check-circle" size="16" style="color:#16a34a;flex-shrink:0;margin-top:2px;" />
                            <span><strong>1. Registrasi Akun Pengurus:</strong> Isi data organisasi, jenis OKP, lokasi kelurahan/desa, nomor SK/legalitas, serta akun Admin OKP.</span>
                        </li>
                        <li>
                            <x-icon name="check-circle" size="16" style="color:#16a34a;flex-shrink:0;margin-top:2px;" />
                            <span><strong>2. Verifikasi Admin Dispora:</strong> Dispora memeriksa kelayakan &amp; legalitas organisasi sebelum mengaktifkan status OKP resmi.</span>
                        </li>
                        <li>
                            <x-icon name="check-circle" size="16" style="color:#16a34a;flex-shrink:0;margin-top:2px;" />
                            <span><strong>3. Kelola Portal OKP:</strong> Setelah disetujui, pengurus dapat mencatat periode &amp; pengurus, mengonfirmasi anggota pemuda, mengajukan kegiatan, dan mengisi <em>Laporan Keaktifan Tahunan</em>.</span>
                        </li>
                    </ul>
                </div>
                <div>
                    <a href="{{ route('register.okp') }}" class="btn btn-secondary btn-sm">
                        <x-icon name="landmark" size="14" />
                        <span>Daftar Organisasi (OKP)</span>
                    </a>
                </div>
            </article>

            {{-- Kartu Cek NIK & Bantuan Akun --}}
            <article class="gd-card" style="display:flex;flex-direction:column;justify-content:space-between;gap:1.15rem;">
                <div>
                    <div class="gd-icon-badge gd-icon-badge--gold">
                        <x-icon name="key" size="21" />
                    </div>
                    <h3 style="font-size:1.1rem;font-weight:700;color:var(--color-ink);margin:0 0 0.4rem 0;">
                        Cek NIK, Klaim Profil &amp; Pusat Bantuan Akun
                    </h3>
                    <p style="font-size:0.875rem;color:var(--color-ink-muted);margin:0;line-height:1.55;">
                        Layanan mandiri tanpa perlu datang ke kantor terlebih dahulu untuk memastikan status data atau memulihkan akses akun.
                    </p>
                    <ul class="gd-checklist">
                        <li>
                            <x-icon name="check-circle" size="16" style="color:#d97706;flex-shrink:0;margin-top:2px;" />
                            <span><strong>Sudah Didata Operator?</strong> Cek lewat menu <strong>Cek NIK</strong> dengan NIK 16 digit + Tanggal Lahir. Jika profil Anda sudah diinput oleh pihak Operator Kelurahan/Desa, klik <strong>Klaim Profil</strong> untuk membuat akun login pribadi.</span>
                        </li>
                        <li>
                            <x-icon name="check-circle" size="16" style="color:#d97706;flex-shrink:0;margin-top:2px;" />
                            <span><strong>Lupa Username / Sandi / Ganti Kontak?</strong> Kirim permohonan melalui <strong>Pusat Bantuan Akun</strong>. Anda akan memperoleh <em>Kode Tiket</em> resmi untuk memantau progres penanganan oleh Admin Dispora.</span>
                        </li>
                        <li>
                            <x-icon name="check-circle" size="16" style="color:#d97706;flex-shrink:0;margin-top:2px;" />
                            <span><strong>Pembaruan Data Tahunan:</strong> Pemuda yang sudah disetujui dapat memperbarui profil, prestasi, atau organisasi kapan saja melalui menu Profil Pemuda.</span>
                        </li>
                    </ul>
                </div>
                <div style="display:flex;gap:0.6rem;flex-wrap:wrap;">
                    <a href="{{ route('nik.check.page') }}" class="btn btn-secondary btn-sm">
                        <x-icon name="search" size="14" />
                        <span>Cek NIK</span>
                    </a>
                    <a href="{{ route('support.create') }}" class="btn btn-secondary btn-sm">
                        <x-icon name="info" size="14" />
                        <span>Pusat Bantuan Akun</span>
                    </a>
                </div>
            </article>
        </div>
    </section>

    {{-- ===================================================================== --}}
    {{-- 5. FAQ INTERAKTIF (ALPINE ACCORDION)                                  --}}
    {{-- ===================================================================== --}}
    <section id="faq-panduan" class="gd-section" aria-labelledby="sec-5" x-data="{ openFaq: 1 }">
        <div class="gd-sec-head">
            <div class="gd-sec-eyebrow">Bagian 05 · Pertanyaan Umum</div>
            <h2 id="sec-5" class="gd-sec-title">Pertanyaan yang Sering Diajukan (FAQ)</h2>
            <p class="gd-sec-sub">
                Klik salah satu pertanyaan di bawah ini untuk melihat penjelasan lengkapnya.
            </p>
        </div>

        @php
            $faqs = [
                1 => [
                    'q' => 'Apakah data pribadi, NIK, dan dokumen KTP/KK saya aman?',
                    'a' => 'Ya. NIK disimpan dalam bentuk terenkripsi standar industri (AES-256) dengan sidik jari HMAC dan tidak pernah ditampilkan secara utuh di halaman publik, URL, maupun log. Berkas bukti identitas (KTP/KK/KIA/Kartu Pelajar) disimpan di penyimpanan privat terisolasi dan hanya dapat dilihat oleh petugas verifikator berwenang dengan pencatatan audit otomatis.',
                ],
                2 => [
                    'q' => 'Kapan data formulir 6 langkah saya benar-benar tersimpan ke database?',
                    'a' => 'Saat Anda berpindah dari Langkah 1 hingga Langkah 5 dengan tombol "Lanjut", seluruh isian (termasuk dokumen sementara, prestasi, organisasi, dan kegiatan) ditampung aman di sesi Anda sehingga tidak hilang bila ingin kembali memeriksa langkah sebelumnya. Data baru disimpan permanen ke database setelah Anda meninjau ringkasan dan menekan "Simpan Data (Draft)" atau "Simpan & Kirim Pengajuan" pada Langkah 6 (Review & Kirim).',
                ],
                3 => [
                    'q' => 'Bagaimana jika organisasi saya belum ada di daftar pilihan Dispora pada Langkah 5?',
                    'a' => 'Pada Langkah 5 (Organisasi & Kegiatan), Anda cukup memilih kartu "Ketik Manual (Formalitas)" atau klik tombol catatan manual di bagian bawah dropdown pencarian. Anda tetap dapat memasukkan nama organisasi/komunitas secara manual beserta jabatan, tahun, dan status keikutsertaan (Sedang Aktif atau Pernah Mengikuti).',
                ],
                4 => [
                    'q' => 'Bagaimana jika pengajuan saya dikembalikan dengan status "Perlu Perbaikan"?',
                    'a' => 'Jika foto dokumen kurang jelas atau ada data yang perlu disesuaikan, petugas akan menuliskan alasan revisi yang tampil di halaman Dashboard dan Status Pengajuan Anda. Masuk kembali ke formulir profil, perbaiki bagian yang diminta, lalu kirim ulang di Langkah 6.',
                ],
                5 => [
                    'q' => 'Saya sudah pernah didata oleh pihak Operator Kelurahan/Desa, apakah harus mendaftar ulang?',
                    'a' => 'Tidak perlu mengisi ulang dari awal. Buka halaman Cek NIK, masukkan 16 digit NIK dan Tanggal Lahir Anda. Jika profil Anda sudah tercatat tanpa akun login, sistem akan mengarahkan Anda ke halaman Klaim Profil agar Anda bisa langsung membuat username & kata sandi untuk mengelola data tersebut.',
                ],
                6 => [
                    'q' => 'Apa manfaat setelah profil saya disetujui oleh Dispora Kabupaten Muara Enim?',
                    'a' => 'Profil Anda resmi terdata sebagai pemuda binaan Kabupaten Muara Enim, Anda dapat mengunduh Kartu Digital Pemuda (E-Card PDF) langsung dari dashboard, prestasi Anda dapat tampil dalam sorotan potensi pemuda daerah, dan Anda lebih mudah terhubung dengan pelatihan, seleksi Pemuda Pelopor, maupun program kepemudaan Dispora.',
                ],
            ];
        @endphp

        <div style="display:flex;flex-direction:column;gap:0.75rem;">
            @foreach($faqs as $idx => $faq)
                <div class="gd-faq-item" :class="{ 'is-open': openFaq === {{ $idx }} }">
                    <button
                        type="button"
                        class="gd-faq-btn"
                        @click="openFaq = (openFaq === {{ $idx }} ? null : {{ $idx }})"
                        :aria-expanded="openFaq === {{ $idx }}"
                    >
                        <span>{{ $faq['q'] }}</span>
                        <span
                            style="flex-shrink:0;transition:transform 180ms ease;color:var(--color-ink-muted);display:inline-flex;"
                            :style="openFaq === {{ $idx }} ? 'transform:rotate(180deg);color:var(--color-brand-700);' : ''"
                        >
                            <x-icon name="chevron-down" size="18" />
                        </span>
                    </button>
                    <div x-show="openFaq === {{ $idx }}" x-transition.opacity.duration.150ms class="gd-faq-body">
                        {{ $faq['a'] }}
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ===================================================================== --}}
    {{-- 6. CALL TO ACTION AKHIR                                               --}}
    {{-- ===================================================================== --}}
    <section class="gd-cta-banner" aria-label="Mulai pendaftaran sekarang">
        <div style="max-width:560px;">
            <h2 style="font-size:clamp(1.25rem, 2.2vw, 1.55rem);font-weight:800;color:#fff;margin:0 0 0.45rem 0;">
                Siap Mendaftarkan Diri atau Organisasi Anda?
            </h2>
            <p style="font-size:0.9rem;color:rgba(226,232,240,0.88);margin:0;line-height:1.6;">
                Proses pendaftaran gratis, cepat, dan terpantau langsung secara transparan dari tingkat Kelurahan/Desa hingga Dispora Kabupaten Muara Enim.
            </p>
        </div>
        <div style="display:flex;gap:0.75rem;flex-wrap:wrap;">
            @guest
                <a href="{{ route('register') }}" class="gd-btn-gold">
                    <x-icon name="user-plus" size="16" />
                    <span>Daftar Pemuda Sekarang</span>
                </a>
                <a href="{{ route('login') }}" class="gd-btn-ghost">
                    <x-icon name="log-in" size="16" />
                    <span>Masuk Akun</span>
                </a>
            @else
                <a href="{{ route('youth.profile.step', ['step' => 1]) }}" class="gd-btn-gold">
                    <x-icon name="file-text" size="16" />
                    <span>Buka Formulir Profil</span>
                </a>
                <a href="{{ route('youth.status') }}" class="gd-btn-ghost">
                    <x-icon name="clock" size="16" />
                    <span>Pantau Status Pengajuan</span>
                </a>
            @endguest
            <a href="{{ route('support.create') }}" class="gd-btn-ghost">
                <x-icon name="info" size="16" />
                <span>Butuh Bantuan?</span>
            </a>
        </div>
    </section>

</div>
@endsection
