@extends('layouts.app')

@section('title', 'Kotak Masuk Bantuan Akun — Dispora Muara Enim')
@section('description', 'Penanganan permohonan bantuan pemulihan akses akun, lupa kontak, dan kendala pengguna')

@section('content')
<div style="max-width: 1280px; margin: var(--space-8) auto; padding: 0 var(--space-4);">
    <div class="profile-layout">
        <div>
            <x-role-sidebar />
        </div>
        <div style="min-width: 0;">
    <div style="margin-bottom: var(--space-4);">
        <a href="{{ route('dispora.dashboard') }}" class="btn-back">
            <x-icon name="arrow-left" size="14" />
            <span>Kembali ke Dashboard Dispora</span>
        </a>
    </div>

    {{-- Header --}}
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: var(--space-6); flex-wrap: wrap; gap: var(--space-4);">
        <div>
            <div style="display: inline-flex; align-items: center; gap: 0.5rem; background: rgba(11, 37, 69, 0.06); border: 1px solid rgba(11, 37, 69, 0.15); border-radius: 9999px; padding: 0.25rem 0.75rem; font-size: var(--font-size-xs); font-weight: 600; color: var(--color-brand-800); margin-bottom: var(--space-2);">
                <x-icon name="shield-check" size="14" />
                <span>Pusat Bantuan Akun (FR-17)</span>
            </div>
            <h1 class="text-h1" style="color: var(--color-brand-900); margin-bottom: var(--space-1); font-size: 1.875rem;">
                Kotak Masuk Bantuan Akun
            </h1>
            <p class="text-body" style="color: var(--color-ink-muted); margin: 0;">
                Permohonan bantuan akses akun dari pemuda, operator wilayah, dan pengurus OKP.
            </p>
        </div>
    </div>

    {{-- Menu Navigasi Modul Dispora --}}
    <div style="display: flex; gap: var(--space-2); margin-bottom: var(--space-6); flex-wrap: wrap; border-bottom: 1px solid var(--color-border); padding-bottom: var(--space-3);">
        <a href="{{ route('dispora.dashboard') }}" class="btn btn-sm btn-secondary">Ringkasan</a>
        <a href="{{ route('dispora.youth') }}" class="btn btn-sm btn-secondary">Data Pemuda</a>
        <a href="{{ route('dispora.organizations') }}" class="btn btn-sm btn-secondary">Organisasi (OKP)</a>
        <a href="{{ route('dispora.activities') }}" class="btn btn-sm btn-secondary">Kegiatan</a>
        <a href="{{ route('dispora.announcements') }}" class="btn btn-sm btn-secondary">Pengumuman</a>
        <a href="{{ route('dispora.users.index') }}" class="btn btn-sm btn-secondary">Manajemen Pengguna</a>
        <a href="{{ route('dispora.support.index') }}" class="btn btn-sm btn-secondary active" style="font-weight: 700;">
            <span>Pusat Bantuan</span>
            @if($counts['baru'] > 0)
                <span style="background: #e53e3e; color: #fff; font-size: 11px; font-weight: 700; border-radius: 9999px; padding: 1px 6px; margin-left: 4px;">
                    {{ $counts['baru'] }}
                </span>
            @endif
        </a>
        <a href="{{ route('dispora.reports') }}" class="btn btn-sm btn-secondary">Laporan</a>
        <a href="{{ route('dispora.audit') }}" class="btn btn-sm btn-secondary">Audit Trail</a>
    </div>

    {{-- Status Counters --}}
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: var(--space-4); margin-bottom: var(--space-6);">
        <a href="{{ route('dispora.support.index') }}" style="text-decoration: none;">
            <div class="card" style="padding: var(--space-4); border: 1px solid var(--color-border); {{ !request('status') ? 'border-color: var(--color-brand-600); box-shadow: var(--shadow-sm);' : '' }}">
                <div style="font-size: var(--font-size-xs); color: var(--color-ink-muted); text-transform: uppercase; font-weight: 600;">Semua Tiket</div>
                <div style="font-size: 1.5rem; font-weight: 700; color: var(--color-brand-900);">{{ $counts['all'] }}</div>
            </div>
        </a>
        <a href="{{ route('dispora.support.index', ['status' => 'baru']) }}" style="text-decoration: none;">
            <div class="card" style="padding: var(--space-4); border: 1px solid var(--color-border); {{ request('status') === 'baru' ? 'border-color: #d97706; box-shadow: var(--shadow-sm);' : '' }}">
                <div style="font-size: var(--font-size-xs); color: #d97706; text-transform: uppercase; font-weight: 600;">Tiket Baru</div>
                <div style="font-size: 1.5rem; font-weight: 700; color: #d97706;">{{ $counts['baru'] }}</div>
            </div>
        </a>
        <a href="{{ route('dispora.support.index', ['status' => 'sedang_diproses']) }}" style="text-decoration: none;">
            <div class="card" style="padding: var(--space-4); border: 1px solid var(--color-border); {{ request('status') === 'sedang_diproses' ? 'border-color: var(--color-brand-600); box-shadow: var(--shadow-sm);' : '' }}">
                <div style="font-size: var(--font-size-xs); color: var(--color-brand-600); text-transform: uppercase; font-weight: 600;">Sedang Diproses</div>
                <div style="font-size: 1.5rem; font-weight: 700; color: var(--color-brand-600);">{{ $counts['sedang_diproses'] }}</div>
            </div>
        </a>
        <a href="{{ route('dispora.support.index', ['status' => 'menunggu_verifikasi']) }}" style="text-decoration: none;">
            <div class="card" style="padding: var(--space-4); border: 1px solid var(--color-border); {{ request('status') === 'menunggu_verifikasi' ? 'border-color: #b45309; box-shadow: var(--shadow-sm);' : '' }}">
                <div style="font-size: var(--font-size-xs); color: #b45309; text-transform: uppercase; font-weight: 600;">Verifikasi Identitas</div>
                <div style="font-size: 1.5rem; font-weight: 700; color: #b45309;">{{ $counts['menunggu_verifikasi'] }}</div>
            </div>
        </a>
        <a href="{{ route('dispora.support.index', ['status' => 'selesai']) }}" style="text-decoration: none;">
            <div class="card" style="padding: var(--space-4); border: 1px solid var(--color-border); {{ request('status') === 'selesai' ? 'border-color: #15803d; box-shadow: var(--shadow-sm);' : '' }}">
                <div style="font-size: var(--font-size-xs); color: #15803d; text-transform: uppercase; font-weight: 600;">Selesai</div>
                <div style="font-size: 1.5rem; font-weight: 700; color: #15803d;">{{ $counts['selesai'] }}</div>
            </div>
        </a>
    </div>

    {{-- Filter Bar --}}
    <div class="card" style="padding: var(--space-4); border: 1px solid var(--color-border); margin-bottom: var(--space-6);">
        <form method="GET" action="{{ route('dispora.support.index') }}" style="display: flex; gap: var(--space-3); flex-wrap: wrap; align-items: flex-end;">
            <div style="flex: 1; min-width: 240px;">
                <label for="search" class="form-label" style="display: block; font-size: var(--font-size-xs); font-weight: 600; margin-bottom: var(--space-1); color: var(--color-ink-muted);">
                    Cari Kode Tiket, Nama Pemohon, atau Wilayah
                </label>
                <input type="text" id="search" name="search" value="{{ request('search') }}"
                    class="form-control" style="width: 100%; padding: 0.5rem 0.75rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: var(--font-size-sm);"
                    placeholder="Contoh: HLP-202611- atau nama pemohon...">
            </div>

            <div style="width: 200px;">
                <label for="issue" class="form-label" style="display: block; font-size: var(--font-size-xs); font-weight: 600; margin-bottom: var(--space-1); color: var(--color-ink-muted);">
                    Jenis Kendala
                </label>
                <select id="issue" name="issue" class="form-control" style="width: 100%; padding: 0.5rem 0.75rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: var(--font-size-sm); background: #fff;">
                    <option value="">Semua Jenis Kendala</option>
                    @foreach(\App\Models\SupportRequest::ISSUE_TYPES as $k => $v)
                        <option value="{{ $k }}" {{ request('issue') === $k ? 'selected' : '' }}>{{ $v }}</option>
                    @endforeach
                </select>
            </div>

            <div style="display: flex; gap: var(--space-2);">
                <button type="submit" class="btn btn-secondary" style="padding: 0.5rem 1rem;">
                    <x-icon name="filter" size="14" />
                    <span>Filter</span>
                </button>
                @if(request()->hasAny(['search', 'issue', 'status']))
                    <a href="{{ route('dispora.support.index') }}" class="btn btn-secondary" style="padding: 0.5rem 0.75rem;" title="Reset Filter">
                        <x-icon name="x" size="14" />
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Data Table Tiket Bantuan --}}
    <div class="card" style="padding: 0; border: 1px solid var(--color-border); overflow: hidden; box-shadow: var(--shadow-sm);">
        <div style="overflow-x: auto;">
            <table class="table" style="width: 100%; border-collapse: collapse; text-align: left; font-size: var(--font-size-sm);">
                <thead>
                    <tr style="background: #f8fafc; border-bottom: 1px solid var(--color-border); color: var(--color-ink-muted); font-size: var(--font-size-xs); text-transform: uppercase; letter-spacing: 0.05em;">
                        <th style="padding: var(--space-3) var(--space-4);">Kode & Tanggal</th>
                        <th style="padding: var(--space-3) var(--space-4);">Pemohon & Asal</th>
                        <th style="padding: var(--space-3) var(--space-4);">Jenis Kendala</th>
                        <th style="padding: var(--space-3) var(--space-4);">Kontak Tersamar</th>
                        <th style="padding: var(--space-3) var(--space-4);">Status</th>
                        <th style="padding: var(--space-3) var(--space-4);">Petugas Penangan</th>
                        <th style="padding: var(--space-3) var(--space-4); text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tickets as $ticket)
                        <tr style="border-bottom: 1px solid var(--color-border);">
                            <td style="padding: var(--space-3) var(--space-4);">
                                <div style="font-family: monospace; font-weight: 700; color: var(--color-brand-900);">
                                    {{ $ticket->ticket_code }}
                                </div>
                                <div style="font-size: var(--font-size-xs); color: var(--color-ink-muted);">
                                    {{ $ticket->created_at->translatedFormat('d M Y H:i') }}
                                </div>
                            </td>
                            <td style="padding: var(--space-3) var(--space-4);">
                                <div style="font-weight: 600; color: var(--color-brand-900);">{{ $ticket->applicant_name }}</div>
                                <div style="font-size: var(--font-size-xs); color: var(--color-ink-muted);">
                                    {{ $ticket->region_or_organization ?? 'Umum / Warga' }}
                                </div>
                            </td>
                            <td style="padding: var(--space-3) var(--space-4);">
                                <span style="font-size: var(--font-size-sm); font-weight: 500;">
                                    {{ \App\Models\SupportRequest::ISSUE_TYPES[$ticket->issue_type] ?? $ticket->issue_type }}
                                </span>
                            </td>
                            <td style="padding: var(--space-3) var(--space-4);">
                                <div style="font-size: var(--font-size-sm);">{{ $ticket->masked_contact }}</div>
                                <div style="font-size: 11px; color: var(--color-ink-muted); text-transform: uppercase;">
                                    {{ $ticket->contact_channel }}
                                </div>
                            </td>
                            <td style="padding: var(--space-3) var(--space-4);">
                                @php
                                    $badge = match($ticket->status) {
                                        'baru' => 'badge-neutral',
                                        'sedang_diproses' => 'badge-info',
                                        'menunggu_verifikasi' => 'badge-warning',
                                        'selesai' => 'badge-success',
                                        'ditolak' => 'badge-danger',
                                        default => 'badge-neutral',
                                    };
                                @endphp
                                <span class="badge {{ $badge }}">
                                    {{ \App\Models\SupportRequest::STATUSES[$ticket->status] ?? $ticket->status }}
                                </span>
                                @if($ticket->identity_verified_at)
                                    <div style="font-size: 10px; color: #15803d; font-weight: 600; margin-top: 2px;">
                                        Identitas Terverifikasi
                                    </div>
                                @endif
                            </td>
                            <td style="padding: var(--space-3) var(--space-4); font-size: var(--font-size-xs);">
                                {{ $ticket->assignedUser?->name ?? 'Belum diambil' }}
                            </td>
                            <td style="padding: var(--space-3) var(--space-4); text-align: right;">
                                <a href="{{ route('dispora.support.show', $ticket) }}" class="btn btn-sm btn-primary" style="display: inline-flex; align-items: center; gap: 0.25rem;">
                                    <span>Tangani</span>
                                    <x-icon name="arrow-right" size="12" />
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="padding: var(--space-8); text-align: center; color: var(--color-ink-muted);">
                                Belum ada permohonan tiket bantuan akun yang masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($tickets->hasPages())
            <div style="padding: var(--space-4); border-top: 1px solid var(--color-border);">
                {{ $tickets->links() }}
            </div>
        @endif
    </div>
        </div>
    </div>
</div>
@endsection

