@extends('layouts.app')

@section('title', 'Status Pengajuan')
@section('description', 'Pantau status pengajuan profil pemuda Anda')

@section('content')
<div style="max-width:800px;margin:0 auto;padding:var(--space-8);">

    {{-- Tombol Kembali --}}
    <div style="margin-bottom: var(--space-4);">
        <a href="{{ route('dashboard') }}" class="btn-back">
            <x-icon name="arrow-left" size="14" />
            <span>Kembali ke Dashboard</span>
        </a>
    </div>

    {{-- Sapaan --}}
    <div style="margin-bottom:var(--space-6);">
        <h1 class="text-h1" style="color:var(--color-brand-900)">
            Halo, {{ auth()->user()->name }}
        </h1>
    </div>

    {{-- Kartu Status Pengajuan --}}
    <div class="card" style="margin-bottom:var(--space-6);" aria-labelledby="judul-status">
        <div class="card-header">
            <h2 class="text-h3" id="judul-status">Status Pengajuan</h2>
        </div>
        <div class="card-body">
            @if(!$youth)
                {{-- Belum ada profil --}}
                <div class="empty-state" style="padding:var(--space-8) 0;">
                    <div class="empty-state__icon" aria-hidden="true">
                        <x-icon name="clipboard-check" size="24" />
                    </div>
                    <p class="empty-state__title">Profil belum dibuat</p>
                    <p class="text-body-sm" style="color:var(--color-ink-muted);margin-top:var(--space-2);">
                        Lengkapi profil Anda untuk memulai proses pendaftaran.
                    </p>
                    <a href="{{ route('youth.profile.step', ['step' => 1]) }}" class="btn btn-primary" style="margin-top:var(--space-4);">
                        Mulai Isi Profil
                    </a>
                </div>
            @else
                {{-- Status badge --}}
                <div style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:var(--space-4);margin-bottom:var(--space-6);">
                    <div>
                        <p class="text-body-sm" style="color:var(--color-ink-muted);margin-bottom:var(--space-2);">Status saat ini</p>
                        @php
                            $statusMap = [
                                'draft'              => ['label' => 'Draft', 'class' => 'badge-neutral'],
                                'pending_desa'       => ['label' => 'Menunggu pemeriksaan Operator Kelurahan/Desa', 'class' => 'badge-info'],
                                'pending_kecamatan'  => ['label' => 'Menunggu pemeriksaan Operator Kecamatan', 'class' => 'badge-info'],
                                'pending_dispora'    => ['label' => 'Menunggu pemeriksaan Dispora', 'class' => 'badge-info'],
                                'needs_revision'     => ['label' => 'Perlu perbaikan', 'class' => 'badge-warning'],
                                'rejected'           => ['label' => 'Ditolak', 'class' => 'badge-danger'],
                                'approved'           => ['label' => 'Disetujui', 'class' => 'badge-success'],
                            ];
                            $status = $statusMap[$youth->submission_status] ?? ['label' => $youth->submission_status, 'class' => 'badge-neutral'];
                        @endphp
                        <span class="badge {{ $status['class'] }}" style="font-size:.9375rem;padding:.25rem .875rem;">
                            {{-- Ikon status --}}
                            @if($youth->submission_status === 'approved')
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                            @elseif($youth->submission_status === 'needs_revision')
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/></svg>
                            @elseif($youth->submission_status === 'rejected')
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                            @elseif(str_starts_with($youth->submission_status, 'pending'))
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            @endif
                            {{ $status['label'] }}
                        </span>
                    </div>

                    @if($submission)
                        <p class="text-caption" style="color:var(--color-ink-muted);">
                            Terakhir diperbarui: {{ $submission->updated_at->translatedFormat('j M Y, H.i') }} WIB
                        </p>
                    @endif
                </div>

                {{-- Kotak revisi (bila perlu perbaikan) --}}
                @if($youth->submission_status === 'needs_revision' && $youth->revision_reason)
                    <div role="alert" style="background:var(--color-warning-bg);border:1px solid #e0c070;border-radius:var(--radius-sm);padding:var(--space-4);margin-bottom:var(--space-6);">
                        <div style="display:flex;gap:var(--space-3);color:var(--color-warning-fg);">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:2px" aria-hidden="true">
                                <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                                <line x1="12" y1="9" x2="12" y2="13"/>
                                <line x1="12" y1="17" x2="12.01" y2="17"/>
                            </svg>
                            <div>
                                <p style="font-weight:600;margin-bottom:var(--space-1);">Pengajuan perlu diperbaiki</p>
                                <p class="text-body-sm">{{ $youth->revision_reason }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Timeline verifikasi --}}
                @if($submission && $timeline->count() > 0)
                    <div style="margin-bottom:var(--space-4);">
                        <h3 class="text-h3" style="margin-bottom:var(--space-4);color:var(--color-ink)">Riwayat Pemeriksaan</h3>
                        <div class="timeline">
                            @foreach($timeline as $action)
                                @php
                                    $dotClass = match($action->action) {
                                        'approve'          => 'done',
                                        'return_revision'  => 'warning',
                                        'reject'           => 'danger',
                                        'submit'           => 'active',
                                        default            => '',
                                    };
                                    $actionLabel = match($action->action) {
                                        'approve'         => 'Disetujui',
                                        'return_revision' => 'Dikembalikan untuk perbaikan',
                                        'reject'          => 'Ditolak',
                                        'submit'          => 'Dikirim',
                                        default           => $action->action,
                                    };
                                    $stageLabel = match($action->stage) {
                                        'desa'      => 'pihak Operator Kelurahan/Desa',
                                        'kecamatan' => 'pihak Operator Kecamatan',
                                        'dispora'   => 'pihak Verifikator Dispora',
                                        'pemohon'   => 'pemohon',
                                        default     => 'petugas ' . $action->stage,
                                    };
                                @endphp
                                <div class="timeline-item">
                                    <div class="timeline-dot {{ $dotClass }}" aria-hidden="true">
                                        @if($action->action === 'approve')
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
                                        @elseif($action->action === 'reject')
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                        @else
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                        @endif
                                    </div>
                                    <div class="timeline-content">
                                        <p style="font-weight:600;color:var(--color-ink);margin-bottom:.25rem;">{{ $actionLabel }}</p>
                                        <p class="text-body-sm" style="color:var(--color-ink-muted);">
                                            Oleh {{ $stageLabel }} —
                                            {{ $action->created_at->translatedFormat('j M Y, H.i') }} WIB
                                        </p>
                                        @if($action->reason)
                                            <p class="text-body-sm" style="margin-top:.5rem;background:var(--color-surface-muted);padding:.5rem .75rem;border-radius:var(--radius-sm);color:var(--color-ink);">
                                                Catatan: {{ $action->reason }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Langkah berikutnya --}}
                <div style="background:var(--color-surface-muted);border-radius:var(--radius-sm);padding:var(--space-4);">
                    <p class="text-body-sm" style="font-weight:600;color:var(--color-ink);margin-bottom:var(--space-1);">Langkah berikutnya:</p>
                    <p class="text-body-sm" style="color:var(--color-ink-muted);">
                        @switch($youth->submission_status)
                            @case('draft')
                                Lengkapi profil dan kirim pengajuan untuk memulai proses verifikasi.
                                @break
                            @case('pending_desa')
                                Pengajuan Anda sedang menunggu pemeriksaan pihak Operator Kelurahan/Desa. Tidak perlu tindakan dari Anda saat ini.
                                @break
                            @case('pending_kecamatan')
                                Pengajuan Anda sudah disetujui pihak Operator Kelurahan/Desa dan sedang menunggu pemeriksaan pihak Operator Kecamatan.
                                @break
                            @case('pending_dispora')
                                Pengajuan Anda sudah disetujui pihak Operator Kecamatan dan sedang menunggu pemeriksaan akhir Dispora.
                                @break
                            @case('needs_revision')
                                Perbaiki isian sesuai catatan petugas dan kirim ulang pengajuan Anda.
                                @break
                            @case('rejected')
                                Pengajuan Anda ditolak. Hubungi pihak Operator Kelurahan/Desa atau Operator Kecamatan untuk informasi lebih lanjut.
                                @break
                            @case('approved')
                                Selamat! Profil Anda telah disetujui dan terdaftar di Portal Kepemudaan Muara Enim.
                                @break
                        @endswitch
                    </p>
                </div>
            @endif
        </div>
    </div>

    {{-- Menu aksi cepat --}}
    @if($youth)
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:var(--space-3);">
        <a href="{{ route('youth.profile.step', ['step' => 1]) }}" class="card" style="text-decoration:none;padding:var(--space-4);display:flex;align-items:center;gap:var(--space-3);transition:box-shadow 150ms;">
            <div style="width:40px;height:40px;background:var(--color-surface-muted);border-radius:var(--radius-sm);display:flex;align-items:center;justify-content:center;flex-shrink:0;color:var(--color-brand-700);">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </div>
            <span class="text-body-sm" style="font-weight:500;color:var(--color-ink)">Profil Saya</span>
        </a>

        <a href="{{ route('youth.profile.step', ['step' => 2]) }}" class="card" style="text-decoration:none;padding:var(--space-4);display:flex;align-items:center;gap:var(--space-3);transition:box-shadow 150ms;">
            <div style="width:40px;height:40px;background:var(--color-surface-muted);border-radius:var(--radius-sm);display:flex;align-items:center;justify-content:center;flex-shrink:0;color:var(--color-brand-700);">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            </div>
            <span class="text-body-sm" style="font-weight:500;color:var(--color-ink)">Dokumen</span>
        </a>

        <a href="{{ route('youth.profile.step', ['step' => 4]) }}" class="card" style="text-decoration:none;padding:var(--space-4);display:flex;align-items:center;gap:var(--space-3);transition:box-shadow 150ms;">
            <div style="width:40px;height:40px;background:var(--color-surface-muted);border-radius:var(--radius-sm);display:flex;align-items:center;justify-content:center;flex-shrink:0;color:var(--color-brand-700);">
                <x-icon name="trophy" size="20" />
            </div>
            <span class="text-body-sm" style="font-weight:500;color:var(--color-ink)">Prestasi</span>
        </a>

        <a href="{{ route('youth.profile.step', ['step' => 5]) }}" class="card" style="text-decoration:none;padding:var(--space-4);display:flex;align-items:center;gap:var(--space-3);transition:box-shadow 150ms;">
            <div style="width:40px;height:40px;background:var(--color-surface-muted);border-radius:var(--radius-sm);display:flex;align-items:center;justify-content:center;flex-shrink:0;color:var(--color-brand-700);">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
            <span class="text-body-sm" style="font-weight:500;color:var(--color-ink)">Organisasi &amp; Kegiatan</span>
        </a>
    </div>
    @endif
</div>
@endsection
