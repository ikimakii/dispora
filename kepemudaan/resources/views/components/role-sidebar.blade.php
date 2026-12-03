@props([
    'activeTab' => 'detail',
    'isProfilePage' => false,
])

@php
    $user = auth()->user();
    $role = $user->user_type ?? 'pemuda';

    $roleLabels = [
        'admin_dispora'       => 'Administrator Dispora',
        'verifikator_dispora' => 'Verifikator Dispora',
        'operator_desa'       => 'Operator Kelurahan/Desa',
        'operator_kecamatan'  => 'Operator Kecamatan',
        'admin_okp'           => 'Pengurus OKP',
        'pemuda'              => 'Pemuda Terdata',
        'pimpinan'            => 'Pimpinan Dispora',
    ];
    $roleTitle = $roleLabels[$role] ?? 'Pengguna Portal';

    // Inisial Nama
    $words = explode(' ', trim($user->name));
    $initials = '';
    foreach (array_slice($words, 0, 2) as $w) {
        $initials .= strtoupper(substr($w, 0, 1));
    }
    if (empty($initials)) {
        $initials = 'U';
    }

    // Info Wilayah / Unit
    $scopeText = 'Kabupaten Muara Enim';
    if ($role === 'operator_desa') {
        $vPrefix = $user->village?->type === 'kelurahan' ? 'Kel. ' : 'Desa ';
        $scopeText = $vPrefix . ($user->village?->name ?? '-');
    } elseif ($role === 'operator_kecamatan') {
        $scopeText = 'Kec. ' . ($user->district?->name ?? '-');
    } elseif ($role === 'admin_okp') {
        $scopeText = $user->organization?->name ?? 'Organisasi OKP';
    } elseif ($role === 'pemuda') {
        $scopeText = $user->youth?->identityVillage?->name ?? 'Kabupaten Muara Enim';
    }
@endphp

<aside class="profile-sidebar-card" aria-label="Navigasi Menu Samping">
    {{-- Header Identitas Singkat Pengguna --}}
    <div class="profile-avatar-banner">
        <div class="profile-avatar-circle" aria-hidden="true">
            {{ $initials }}
        </div>
        <div style="font-weight: 700; font-size: 1.0625rem; line-height: 1.3; color: #fff; margin-bottom: var(--space-1); word-break: break-word;">
            {{ $user->name }}
        </div>
        <div style="font-size: 0.8125rem; color: rgba(255, 255, 255, 0.8); margin-bottom: var(--space-2);">
            {{ '@' . $user->username }}
        </div>
        <div style="display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.2rem 0.6rem; border-radius: 9999px; background: rgba(255,255,255,0.15); font-size: 0.75rem; font-weight: 600; color: #fff;">
            <span>{{ $roleTitle }}</span>
        </div>
        <div style="font-size: 0.75rem; color: rgba(255, 255, 255, 0.7); margin-top: var(--space-2);">
            {{ $scopeText }}
        </div>
    </div>

    {{-- Menu 1: Navigasi Modul Sesuai Role Pengguna --}}
    <div class="sidebar-nav-group">
        <div class="sidebar-group-label">
            Menu {{ $roleTitle }}
        </div>

        @if($role === 'admin_dispora')
            <a href="{{ route('dispora.dashboard') }}" class="sidebar-nav-item {{ request()->routeIs('dispora.dashboard', 'dashboard') ? 'active' : '' }}">
                <x-icon name="layout-dashboard" size="16" />
                <span>Ringkasan Dispora</span>
            </a>
            <a href="{{ route('verification.queue') }}" class="sidebar-nav-item {{ request()->routeIs('verification.*') ? 'active' : '' }}">
                <x-icon name="clipboard-check" size="16" />
                <span>Antrean Verifikasi</span>
            </a>
            <a href="{{ route('dispora.youth') }}" class="sidebar-nav-item {{ request()->routeIs('dispora.youth*') ? 'active' : '' }}">
                <x-icon name="users" size="16" />
                <span>Data Pemuda</span>
            </a>
            <a href="{{ route('dispora.organizations') }}" class="sidebar-nav-item {{ request()->routeIs('dispora.organizations*') ? 'active' : '' }}">
                <x-icon name="landmark" size="16" />
                <span>Organisasi (OKP)</span>
            </a>
            <a href="{{ route('dispora.activities') }}" class="sidebar-nav-item {{ request()->routeIs('dispora.activities*') ? 'active' : '' }}">
                <x-icon name="calendar" size="16" />
                <span>Kegiatan &amp; Pelatihan</span>
            </a>
            <a href="{{ route('dispora.announcements') }}" class="sidebar-nav-item {{ request()->routeIs('dispora.announcements*') ? 'active' : '' }}">
                <x-icon name="megaphone" size="16" />
                <span>Pengumuman</span>
            </a>
            <a href="{{ route('dispora.users.index') }}" class="sidebar-nav-item {{ request()->routeIs('dispora.users.*') ? 'active' : '' }}">
                <x-icon name="user-check" size="16" />
                <span>Manajemen Pengguna</span>
            </a>
            <a href="{{ route('dispora.support.index') }}" class="sidebar-nav-item {{ request()->routeIs('dispora.support.*') ? 'active' : '' }}">
                <x-icon name="alert-circle" size="16" />
                <span>Pusat Bantuan Tiket</span>
            </a>
            <a href="{{ route('dispora.reports') }}" class="sidebar-nav-item {{ request()->routeIs('dispora.reports*') ? 'active' : '' }}">
                <x-icon name="file-bar-chart" size="16" />
                <span>Laporan Agregat</span>
            </a>
            <a href="{{ route('dispora.audit') }}" class="sidebar-nav-item {{ request()->routeIs('dispora.audit*') ? 'active' : '' }}">
                <x-icon name="shield-check" size="16" />
                <span>Audit Trail</span>
            </a>

        @elseif($role === 'verifikator_dispora')
            <a href="{{ route('dashboard') }}" class="sidebar-nav-item {{ request()->routeIs('dashboard', 'verifikator.*', 'dispora.dashboard') ? 'active' : '' }}">
                <x-icon name="layout-dashboard" size="16" />
                <span>Dashboard Verifikator</span>
            </a>
            <a href="{{ route('verification.queue') }}" class="sidebar-nav-item {{ request()->routeIs('verification.*') ? 'active' : '' }}">
                <x-icon name="clipboard-check" size="16" />
                <span>Antrean Verifikasi</span>
            </a>
            <a href="{{ route('dispora.youth') }}" class="sidebar-nav-item {{ request()->routeIs('dispora.youth*') ? 'active' : '' }}">
                <x-icon name="users" size="16" />
                <span>Data Pemuda</span>
            </a>
            <a href="{{ route('dispora.organizations') }}" class="sidebar-nav-item {{ request()->routeIs('dispora.organizations*') ? 'active' : '' }}">
                <x-icon name="landmark" size="16" />
                <span>Organisasi (OKP)</span>
            </a>
            <a href="{{ route('dispora.activities') }}" class="sidebar-nav-item {{ request()->routeIs('dispora.activities*') ? 'active' : '' }}">
                <x-icon name="calendar" size="16" />
                <span>Kegiatan Pemuda</span>
            </a>
            <a href="{{ route('dispora.support.index') }}" class="sidebar-nav-item {{ request()->routeIs('dispora.support.*') ? 'active' : '' }}">
                <x-icon name="alert-circle" size="16" />
                <span>Kotak Bantuan Tiket</span>
            </a>

        @elseif($role === 'operator_desa' || $role === 'operator_kecamatan')
            <a href="{{ route('dashboard.operator.index') }}" class="sidebar-nav-item {{ request()->routeIs('dashboard.operator.index', 'dashboard') ? 'active' : '' }}">
                <x-icon name="layout-dashboard" size="16" />
                <span>Dashboard Wilayah</span>
            </a>
            <a href="{{ route('verification.queue') }}" class="sidebar-nav-item {{ request()->routeIs('verification.*') ? 'active' : '' }}">
                <x-icon name="clipboard-check" size="16" />
                <span>Antrean Verifikasi</span>
            </a>
            <a href="{{ route('dashboard.operator.youth') }}" class="sidebar-nav-item {{ request()->routeIs('dashboard.operator.youth*') ? 'active' : '' }}">
                <x-icon name="users" size="16" />
                <span>Data Pemuda Wilayah</span>
            </a>
            <a href="{{ route('dashboard.operator.reports') }}" class="sidebar-nav-item {{ request()->routeIs('dashboard.operator.reports*') ? 'active' : '' }}">
                <x-icon name="file-bar-chart" size="16" />
                <span>Laporan Wilayah</span>
            </a>

        @elseif($role === 'admin_okp')
            <a href="{{ route('okp.dashboard') }}" class="sidebar-nav-item {{ request()->routeIs('okp.dashboard', 'dashboard') ? 'active' : '' }}">
                <x-icon name="layout-dashboard" size="16" />
                <span>Dashboard Organisasi</span>
            </a>
            <a href="{{ route('okp.profile') }}" class="sidebar-nav-item {{ request()->routeIs('okp.profile*') ? 'active' : '' }}">
                <x-icon name="file-text" size="16" />
                <span>Profil Legalitas OKP</span>
            </a>
            <a href="{{ route('okp.officers') }}" class="sidebar-nav-item {{ request()->routeIs('okp.officers*') ? 'active' : '' }}">
                <x-icon name="users" size="16" />
                <span>Susunan Pengurus</span>
            </a>
            <a href="{{ route('okp.members') }}" class="sidebar-nav-item {{ request()->routeIs('okp.members*') ? 'active' : '' }}">
                <x-icon name="user-check" size="16" />
                <span>Daftar Anggota</span>
            </a>
            <a href="{{ route('okp.activities') }}" class="sidebar-nav-item {{ request()->routeIs('okp.activities*') ? 'active' : '' }}">
                <x-icon name="calendar" size="16" />
                <span>Kegiatan Organisasi</span>
            </a>
            <a href="{{ route('okp.confirmation') }}" class="sidebar-nav-item {{ request()->routeIs('okp.confirmation*') ? 'active' : '' }}">
                <x-icon name="check-circle" size="16" />
                <span>Konfirmasi Keaktifan</span>
            </a>

        @elseif($role === 'pemuda')
            @php
                $youthRecord    = $user->youth()->first();
                $youthSubmitted = $youthRecord ? $youthRecord->hasCompletedInitialSubmission() : false;
                $youthNeedsFix  = $youthRecord && in_array($youthRecord->submission_status, ['needs_revision', 'rejected'], true);
            @endphp
            <a href="{{ route('dashboard') }}" class="sidebar-nav-item {{ request()->routeIs('dashboard', 'youth.dashboard') ? 'active' : '' }}">
                <x-icon name="layout-dashboard" size="16" />
                <span>Dashboard Saya</span>
            </a>

            @if(!$youthSubmitted)
                <a href="{{ route('youth.profile.step', 1) }}" class="sidebar-nav-item {{ request()->routeIs('youth.profile.*') ? 'active' : '' }}">
                    <x-icon name="file-text" size="16" />
                    <span>Isi Formulir Profil Awal</span>
                </a>
            @else
                @if($youthNeedsFix)
                    <a href="{{ route('youth.manage.revision') }}" class="sidebar-nav-item {{ request()->routeIs('youth.manage.revision*') ? 'active' : '' }}" style="color:#b45309;font-weight:700;">
                        <x-icon name="alert-triangle" size="16" />
                        <span>Perbaiki Pengajuan</span>
                    </a>
                @endif
                <a href="{{ route('youth.manage.profile') }}" class="sidebar-nav-item {{ request()->routeIs('youth.manage.profile*') ? 'active' : '' }}">
                    <x-icon name="user" size="16" />
                    <span>Edit Profil</span>
                </a>
                <a href="{{ route('youth.manage.achievements') }}" class="sidebar-nav-item {{ request()->routeIs('youth.manage.achievements*') ? 'active' : '' }}">
                    <x-icon name="trophy" size="16" />
                    <span>Edit Prestasi</span>
                </a>
                <a href="{{ route('youth.manage.org_activities') }}" class="sidebar-nav-item {{ request()->routeIs('youth.manage.org_activities*', 'youth.manage.memberships*', 'youth.manage.participations*') ? 'active' : '' }}">
                    <x-icon name="landmark" size="16" />
                    <span>Edit Organisasi &amp; Kegiatan</span>
                </a>
            @endif

            <a href="{{ route('youth.status') }}" class="sidebar-nav-item {{ request()->routeIs('youth.status') ? 'active' : '' }}">
                <x-icon name="clock" size="16" />
                <span>Status &amp; Riwayat Pengajuan</span>
            </a>

        @elseif($role === 'pimpinan')
            <a href="{{ route('pimpinan.summary') }}" class="sidebar-nav-item {{ request()->routeIs('pimpinan.summary', 'dashboard') ? 'active' : '' }}">
                <x-icon name="layout-dashboard" size="16" />
                <span>Ringkasan Eksekutif</span>
            </a>
            <a href="{{ route('dispora.reports') }}" class="sidebar-nav-item {{ request()->routeIs('dispora.reports*') ? 'active' : '' }}">
                <x-icon name="file-bar-chart" size="16" />
                <span>Laporan Kabupaten</span>
            </a>
        @endif
    </div>

    {{-- Menu 2: Pengaturan Akun & Profil --}}
    <div class="sidebar-nav-group">
        <div class="sidebar-group-label">
            Pengaturan Akun
        </div>

        @if($isProfilePage)
            <button type="button" class="sidebar-nav-item tab-btn {{ $activeTab === 'detail' ? 'active' : '' }}" data-target="detail-akun">
                <x-icon name="user" size="16" />
                <span>Detail & Informasi Akun</span>
            </button>
            <button type="button" class="sidebar-nav-item tab-btn {{ $activeTab === 'edit' ? 'active' : '' }}" data-target="edit-profil">
                <x-icon name="pencil" size="16" />
                <span>Edit Data Profil</span>
            </button>
            <button type="button" class="sidebar-nav-item tab-btn {{ $activeTab === 'password' ? 'active' : '' }}" data-target="ganti-password">
                <x-icon name="key" size="16" />
                <span>Ganti Kata Sandi</span>
            </button>
            <button type="button" class="sidebar-nav-item tab-btn {{ $activeTab === 'riwayat' ? 'active' : '' }}" data-target="riwayat-akun">
                <x-icon name="shield-check" size="16" />
                <span>Riwayat & Jejak Akun</span>
            </button>
        @else
            <a href="{{ route('profile.show') }}" class="sidebar-nav-item {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <x-icon name="user" size="16" />
                <span>Profil & Keamanan Akun</span>
            </a>
            <a href="{{ route('profile.show') }}#ganti-password" class="sidebar-nav-item">
                <x-icon name="key" size="16" />
                <span>Ganti Kata Sandi</span>
            </a>
        @endif

        <form method="POST" action="{{ route('logout') }}" style="margin: var(--space-2) 0 0;"
              data-confirm-title="Konfirmasi Keluar"
              data-confirm="Apakah Anda yakin ingin keluar dari sesi Portal Kepemudaan?"
              data-confirm-tone="warning"
              data-confirm-label="Ya, Keluar">
            @csrf
            <button type="submit" class="sidebar-nav-item" style="color: var(--color-danger-fg);" title="Keluar dari sesi portal">
                <x-icon name="log-out" size="16" />
                <span>Keluar dari Akun</span>
            </button>
        </form>
    </div>
</aside>

