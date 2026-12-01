@extends('layouts.app')

@section('title', 'Portal Resmi Kepemudaan & Organisasi Pemuda')
@section('description', 'Satu Pintu Pendataan Resmi Pemuda Usia 16–30 Tahun dan Organisasi Kepemudaan (OKP) Kabupaten Muara Enim — Dinas Kepemudaan dan Olahraga')

@section('content')
{{-- ===================================================================
     1. HERO SECTION: HIGH-END PROFESSIONAL SPLIT HERO
     =================================================================== --}}
<section class="home-hero-bg text-white border-b-4 border-amber-500 relative" aria-labelledby="hero-heading">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24 lg:py-28 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">
            
            {{-- Kolom Kiri: Headline, Badge Resmi & CTA --}}
            <div class="lg:col-span-7 text-left space-y-6">
                
                {{-- Badge Resmi Instansi --}}
                <div class="inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full bg-amber-500/10 border border-amber-400/30 text-amber-300 text-xs sm:text-sm font-semibold tracking-wide">
                    <x-icon name="landmark" size="16" class="text-amber-400 flex-shrink-0" />
                    <span>Dinas Kepemudaan dan Olahraga Kabupaten Muara Enim</span>
                </div>

                {{-- Judul Utama --}}
                <h1 id="hero-heading" class="text-3xl sm:text-4xl md:text-5xl lg:text-[3.25rem] font-extrabold tracking-tight text-white leading-[1.15]">
                    BIDANG PENGEMBANGAN PEMUDA<br>
                    <span class="text-amber-400">Kabupaten Muara Enim</span>
                </h1>

                {{-- Deskripsi Pendukung yang Luas & Nyaman Dibaca --}}
                <p class="text-base sm:text-lg text-slate-200/90 leading-relaxed max-w-2xl font-normal">
                    Layanan registrasi terintegrasi bagi pemuda usia 16–30 tahun serta wadah resmi Organisasi Kepemudaan (OKP) di Kabupaten Muara Enim. Inventarisasi rekam jejak prestasi, fasilitasi legalitas lembaga, dan pantau status verifikasi secara transparan.
                </p>

                {{-- Tombol Aksi Utama (CTA) - Adaptif Penuh Mobile, Tablet & Desktop --}}
                <div class="pt-2 flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-3 sm:gap-3.5">
                    {{-- CTA Pemuda --}}
                    <a href="{{ route('register') }}" class="btn btn-accent btn-lg w-full sm:w-auto justify-center inline-flex items-center gap-2 shadow-lg hover:shadow-amber-500/25 hover:-translate-y-0.5 font-bold transition-all duration-200">
                        <x-icon name="user-plus" size="18" />
                        <span>Daftar sebagai Pemuda</span>
                        <x-icon name="arrow-right" size="16" />
                    </a>

                    {{-- CTA OKP --}}
                    <a href="{{ route('register.okp') }}" class="btn btn-secondary btn-lg w-full sm:w-auto justify-center inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 text-white border-white/20 hover:-translate-y-0.5 transition-all duration-200">
                        <x-icon name="users" size="18" />
                        <span>Daftar OKP</span>
                    </a>

                    {{-- CTA Cek NIK --}}
                    <a href="{{ route('nik.check.page') }}" class="btn btn-secondary btn-lg w-full sm:w-auto justify-center inline-flex items-center gap-2 bg-transparent hover:bg-white/10 text-slate-200 border-white/25 hover:-translate-y-0.5 transition-all duration-200">
                        <x-icon name="search" size="18" />
                        <span>Cek Status NIK</span>
                    </a>
                </div>

                {{-- Shortcut Masuk Akun --}}
                <div class="pt-1 text-sm text-slate-300/80 flex items-center gap-1.5 flex-wrap">
                    <span>Sudah memiliki akun terdaftar?</span>
                    <a href="{{ route('login') }}" class="text-amber-400 hover:text-amber-300 font-semibold underline underline-offset-4 transition-colors">
                        Masuk ke Akun Anda &rarr;
                    </a>
                </div>

                {{-- Metrik & Jaminan Layanan Publik --}}
                <div class="pt-6 sm:pt-8 border-t border-white/15 grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4 text-left">
                    <div class="flex items-center gap-2.5 sm:gap-3 p-2.5 sm:p-3 rounded-xl bg-white/[0.04] border border-white/10 hover:bg-white/[0.08] transition-colors">
                        <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-lg bg-amber-400/15 border border-amber-400/25 flex items-center justify-center text-amber-400 flex-shrink-0">
                            <x-icon name="map-pin" size="18" />
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs sm:text-sm font-bold text-white truncate">22 Kecamatan</div>
                            <div class="text-[11px] sm:text-xs text-slate-300/75 truncate">Cakupan Wilayah</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5 sm:gap-3 p-2.5 sm:p-3 rounded-xl bg-white/[0.04] border border-white/10 hover:bg-white/[0.08] transition-colors">
                        <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-lg bg-amber-400/15 border border-amber-400/25 flex items-center justify-center text-amber-400 flex-shrink-0">
                            <x-icon name="target" size="18" />
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs sm:text-sm font-bold text-white truncate">16–30 Tahun</div>
                            <div class="text-[11px] sm:text-xs text-slate-300/75 truncate">UU Kepemudaan</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5 sm:gap-3 p-2.5 sm:p-3 rounded-xl bg-white/[0.04] border border-white/10 hover:bg-white/[0.08] transition-colors">
                        <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-lg bg-amber-400/15 border border-amber-400/25 flex items-center justify-center text-amber-400 flex-shrink-0">
                            <x-icon name="shield-check" size="18" />
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs sm:text-sm font-bold text-white truncate">AES-256</div>
                            <div class="text-[11px] sm:text-xs text-slate-300/75 truncate">Privasi Terenkripsi</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5 sm:gap-3 p-2.5 sm:p-3 rounded-xl bg-white/[0.04] border border-white/10 hover:bg-white/[0.08] transition-colors">
                        <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-lg bg-amber-400/15 border border-amber-400/25 flex items-center justify-center text-amber-400 flex-shrink-0">
                            <x-icon name="clipboard-check" size="18" />
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs sm:text-sm font-bold text-white truncate">Berjenjang</div>
                            <div class="text-[11px] sm:text-xs text-slate-300/75 truncate">Kelurahan/Desa s.d. Dispora</div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Kolom Kanan: Visual Card Modern & Dinamis --}}
            <div class="lg:col-span-5 relative mt-2 lg:mt-0">
                <div class="relative mx-auto max-w-lg lg:max-w-none sm:px-3 lg:px-0">
                    {{-- Container Gambar Utama dengan Efek Layering & Border Emas --}}
                    <div class="relative rounded-2xl overflow-hidden border-2 border-white/15 shadow-2xl bg-slate-900 aspect-[4/3] sm:aspect-[16/11] group">
                        <img 
                            src="https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=900&q=80" 
                            onerror="this.onerror=null;this.src='{{ asset('images/dispora-fallback.svg') }}';"
                            alt="Semangat Pemuda Generasi Penerus Bangsa" 
                            class="w-full h-full object-cover object-center filter brightness-[0.95] transition-transform duration-700 ease-out group-hover:scale-105"
                            loading="eager"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/20 to-transparent"></div>
                        
                        {{-- Caption Mini di Dalam Gambar --}}
                        <div class="absolute bottom-4 left-4 right-4 text-left">
                            <span class="inline-block px-2.5 py-1 rounded bg-amber-500/95 text-slate-950 text-xs font-bold uppercase tracking-wider mb-1.5 shadow-sm">
                                Generasi Emas Muara Enim
                            </span>
                            <p class="text-xs sm:text-sm text-slate-100 font-medium leading-snug">
                                Mewujudkan pemuda mandiri, berkarakter, dan berdaya saing global.
                            </p>
                        </div>
                    </div>

                    {{-- Badge Ringkas Mobile (Tampil Proporsional di Layar Smartphone) --}}
                    <div class="grid grid-cols-2 gap-2.5 mt-3 sm:hidden">
                        <div class="bg-white/10 backdrop-blur-md text-white p-3 rounded-xl border border-white/15 flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg bg-amber-400/20 text-amber-300 flex items-center justify-center flex-shrink-0">
                                <x-icon name="trophy" size="16" />
                            </div>
                            <div class="text-left min-w-0">
                                <div class="text-[11px] text-slate-300 font-medium truncate">Inventarisasi</div>
                                <div class="text-xs font-bold text-white truncate">Talenta &amp; Prestasi</div>
                            </div>
                        </div>
                        <div class="bg-white/10 backdrop-blur-md text-white p-3 rounded-xl border border-white/15 flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg bg-emerald-400/20 text-emerald-300 flex items-center justify-center flex-shrink-0">
                                <x-icon name="shield-check" size="16" />
                            </div>
                            <div class="text-left min-w-0">
                                <div class="text-[11px] text-slate-300 font-medium truncate">Resmi Dispora</div>
                                <div class="text-xs font-bold text-emerald-300 flex items-center gap-1 truncate">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 inline-block animate-pulse"></span>
                                    <span>Terlindungi</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Floating Badge 1 (Kiri Atas - Tablet & Desktop): Prestasi Terverifikasi --}}
                    <div class="hidden sm:flex absolute -top-4 left-0 lg:-left-4 bg-white dark:bg-slate-900 text-slate-900 dark:text-white px-4 py-3 rounded-xl shadow-xl border border-slate-200 dark:border-slate-800 items-center gap-3 transition-transform duration-300 hover:-translate-y-0.5">
                        <div class="w-9 h-9 rounded-lg bg-amber-100 dark:bg-amber-950/60 text-amber-700 dark:text-amber-400 flex items-center justify-center flex-shrink-0">
                            <x-icon name="trophy" size="18" />
                        </div>
                        <div class="text-left">
                            <div class="text-xs text-slate-500 dark:text-slate-400 font-medium">Inventarisasi</div>
                            <div class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white">Talenta &amp; Prestasi</div>
                        </div>
                    </div>

                    {{-- Floating Badge 2 (Kanan Bawah - Tablet & Desktop): Validasi Aman --}}
                    <div class="hidden sm:flex absolute -bottom-4 right-0 lg:-right-3 bg-white dark:bg-slate-900 text-slate-900 dark:text-white px-4 py-3 rounded-xl shadow-xl border border-slate-200 dark:border-slate-800 items-center gap-3 transition-transform duration-300 hover:-translate-y-0.5">
                        <div class="w-9 h-9 rounded-lg bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400 flex items-center justify-center flex-shrink-0">
                            <x-icon name="shield-check" size="18" />
                        </div>
                        <div class="text-left">
                            <div class="text-xs text-slate-500 dark:text-slate-400 font-medium">Sistem Resmi Dispora</div>
                            <div class="text-xs sm:text-sm font-bold text-emerald-600 dark:text-emerald-400 flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-emerald-500 inline-block animate-pulse"></span>
                                Terlindungi &amp; Sah
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ===================================================================
     2. KARTU LAYANAN CEPAT PUBLIK (QUICK ACTION CARDS)
     =================================================================== --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 sm:-mt-10 mb-16 relative z-20" aria-label="Akses Layanan Utama">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        
        {{-- Card 1: Cek NIK --}}
        <div class="home-service-card group border-t-4 border-t-amber-500">
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-11 h-11 rounded-lg bg-amber-50 dark:bg-amber-950/40 text-amber-600 dark:text-amber-400 border border-amber-200 dark:border-amber-900/60 flex items-center justify-center flex-shrink-0 transition-transform group-hover:scale-105">
                        <x-icon name="search" size="20" />
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-slate-900 dark:text-white m-0 leading-tight">Cek Status NIK</h2>
                        <span class="text-xs text-slate-500 dark:text-slate-400 font-medium">Pra-Registrasi &amp; Validasi</span>
                    </div>
                </div>
                <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed mb-5">
                    Periksa apakah NIK Anda sudah terdata di sistem atau siap registrasi akun baru dengan standar privasi terlindungi.
                </p>
            </div>
            <a href="{{ route('nik.check.page') }}" class="btn btn-secondary btn-sm w-full justify-center font-semibold group-hover:border-amber-500 group-hover:text-amber-600 transition-colors">
                <span>Cek NIK Sekarang</span>
                <x-icon name="arrow-right" size="14" class="ml-1 transition-transform group-hover:translate-x-1" />
            </a>
        </div>

        {{-- Card 2: Registrasi Pemuda --}}
        <div class="home-service-card group border-t-4 border-t-sky-600">
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-11 h-11 rounded-lg bg-sky-50 dark:bg-sky-950/40 text-sky-600 dark:text-sky-400 border border-sky-200 dark:border-sky-900/60 flex items-center justify-center flex-shrink-0 transition-transform group-hover:scale-105">
                        <x-icon name="user-plus" size="20" />
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-slate-900 dark:text-white m-0 leading-tight">Daftar Pemuda</h2>
                        <span class="text-xs text-slate-500 dark:text-slate-400 font-medium">Usia 16–30 Tahun</span>
                    </div>
                </div>
                <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed mb-5">
                    Pendaftaran mandiri bagi warga Muara Enim untuk mencatatkan minat bakat, pendidikan, dan riwayat prestasi daerah.
                </p>
            </div>
            <a href="{{ route('register') }}" class="btn btn-primary btn-sm w-full justify-center font-semibold group-hover:bg-slate-800 transition-colors">
                <span>Mulai Pendaftaran</span>
                <x-icon name="arrow-right" size="14" class="ml-1 transition-transform group-hover:translate-x-1" />
            </a>
        </div>

        {{-- Card 3: Registrasi OKP --}}
        <div class="home-service-card group border-t-4 border-t-indigo-600">
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-11 h-11 rounded-lg bg-indigo-50 dark:bg-indigo-950/40 text-indigo-600 dark:text-indigo-400 border border-indigo-200 dark:border-indigo-900/60 flex items-center justify-center flex-shrink-0 transition-transform group-hover:scale-105">
                        <x-icon name="landmark" size="20" />
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-slate-900 dark:text-white m-0 leading-tight">Registrasi OKP</h2>
                        <span class="text-xs text-slate-500 dark:text-slate-400 font-medium">Organisasi Kepemudaan</span>
                    </div>
                </div>
                <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed mb-5">
                    Daftarkan organisasi (Karang Taruna, KNPI, Pramuka, dll.), SK legalitas, kepengurusan aktif, dan anggota binaan.
                </p>
            </div>
            <a href="{{ route('register.okp') }}" class="btn btn-secondary btn-sm w-full justify-center font-semibold group-hover:border-indigo-500 group-hover:text-indigo-600 transition-colors">
                <span>Daftarkan Organisasi</span>
                <x-icon name="arrow-right" size="14" class="ml-1 transition-transform group-hover:translate-x-1" />
            </a>
        </div>

        {{-- Card 4: Klaim Akun Profil --}}
        <div class="home-service-card group border-t-4 border-t-emerald-600">
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-11 h-11 rounded-lg bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-900/60 flex items-center justify-center flex-shrink-0 transition-transform group-hover:scale-105">
                        <x-icon name="shield-check" size="20" />
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-slate-900 dark:text-white m-0 leading-tight">Klaim Akun Profil</h2>
                        <span class="text-xs text-slate-500 dark:text-slate-400 font-medium">Data Inputan Operator</span>
                    </div>
                </div>
                <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed mb-5">
                    Data Anda sudah diinput oleh operator desa? Ajukan klaim akses akun mandiri untuk kelola profil secara personal.
                </p>
            </div>
            <a href="{{ route('nik.claim.form') }}" class="btn btn-secondary btn-sm w-full justify-center font-semibold group-hover:border-emerald-500 group-hover:text-emerald-600 transition-colors">
                <span>Ajukan Klaim Akun</span>
                <x-icon name="arrow-right" size="14" class="ml-1 transition-transform group-hover:translate-x-1" />
            </a>
        </div>

    </div>
</section>

{{-- ===================================================================
     3. FITUR / LAYANAN UNGGULAN: PILAR STRATEGIS DISPORA
     =================================================================== --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16" aria-labelledby="features-heading">
    <div class="text-center max-w-3xl mx-auto mb-12 sm:mb-16">
        <div class="inline-block px-3 py-1 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-xs font-bold uppercase tracking-wider mb-3">
            Layanan Unggulan Daerah
        </div>
        <h2 id="features-heading" class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight mb-4">
            Mengapa Terdata di Portal Kepemudaan?
        </h2>
        <p class="text-base sm:text-lg text-slate-600 dark:text-slate-300 leading-relaxed">
            Portal ini dirancang untuk menjembatani aspirasi, bakat, dan potensi pemuda dengan program pembinaan resmi Pemerintah Kabupaten Muara Enim secara terukur dan transparan.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8">
        {{-- Pilar 1: Prestasi & Talenta --}}
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-7 shadow-sm hover:shadow-md transition-all duration-200 flex flex-col justify-between">
            <div>
                <div class="w-12 h-12 rounded-xl bg-amber-50 dark:bg-amber-950/40 text-amber-600 dark:text-amber-400 border border-amber-200 dark:border-amber-900/60 flex items-center justify-center mb-5">
                    <x-icon name="trophy" size="24" />
                </div>
                <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-3">
                    Inventarisasi Prestasi &amp; Talenta Daerah
                </h3>
                <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                    Pemuda dapat mencatatkan pencapaian kejuaraan atau penghargaan dari tingkat kabupaten, provinsi, nasional hingga internasional. Capaian pemuda terverifikasi tampil langsung pada <strong>Dashboard Dispora</strong> sebagai basis talenta unggul daerah.
                </p>
            </div>
            <div class="pt-6 mt-6 border-t border-slate-100 dark:border-slate-800 text-xs text-amber-600 dark:text-amber-400 font-semibold flex items-center gap-1">
                <span>Basis Data Atlet &amp; Talenta Juara</span>
            </div>
        </div>

        {{-- Pilar 2: Sinergi OKP --}}
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-7 shadow-sm hover:shadow-md transition-all duration-200 flex flex-col justify-between">
            <div>
                <div class="w-12 h-12 rounded-xl bg-sky-50 dark:bg-sky-950/40 text-sky-600 dark:text-sky-400 border border-sky-200 dark:border-sky-900/60 flex items-center justify-center mb-5">
                    <x-icon name="users" size="24" />
                </div>
                <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-3">
                    Sinergi Organisasi Kepemudaan (OKP)
                </h3>
                <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                    Memfasilitasi pencatatan legalitas, kepengurusan per periode, dan partisipasi kegiatan bagi Karang Taruna, KNPI, Pramuka, dan organisasi pemuda lainnya sebagai mitra strategis pembangunan Serasan Sekundang.
                </p>
            </div>
            <div class="pt-6 mt-6 border-t border-slate-100 dark:border-slate-800 text-xs text-sky-600 dark:text-sky-400 font-semibold flex items-center gap-1">
                <span>Legalitas Terdata &amp; Terverifikasi</span>
            </div>
        </div>

        {{-- Pilar 3: Privasi Standar UU PDP --}}
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-7 shadow-sm hover:shadow-md transition-all duration-200 flex flex-col justify-between">
            <div>
                <div class="w-12 h-12 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-900/60 flex items-center justify-center mb-5">
                    <x-icon name="shield-check" size="24" />
                </div>
                <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-3">
                    Privasi Terjamin &amp; Standar UU PDP
                </h3>
                <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                    Keamanan identitas Anda adalah prioritas mutlak. NIK disimpan terenkripsi menggunakan AES-256 dan HMAC fingerprint, dokumen identitas tersimpan di storage privat terisolasi, dan foto dibersihkan dari koordinat lokasi (EXIF strip).
                </p>
            </div>
            <div class="pt-6 mt-6 border-t border-slate-100 dark:border-slate-800 text-xs text-emerald-600 dark:text-emerald-400 font-semibold flex items-center gap-1">
                <span>Kerahasiaan Data Warga 100% Terlindungi</span>
            </div>
        </div>
    </div>
</section>

{{-- ===================================================================
     4. ALUR PENDAFTARAN & VERIFIKASI (4 LANGKAH JELAS & TERSTRUKTUR)
     =================================================================== --}}
<section class="bg-slate-50 dark:bg-slate-900/50 py-16 md:py-20 border-y border-slate-200 dark:border-slate-800" aria-labelledby="steps-heading">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-3xl mx-auto mb-14">
            <div class="inline-block px-3 py-1 rounded-full bg-sky-100 dark:bg-sky-950 text-sky-800 dark:text-sky-300 text-xs font-bold uppercase tracking-wider mb-3">
                Langkah Demi Langkah
            </div>
            <h2 id="steps-heading" class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight mb-4">
                Cara Mendaftar &amp; Alur Verifikasi
            </h2>
            <p class="text-base sm:text-lg text-slate-600 dark:text-slate-300 leading-relaxed">
                Proses registrasi mandiri dirancang praktis, cepat, ramah ponsel, dan dapat disimpan sebagai draft kapan saja.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            
            {{-- Step 1 --}}
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-6 shadow-sm hover:shadow-md transition-shadow relative">
                <div class="flex items-center justify-between mb-4">
                    <span class="home-step-number">01</span>
                    <span class="px-2.5 py-0.5 rounded text-xs font-semibold bg-sky-50 dark:bg-sky-950/60 text-sky-700 dark:text-sky-400 border border-sky-200 dark:border-sky-900/40">
                        Akun
                    </span>
                </div>
                <h3 class="text-base font-bold text-slate-900 dark:text-white mb-2">
                    Buat Akun &amp; Cek Usia
                </h3>
                <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                    Masukkan nama lengkap, NIK 16 digit, dan tanggal lahir. Sistem otomatis memvalidasi syarat umur 16–30 tahun dan mencegah duplikasi data.
                </p>
            </div>

            {{-- Step 2 --}}
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-6 shadow-sm hover:shadow-md transition-shadow relative">
                <div class="flex items-center justify-between mb-4">
                    <span class="home-step-number">02</span>
                    <span class="px-2.5 py-0.5 rounded text-xs font-semibold bg-indigo-50 dark:bg-indigo-950/60 text-indigo-700 dark:text-indigo-400 border border-indigo-200 dark:border-indigo-900/40">
                        Profil
                    </span>
                </div>
                <h3 class="text-base font-bold text-slate-900 dark:text-white mb-2">
                    Lengkapi Profil
                </h3>
                <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                    Pilih wilayah domisili kecamatan dan desa, pendidikan terakhir, minat kepemudaan, serta catatkan riwayat organisasi atau keahlian Anda.
                </p>
            </div>

            {{-- Step 3 --}}
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-6 shadow-sm hover:shadow-md transition-shadow relative">
                <div class="flex items-center justify-between mb-4">
                    <span class="home-step-number">03</span>
                    <span class="px-2.5 py-0.5 rounded text-xs font-semibold bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-400 border border-amber-200 dark:border-amber-900/40">
                        Dokumen
                    </span>
                </div>
                <h3 class="text-base font-bold text-slate-900 dark:text-white mb-2">
                    Unggah Bukti Identitas
                </h3>
                <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                    Unggah salah satu bukti kependudukan: KTP, KK, KIA, atau kartu pelajar (format JPEG/PNG/PDF, maks 3 MB). Sistem otomatis membersihkan data GPS.
                </p>
            </div>

            {{-- Step 4 --}}
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-6 shadow-sm hover:shadow-md transition-shadow relative">
                <div class="flex items-center justify-between mb-4">
                    <span class="home-step-number">04</span>
                    <span class="px-2.5 py-0.5 rounded text-xs font-semibold bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-900/40">
                        Selesai
                    </span>
                </div>
                <h3 class="text-base font-bold text-slate-900 dark:text-white mb-2">
                    Verifikasi &amp; Pantau
                </h3>
                <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                    Berkas diverifikasi berjenjang oleh petugas kelurahan/desa, kecamatan, hingga Dispora. Pantau perkembangan status pengajuan secara real-time.
                </p>
            </div>

        </div>

        <div class="text-center mt-10">
            <a href="{{ route('guide') }}" class="btn btn-primary inline-flex items-center gap-2 font-semibold">
                <span>Lihat Panduan Lengkap Pendaftaran</span>
                <x-icon name="arrow-right" size="16" />
            </a>
        </div>

    </div>
</section>

{{-- ===================================================================
     5. GALERI & BANNER SHOWCASE: POTRET AKTIVITAS PEMUDA
     (Aspect Ratio Konsisten, Gambar Berkualitas Tinggi, Hover Halus)
     =================================================================== --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-20" aria-labelledby="showcase-heading">
    <div class="text-center max-w-3xl mx-auto mb-12 sm:mb-16">
        <div class="inline-block px-3 py-1 rounded-full bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-400 border border-amber-200 dark:border-amber-900/40 text-xs font-bold uppercase tracking-wider mb-3">
            Aktivitas &amp; Potensi Pemuda
        </div>
        <h2 id="showcase-heading" class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight mb-4">
            Dinamika Karya &amp; Prestasi Pemuda Serasan Sekundang
        </h2>
        <p class="text-base sm:text-lg text-slate-600 dark:text-slate-300 leading-relaxed">
            Menghimpun ragam aktivitas positif, dedikasi kemasyarakatan, inovasi kewirausahaan, serta prestasi olahraga dan seni budaya generasi muda Muara Enim.
        </p>
    </div>

    {{-- Grid Galeri dengan Aspect Ratio 16/10 yang Rapi & Seragam --}}
    <div class="home-showcase-grid">
        
        {{-- Showcase 1: Kewirausahaan & Teknologi --}}
        <article class="home-showcase-item">
            <div class="home-showcase-img-wrap">
                <img 
                    src="https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=800&q=80" 
                    alt="Pelatihan Keterampilan Digital dan Wirausaha Muda" 
                    class="home-showcase-img"
                    onerror="this.onerror=null;this.src='{{ asset('images/dispora-fallback.svg') }}';"
                    loading="lazy"
                >
                <div class="home-showcase-overlay"></div>
                <div class="absolute top-3 left-3">
                    <span class="px-2.5 py-1 rounded bg-slate-900/80 backdrop-blur text-amber-400 text-xs font-semibold tracking-wide border border-white/10">
                        Inovasi Digital
                    </span>
                </div>
            </div>
            <div class="p-5 flex-1 flex flex-col justify-between">
                <div>
                    <h3 class="text-base font-bold text-slate-900 dark:text-white mb-2 leading-snug">
                        Pelatihan Keterampilan &amp; Inkubasi Bisnis Muda
                    </h3>
                    <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                        Mendorong pemuda menciptakan solusi inovatif dan usaha mandiri berbasis potensi unggulan komoditas lokal Kabupaten Muara Enim.
                    </p>
                </div>
                <div class="pt-4 mt-4 border-t border-slate-100 dark:border-slate-800 text-xs text-slate-500 dark:text-slate-400 font-medium">
                    Program Kerja Sama Dispora &amp; Komunitas Kreatif
                </div>
            </div>
        </article>

        {{-- Showcase 2: Bakat Olahraga & Prestasi Atlet --}}
        <article class="home-showcase-item">
            <div class="home-showcase-img-wrap">
                <img 
                    src="https://images.unsplash.com/photo-1526676037777-05a232554f77?auto=format&fit=crop&w=800&q=80" 
                    alt="Pembinaan Atlet Muda dan Prestasi Kejuaraan Daerah" 
                    class="home-showcase-img"
                    onerror="this.onerror=null;this.src='{{ asset('images/dispora-fallback.svg') }}';"
                    loading="lazy"
                >
                <div class="home-showcase-overlay"></div>
                <div class="absolute top-3 left-3">
                    <span class="px-2.5 py-1 rounded bg-slate-900/80 backdrop-blur text-sky-400 text-xs font-semibold tracking-wide border border-white/10">
                        Olahraga &amp; Atletik
                    </span>
                </div>
            </div>
            <div class="p-5 flex-1 flex flex-col justify-between">
                <div>
                    <h3 class="text-base font-bold text-slate-900 dark:text-white mb-2 leading-snug">
                        Pembinaan Talenta Atlet &amp; Olahraga Daerah
                    </h3>
                    <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                        Menjaring bibit atlet berprestasi dari 22 kecamatan untuk dibina secara profesional menghadapi kejuaraan tingkat provinsi dan nasional.
                    </p>
                </div>
                <div class="pt-4 mt-4 border-t border-slate-100 dark:border-slate-800 text-xs text-slate-500 dark:text-slate-400 font-medium">
                    Fasilitasi Atlet Muda Berprestasi Daerah
                </div>
            </div>
        </article>

        {{-- Showcase 3: Bakti Sosial & Aksi Komunitas OKP --}}
        <article class="home-showcase-item">
            <div class="home-showcase-img-wrap">
                <img 
                    src="https://images.unsplash.com/photo-1559027615-cd4628902d4a?auto=format&fit=crop&w=800&q=80" 
                    alt="Aksi Nyata Pemuda dan Karang Taruna Peduli Warga" 
                    class="home-showcase-img"
                    onerror="this.onerror=null;this.src='{{ asset('images/dispora-fallback.svg') }}';"
                    loading="lazy"
                >
                <div class="home-showcase-overlay"></div>
                <div class="absolute top-3 left-3">
                    <span class="px-2.5 py-1 rounded bg-slate-900/80 backdrop-blur text-emerald-400 text-xs font-semibold tracking-wide border border-white/10">
                        Sosial &amp; Relawan
                    </span>
                </div>
            </div>
            <div class="p-5 flex-1 flex flex-col justify-between">
                <div>
                    <h3 class="text-base font-bold text-slate-900 dark:text-white mb-2 leading-snug">
                        Solidaritas Sosial &amp; Kepedulian Lingkungan
                    </h3>
                    <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                        Kolaborasi aktif Karang Taruna, relawan pemuda, dan OKP dalam kegiatan tanggap kebencanaan, lingkungan hidup, dan gotong royong.
                    </p>
                </div>
                <div class="pt-4 mt-4 border-t border-slate-100 dark:border-slate-800 text-xs text-slate-500 dark:text-slate-400 font-medium">
                    Bakti Pemuda untuk Bumi Serasan Sekundang
                </div>
            </div>
        </article>

        {{-- Showcase 4: Kepemimpinan & Dialog Pemuda --}}
        <article class="home-showcase-item">
            <div class="home-showcase-img-wrap">
                <img 
                    src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=800&q=80" 
                    alt="Forum Musyawarah dan Dialog Kepemudaan Daerah" 
                    class="home-showcase-img"
                    onerror="this.onerror=null;this.src='{{ asset('images/dispora-fallback.svg') }}';"
                    loading="lazy"
                >
                <div class="home-showcase-overlay"></div>
                <div class="absolute top-3 left-3">
                    <span class="px-2.5 py-1 rounded bg-slate-900/80 backdrop-blur text-amber-300 text-xs font-semibold tracking-wide border border-white/10">
                        Kepemimpinan
                    </span>
                </div>
            </div>
            <div class="p-5 flex-1 flex flex-col justify-between">
                <div>
                    <h3 class="text-base font-bold text-slate-900 dark:text-white mb-2 leading-snug">
                        Forum Dialog &amp; Musyawarah Pemuda Daerah
                    </h3>
                    <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                        Menyalurkan ide visioner dan aspirasi kritis generasi muda dalam perumusan kebijakan pembangunan daerah yang inklusif dan berkelanjutan.
                    </p>
                </div>
                <div class="pt-4 mt-4 border-t border-slate-100 dark:border-slate-800 text-xs text-slate-500 dark:text-slate-400 font-medium">
                    Ruang Kolaborasi Organisasi Kepemudaan (OKP)
                </div>
            </div>
        </article>

    </div>
</section>

{{-- ===================================================================
     6. STATISTIK SISTEM & TESTIMONIAL / PERNYATAAN PIMPINAN
     =================================================================== --}}
<section class="bg-slate-50 dark:bg-slate-900/60 py-16 md:py-20 border-y border-slate-200 dark:border-slate-800" aria-labelledby="stats-heading">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        {{-- Row 1: Statistik Kapabilitas Tata Kelola --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6 mb-12 sm:mb-16">
            <div class="home-stat-box">
                <div class="text-3xl sm:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight mb-1 font-mono">
                    22
                </div>
                <div class="text-sm font-semibold text-slate-700 dark:text-slate-200">Kecamatan</div>
                <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">Wilayah Layanan Terhubung</div>
            </div>

            <div class="home-stat-box">
                <div class="text-3xl sm:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight mb-1 font-mono">
                    255
                </div>
                <div class="text-sm font-semibold text-slate-700 dark:text-slate-200">Desa &amp; Kelurahan</div>
                <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">Basis Data Terpadu</div>
            </div>

            <div class="home-stat-box">
                <div class="text-3xl sm:text-4xl font-extrabold text-amber-600 dark:text-amber-400 tracking-tight mb-1 font-mono">
                    100%
                </div>
                <div class="text-sm font-semibold text-slate-700 dark:text-slate-200">Enkripsi Data</div>
                <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">Sesuai Standar UU PDP</div>
            </div>

            <div class="home-stat-box">
                <div class="text-3xl sm:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight mb-1 font-mono">
                    3 Tingkat
                </div>
                <div class="text-sm font-semibold text-slate-700 dark:text-slate-200">Verifikasi Berjenjang</div>
                <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">Desa &rarr; Kec &rarr; Dispora</div>
            </div>
        </div>

        {{-- Row 2: Pernyataan Komitmen Resmi (Testimonial Card) --}}
        <div class="max-w-4xl mx-auto bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-8 sm:p-10 shadow-sm relative overflow-hidden">
            <div class="flex flex-col sm:flex-row items-center sm:items-start gap-6 text-center sm:text-left">
                <div class="w-16 h-16 rounded-2xl bg-amber-500/10 border border-amber-500/30 text-amber-500 flex items-center justify-center flex-shrink-0">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/>
                    </svg>
                </div>
                <div class="space-y-4">
                    <blockquote class="text-base sm:text-lg text-slate-700 dark:text-slate-200 italic leading-relaxed font-normal">
                        &ldquo;Pemuda bukan semata-mata masa depan daerah, melainkan penentu masa kini. Melalui sistem pendataan resmi ini, Pemerintah Kabupaten Muara Enim berkomitmen memastikan setiap bakat, aspirasi, dan potensi generasi muda tercatat secara akurat agar program pembinaan daerah tepat sasaran, akuntabel, dan berdaya guna tinggi.&rdquo;
                    </blockquote>
                    <div class="pt-2">
                        <div class="text-sm font-bold text-slate-900 dark:text-white">
                            Bidang Pengembangan Pemuda
                        </div>
                        <div class="text-xs text-amber-600 dark:text-amber-400 font-medium">
                            DISPORA Kabupaten Muara Enim
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

{{-- ===================================================================
     7. PENGUMUMAN RESMI DISPORA (FR-12 DYNAMIC)
     =================================================================== --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-20" aria-labelledby="announcements-heading">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-4 mb-10">
        <div>
            <div class="inline-block px-3 py-1 rounded-full bg-sky-100 dark:bg-sky-950 text-sky-800 dark:text-sky-300 text-xs font-bold uppercase tracking-wider mb-2">
                Informasi Publik
            </div>
            <h2 id="announcements-heading" class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                Pengumuman &amp; Agenda Terkini
            </h2>
        </div>
        <a href="{{ route('announcements') }}" class="btn btn-secondary btn-sm inline-flex items-center gap-1.5 font-semibold">
            <span>Lihat Semua Pengumuman</span>
            <x-icon name="arrow-right" size="14" />
        </a>
    </div>

    @if($announcements->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($announcements->take(3) as $ann)
                <article class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-6 shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between h-full">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="px-2.5 py-0.5 rounded text-xs font-semibold bg-sky-50 dark:bg-sky-950 text-sky-700 dark:text-sky-300 border border-sky-200 dark:border-sky-800">
                                Pengumuman Resmi
                            </span>
                            <time datetime="{{ $ann->publish_at->toDateString() }}" class="text-xs text-slate-500 dark:text-slate-400">
                                {{ $ann->publish_at->translatedFormat('j F Y') }}
                            </time>
                        </div>
                        <h3 class="text-base font-bold text-slate-900 dark:text-white mb-2 leading-snug">
                            {{ $ann->title }}
                        </h3>
                        @if($ann->summary)
                            <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed mb-4">
                                {{ $ann->summary }}
                            </p>
                        @endif
                    </div>
                    <div class="pt-4 mt-4 border-t border-slate-100 dark:border-slate-800">
                        <a href="{{ route('announcements') }}" class="text-sm font-semibold text-slate-800 dark:text-slate-200 hover:text-amber-600 dark:hover:text-amber-400 inline-flex items-center gap-1 transition-colors">
                            <span>Baca Pengumuman Selengkapnya</span>
                            <x-icon name="arrow-right" size="14" />
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    @else
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-10 text-center">
            <div class="w-12 h-12 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-400 mx-auto flex items-center justify-center mb-4">
                <x-icon name="bell" size="22" />
            </div>
            <h3 class="text-base font-bold text-slate-900 dark:text-white mb-1">
                Belum Ada Pengumuman Baru
            </h3>
            <p class="text-sm text-slate-500 dark:text-slate-400 max-w-md mx-auto">
                Saat ini belum ada pengumuman resmi yang dipublikasikan. Silakan pantau halaman ini secara berkala untuk pembaruan agenda kepemudaan daerah.
            </p>
        </div>
    @endif
</section>

{{-- ===================================================================
     8. PERTANYAAN UMUM (FAQ) INTERAKTIF (ALPINE.JS)
     =================================================================== --}}
<section class="bg-white dark:bg-slate-900 py-16 md:py-20 border-t border-slate-200 dark:border-slate-800" aria-labelledby="faq-heading">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8" x-data="{ activeFaq: null }">
        
        <div class="text-center max-w-2xl mx-auto mb-12">
            <div class="inline-block px-3 py-1 rounded-full bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-400 border border-amber-200 dark:border-amber-900/40 text-xs font-bold uppercase tracking-wider mb-3">
                Pusat Bantuan &amp; Informasi
            </div>
            <h2 id="faq-heading" class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight mb-4">
                Pertanyaan yang Sering Diajukan (FAQ)
            </h2>
            <p class="text-base text-slate-600 dark:text-slate-300 leading-relaxed">
                Jawaban seputar kriteria pendaftaran, persyaratan dokumen identitas, dan jaminan keamanan privasi Anda.
            </p>
        </div>

        <div class="space-y-3">
            {{-- FAQ 1 --}}
            <div class="border border-slate-200 dark:border-slate-800 rounded-xl overflow-hidden bg-white dark:bg-slate-900 shadow-sm transition-colors">
                <button 
                    type="button" 
                    @click="activeFaq = (activeFaq === 1 ? null : 1)"
                    class="w-full text-left px-5 sm:px-6 py-4 sm:py-5 flex justify-between items-center gap-4 bg-transparent border-none cursor-pointer focus:outline-none"
                    :aria-expanded="activeFaq === 1"
                >
                    <span class="font-semibold text-slate-900 dark:text-white text-sm sm:text-base">
                        Siapa saja yang memenuhi syarat untuk mendaftar di Portal Pemuda?
                    </span>
                    <svg 
                        :class="activeFaq === 1 ? 'rotate-180 text-amber-500' : 'text-slate-400'" 
                        class="w-5 h-5 transition-transform duration-200 flex-shrink-0" 
                        fill="none" 
                        viewBox="0 0 24 24" 
                        stroke="currentColor" 
                        stroke-width="2"
                    >
                        <polyline points="6 9 12 15 18 9"/>
                    </svg>
                </button>
                <div x-show="activeFaq === 1" x-cloak class="px-5 sm:px-6 pb-5 text-sm text-slate-600 dark:text-slate-300 leading-relaxed border-t border-slate-100 dark:border-slate-800 pt-3">
                    Warga Kabupaten Muara Enim yang berusia <strong>16 sampai dengan 30 tahun</strong> (dihitung presisi berdasarkan tanggal lahir resmi saat pengajuan sesuai amanat UU No. 40 Tahun 2009 tentang Kepemudaan) dan dibuktikan dengan dokumen kependudukan yang sah.
                </div>
            </div>

            {{-- FAQ 2 --}}
            <div class="border border-slate-200 dark:border-slate-800 rounded-xl overflow-hidden bg-white dark:bg-slate-900 shadow-sm transition-colors">
                <button 
                    type="button" 
                    @click="activeFaq = (activeFaq === 2 ? null : 2)"
                    class="w-full text-left px-5 sm:px-6 py-4 sm:py-5 flex justify-between items-center gap-4 bg-transparent border-none cursor-pointer focus:outline-none"
                    :aria-expanded="activeFaq === 2"
                >
                    <span class="font-semibold text-slate-900 dark:text-white text-sm sm:text-base">
                        Dokumen apa saja yang dapat digunakan sebagai bukti identitas sah?
                    </span>
                    <svg 
                        :class="activeFaq === 2 ? 'rotate-180 text-amber-500' : 'text-slate-400'" 
                        class="w-5 h-5 transition-transform duration-200 flex-shrink-0" 
                        fill="none" 
                        viewBox="0 0 24 24" 
                        stroke="currentColor" 
                        stroke-width="2"
                    >
                        <polyline points="6 9 12 15 18 9"/>
                    </svg>
                </button>
                <div x-show="activeFaq === 2" x-cloak class="px-5 sm:px-6 pb-5 text-sm text-slate-600 dark:text-slate-300 leading-relaxed border-t border-slate-100 dark:border-slate-800 pt-3">
                    Anda dapat mengunggah salah satu dari dokumen berikut: <strong>KTP elektronik, Kartu Keluarga (KK), Kartu Identitas Anak (KIA), atau Kartu Pelajar</strong> aktif. Berkas wajib berupa file foto/scan berformat JPEG, PNG, atau PDF dengan batas ukuran maksimal 3 MB.
                </div>
            </div>

            {{-- FAQ 3 --}}
            <div class="border border-slate-200 dark:border-slate-800 rounded-xl overflow-hidden bg-white dark:bg-slate-900 shadow-sm transition-colors">
                <button 
                    type="button" 
                    @click="activeFaq = (activeFaq === 3 ? null : 3)"
                    class="w-full text-left px-5 sm:px-6 py-4 sm:py-5 flex justify-between items-center gap-4 bg-transparent border-none cursor-pointer focus:outline-none"
                    :aria-expanded="activeFaq === 3"
                >
                    <span class="font-semibold text-slate-900 dark:text-white text-sm sm:text-base">
                        Bagaimana jika profil saya sudah pernah diinput oleh operator desa?
                    </span>
                    <svg 
                        :class="activeFaq === 3 ? 'rotate-180 text-amber-500' : 'text-slate-400'" 
                        class="w-5 h-5 transition-transform duration-200 flex-shrink-0" 
                        fill="none" 
                        viewBox="0 0 24 24" 
                        stroke="currentColor" 
                        stroke-width="2"
                    >
                        <polyline points="6 9 12 15 18 9"/>
                    </svg>
                </button>
                <div x-show="activeFaq === 3" x-cloak class="px-5 sm:px-6 pb-5 text-sm text-slate-600 dark:text-slate-300 leading-relaxed border-t border-slate-100 dark:border-slate-800 pt-3">
                    Anda <strong>tidak perlu mendaftar ulang dari awal</strong>. Cukup gunakan menu <a href="{{ route('nik.claim.form') }}" class="text-amber-600 dark:text-amber-400 font-semibold underline underline-offset-2">Klaim Akun Profil</a>. Masukkan NIK Anda, tanggal lahir, dan unggah bukti identitas. Administrator Dispora akan memvalidasi tiket klaim dan memberikan akses akun login resmi ke profil yang sudah ada.
                </div>
            </div>

            {{-- FAQ 4 --}}
            <div class="border border-slate-200 dark:border-slate-800 rounded-xl overflow-hidden bg-white dark:bg-slate-900 shadow-sm transition-colors">
                <button 
                    type="button" 
                    @click="activeFaq = (activeFaq === 4 ? null : 4)"
                    class="w-full text-left px-5 sm:px-6 py-4 sm:py-5 flex justify-between items-center gap-4 bg-transparent border-none cursor-pointer focus:outline-none"
                    :aria-expanded="activeFaq === 4"
                >
                    <span class="font-semibold text-slate-900 dark:text-white text-sm sm:text-base">
                        Apakah data NIK dan dokumen identitas saya aman?
                    </span>
                    <svg 
                        :class="activeFaq === 4 ? 'rotate-180 text-amber-500' : 'text-slate-400'" 
                        class="w-5 h-5 transition-transform duration-200 flex-shrink-0" 
                        fill="none" 
                        viewBox="0 0 24 24" 
                        stroke="currentColor" 
                        stroke-width="2"
                    >
                        <polyline points="6 9 12 15 18 9"/>
                    </svg>
                </button>
                <div x-show="activeFaq === 4" x-cloak class="px-5 sm:px-6 pb-5 text-sm text-slate-600 dark:text-slate-300 leading-relaxed border-t border-slate-100 dark:border-slate-800 pt-3">
                    Sangat aman. Sistem menerapkan <strong>privasi sebagai default</strong>: NIK asli disimpan menggunakan enkripsi simetris AES-256 dan hanya ditampilkan dalam bentuk tersamar (misal: <code class="font-mono bg-slate-100 dark:bg-slate-800 px-1 py-0.5 rounded text-xs">1603********0001</code>). Dokumen disimpan di disk privat yang tidak dapat diakses publik, dan foto dibersihkan dari koordinat lokasi/GPS (EXIF strip).
                </div>
            </div>

            {{-- FAQ 5 --}}
            <div class="border border-slate-200 dark:border-slate-800 rounded-xl overflow-hidden bg-white dark:bg-slate-900 shadow-sm transition-colors">
                <button 
                    type="button" 
                    @click="activeFaq = (activeFaq === 5 ? null : 5)"
                    class="w-full text-left px-5 sm:px-6 py-4 sm:py-5 flex justify-between items-center gap-4 bg-transparent border-none cursor-pointer focus:outline-none"
                    :aria-expanded="activeFaq === 5"
                >
                    <span class="font-semibold text-slate-900 dark:text-white text-sm sm:text-base">
                        Berapa lama proses verifikasi pengajuan hingga disetujui?
                    </span>
                    <svg 
                        :class="activeFaq === 5 ? 'rotate-180 text-amber-500' : 'text-slate-400'" 
                        class="w-5 h-5 transition-transform duration-200 flex-shrink-0" 
                        fill="none" 
                        viewBox="0 0 24 24" 
                        stroke="currentColor" 
                        stroke-width="2"
                    >
                        <polyline points="6 9 12 15 18 9"/>
                    </svg>
                </button>
                <div x-show="activeFaq === 5" x-cloak class="px-5 sm:px-6 pb-5 text-sm text-slate-600 dark:text-slate-300 leading-relaxed border-t border-slate-100 dark:border-slate-800 pt-3">
                    Verifikasi dilakukan secara bertahap: diawali pemeriksaan oleh Operator Desa/Kelurahan, dilanjutkan konfirmasi Kecamatan, dan disetujui final oleh Verifikator Dispora Kabupaten. Anda dapat melihat progres dan catatan pemeriksa secara real-time pada linimasa dashboard Anda.
                </div>
            </div>
        </div>

    </div>
</section>

{{-- ===================================================================
     9. CALL TO ACTION (CTA) PENUTUP RESMI
     =================================================================== --}}
<section class="home-hero-bg text-white py-16 md:py-20 border-t-2 border-amber-500 relative" aria-labelledby="cta-heading">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        
        <div class="w-12 h-12 rounded-xl bg-amber-500/10 border border-amber-500/30 text-amber-400 mx-auto flex items-center justify-center mb-6">
            <x-icon name="trophy" size="24" />
        </div>

        <h2 id="cta-heading" class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-white tracking-tight mb-4">
            Wujudkan Pemuda Muara Enim yang Unggul &amp; Berdaya Saing
        </h2>
        
        <p class="text-base sm:text-lg text-slate-200/90 leading-relaxed max-w-2xl mx-auto mb-8 font-normal">
            Daftarkan diri Anda hari ini atau laporkan organisasi kepemudaan Anda. Bersama kita bangun generasi muda Bumi Serasan Sekundang yang maju, mandiri, dan berprestasi.
        </p>

        <div class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center justify-center gap-3 sm:gap-3.5">
            <a href="{{ route('register') }}" class="btn btn-accent btn-lg w-full sm:w-auto justify-center inline-flex items-center gap-2 font-bold shadow-lg hover:shadow-amber-500/25 hover:-translate-y-0.5 transition-all">
                <x-icon name="user-plus" size="18" />
                <span>Mulai Pendaftaran Pemuda</span>
                <x-icon name="arrow-right" size="16" />
            </a>

            <a href="{{ route('guide') }}" class="btn btn-secondary btn-lg w-full sm:w-auto justify-center inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 text-white border-white/25 hover:-translate-y-0.5 transition-all">
                <x-icon name="file-text" size="18" />
                <span>Pelajari Panduan Lengkap</span>
            </a>

            <a href="{{ route('support.create') }}" class="btn btn-secondary btn-lg w-full sm:w-auto justify-center inline-flex items-center gap-2 bg-transparent hover:bg-white/10 text-slate-200 border-white/20 hover:-translate-y-0.5 transition-all">
                <x-icon name="info" size="18" />
                <span>Pusat Bantuan</span>
            </a>
        </div>

    </div>
</section>
@endsection
