@extends('layouts.app')

@section('title', 'Manajemen Pengguna — Dispora Muara Enim')
@section('description', 'Manajemen akun operator wilayah, verifikator, OKP, pemuda, dan pimpinan')

@section('content')
<div style="max-width: 1280px; margin: var(--space-8) auto; padding: 0 var(--space-4);">
    <div class="profile-layout">
        <div>
            <x-role-sidebar />
        </div>
        <div style="min-width: 0;" x-data="userManagementApp()">
    <div style="margin-bottom: var(--space-4);">
        <a href="{{ route('dispora.dashboard') }}" class="btn-back">
            <x-icon name="arrow-left" size="14" />
            <span>Kembali ke Dashboard Dispora</span>
        </a>
    </div>

    {{-- Header & Sub-Nav --}}
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: var(--space-6); flex-wrap: wrap; gap: var(--space-4);">
        <div>
            <div style="display: inline-flex; align-items: center; gap: 0.5rem; background: rgba(11, 37, 69, 0.06); border: 1px solid rgba(11, 37, 69, 0.15); border-radius: 9999px; padding: 0.25rem 0.75rem; font-size: var(--font-size-xs); font-weight: 600; color: var(--color-brand-800); margin-bottom: var(--space-2);">
                <x-icon name="users" size="14" />
                <span>Modul Administrasi Pengguna (FR-16)</span>
            </div>
            <h1 class="text-h1" style="color: var(--color-brand-900); margin-bottom: var(--space-1); font-size: 1.875rem;">
                Manajemen Pengguna Sistem
            </h1>
            <p class="text-body" style="color: var(--color-ink-muted); margin: 0;">
                Kelola seluruh akun operator wilayah, verifikator, pimpinan, admin OKP, dan akun pemuda.
            </p>
        </div>
        <div>
            <button type="button" class="btn btn-primary" @click="openCreateModal()" style="display: inline-flex; align-items: center; gap: 0.5rem;">
                <x-icon name="plus" size="16" />
                <span>Tambah Pengguna Baru</span>
            </button>
        </div>
    </div>

    {{-- Menu Navigasi Modul Dispora --}}
    <div style="display: flex; gap: var(--space-2); margin-bottom: var(--space-6); flex-wrap: wrap; border-bottom: 1px solid var(--color-border); padding-bottom: var(--space-3);">
        <a href="{{ route('dispora.dashboard') }}" class="btn btn-sm btn-secondary">Ringkasan</a>
        <a href="{{ route('dispora.youth') }}" class="btn btn-sm btn-secondary">Data Pemuda</a>
        <a href="{{ route('dispora.organizations') }}" class="btn btn-sm btn-secondary">Organisasi (OKP)</a>
        <a href="{{ route('dispora.activities') }}" class="btn btn-sm btn-secondary">Kegiatan</a>
        <a href="{{ route('dispora.announcements') }}" class="btn btn-sm btn-secondary">Pengumuman</a>
        <a href="{{ route('dispora.users.index') }}" class="btn btn-sm btn-secondary active" style="font-weight: 700;">Manajemen Pengguna</a>
        <a href="{{ route('dispora.support.index') }}" class="btn btn-sm btn-secondary">Pusat Bantuan</a>
        <a href="{{ route('dispora.reports') }}" class="btn btn-sm btn-secondary">Laporan</a>
        <a href="{{ route('dispora.audit') }}" class="btn btn-sm btn-secondary">Audit Trail</a>
    </div>

    {{-- Flash Notifications & Errors --}}
    @if(session('success'))
        <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: var(--radius-sm); padding: var(--space-3) var(--space-4); margin-bottom: var(--space-4); color: #166534; font-size: var(--font-size-sm); display: flex; align-items: center; gap: 0.5rem;">
            <x-icon name="check-circle" size="16" />
            <div>{{ session('success') }}</div>
        </div>
    @endif

    @if($errors->any())
        <div style="background: #fef2f2; border: 1px solid #fecaca; border-radius: var(--radius-sm); padding: var(--space-3) var(--space-4); margin-bottom: var(--space-4); color: #991b1b; font-size: var(--font-size-sm);">
            <ul style="margin: 0; padding-left: var(--space-4);">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Metric Stat Cards --}}
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: var(--space-4); margin-bottom: var(--space-6);">
        <div class="card" style="padding: var(--space-4) var(--space-5); border: 1px solid var(--color-border);">
            <div style="font-size: var(--font-size-xs); color: var(--color-ink-muted); text-transform: uppercase; font-weight: 600;">Total Akun Pengguna</div>
            <div style="font-size: 1.75rem; font-weight: 700; color: var(--color-brand-900);">{{ $stats['total_users'] }}</div>
            <div style="font-size: var(--font-size-xs); color: var(--color-ink-muted);">Seluruh role terdaftar</div>
        </div>
        <div class="card" style="padding: var(--space-4) var(--space-5); border: 1px solid var(--color-border);">
            <div style="font-size: var(--font-size-xs); color: var(--color-ink-muted); text-transform: uppercase; font-weight: 600;">Operator Wilayah Aktif</div>
            <div style="font-size: 1.75rem; font-weight: 700; color: #15803d;">{{ $stats['active_operators'] }}</div>
            <div style="font-size: var(--font-size-xs); color: var(--color-ink-muted);">Kecamatan & Desa</div>
        </div>
        <div class="card" style="padding: var(--space-4) var(--space-5); border: 1px solid var(--color-border);">
            <div style="font-size: var(--font-size-xs); color: var(--color-ink-muted); text-transform: uppercase; font-weight: 600;">Akun Nonaktif / Ditangguhkan</div>
            <div style="font-size: 1.75rem; font-weight: 700; color: {{ $stats['suspended_users'] > 0 ? '#b91c1c' : 'var(--color-brand-900)' }};">{{ $stats['suspended_users'] }}</div>
            <div style="font-size: var(--font-size-xs); color: var(--color-ink-muted);">Suspended status</div>
        </div>
        <div class="card" style="padding: var(--space-4) var(--space-5); border: 1px solid var(--color-border);">
            <div style="font-size: var(--font-size-xs); color: var(--color-ink-muted); text-transform: uppercase; font-weight: 600;">Administrator Aktif</div>
            <div style="font-size: 1.75rem; font-weight: 700; color: #b45309;">{{ $stats['active_admins'] }}</div>
            <div style="font-size: var(--font-size-xs); color: var(--color-ink-muted);">Syarat minimal 2 admin (FR-16)</div>
        </div>
    </div>

    {{-- Filters & Search Bar --}}
    <div class="card" style="padding: var(--space-4); border: 1px solid var(--color-border); margin-bottom: var(--space-6);">
        <form method="GET" action="{{ route('dispora.users.index') }}" style="display: flex; gap: var(--space-3); flex-wrap: wrap; align-items: flex-end;">
            <div style="flex: 1; min-width: 240px;">
                <label for="search" class="form-label" style="display: block; font-size: var(--font-size-xs); font-weight: 600; margin-bottom: var(--space-1); color: var(--color-ink-muted);">
                    Cari Nama, Username, atau Wilayah (Tanpa NIK)
                </label>
                <input type="text" id="search" name="search" value="{{ request('search') }}"
                    class="form-control" style="width: 100%; padding: 0.5rem 0.75rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: var(--font-size-sm);"
                    placeholder="Ketik nama atau wilayah...">
            </div>

            <div style="width: 190px;">
                <label for="role" class="form-label" style="display: block; font-size: var(--font-size-xs); font-weight: 600; margin-bottom: var(--space-1); color: var(--color-ink-muted);">
                    Filter Peran (Role)
                </label>
                <select id="role" name="role" class="form-control" style="width: 100%; padding: 0.5rem 0.75rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: var(--font-size-sm); background: #fff;">
                    <option value="">Semua Peran</option>
                    @foreach(\App\Models\User::TYPES as $t)
                        <option value="{{ $t }}" {{ request('role') === $t ? 'selected' : '' }}>
                            {{ ucwords(str_replace('_', ' ', $t)) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="width: 150px;">
                <label for="status" class="form-label" style="display: block; font-size: var(--font-size-xs); font-weight: 600; margin-bottom: var(--space-1); color: var(--color-ink-muted);">
                    Status Akun
                </label>
                <select id="status" name="status" class="form-control" style="width: 100%; padding: 0.5rem 0.75rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: var(--font-size-sm); background: #fff;">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="suspended" {{ request('status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                </select>
            </div>

            <div style="display: flex; gap: var(--space-2);">
                <button type="submit" class="btn btn-secondary" style="padding: 0.5rem 1rem;">
                    <x-icon name="filter" size="14" />
                    <span>Filter</span>
                </button>
                @if(request()->hasAny(['search', 'role', 'status']))
                    <a href="{{ route('dispora.users.index') }}" class="btn btn-secondary" style="padding: 0.5rem 0.75rem;" title="Reset Filter">
                        <x-icon name="x" size="14" />
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Enterprise Data Table --}}
    <div class="card" style="padding: 0; border: 1px solid var(--color-border); overflow: hidden; box-shadow: var(--shadow-sm);">
        <div style="overflow-x: auto;">
            <table class="table" style="width: 100%; border-collapse: collapse; text-align: left; font-size: var(--font-size-sm);">
                <thead>
                    <tr style="background: #f8fafc; border-bottom: 1px solid var(--color-border); color: var(--color-ink-muted); font-size: var(--font-size-xs); text-transform: uppercase; letter-spacing: 0.05em;">
                        <th style="padding: var(--space-3) var(--space-4);">Nama & Username</th>
                        <th style="padding: var(--space-3) var(--space-4);">Peran (Role)</th>
                        <th style="padding: var(--space-3) var(--space-4);">Penugasan / Wilayah</th>
                        <th style="padding: var(--space-3) var(--space-4);">Kontak Tersamar</th>
                        <th style="padding: var(--space-3) var(--space-4);">Status</th>
                        <th style="padding: var(--space-3) var(--space-4); text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr style="border-bottom: 1px solid var(--color-border);">
                            <td style="padding: var(--space-3) var(--space-4);">
                                <div style="font-weight: 600; color: var(--color-brand-900);">{{ $user->name }}</div>
                                <div style="font-family: monospace; font-size: var(--font-size-xs); color: var(--color-ink-muted);">
                                    {{ $user->username }}
                                </div>
                                @if($user->password_reset_required)
                                    <span style="display: inline-block; background: #fef3c7; color: #92400e; font-size: 10px; font-weight: 600; border-radius: 4px; padding: 1px 6px; margin-top: 2px;">
                                        Wajib Ganti Password
                                    </span>
                                @endif
                            </td>
                            <td style="padding: var(--space-3) var(--space-4);">
                                @php
                                    $roleBadge = match($user->user_type) {
                                        'admin_dispora' => 'badge-primary',
                                        'verifikator_dispora' => 'badge-info',
                                        'operator_kecamatan', 'operator_desa' => 'badge-warning',
                                        'admin_okp' => 'badge-neutral',
                                        'pimpinan' => 'badge-primary',
                                        default => 'badge-neutral',
                                    };
                                @endphp
                                <span class="badge {{ $roleBadge }}">
                                    {{ ucwords(str_replace('_', ' ', $user->user_type)) }}
                                </span>
                            </td>
                            <td style="padding: var(--space-3) var(--space-4);">
                                @if($user->user_type === 'operator_desa')
                                    <div><strong>{{ $user->village?->name ?? 'Belum ditentukan' }}</strong></div>
                                    <div style="font-size: var(--font-size-xs); color: var(--color-ink-muted);">Kec. {{ $user->district?->name ?? '-' }}</div>
                                @elseif($user->user_type === 'operator_kecamatan')
                                    <div><strong>Kec. {{ $user->district?->name ?? 'Belum ditentukan' }}</strong></div>
                                @elseif($user->user_type === 'admin_okp')
                                    <div><strong>{{ $user->organization?->name ?? 'OKP belum tertaut' }}</strong></div>
                                @else
                                    <span style="color: var(--color-ink-muted); font-size: var(--font-size-xs);">Tingkat Kabupaten</span>
                                @endif

                                @if($user->assignment_letter_no)
                                    <div style="font-size: 11px; color: var(--color-ink-muted); margin-top: 2px;">
                                        SK: {{ $user->assignment_letter_no }}
                                    </div>
                                @endif
                            </td>
                            <td style="padding: var(--space-3) var(--space-4);">
                                <div style="display: flex; align-items: center; gap: var(--space-2);">
                                    <div id="contact-display-{{ $user->id }}">
                                        <div>{{ $user->masked_email }}</div>
                                        <div style="font-size: var(--font-size-xs); color: var(--color-ink-muted);">{{ $user->masked_phone }}</div>
                                    </div>
                                    <button type="button" @click="revealContact({{ $user->id }}, '{{ $user->username }}')" class="btn btn-sm btn-secondary" style="padding: 2px 6px; font-size: 10px;" title="Tampilkan Kontak Asli (Diaudit)">
                                        <x-icon name="search" size="12" />
                                    </button>
                                </div>
                            </td>
                            <td style="padding: var(--space-3) var(--space-4);">
                                @if($user->account_status === 'active')
                                    <span class="badge badge-success">Aktif</span>
                                @elseif($user->account_status === 'suspended')
                                    <span class="badge badge-danger">Suspended</span>
                                @else
                                    <span class="badge badge-neutral">{{ $user->account_status }}</span>
                                @endif
                            </td>
                            <td style="padding: var(--space-3) var(--space-4); text-align: right;">
                                <div style="display: inline-flex; gap: var(--space-1);">
                                    {{-- Reset Akses --}}
                                    <button type="button" class="btn btn-sm btn-secondary" @click="openResetModal({{ $user->id }}, '{{ $user->username }}')" title="Reset Akses / Kata Sandi Sementara">
                                        <x-icon name="lock" size="12" />
                                    </button>

                                    {{-- Edit Data --}}
                                    <button type="button" class="btn btn-sm btn-secondary" @click="openEditModal({{ json_encode($user) }})" title="Ubah Data Akun">
                                        <x-icon name="pencil" size="12" />
                                    </button>

                                    {{-- Suspend / Activate --}}
                                    @if($user->account_status === 'active')
                                        <button type="button" class="btn btn-sm btn-secondary" style="color: #b91c1c;" @click="openToggleStatusModal({{ $user->id }}, '{{ $user->username }}', 'suspend')" title="Nonaktifkan Akun">
                                            <x-icon name="alert-circle" size="12" />
                                        </button>
                                    @else
                                        <button type="button" class="btn btn-sm btn-secondary" style="color: #15803d;" @click="openToggleStatusModal({{ $user->id }}, '{{ $user->username }}', 'activate')" title="Aktifkan Akun">
                                            <x-icon name="check" size="12" />
                                        </button>
                                    @endif

                                    {{-- Hapus Akun Login (AT-18) --}}
                                    <button type="button" class="btn btn-sm btn-secondary" style="color: #991b1b;" @click="openDeleteModal({{ $user->id }}, '{{ $user->username }}')" title="Hapus Akun Login (Profil Tetap Ada)">
                                        <x-icon name="trash-2" size="12" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="padding: var(--space-8); text-align: center; color: var(--color-ink-muted);">
                                Tidak ditemukan data pengguna yang cocok dengan kriteria pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div style="padding: var(--space-4); border-top: 1px solid var(--color-border);">
                {{ $users->links() }}
            </div>
        @endif
    </div>

    {{-- =========================================================================
         MODALS
         ========================================================================= --}}

    {{-- 1. Modal Tambah Akun --}}
    <div x-show="showCreateModal" x-cloak x-transition.opacity class="modal-backdrop" style="z-index: 1000; backdrop-filter: blur(3px);" role="dialog" aria-modal="true" @keydown.escape.window="showCreateModal = false">
        <div class="card" style="width: 100%; max-width: 600px; max-height: 90vh; overflow-y: auto; padding: var(--space-6); background: var(--color-surface, #fff); box-shadow: 0 20px 50px rgba(11, 37, 69, 0.25);" @click.away="showCreateModal = false">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-4); border-bottom: 1px solid var(--color-border); padding-bottom: var(--space-3);">
                <h3 style="font-size: 1.125rem; font-weight: 700; margin: 0; color: var(--color-brand-900);">Tambah Pengguna Baru</h3>
                <button type="button" @click="showCreateModal = false" style="background: none; border: none; cursor: pointer; color: var(--color-ink-muted);">
                    <x-icon name="x" size="18" />
                </button>
            </div>

            <form method="POST" action="{{ route('dispora.users.store') }}">
                @csrf
                <div style="margin-bottom: var(--space-3);">
                    <label class="form-label" style="display: block; font-size: var(--font-size-xs); font-weight: 600; margin-bottom: var(--space-1);">Nama Lengkap *</label>
                    <input type="text" name="name" required class="form-control" style="width: 100%; padding: 0.5rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: var(--font-size-sm);" placeholder="Nama petugas / pemuda">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-3); margin-bottom: var(--space-3);">
                    <div>
                        <label class="form-label" style="display: block; font-size: var(--font-size-xs); font-weight: 600; margin-bottom: var(--space-1);">Username Login (Bukan NIK) *</label>
                        <input type="text" name="username" required class="form-control" style="width: 100%; padding: 0.5rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: var(--font-size-sm); font-family: monospace;" placeholder="op.kec.nama">
                    </div>
                    <div>
                        <label class="form-label" style="display: block; font-size: var(--font-size-xs); font-weight: 600; margin-bottom: var(--space-1);">Peran (Role) *</label>
                        <select name="user_type" x-model="selectedRole" required class="form-control" style="width: 100%; padding: 0.5rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: var(--font-size-sm); background: #fff;">
                            @foreach(\App\Models\User::TYPES as $t)
                                <option value="{{ $t }}">{{ ucwords(str_replace('_', ' ', $t)) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-3); margin-bottom: var(--space-3);">
                    <div>
                        <label class="form-label" style="display: block; font-size: var(--font-size-xs); font-weight: 600; margin-bottom: var(--space-1);">Email (Opsional)</label>
                        <input type="email" name="email" class="form-control" style="width: 100%; padding: 0.5rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: var(--font-size-sm);" placeholder="email@contoh.com">
                    </div>
                    <div>
                        <label class="form-label" style="display: block; font-size: var(--font-size-xs); font-weight: 600; margin-bottom: var(--space-1);">Nomor HP (Opsional)</label>
                        <input type="text" name="phone" class="form-control" style="width: 100%; padding: 0.5rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: var(--font-size-sm);" placeholder="0812xxxxxxxx">
                    </div>
                </div>

                {{-- Scope Wilayah / Organisasi bila operator/okp --}}
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-3); margin-bottom: var(--space-3);" x-show="selectedRole === 'operator_kecamatan' || selectedRole === 'operator_desa'">
                    <div>
                        <label class="form-label" style="display: block; font-size: var(--font-size-xs); font-weight: 600; margin-bottom: var(--space-1);">Kecamatan Penugasan</label>
                        <select name="district_id" class="form-control" style="width: 100%; padding: 0.5rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: var(--font-size-sm); background: #fff;">
                            <option value="">-- Pilih Kecamatan --</option>
                            @foreach($districts as $d)
                                <option value="{{ $d->id }}">{{ $d->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div x-show="selectedRole === 'operator_desa'">
                        <label class="form-label" style="display: block; font-size: var(--font-size-xs); font-weight: 600; margin-bottom: var(--space-1);">ID Desa Penugasan</label>
                        <input type="number" name="village_id" class="form-control" style="width: 100%; padding: 0.5rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: var(--font-size-sm);" placeholder="ID Desa / Kelurahan">
                    </div>
                </div>

                <div style="margin-bottom: var(--space-3);" x-show="selectedRole === 'admin_okp'">
                    <label class="form-label" style="display: block; font-size: var(--font-size-xs); font-weight: 600; margin-bottom: var(--space-1);">Organisasi Kepemudaan (OKP)</label>
                    <select name="organization_id" class="form-control" style="width: 100%; padding: 0.5rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: var(--font-size-sm); background: #fff;">
                        <option value="">-- Pilih Organisasi --</option>
                        @foreach($organizations as $org)
                            <option value="{{ $org->id }}">{{ $org->name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Surat Tugas & Masa Berlaku --}}
                <div style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: var(--space-2); margin-bottom: var(--space-3);" x-show="selectedRole.includes('operator') || selectedRole.includes('dispora')">
                    <div>
                        <label class="form-label" style="display: block; font-size: var(--font-size-xs); font-weight: 600; margin-bottom: var(--space-1);">No. Surat Penugasan (SK)</label>
                        <input type="text" name="assignment_letter_no" class="form-control" style="width: 100%; padding: 0.5rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: var(--font-size-sm);" placeholder="SK/01/DISPORA/2026">
                    </div>
                    <div>
                        <label class="form-label" style="display: block; font-size: var(--font-size-xs); font-weight: 600; margin-bottom: var(--space-1);">Mulai</label>
                        <input type="date" name="assignment_start" class="form-control" style="width: 100%; padding: 0.5rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: var(--font-size-sm);">
                    </div>
                    <div>
                        <label class="form-label" style="display: block; font-size: var(--font-size-xs); font-weight: 600; margin-bottom: var(--space-1);">Berakhir</label>
                        <input type="date" name="assignment_end" class="form-control" style="width: 100%; padding: 0.5rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: var(--font-size-sm);">
                    </div>
                </div>

                <div style="margin-bottom: var(--space-4);">
                    <label class="form-label" style="display: block; font-size: var(--font-size-xs); font-weight: 600; margin-bottom: var(--space-1);">Alasan Pembuatan Akun (Wajib Audit) *</label>
                    <input type="text" name="reason" required class="form-control" style="width: 100%; padding: 0.5rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: var(--font-size-sm);" placeholder="Penugasan operator baru sesuai SK...">
                </div>

                <div style="background: #f8fafc; border: 1px solid var(--color-border); border-radius: var(--radius-sm); padding: var(--space-3); margin-bottom: var(--space-4); font-size: var(--font-size-xs); color: var(--color-ink-muted);">
                    Kata sandi acak sementara akan diterbitkan secara otomatis dan wajib diganti oleh pengguna pada saat login pertama (AT-17).
                </div>

                <div style="display: flex; justify-content: flex-end; gap: var(--space-2);">
                    <button type="button" class="btn btn-secondary" @click="showCreateModal = false">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan & Buat Akun</button>
                </div>
            </form>
        </div>
    </div>

    {{-- 2. Modal Lihat Kontak Asli (Reveal Contact — Diaudit) --}}
    <div x-show="showRevealModal" x-cloak x-transition.opacity class="modal-backdrop" style="z-index: 1000; backdrop-filter: blur(3px);" role="dialog" aria-modal="true" @keydown.escape.window="showRevealModal = false">
        <div class="card" style="width: 100%; max-width: 480px; padding: var(--space-6); background: var(--color-surface, #fff); box-shadow: 0 20px 50px rgba(11, 37, 69, 0.25);" @click.away="showRevealModal = false">
            <h3 style="font-size: 1.125rem; font-weight: 700; margin: 0 0 var(--space-2) 0; color: var(--color-brand-900);">Tampilkan Kontak Asli</h3>
            <p style="font-size: var(--font-size-xs); color: var(--color-ink-muted); margin-bottom: var(--space-4);">
                Demi perlindungan data pribadi (AT-17), pembukaan kontak asli (email & nomor HP) wajib mencantumkan alasan operasional dan akan dicatat dalam log audit.
            </p>

            <template x-if="!revealedData">
                <div>
                    <div style="margin-bottom: var(--space-4);">
                        <label class="form-label" style="display: block; font-size: var(--font-size-xs); font-weight: 600; margin-bottom: var(--space-1);">Alasan Penayangan Kontak *</label>
                        <input type="text" x-model="revealReason" required class="form-control" style="width: 100%; padding: 0.5rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: var(--font-size-sm);" placeholder="Verifikasi permohonan bantuan / koordinasi penugasan...">
                    </div>
                    <div style="display: flex; justify-content: flex-end; gap: var(--space-2);">
                        <button type="button" class="btn btn-secondary" @click="showRevealModal = false">Batal</button>
                        <button type="button" class="btn btn-primary" @click="submitRevealContact()" :disabled="!revealReason">Buka Kontak</button>
                    </div>
                </div>
            </template>

            <template x-if="revealedData">
                <div>
                    <div style="background: #f8fafc; border: 1px solid var(--color-border); border-radius: var(--radius-sm); padding: var(--space-4); margin-bottom: var(--space-4);">
                        <div style="margin-bottom: var(--space-2);"><span style="color: var(--color-ink-muted); font-size: 11px; display: block;">Email Asli:</span> <strong x-text="revealedData.email"></strong></div>
                        <div><span style="color: var(--color-ink-muted); font-size: 11px; display: block;">No. Telepon / HP:</span> <strong x-text="revealedData.phone"></strong></div>
                    </div>
                    <div style="display: flex; justify-content: flex-end;">
                        <button type="button" class="btn btn-secondary" @click="showRevealModal = false">Tutup</button>
                    </div>
                </div>
            </template>
        </div>
    </div>

    {{-- 3. Modal Reset Akses --}}
    <div x-show="showResetModal" x-cloak x-transition.opacity class="modal-backdrop" style="z-index: 1000; backdrop-filter: blur(3px);" role="dialog" aria-modal="true" @keydown.escape.window="showResetModal = false">
        <div class="card" style="width: 100%; max-width: 460px; padding: var(--space-6); background: var(--color-surface, #fff); box-shadow: 0 20px 50px rgba(11, 37, 69, 0.25);" @click.away="showResetModal = false">
            <h3 style="font-size: 1.125rem; font-weight: 700; margin: 0 0 var(--space-2) 0; color: var(--color-brand-900);">Reset Akses Pengguna</h3>
            <p style="font-size: var(--font-size-xs); color: var(--color-ink-muted); margin-bottom: var(--space-4);">
                Akan menerbitkan kata sandi sementara baru untuk akun <strong x-text="targetUsername"></strong>. Pengguna wajib mengganti kata sandi ini saat masuk pertama (FR-16, AT-17).
            </p>

            <form :action="'{{ url('/dispora/pengguna') }}/' + targetUserId + '/reset-akses'" method="POST">
                @csrf
                <div style="margin-bottom: var(--space-4);">
                    <label class="form-label" style="display: block; font-size: var(--font-size-xs); font-weight: 600; margin-bottom: var(--space-1);">Alasan Reset Akses *</label>
                    <input type="text" name="reason" required class="form-control" style="width: 100%; padding: 0.5rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: var(--font-size-sm);" placeholder="Lupa kata sandi / permintaan bantuan tiket...">
                </div>
                <div style="display: flex; justify-content: flex-end; gap: var(--space-2);">
                    <button type="button" class="btn btn-secondary" @click="showResetModal = false">Batal</button>
                    <button type="submit" class="btn btn-primary">Terbitkan Kata Sandi Sementara</button>
                </div>
            </form>
        </div>
    </div>

    {{-- 4. Modal Suspend / Activate --}}
    <div x-show="showToggleModal" x-cloak x-transition.opacity class="modal-backdrop" style="z-index: 1000; backdrop-filter: blur(3px);" role="dialog" aria-modal="true" @keydown.escape.window="showToggleModal = false">
        <div class="card" style="width: 100%; max-width: 460px; padding: var(--space-6); background: var(--color-surface, #fff); box-shadow: 0 20px 50px rgba(11, 37, 69, 0.25);" @click.away="showToggleModal = false">
            <h3 style="font-size: 1.125rem; font-weight: 700; margin: 0 0 var(--space-2) 0;" :style="toggleAction === 'suspend' ? 'color: #b91c1c;' : 'color: #15803d;'" x-text="toggleAction === 'suspend' ? 'Nonaktifkan Akun (Suspend)' : 'Aktifkan Kembali Akun'"></h3>
            <p style="font-size: var(--font-size-xs); color: var(--color-ink-muted); margin-bottom: var(--space-4);">
                Konfirmasi perubahan status operasional akun <strong x-text="targetUsername"></strong>.
            </p>

            <form :action="'{{ url('/dispora/pengguna') }}/' + targetUserId + '/status'" method="POST">
                @csrf
                <input type="hidden" name="action" :value="toggleAction">
                <div style="margin-bottom: var(--space-4);">
                    <label class="form-label" style="display: block; font-size: var(--font-size-xs); font-weight: 600; margin-bottom: var(--space-1);">Alasan Tindakan *</label>
                    <input type="text" name="reason" required class="form-control" style="width: 100%; padding: 0.5rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: var(--font-size-sm);" placeholder="Akhir masa tugas operator / permohonan keamanan...">
                </div>
                <div style="display: flex; justify-content: flex-end; gap: var(--space-2);">
                    <button type="button" class="btn btn-secondary" @click="showToggleModal = false">Batal</button>
                    <button type="submit" :class="toggleAction === 'suspend' ? 'btn btn-primary' : 'btn btn-primary'" :style="toggleAction === 'suspend' ? 'background: #b91c1c; border-color: #991b1b;' : 'background: #15803d; border-color: #166534;'" x-text="toggleAction === 'suspend' ? 'Konfirmasi Nonaktifkan' : 'Konfirmasi Aktifkan'"></button>
                </div>
            </form>
        </div>
    </div>

    {{-- 5. Modal Hapus Akun Login (AT-18) --}}
    <div x-show="showDeleteModal" x-cloak x-transition.opacity class="modal-backdrop" style="z-index: 1000; backdrop-filter: blur(3px);" role="dialog" aria-modal="true" @keydown.escape.window="showDeleteModal = false">
        <div class="card" style="width: 100%; max-width: 480px; padding: var(--space-6); background: var(--color-surface, #fff); box-shadow: 0 20px 50px rgba(11, 37, 69, 0.25);" @click.away="showDeleteModal = false">
            <h3 style="font-size: 1.125rem; font-weight: 700; margin: 0 0 var(--space-2) 0; color: #991b1b;">Hapus Akun Login Pengguna</h3>
            <div style="background: #fef2f2; border-left: 3px solid #dc2626; padding: var(--space-3); font-size: var(--font-size-xs); color: #991b1b; margin-bottom: var(--space-4);">
                <strong>Aturan Proteksi Data (AT-18):</strong> Tindakan ini HANYA menghapus akun login sistem. Seluruh data profil pemuda, riwayat keanggotaan, atau data legalitas OKP tetap aman tersimpan di sistem.
            </div>

            <form :action="'{{ url('/dispora/pengguna') }}/' + targetUserId" method="POST">
                @csrf
                @method('DELETE')
                <div style="margin-bottom: var(--space-4);">
                    <label class="form-label" style="display: block; font-size: var(--font-size-xs); font-weight: 600; margin-bottom: var(--space-1);">Alasan Penghapusan Akun Login *</label>
                    <input type="text" name="reason" required class="form-control" style="width: 100%; padding: 0.5rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: var(--font-size-sm);" placeholder="Mutasi jabatan / permohonan penghapusan login...">
                </div>
                <div style="display: flex; justify-content: flex-end; gap: var(--space-2);">
                    <button type="button" class="btn btn-secondary" @click="showDeleteModal = false">Batal</button>
                    <button type="submit" class="btn btn-primary" style="background: #991b1b; border-color: #7f1d1d;">Hapus Akun Login</button>
                </div>
            </form>
        </div>
    </div>
        </div>
    </div>
</div>

<script>
function userManagementApp() {
    return {
        showCreateModal: false,
        showRevealModal: false,
        showResetModal: false,
        showToggleModal: false,
        showDeleteModal: false,
        selectedRole: 'operator_desa',
        targetUserId: null,
        targetUsername: '',
        toggleAction: 'suspend',
        revealReason: '',
        revealedData: null,

        openCreateModal() {
            this.showCreateModal = true;
        },

        openResetModal(id, username) {
            this.targetUserId = id;
            this.targetUsername = username;
            this.showResetModal = true;
        },

        openToggleStatusModal(id, username, action) {
            this.targetUserId = id;
            this.targetUsername = username;
            this.toggleAction = action;
            this.showToggleModal = true;
        },

        openDeleteModal(id, username) {
            this.targetUserId = id;
            this.targetUsername = username;
            this.showDeleteModal = true;
        },

        revealContact(id, username) {
            this.targetUserId = id;
            this.targetUsername = username;
            this.revealReason = '';
            this.revealedData = null;
            this.showRevealModal = true;
        },

        async submitRevealContact() {
            try {
                const res = await fetch(`{{ url('/dispora/pengguna') }}/${this.targetUserId}/lihat-kontak`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ reason: this.revealReason }),
                });
                const data = await res.json();
                if (data.success) {
                    this.revealedData = data;
                    const container = document.getElementById(`contact-display-${this.targetUserId}`);
                    if (container) {
                        container.innerHTML = `<div><strong>${data.email}</strong></div><div style="font-size: 11px; color: var(--color-ink-muted);">${data.phone}</div>`;
                    }
                } else {
                    alert('Gagal membuka kontak.');
                }
            } catch (e) {
                alert('Terjadi kesalahan saat memproses permintaan.');
            }
        }
    };
}
</script>
@endsection

