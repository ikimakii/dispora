@extends('layouts.app')

@section('title', 'Antrean Verifikasi')
@section('description', 'Daftar pengajuan yang perlu diperiksa')

@section('content')
<div style="max-width: 1280px; margin: var(--space-8) auto; padding: 0 var(--space-4);">
    <div class="profile-layout">
        <div>
            <x-role-sidebar />
        </div>
        <div style="min-width: 0;">

    {{-- Tombol Kembali --}}
    <div style="margin-bottom: var(--space-4);">
        <a href="{{ route('dashboard') }}" class="btn-back">
            <x-icon name="arrow-left" size="14" />
            <span>Kembali ke Dashboard</span>
        </a>
    </div>

    {{-- Header --}}
    <div class="page-header">
        <nav aria-label="Jejak navigasi">
            <ol class="page-header__breadcrumb" style="list-style:none;padding:0;margin:0;margin-bottom:var(--space-2);">
                <li>Dashboard</li>
                <li aria-hidden="true">/</li>
                <li aria-current="page">Antrean Verifikasi</li>
            </ol>
        </nav>
        <h1 class="text-h1" style="color:var(--color-brand-900);">
            Antrean Verifikasi
        </h1>
        <p class="text-body" style="color:var(--color-ink-muted);margin-top:var(--space-1);">
            Tahap:
            @switch($stage)
                @case('desa') Pemeriksaan Operator Kelurahan/Desa @break
                @case('kecamatan') Pemeriksaan Operator Kecamatan @break
                @case('dispora') Pemeriksaan Akhir Dispora @break
            @endswitch
        </p>
    </div>

    {{-- Flash --}}
    @if(session('success'))
        <div role="status" style="display:flex;align-items:center;gap:var(--space-2);background:var(--color-success-bg);color:var(--color-success-fg);border-radius:var(--radius-sm);padding:var(--space-3) var(--space-4);margin-bottom:var(--space-4);font-size:.9375rem;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
            {{ session('success') }}
        </div>
    @endif

    {{-- Tabel antrean --}}
    <div class="card">
        <div class="card-header">
            <p class="text-body-sm" style="color:var(--color-ink-muted);">
                Menampilkan {{ $queue->firstItem() }}–{{ $queue->lastItem() }} dari {{ $queue->total() }} pengajuan
            </p>
        </div>

        @if($queue->count() > 0)
            <div class="table-wrap" style="border:none;border-radius:0;">
                <table class="table table-dense" aria-label="Daftar pengajuan menunggu verifikasi">
                    <thead>
                        <tr>
                            <th scope="col">Nama</th>
                            <th scope="col">NIK</th>
                            <th scope="col">Wilayah</th>
                            <th scope="col">Tanggal Kirim</th>
                            <th scope="col">Lama Tunggu</th>
                            <th scope="col">Status</th>
                            <th scope="col"><span class="sr-only">Aksi</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($queue as $submission)
                            @php
                                $subject = $submission->subject;
                                $daysWaiting = $submission->submitted_at ? $submission->submitted_at->diffInDays(now()) : 0;
                            @endphp
                            <tr>
                                <td style="font-weight:500;">
                                    {{ $subject?->name ?? '—' }}
                                </td>
                                <td style="font-family:var(--font-mono);font-size:.8125rem;color:var(--color-ink-muted);">
                                    {{-- NIK tersamar (AT-13, DESIGN §7.4) --}}
                                    @if($subject?->encrypted_nik)
                                        {{ $subject->masked_nik }}
                                    @else
                                        ••••••••••••••••
                                    @endif
                                </td>
                                <td class="text-body-sm" style="color:var(--color-ink-muted);">
                                    {{ $subject?->identityVillage?->name ?? '—' }},
                                    {{ $subject?->identityVillage?->district?->name ?? '—' }}
                                </td>
                                <td class="text-body-sm" style="color:var(--color-ink-muted);">
                                    {{ $submission->submitted_at?->translatedFormat('j M Y') ?? '—' }}
                                </td>
                                <td class="text-body-sm tabular-nums">
                                    @if($daysWaiting > 7)
                                        <span style="color:var(--color-warning-fg);font-weight:500;">{{ $daysWaiting }} hari</span>
                                    @else
                                        {{ $daysWaiting }} hari
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-info">Menunggu</span>
                                </td>
                                <td>
                                    <a href="{{ route('verification.show', $submission->id) }}" class="btn btn-secondary btn-sm">
                                        Periksa
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($queue->hasPages())
                <div class="pagination">
                    <span>Menampilkan {{ $queue->firstItem() }}–{{ $queue->lastItem() }} dari {{ number_format($queue->total()) }}</span>
                    <div class="pagination__links">
                        @if($queue->onFirstPage())
                            <span class="pagination__link" aria-disabled="true">‹</span>
                        @else
                            <a href="{{ $queue->previousPageUrl() }}" class="pagination__link" aria-label="Halaman sebelumnya">‹</a>
                        @endif

                        @foreach($queue->getUrlRange(1, $queue->lastPage()) as $page => $url)
                            @if($page == $queue->currentPage())
                                <span class="pagination__link active" aria-current="page">{{ $page }}</span>
                            @elseif(abs($page - $queue->currentPage()) <= 2)
                                <a href="{{ $url }}" class="pagination__link">{{ $page }}</a>
                            @endif
                        @endforeach

                        @if($queue->hasMorePages())
                            <a href="{{ $queue->nextPageUrl() }}" class="pagination__link" aria-label="Halaman berikutnya">›</a>
                        @else
                            <span class="pagination__link" aria-disabled="true">›</span>
                        @endif
                    </div>
                </div>
            @endif
        @else
            <div class="empty-state">
                <div class="empty-state__icon" aria-hidden="true">
                    <x-icon name="check-circle" size="24" />
                </div>
                <p class="empty-state__title">Antrean kosong</p>
                <p class="text-body-sm" style="color:var(--color-ink-muted);margin-top:var(--space-2);">
                    Belum ada pengajuan yang menunggu pemeriksaan pada tahap ini.
                </p>
            </div>
        @endif
    </div>
        </div>
    </div>
</div>
@endsection
