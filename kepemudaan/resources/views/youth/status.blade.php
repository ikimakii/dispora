@extends('layouts.app')

@section('title', 'Status Pengajuan')
@section('description', 'Pantau status pengajuan profil pemuda Anda')

@section('content')
@php
    $hasSubmitted = $youth ? $youth->hasCompletedInitialSubmission() : false;
    $canResubmit  = $youth && in_array($youth->submission_status, ['needs_revision', 'rejected'], true);
    $allSubs      = $allSubmissions ?? ($submission ? collect([$submission]) : collect());

    $feedbackReason = $youth?->revision_reason;
    if (empty($feedbackReason) && isset($timeline)) {
        $latestFeedback = $timeline->whereIn('action', ['return', 'return_revision', 'reject'])->sortByDesc('id')->first();
        $feedbackReason = $latestFeedback?->reason;
    }
@endphp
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

    {{-- Sapaan --}}
    <div style="margin-bottom:var(--space-6);">
        <h1 class="text-h1" style="color:var(--color-brand-900)">
            Halo, {{ auth()->user()->name }}
        </h1>
        <p class="text-body-sm" style="color:var(--color-ink-muted);margin-top:0.25rem;">
            Pantau status verifikasi, catatan perbaikan, serta seluruh riwayat pengajuan Anda.
        </p>
    </div>

    {{-- Kartu Status Pengajuan --}}
    <div class="card" style="margin-bottom:var(--space-6);" aria-labelledby="judul-status">
        <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:0.5rem;">
            <h2 class="text-h3" id="judul-status" style="margin:0;">Status Pengajuan</h2>
            @if($submission)
                <span class="badge badge-neutral" style="font-size:0.78rem;">
                    Versi #{{ $submission->version ?? 1 }}
                    @if($allSubs->count() > 1) · {{ $allSubs->count() }} riwayat tersimpan @endif
                </span>
            @endif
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
                        Lengkapi Formulir Profil Pemuda satu kali untuk memulai proses verifikasi.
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
                                'draft'              => ['label' => 'Belum Mengajukan', 'class' => 'badge-neutral'],
                                'pending_desa'       => ['label' => 'Menunggu Verifikasi — Operator Kelurahan/Desa', 'class' => 'badge-info'],
                                'pending_kecamatan'  => ['label' => 'Menunggu Verifikasi — Operator Kecamatan', 'class' => 'badge-info'],
                                'pending_dispora'    => ['label' => 'Menunggu Verifikasi — Dispora', 'class' => 'badge-info'],
                                'needs_revision'     => ['label' => 'Dikembalikan (Perlu Perbaikan)', 'class' => 'badge-warning'],
                                'rejected'           => ['label' => 'Ditolak', 'class' => 'badge-danger'],
                                'approved'           => ['label' => 'Disetujui', 'class' => 'badge-success'],
                            ];
                            $status = $statusMap[$youth->submission_status] ?? ['label' => $youth->submission_status, 'class' => 'badge-neutral'];
                        @endphp
                        <span class="badge {{ $status['class'] }}" style="font-size:.9375rem;padding:.3rem .9rem;">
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

                {{-- Kotak catatan revisi / penolakan + tombol Perbaiki Pengajuan --}}
                @if($canResubmit)
                    @php $isRejected = $youth->submission_status === 'rejected'; @endphp
                    <div role="alert" style="background:{{ $isRejected ? '#fef2f2' : 'var(--color-warning-bg)' }};border:1.5px solid {{ $isRejected ? '#ef4444' : '#e0c070' }};border-radius:var(--radius-sm);padding:var(--space-4);margin-bottom:var(--space-6);">
                        <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:var(--space-4);">
                            <div style="display:flex;gap:var(--space-3);color:{{ $isRejected ? '#991b1b' : 'var(--color-warning-fg)' }};flex:1;min-width:220px;">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:2px" aria-hidden="true">
                                    <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                                    <line x1="12" y1="9" x2="12" y2="13"/>
                                    <line x1="12" y1="17" x2="12.01" y2="17"/>
                                </svg>
                                <div>
                                    <p style="font-weight:700;margin-bottom:var(--space-1);">
                                        {{ $isRejected ? 'Pengajuan ditolak — Periksa alasan di bawah' : 'Pengajuan dikembalikan untuk perbaikan' }}
                                    </p>
                                    <p class="text-body-sm" style="margin:0;">
                                        {{ $feedbackReason ?: 'Silakan perbaiki data profil Anda sesuai ketentuan verifikasi lalu ajukan kembali.' }}
                                    </p>
                                </div>
                            </div>
                            <a href="{{ route('youth.manage.revision') }}" class="btn {{ $isRejected ? 'btn-danger' : 'btn-primary' }}" style="white-space:nowrap;">
                                Perbaiki Pengajuan
                            </a>
                        </div>
                    </div>
                @endif

                {{-- Timeline verifikasi gabungan seluruh versi --}}
                @if(isset($timeline) && $timeline->count() > 0)
                    <div style="margin-bottom:var(--space-5);">
                        <h3 class="text-h3" style="margin-bottom:var(--space-4);color:var(--color-ink)">Riwayat Pemeriksaan &amp; Pengajuan</h3>
                        <div class="timeline">
                            @foreach($timeline as $action)
                                @php
                                    $dotClass = match($action->action) {
                                        'approve'                   => 'done',
                                        'return', 'return_revision' => 'warning',
                                        'reject'                    => 'danger',
                                        'submit'                    => 'active',
                                        default                     => '',
                                    };
                                    $actionLabel = match($action->action) {
                                        'approve'                   => 'Disetujui',
                                        'return', 'return_revision' => 'Dikembalikan untuk perbaikan',
                                        'reject'                    => 'Ditolak',
                                        'submit'                    => 'Dikirim / Diajukan Kembali',
                                        default                     => $action->action,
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
                                        <p style="font-weight:600;color:var(--color-ink);margin-bottom:.25rem;">
                                            {{ $actionLabel }}
                                            @if(!empty($action->submission_version))
                                                <span style="font-weight:400;font-size:0.8rem;color:var(--color-ink-muted);">(Versi #{{ $action->submission_version }})</span>
                                            @endif
                                        </p>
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
                    <p class="text-body-sm" style="color:var(--color-ink-muted);margin:0;">
                        @switch($youth->submission_status)
                            @case('draft')
                                Lengkapi Formulir Profil Pemuda awal dan kirim pengajuan untuk memulai proses verifikasi.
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
                                Klik tombol <strong>Perbaiki Pengajuan</strong> untuk memperbarui bagian yang diminta tanpa mengisi ulang dari awal, lalu ajukan kembali.
                                @break
                            @case('rejected')
                                Periksa alasan penolakan dari petugas. Anda dapat memperbaiki data melalui halaman <strong>Perbaiki Pengajuan</strong> lalu mengirim pengajuan ulang tanpa kehilangan riwayat sebelumnya.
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
        @if($hasSubmitted)
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:var(--space-3);">
                @if($canResubmit)
                    <a href="{{ route('youth.manage.revision') }}" class="card" style="text-decoration:none;padding:var(--space-4);display:flex;align-items:center;gap:var(--space-3);border-color:#f59e0b;background:#fffbeb;">
                        <div style="width:40px;height:40px;background:#fef3c7;border-radius:var(--radius-sm);display:flex;align-items:center;justify-content:center;flex-shrink:0;color:#b45309;">
                            <x-icon name="alert-triangle" size="20" />
                        </div>
                        <span class="text-body-sm" style="font-weight:700;color:#92400e;">Perbaiki Pengajuan</span>
                    </a>
                @endif

                <a href="{{ route('youth.manage.profile') }}" class="card" style="text-decoration:none;padding:var(--space-4);display:flex;align-items:center;gap:var(--space-3);transition:box-shadow 150ms;">
                    <div style="width:40px;height:40px;background:var(--color-surface-muted);border-radius:var(--radius-sm);display:flex;align-items:center;justify-content:center;flex-shrink:0;color:var(--color-brand-700);">
                        <x-icon name="user" size="20" />
                    </div>
                    <span class="text-body-sm" style="font-weight:500;color:var(--color-ink)">Edit Profil</span>
                </a>

                <a href="{{ route('youth.manage.achievements') }}" class="card" style="text-decoration:none;padding:var(--space-4);display:flex;align-items:center;gap:var(--space-3);transition:box-shadow 150ms;">
                    <div style="width:40px;height:40px;background:var(--color-surface-muted);border-radius:var(--radius-sm);display:flex;align-items:center;justify-content:center;flex-shrink:0;color:var(--color-brand-700);">
                        <x-icon name="trophy" size="20" />
                    </div>
                    <span class="text-body-sm" style="font-weight:500;color:var(--color-ink)">Edit Prestasi</span>
                </a>

                <a href="{{ route('youth.manage.org_activities') }}" class="card" style="text-decoration:none;padding:var(--space-4);display:flex;align-items:center;gap:var(--space-3);transition:box-shadow 150ms;">
                    <div style="width:40px;height:40px;background:var(--color-surface-muted);border-radius:var(--radius-sm);display:flex;align-items:center;justify-content:center;flex-shrink:0;color:var(--color-brand-700);">
                        <x-icon name="landmark" size="20" />
                    </div>
                    <span class="text-body-sm" style="font-weight:500;color:var(--color-ink)">Edit Organisasi &amp; Kegiatan</span>
                </a>
            </div>
        @else
            <div style="display:flex;justify-content:flex-end;">
                <a href="{{ route('youth.profile.step', ['step' => 1]) }}" class="btn btn-primary">
                    Lanjutkan Formulir Profil Awal →
                </a>
            </div>
        @endif
    @endif
        </div>
    </div>
</div>
@endsection
