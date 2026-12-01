@extends('layouts.app')

@section('title', 'Anggota Organisasi (OKP)')

@section('content')
@php
    $members = $members ?? \App\Models\Membership::where('organization_id', auth()->user()->organization_id)->with('youth')->paginate(15);
    $search = $search ?? request('q', '');
@endphp

<div style="max-width: 1280px; margin: var(--space-8) auto; padding: 0 var(--space-4);">
    <div style="margin-bottom: var(--space-4);">
        <a href="{{ route('okp.dashboard') }}" class="btn-back">
            <x-icon name="arrow-left" size="14" />
            <span>Kembali ke Dashboard OKP</span>
        </a>
    </div>

    <div class="profile-layout">
        <div>
            <x-role-sidebar />
        </div>

        <div style="min-width: 0;">
            <div style="margin-bottom: var(--space-6);">
                <nav aria-label="Breadcrumb" class="page-header__breadcrumb">
                    <a href="{{ route('okp.dashboard') }}">Dashboard OKP</a> / <span>Anggota</span>
                </nav>
                <h1 class="text-h1" style="color: var(--color-heading); margin-bottom: var(--space-1);">
                    Daftar Anggota Terdaftar
                </h1>
                <p class="text-body" style="color: var(--color-ink-muted); margin: 0;">
                    Daftar pemuda yang tercatat sebagai anggota resmi organisasi kepemudaan Anda beserta umur real-time.
                </p>
            </div>

            <div class="card" style="padding: var(--space-4); margin-bottom: var(--space-5);">
                <form method="GET" action="{{ route('okp.members') }}" style="display: flex; gap: var(--space-3); flex-wrap: wrap;">
                    <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Cari nama anggota pemuda..." style="flex: 1; min-width: 200px; min-height: 38px;">
                    @if($search)
                        <a href="{{ route('okp.members') }}" class="btn btn-secondary btn-sm">Reset</a>
                    @endif
                    <button type="submit" class="btn btn-primary btn-sm">Cari</button>
                </form>
            </div>

            <div class="card">
                <div class="table-wrap" style="border: none;">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nama Pemuda</th>
                                <th>Umur Real-time</th>
                                <th>Tahun Bergabung</th>
                                <th>Jabatan</th>
                                <th>Status Verifikasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($members as $m)
                                <tr>
                                    <td style="font-weight: 600;">{{ $m->youth?->name ?? '—' }}</td>
                                    <td>
                                        @if($m->youth?->birth_date)
                                            <strong>{{ $m->youth->getAgeOn() }} Tahun</strong>
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td>{{ $m->start_year ?? '—' }} – {{ $m->end_year ?: ($m->is_current ? 'Sekarang' : '—') }}</td>
                                    <td>{{ $m->position ?: 'Anggota' }}</td>
                                    <td>
                                        <span class="badge {{ $m->verification_status === 'approved' ? 'badge-success' : 'badge-warning' }}">
                                            {{ ucfirst($m->verification_status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" style="padding: var(--space-8); text-align: center; color: var(--color-ink-muted);">
                                        Belum ada anggota terdaftar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if(method_exists($members, 'hasPages') && $members->hasPages())
                    <div style="padding: var(--space-4) var(--space-5); border-top: 1px solid var(--color-border);">
                        {{ $members->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
