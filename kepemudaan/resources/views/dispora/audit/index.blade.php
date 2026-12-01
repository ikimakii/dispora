@extends('layouts.app')

@section('title', 'Audit Trail Sistem')

@section('content')
@php
    $logs = $logs ?? \App\Models\AuditLog::with('user')->orderByDesc('logged_at')->paginate(20);
    $actions = $actions ?? \App\Models\AuditLog::select('action')->distinct()->orderBy('action')->pluck('action');
    $filters = $filters ?? ['q' => '', 'action' => '', 'from' => '', 'to' => ''];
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
                    <a href="{{ route('dispora.dashboard') }}">Dashboard</a> / <span>Audit Trail</span>
                </nav>
                <h1 class="text-h1" style="color: var(--color-heading); margin-bottom: var(--space-1);">
                    Audit Trail &amp; Log Tindakan
                </h1>
                <p class="text-body" style="color: var(--color-ink-muted); margin: 0;">
                    Catatan kronologis seluruh aksi penting sistem (submit, approve, akses dokumen, perubahan data) untuk transparansi &amp; akuntabilitas.
                </p>
            </div>

            {{-- Filter & Search Bar Audit Trail --}}
            <div class="card" style="padding: var(--space-5); margin-bottom: var(--space-5);">
                <form method="GET" action="{{ route('dispora.audit') }}" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 170px), 1fr)); gap: var(--space-3); align-items: end;">
                    <div class="form-group">
                        <label class="form-label" style="font-size: 0.75rem;">Cari Pelaku / Aksi / Objek</label>
                        <input type="text" name="q" value="{{ $filters['q'] }}" class="form-control" placeholder="Nama user, username, atau aksi..." style="min-height: 38px; font-size: 0.875rem;">
                    </div>
                    <div class="form-group">
                        <label class="form-label" style="font-size: 0.75rem;">Jenis Tindakan</label>
                        <select name="action" class="form-control" style="min-height: 38px; font-size: 0.875rem;">
                            <option value="">Semua Tindakan</option>
                            @foreach($actions as $actName)
                                <option value="{{ $actName }}" {{ $filters['action'] === $actName ? 'selected' : '' }}>{{ $actName }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label" style="font-size: 0.75rem;">Dari Tanggal</label>
                        <input type="date" name="from" value="{{ $filters['from'] }}" class="form-control" style="min-height: 38px; font-size: 0.875rem;">
                    </div>
                    <div class="form-group">
                        <label class="form-label" style="font-size: 0.75rem;">Sampai Tanggal</label>
                        <input type="date" name="to" value="{{ $filters['to'] }}" class="form-control" style="min-height: 38px; font-size: 0.875rem;">
                    </div>
                    <div style="display: flex; gap: 0.35rem;">
                        <button type="submit" class="btn btn-primary btn-sm" style="flex: 1; justify-content: center;">Filter</button>
                        @if($filters['q'] || $filters['action'] || $filters['from'] || $filters['to'])
                            <a href="{{ route('dispora.audit') }}" class="btn btn-secondary btn-sm">Reset</a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="card">
                <div class="table-wrap" style="border: none;">
                    <table class="table table-dense">
                        <thead>
                            <tr>
                                <th>Waktu</th>
                                <th>Pelaku (User)</th>
                                <th>Tindakan</th>
                                <th>Objek Sasaran</th>
                                <th>Alamat IP</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($logs as $log)
                                <tr>
                                    <td style="font-size: 0.8125rem; white-space: nowrap; font-family: var(--font-mono);">
                                        {{ $log->logged_at?->format('d/m/Y H:i:s') ?? '—' }}
                                    </td>
                                    <td>
                                        <div style="font-weight: 600;">{{ $log->user?->name ?? 'Sistem' }}</div>
                                        @if($log->user)
                                            <div style="font-size: 0.75rem; color: var(--color-ink-muted);">{{ '@' . $log->user->username }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge badge-info" style="font-family: var(--font-mono); font-size: 0.72rem;">{{ $log->action }}</span>
                                    </td>
                                    <td style="font-size: 0.8125rem;">
                                        {{ class_basename($log->subject_type ?? '') ?: '—' }}
                                        @if($log->subject_id)
                                            #{{ $log->subject_id }}
                                        @endif
                                    </td>
                                    <td style="font-size: 0.75rem; color: var(--color-ink-muted); font-family: var(--font-mono);">
                                        {{ $log->ip_address ?? '—' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" style="padding: var(--space-8); text-align: center; color: var(--color-ink-muted);">
                                        Belum ada catatan audit sesuai filter yang dipilih.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if(method_exists($logs, 'hasPages') && $logs->hasPages())
                    <div style="padding: var(--space-4) var(--space-5); border-top: 1px solid var(--color-border);">
                        {{ $logs->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
