@extends('layouts.app')

@section('title', 'Manajemen Operator Wilayah')

@section('content')
@php
    $operators = $operators ?? \App\Models\User::whereIn('user_type', ['operator_desa', 'operator_kecamatan'])->with(['district', 'village'])->paginate(15);
    $search = $search ?? request('q', '');
@endphp

<div style="max-width: 1280px; margin: var(--space-8) auto; padding: 0 var(--space-4);">
    <div style="margin-bottom: var(--space-4);">
        <a href="{{ route('dispora.dashboard') }}" class="btn-back">
            <x-icon name="arrow-left" size="14" />
            <span>Kembali ke Dashboard Dispora</span>
        </a>
    </div>

    <div class="profile-layout">
        <div>
            <x-role-sidebar />
        </div>

        <div style="min-width: 0;">
            <div style="margin-bottom: var(--space-6);">
                <nav aria-label="Breadcrumb" class="page-header__breadcrumb">
                    <a href="{{ route('dispora.dashboard') }}">Dashboard</a> / <span>Operator Wilayah</span>
                </nav>
                <h1 class="text-h1" style="color: var(--color-heading); margin-bottom: var(--space-1);">
                    Operator Wilayah (Kecamatan &amp; Desa)
                </h1>
                <p class="text-body" style="color: var(--color-ink-muted); margin: 0;">
                    Daftar akun penugasan operator desa dan kecamatan dalam sistem verifikasi berjenjang.
                </p>
            </div>

            <div class="card" style="padding: var(--space-4); margin-bottom: var(--space-5);">
                <form method="GET" action="{{ route('dispora.operators') }}" style="display: flex; gap: var(--space-3); flex-wrap: wrap;">
                    <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Cari nama atau username operator..." style="flex: 1; min-width: 200px; min-height: 38px;">
                    @if($search)
                        <a href="{{ route('dispora.operators') }}" class="btn btn-secondary btn-sm">Reset</a>
                    @endif
                    <button type="submit" class="btn btn-primary btn-sm">Cari</button>
                </form>
            </div>

            <div class="card">
                <div class="table-wrap" style="border: none;">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nama Operator</th>
                                <th>Username</th>
                                <th>Tingkat</th>
                                <th>Wilayah Penugasan</th>
                                <th>Status Akun</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($operators as $op)
                                <tr>
                                    <td style="font-weight: 600;">{{ $op->name }}</td>
                                    <td style="font-family: var(--font-mono); font-size: 0.8125rem;">{{ $op->username }}</td>
                                    <td>{{ $op->user_type === 'operator_desa' ? 'Operator Desa' : 'Operator Kecamatan' }}</td>
                                    <td>{{ $op->user_type === 'operator_desa' ? ($op->village?->name ?? '—') : ($op->district?->name ?? '—') }}</td>
                                    <td>
                                        <span class="badge {{ $op->account_status === 'active' ? 'badge-success' : 'badge-warning' }}">
                                            {{ ucfirst($op->account_status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" style="padding: var(--space-8); text-align: center; color: var(--color-ink-muted);">
                                        Belum ada operator wilayah terdaftar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if(method_exists($operators, 'hasPages') && $operators->hasPages())
                    <div style="padding: var(--space-4) var(--space-5); border-top: 1px solid var(--color-border);">
                        {{ $operators->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
