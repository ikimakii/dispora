<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Portal Kepemudaan') — Dispora Muara Enim</title>
    <meta name="description" content="@yield('description', 'Sistem Informasi Pendataan Pemuda dan Organisasi Kepemudaan Kabupaten Muara Enim')">

    <script>
        (function () {
            try {
                const stored = localStorage.getItem('portal_theme');
                if (stored === 'dark') {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            } catch (e) {}
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    {{-- Tautan lompat untuk aksesibilitas (WCAG 2.2, §11.2) --}}
    <a href="#konten-utama" class="skip-link">Lompat ke konten utama</a>

    {{-- ================================================================
         HEADER SITUS (RESPONSIF WEB, TABLET & MOBILE)
         ================================================================ --}}
    <header class="site-header" role="banner" x-data="{ mobileNavOpen: false }">
        <div class="site-header__inner">
            <a href="{{ route('home') }}" class="site-header__brand">
                <div class="site-header__brand-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </div>
                <span class="site-header__brand-text">
                    <span class="site-header__brand-title">BIDANG PENGEMBANGAN PEMUDA</span>
                    <span class="site-header__brand-subtitle">Dispora Muara Enim</span>
                </span>
            </a>

            {{-- Tombol Menu Mobile & Tablet --}}
            <button
                type="button"
                class="site-header__mobile-toggle"
                @click="mobileNavOpen = !mobileNavOpen"
                :aria-expanded="mobileNavOpen ? 'true' : 'false'"
                aria-controls="navigasi-utama"
                aria-label="Buka atau tutup menu navigasi"
            >
                <svg x-show="!mobileNavOpen" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="3" y1="6" x2="21" y2="6"/>
                    <line x1="3" y1="12" x2="21" y2="12"/>
                    <line x1="3" y1="18" x2="21" y2="18"/>
                </svg>
                <svg x-show="mobileNavOpen" x-cloak width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="18" y1="6" x2="6" y2="18"/>
                    <line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>

            <nav id="navigasi-utama" class="site-header__nav" :class="{ 'is-open': mobileNavOpen }" role="navigation" aria-label="Navigasi utama">
                @auth
                    {{-- Link Dashboard terpusat (FR-18) --}}
                    <a href="{{ route('dashboard') }}" class="site-header__nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <x-icon name="layout-dashboard" size="15" />
                        <span>Dashboard</span>
                    </a>

                    @if(in_array(auth()->user()->user_type, ['operator_desa', 'operator_kecamatan', 'verifikator_dispora', 'admin_dispora']))
                        {{-- FR-16: Antrean dengan badge counter --}}
                        <a href="{{ route('verification.queue') }}"
                           class="site-header__nav-link {{ request()->routeIs('verification.*') ? 'active' : '' }}"
                           id="nav-antrean"
                           style="position:relative">
                            <x-icon name="clipboard-check" size="15" />
                            <span>Antrean</span>
                            {{-- Badge counter — diperbarui via AJAX setiap 30 detik (FR-16) --}}
                            <span id="badge-antrean"
                                  style="display:none;position:absolute;top:-4px;right:-8px;background:#e53e3e;color:#fff;font-size:.6875rem;font-weight:700;border-radius:999px;padding:1px 5px;min-width:18px;text-align:center;line-height:1.4"
                                  aria-live="polite"
                                  aria-label="jumlah antrean verifikasi"></span>
                        </a>
                    @endif

                    {{-- Tautan Profil & Pengaturan Akun --}}
                    <a href="{{ route('profile.show') }}" class="site-header__nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" title="Profil & Pengaturan Akun">
                        <x-icon name="user" size="15" />
                        <span>Profil</span>
                    </a>

                    <div class="site-header__user-group">
                        <a href="{{ route('profile.show') }}" class="site-header__user-pill" title="Lihat Profil & Pengaturan Akun">
                            <span>{{ auth()->user()->name }}</span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}" style="display:inline;margin:0;">
                            @csrf
                            <button type="submit" class="btn-header-logout" title="Keluar dari akun">
                                <x-icon name="log-out" size="14" />
                                <span>Keluar</span>
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('home') }}" class="site-header__nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                        <span>Beranda</span>
                    </a>
                    <a href="{{ route('guide') }}" class="site-header__nav-link {{ request()->routeIs('guide') ? 'active' : '' }}">
                        <span>Panduan</span>
                    </a>
                    {{-- FR-17: Link Cek NIK publik --}}
                    <a href="{{ route('nik.check.page') }}" class="site-header__nav-link {{ request()->routeIs('nik.check.page') ? 'active' : '' }}">
                        <span>Cek NIK</span>
                    </a>
                    <a href="{{ route('support.create') }}" class="site-header__nav-link {{ request()->routeIs('support.*') ? 'active' : '' }}">
                        <span>Bantuan</span>
                    </a>
                    <a href="{{ route('login') }}" class="btn-header-login">
                        <x-icon name="log-in" size="16" />
                        <span>Masuk</span>
                    </a>
                @endauth

                {{-- Toggle Light / Dark Mode --}}
                <button
                    type="button"
                    class="btn-theme-toggle"
                    id="btn-theme-toggle"
                    title="Ubah Tema Terang / Gelap"
                    aria-label="Ubah Tema Terang atau Gelap"
                    onclick="togglePortalTheme()"
                >
                    <svg id="icon-sun" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none;" aria-hidden="true">
                        <circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/>
                    </svg>
                    <svg id="icon-moon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/>
                    </svg>
                </button>
            </nav>
        </div>
    </header>

    {{-- ================================================================
         BANNER PENGUMUMAN (FR-12)
         ================================================================ --}}
    @if(isset($bannerAnnouncement) && $bannerAnnouncement)
        <div class="announcement-banner" role="complementary" aria-label="Pengumuman" id="banner-pengumuman">
            <div class="announcement-banner__content">
                {{-- Ikon info --}}
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="flex-shrink:0">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="12"/>
                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
                <span>
                    <strong>{{ $bannerAnnouncement->title }}</strong>
                    @if($bannerAnnouncement->summary)
                        — {{ $bannerAnnouncement->summary }}
                    @endif
                    <a href="{{ route('announcements') }}" style="margin-left:.5rem;text-decoration:underline">Selengkapnya</a>
                </span>
            </div>
            <button
                class="announcement-banner__close"
                aria-label="Tutup pengumuman"
                onclick="document.getElementById('banner-pengumuman').remove()"
            >
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="18" y1="6" x2="6" y2="18"/>
                    <line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>
    @endif

    {{-- ================================================================
         KONTEN UTAMA
         ================================================================ --}}
    <main id="konten-utama" role="main" tabindex="-1">
        {{-- Flash messages & Toast Notification --}}
        @if(session('success'))
            <div role="status" style="padding:.75rem 2rem;background:var(--color-success-bg);color:var(--color-success-fg);border-bottom:1px solid var(--color-success-border);font-size:.9375rem;display:flex;align-items:center;gap:.5rem;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                {{ session('success') }}
            </div>
            <div class="toast-area" id="portal-flash-toast" aria-live="polite">
                <div class="toast toast-success">
                    <x-icon name="check-circle" size="18" style="color: var(--color-success-fg); flex-shrink: 0; margin-top: 2px;" />
                    <div style="flex: 1; font-size: 0.875rem; color: var(--color-ink);">{{ session('success') }}</div>
                    <button type="button" onclick="this.closest('#portal-flash-toast').remove()" style="background: none; border: none; color: var(--color-ink-muted); cursor: pointer;" aria-label="Tutup notifikasi">✕</button>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div role="alert" style="padding:.75rem 2rem;background:var(--color-danger-bg);color:var(--color-danger-fg);border-bottom:1px solid var(--color-danger-border);font-size:.9375rem;display:flex;align-items:center;gap:.5rem;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                {{ session('error') }}
            </div>
            <div class="toast-area" id="portal-flash-toast" aria-live="assertive">
                <div class="toast toast-error">
                    <x-icon name="alert-circle" size="18" style="color: var(--color-danger-fg); flex-shrink: 0; margin-top: 2px;" />
                    <div style="flex: 1; font-size: 0.875rem; color: var(--color-ink);">{{ session('error') }}</div>
                    <button type="button" onclick="this.closest('#portal-flash-toast').remove()" style="background: none; border: none; color: var(--color-ink-muted); cursor: pointer;" aria-label="Tutup notifikasi">✕</button>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    {{-- ================================================================
         FOOTER
         ================================================================ --}}
    <footer role="contentinfo" class="site-footer">
        <div class="site-footer__inner">
            <div>
                <div style="color:#fff;font-weight:700;margin-bottom:.25rem;letter-spacing:0.01em;">Dinas Kepemudaan dan Olahraga</div>
                <div>Bidang Pengembangan Pemuda — Kabupaten Muara Enim</div>
            </div>
            <div class="site-footer__links">
                <a href="{{ route('home') }}" class="site-footer__link">Beranda</a>
                <a href="{{ route('guide') }}" class="site-footer__link">Panduan</a>
                <a href="{{ route('nik.check.page') }}" class="site-footer__link">Cek NIK</a>
                <a href="{{ route('support.create') }}" class="site-footer__link">Pusat Bantuan</a>
                <a href="{{ route('support.status') }}" class="site-footer__link">Status Tiket</a>
            </div>
            <div class="site-footer__meta">
                <div style="color:#fff;font-weight:600;">Portal Kepemudaan Muara Enim</div>
                <div style="font-size:.8125rem;opacity:.65;margin-top:.25rem;">Sistem Informasi Pendataan Pemuda &amp; OKP</div>
            </div>
        </div>
    </footer>

    {{-- Modal pengumuman (FR-12) --}}
    @if(isset($modalAnnouncement) && $modalAnnouncement && !session('modal_dismissed_' . $modalAnnouncement->id))
        <div class="modal-backdrop" id="modal-pengumuman" role="dialog" aria-modal="true" aria-labelledby="modal-judul">
            <div class="modal" style="max-width:480px">
                <div class="modal-header">
                    <h2 id="modal-judul" class="text-h3">{{ $modalAnnouncement->title }}</h2>
                </div>
                <div class="modal-body">
                    <p class="text-body" style="color:var(--color-ink)">{{ $modalAnnouncement->content }}</p>
                </div>
                <div class="modal-footer">
                    <button
                        class="btn btn-primary"
                        onclick="tutupModal('{{ $modalAnnouncement->id }}')"
                        id="tombol-tutup-modal"
                    >Mengerti, tutup</button>
                </div>
            </div>
        </div>
        <script>
        function tutupModal(id) {
            document.getElementById('modal-pengumuman').remove();
            // Simpan ke sessionStorage agar tidak muncul lagi dalam sesi (FR-12)
            sessionStorage.setItem('modal_dismissed_' + id, '1');
        }
        // Cek apakah sudah ditutup dalam sesi ini
        (function() {
            const id = '{{ $modalAnnouncement->id }}';
            if (sessionStorage.getItem('modal_dismissed_' + id)) {
                const el = document.getElementById('modal-pengumuman');
                if (el) el.remove();
            } else {
                // Fokus ke tombol tutup saat modal muncul
                const btn = document.getElementById('tombol-tutup-modal');
                if (btn) setTimeout(() => btn.focus(), 100);
            }
        })();
        // Tutup dengan Esc (FR-12)
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') tutupModal('{{ $modalAnnouncement->id }}');
        });
        </script>
    @endif

    @stack('scripts')

    {{-- Script Toggle Tema Light/Dark & Auto-Dismiss Toast --}}
    <script>
    function syncThemeIcons() {
        const isDark = document.documentElement.classList.contains('dark');
        const sun = document.getElementById('icon-sun');
        const moon = document.getElementById('icon-moon');
        if (sun && moon) {
            sun.style.display = isDark ? 'block' : 'none';
            moon.style.display = isDark ? 'none' : 'block';
        }
    }
    function togglePortalTheme() {
        const isDark = document.documentElement.classList.toggle('dark');
        try { localStorage.setItem('portal_theme', isDark ? 'dark' : 'light'); } catch (e) {}
        syncThemeIcons();
    }
    document.addEventListener('DOMContentLoaded', function () {
        syncThemeIcons();
        const toastEl = document.getElementById('portal-flash-toast');
        if (toastEl) {
            setTimeout(() => {
                toastEl.style.opacity = '0';
                toastEl.style.transition = 'opacity 300ms ease';
                setTimeout(() => toastEl.remove(), 320);
            }, 5000);
        }
    });
    </script>

    {{-- FR-16: Badge counter polling (MUST) — refresh setiap 30 detik --}}
    @auth
    @if(in_array(auth()->user()->user_type, ['operator_desa', 'operator_kecamatan', 'verifikator_dispora', 'admin_dispora']))
    <script>
    (function () {
        const badgeEl = document.getElementById('badge-antrean');
        if (!badgeEl) return;

        async function refreshBadge() {
            try {
                const res = await fetch('{{ route('api.v1.dashboard.badge') }}', {
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                });
                if (!res.ok) return;
                const data = await res.json();
                const count = data.count ?? 0;
                if (count > 0) {
                    badgeEl.textContent = count > 99 ? '99+' : count;
                    badgeEl.style.display = 'inline-block';
                    badgeEl.setAttribute('aria-label', count + ' antrean verifikasi menunggu');
                } else {
                    badgeEl.style.display = 'none';
                }
            } catch (e) { /* Gagal diam-diam, tidak crash halaman */ }
        }

        refreshBadge();
        setInterval(refreshBadge, 30000); // 30 detik
    })();
    </script>
    @endif
    @endauth
</body>
</html>
