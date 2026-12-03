@extends('layouts.app')

@section('title', 'Dashboard Saya')

@section('content')
@php
    $youthModel   = $youth ?? (auth()->check() ? auth()->user()->youth : null);
    $data         = $data ?? ($youthModel ? app(\App\Services\DashboardAggregatorService::class)->getYouthDashboardData($youthModel) : []);
    $hasSubmitted = (bool) ($data['has_submitted'] ?? ($youthModel?->hasCompletedInitialSubmission() ?? false));
    $status       = $data['submission_status'] ?? 'draft';
    $pct          = (int) ($data['profile_completeness'] ?? 0);
    $detail       = $data['completeness_detail'] ?? null;
    $reason       = $data['revision_reason'] ?? null;
    $canResubmit  = (bool) ($data['can_resubmit'] ?? in_array($status, ['needs_revision', 'rejected'], true));

    $editProfileUrl = $hasSubmitted ? route('youth.manage.profile') : route('youth.profile.step', 1);
    $editAchUrl     = $hasSubmitted ? route('youth.manage.achievements') : route('youth.profile.step', 4);
    $editOrgUrl     = $hasSubmitted ? route('youth.manage.org_activities') : route('youth.profile.step', 5);

    $statusBadgeMap = [
        'draft'             => ['label' => 'Belum Mengajukan', 'class' => 'badge-neutral'],
        'pending_desa'      => ['label' => 'Menunggu Verifikasi (Operator Kelurahan/Desa)', 'class' => 'badge-info'],
        'pending_kecamatan' => ['label' => 'Menunggu Verifikasi (Operator Kecamatan)', 'class' => 'badge-info'],
        'pending_dispora'   => ['label' => 'Menunggu Verifikasi (Dispora)', 'class' => 'badge-info'],
        'needs_revision'    => ['label' => 'Dikembalikan', 'class' => 'badge-warning'],
        'rejected'          => ['label' => 'Ditolak', 'class' => 'badge-danger'],
        'approved'          => ['label' => 'Disetujui', 'class' => 'badge-success'],
    ];
    $statusInfo = $statusBadgeMap[$status] ?? ['label' => $status, 'class' => 'badge-neutral'];
@endphp
<div style="max-width: 1280px; margin: var(--space-8) auto; padding: 0 var(--space-4);">
    <div class="profile-layout">
        <div>
            <x-role-sidebar />
        </div>
        <div style="min-width: 0;">

    {{-- Tombol Kembali --}}
    <div style="margin-bottom: var(--space-4);">
        <a href="{{ route('home') }}" class="btn-back">
            <x-icon name="arrow-left" size="14" />
            <span>Kembali ke Beranda</span>
        </a>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div role="status" style="background:var(--color-success-bg);border:1px solid #9dd9b8;border-radius:var(--radius-sm);padding:var(--space-4);margin-bottom:var(--space-5);color:var(--color-success-fg);display:flex;gap:0.65rem;align-items:flex-start;">
            <x-icon name="check-circle" size="18" style="flex-shrink:0;margin-top:2px;" />
            <span style="font-size:0.92rem;font-weight:500;">{{ session('success') }}</span>
        </div>
    @endif
    @if(session('info'))
        <div role="status" style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:var(--radius-sm);padding:var(--space-4);margin-bottom:var(--space-5);color:#1e40af;display:flex;gap:0.65rem;align-items:flex-start;">
            <x-icon name="info" size="18" style="flex-shrink:0;margin-top:2px;" />
            <span style="font-size:0.92rem;font-weight:500;">{{ session('info') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div role="alert" style="background:var(--color-danger-bg);border:1px solid #f0b8b9;border-radius:var(--radius-sm);padding:var(--space-4);margin-bottom:var(--space-5);color:var(--color-danger-fg);display:flex;gap:0.65rem;align-items:flex-start;">
            <x-icon name="alert-circle" size="18" style="flex-shrink:0;margin-top:2px;" />
            <span style="font-size:0.92rem;font-weight:500;">{{ session('error') }}</span>
        </div>
    @endif

    {{-- Header Dashboard --}}
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: var(--space-3); margin-bottom: 1.25rem;">
        <div>
            <h1 class="text-h2" style="margin: 0; color: var(--color-heading);">Dashboard Saya</h1>
            <p class="text-body-sm" style="margin: 0.25rem 0 0; color: var(--color-ink-muted);">
                Halo, <strong>{{ $youthModel?->name ?? auth()->user()->name }}</strong> · Pantau status verifikasi &amp; kelola profil pemuda Anda dari sini.
            </p>
        </div>
        @if($status === 'approved')
            <a href="{{ route('youth.ecard.download') }}" class="btn btn-accent btn-sm" style="display: inline-flex; align-items: center; gap: 0.4rem;">
                <x-icon name="printer" size="15" />
                <span>Unduh Kartu Pemuda Digital (PDF)</span>
            </a>
        @endif
    </div>

    {{-- ================================================================
         PEMBERITAHUAN STATUS PENGAJUAN (5 Status Jelas)
         ================================================================ --}}
    @if($status === 'needs_revision')
        <div role="alert" style="background:#fffbeb;border:1.5px solid #f59e0b;border-radius:var(--radius-md);padding:1.15rem 1.25rem;margin-bottom:1.5rem;display:flex;gap:0.9rem;align-items:flex-start;flex-wrap:wrap;justify-content:space-between;">
            <div style="display:flex;gap:0.75rem;align-items:flex-start;flex:1;min-width:240px;">
                <div style="width:36px;height:36px;border-radius:999px;background:#fef3c7;color:#b45309;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <x-icon name="alert-triangle" size="20" />
                </div>
                <div>
                    <div style="font-weight:700;color:#92400e;font-size:1rem;">Pengajuan Dikembalikan — Perlu Perbaikan</div>
                    <p style="margin:0.35rem 0 0;font-size:0.9rem;color:#78350f;line-height:1.5;">
                        @if($reason)
                            <strong>Catatan Petugas/Admin:</strong> {{ $reason }}
                        @else
                            Petugas verifikasi meminta perbaikan pada data pengajuan Anda. Data yang sudah diisi sebelumnya tetap tersimpan.
                        @endif
                    </p>
                </div>
            </div>
            <a href="{{ route('youth.manage.revision') }}" class="btn btn-primary" style="background:#d97706;border-color:#d97706;white-space:nowrap;align-self:center;">
                Perbaiki Pengajuan
            </a>
        </div>
    @elseif($status === 'rejected')
        <div role="alert" style="background:#fef2f2;border:1.5px solid #ef4444;border-radius:var(--radius-md);padding:1.15rem 1.25rem;margin-bottom:1.5rem;display:flex;gap:0.9rem;align-items:flex-start;flex-wrap:wrap;justify-content:space-between;">
            <div style="display:flex;gap:0.75rem;align-items:flex-start;flex:1;min-width:240px;">
                <div style="width:36px;height:36px;border-radius:999px;background:#fee2e2;color:#b91c1c;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <x-icon name="x-circle" size="20" />
                </div>
                <div>
                    <div style="font-weight:700;color:#991b1b;font-size:1rem;">Pengajuan Ditolak</div>
                    <p style="margin:0.35rem 0 0;font-size:0.9rem;color:#7f1d1d;line-height:1.5;">
                        @if($reason)
                            <strong>Alasan Penolakan:</strong> {{ $reason }}
                        @else
                            Pengajuan Anda belum dapat disetujui oleh verifikator. Periksa catatan dan perbaiki bagian yang diperlukan.
                        @endif
                    </p>
                </div>
            </div>
            <a href="{{ route('youth.manage.revision') }}" class="btn btn-danger" style="white-space:nowrap;align-self:center;">
                Perbaiki Pengajuan
            </a>
        </div>
    @elseif(str_starts_with($status, 'pending'))
        <div role="status" style="background:#eff6ff;border:1px solid #93c5fd;border-radius:var(--radius-md);padding:1rem 1.25rem;margin-bottom:1.5rem;display:flex;gap:0.75rem;align-items:flex-start;">
            <x-icon name="clock" size="20" style="color:#1d4ed8;flex-shrink:0;margin-top:2px;" />
            <div style="font-size:0.9rem;color:#1e3a8a;line-height:1.5;">
                <strong>{{ $statusInfo['label'] }}</strong> —
                @if($status === 'pending_desa')
                    Pengajuan Anda sudah diterima dan sedang diperiksa oleh pihak <strong>Operator Kelurahan/Desa</strong>. Anda tidak perlu mengisi ulang formulir awal.
                @elseif($status === 'pending_kecamatan')
                    Pengajuan Anda telah disetujui pihak Operator Kelurahan/Desa dan sedang diperiksa oleh pihak <strong>Operator Kecamatan</strong>.
                @else
                    Pengajuan Anda telah disetujui pihak Operator Kecamatan dan sedang dalam pemeriksaan akhir <strong>Verifikator Dispora</strong>.
                @endif
            </div>
        </div>
    @elseif($status === 'approved')
        <div role="status" style="background:#ecfdf5;border:1px solid #6ee7b7;border-radius:var(--radius-md);padding:1rem 1.25rem;margin-bottom:1.5rem;display:flex;gap:0.75rem;align-items:flex-start;">
            <x-icon name="check-circle" size="20" style="color:#047857;flex-shrink:0;margin-top:2px;" />
            <div style="font-size:0.9rem;color:#065f46;line-height:1.5;">
                <strong>Pengajuan Disetujui!</strong> Profil Anda telah terverifikasi secara resmi di Portal Kepemudaan Kabupaten Muara Enim. Gunakan menu pengelolaan di bawah jika ingin memperbarui profil, prestasi, atau riwayat organisasi kapan saja.
            </div>
        </div>
    @elseif(!$hasSubmitted)
        <div role="status" style="background:#f8fafc;border:1.5px dashed var(--color-brand-400, #94a3b8);border-radius:var(--radius-md);padding:1.15rem 1.25rem;margin-bottom:1.5rem;display:flex;gap:0.9rem;align-items:center;flex-wrap:wrap;justify-content:space-between;">
            <div>
                <div style="font-weight:700;color:var(--color-brand-900);font-size:1rem;">Status: Belum Mengajukan</div>
                <p style="margin:0.25rem 0 0;font-size:0.88rem;color:var(--color-ink-muted);">
                    Lengkapi Formulir Profil Pemuda satu kali saja untuk mengirim pengajuan verifikasi pertama Anda.
                </p>
            </div>
            <a href="{{ route('youth.profile.step', 1) }}" class="btn btn-primary" style="white-space:nowrap;">
                Lanjutkan Formulir Profil Awal
            </a>
        </div>
    @endif

    {{-- ================================================================
         KELOLA DATA PER KATEGORI (Muncul setelah pengajuan awal selesai)
         ================================================================ --}}
    @if($hasSubmitted)
        <section aria-label="Menu Kelola Data Pemuda" style="margin-bottom:1.5rem;">
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:0.9rem;">
                <a href="{{ route('youth.manage.profile') }}" class="card" style="text-decoration:none;padding:1rem 1.1rem;display:flex;align-items:center;gap:0.85rem;transition:box-shadow 150ms,border-color 150ms;">
                    <div style="width:42px;height:42px;border-radius:10px;background:#eef2ff;color:#1e3a8a;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <x-icon name="user" size="20" />
                    </div>
                    <div>
                        <div style="font-weight:700;font-size:0.92rem;color:var(--color-heading);">Edit Profil</div>
                        <div style="font-size:0.78rem;color:var(--color-ink-muted);">Data diri, alamat, pendidikan &amp; berkas</div>
                    </div>
                </a>

                <a href="{{ route('youth.manage.achievements') }}" class="card" style="text-decoration:none;padding:1rem 1.1rem;display:flex;align-items:center;gap:0.85rem;transition:box-shadow 150ms,border-color 150ms;">
                    <div style="width:42px;height:42px;border-radius:10px;background:#fef3c7;color:#b45309;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <x-icon name="trophy" size="20" />
                    </div>
                    <div>
                        <div style="font-weight:700;font-size:0.92rem;color:var(--color-heading);">Edit Prestasi</div>
                        <div style="font-size:0.78rem;color:var(--color-ink-muted);">Tambah, ubah, atau hapus prestasi ({{ $data['achievement_count'] ?? 0 }})</div>
                    </div>
                </a>

                <a href="{{ route('youth.manage.org_activities') }}" class="card" style="text-decoration:none;padding:1rem 1.1rem;display:flex;align-items:center;gap:0.85rem;transition:box-shadow 150ms,border-color 150ms;">
                    <div style="width:42px;height:42px;border-radius:10px;background:#ecfdf5;color:#047857;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <x-icon name="landmark" size="20" />
                    </div>
                    <div>
                        <div style="font-weight:700;font-size:0.92rem;color:var(--color-heading);">Edit Organisasi &amp; Kegiatan</div>
                        <div style="font-size:0.78rem;color:var(--color-ink-muted);">{{ $data['membership_count'] ?? 0 }} organisasi · {{ $data['participation_count'] ?? 0 }} kegiatan</div>
                    </div>
                </a>
            </div>
        </section>
    @endif

    {{-- ================================================================
         WIDGET 1: STATUS PENGAJUAN & RIWAYAT (FR-18 PEMUDA — wajib)
         ================================================================ --}}
    <section aria-labelledby="status-heading" style="margin-bottom:1.5rem">
        <div class="card">
            <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:0.5rem;">
                <h2 id="status-heading" class="text-h3" style="margin:0;">Status &amp; Riwayat Pengajuan</h2>
                <a href="{{ route('youth.status') }}" class="btn btn-sm btn-link" style="font-size:0.8125rem;">Lihat Detail Status →</a>
            </div>
            <div class="card-body">
                @if(isset($data['submission_status']))
                    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:0.75rem;margin-bottom:1rem;">
                        <div style="display:flex;align-items:center;gap:0.65rem;flex-wrap:wrap;">
                            <span class="badge {{ $statusInfo['class'] }}" style="font-size:0.875rem;padding:0.3rem 0.85rem;">
                                {{ $statusInfo['label'] }}
                            </span>
                            @if(!empty($data['submission_version']))
                                <span style="font-size:0.8rem;color:var(--color-ink-muted);">
                                    Pengajuan Versi #{{ $data['submission_version'] }}
                                    @if(($data['submission_history_count'] ?? 0) > 1)
                                        ({{ $data['submission_history_count'] }} riwayat tersimpan)
                                    @endif
                                </span>
                            @endif
                        </div>
                        @if(!empty($data['latest_submission_updated_at']))
                            <span style="font-size:0.78rem;color:var(--color-ink-muted);">
                                Diperbarui: {{ $data['latest_submission_updated_at'] }} WIB
                            </span>
                        @endif
                    </div>

                    {{-- Timeline --}}
                    @if(!empty($data['timeline']))
                        <ol style="list-style:none;padding:0;margin:0;border-left:2px solid var(--color-border);padding-left:1rem">
                            @foreach($data['timeline'] as $event)
                                @php
                                    $dotBg = match($event['action'] ?? '') {
                                        'approve'         => '#16a34a',
                                        'return_revision' => '#d97706',
                                        'reject'          => '#dc2626',
                                        'submit'          => 'var(--color-brand-600)',
                                        default           => '#64748b',
                                    };
                                @endphp
                                <li style="margin-bottom:.75rem;position:relative">
                                    <span style="position:absolute;left:-1.4rem;width:12px;height:12px;border-radius:50%;background:{{ $dotBg }};border:2px solid #fff;top:3px"></span>
                                    <div style="font-weight:600;font-size:.9rem">{{ $event['label'] }}</div>
                                    <div style="font-size:.8125rem;color:var(--color-muted)">{{ $event['date'] ?? '' }}</div>
                                    @if(!empty($event['reason']))
                                        <div style="font-size:.85rem;color:var(--color-ink);background:var(--color-surface-muted);padding:0.4rem 0.65rem;border-radius:var(--radius-sm);margin-top:.3rem">
                                            <strong>Catatan:</strong> {{ $event['reason'] }}
                                        </div>
                                    @endif
                                </li>
                            @endforeach
                        </ol>
                    @endif

                    @if($canResubmit)
                        <div style="margin-top:1rem;">
                            <a href="{{ route('youth.manage.revision') }}" class="btn btn-primary">
                                Perbaiki Pengajuan
                            </a>
                        </div>
                    @elseif(!$hasSubmitted)
                        <div style="margin-top:1rem;">
                            <a href="{{ route('youth.profile.step', 1) }}" class="btn btn-primary">
                                Lanjutkan Pengisian Formulir Awal
                            </a>
                        </div>
                    @endif
                @else
                    <p style="color:var(--color-muted)">Belum ada pengajuan. <a href="{{ route('youth.profile.step', 1) }}">Mulai pendaftaran</a>.</p>
                @endif
            </div>
        </div>
    </section>

    {{-- ================================================================
         WIDGET 2: KELENGKAPAN PROFIL (Aktual dari Database)
         ================================================================ --}}
    <section aria-labelledby="profil-heading" style="margin-bottom:1.5rem">
        <div class="card">
            <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:0.5rem;">
                <h2 id="profil-heading" class="text-h3" style="margin:0;">Kelengkapan Profil</h2>
                @if($pct >= 100)
                    <span class="badge badge-success" style="font-size:0.78rem;">Lengkap 100%</span>
                @else
                    <span class="badge badge-warning" style="font-size:0.78rem;">{{ $pct }}% Terisi</span>
                @endif
            </div>
            <div class="card-body">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:.5rem;font-size:.9rem;flex-wrap:wrap;gap:0.4rem;">
                    <span>
                        Profil wajib terisi <strong>{{ $pct }}%</strong>
                        @if(is_array($detail))
                            <span style="color:var(--color-ink-muted);font-size:0.82rem;">({{ $detail['filled'] }}/{{ $detail['total'] }} komponen wajib)</span>
                        @endif
                    </span>
                    <a href="{{ $editProfileUrl }}" style="font-size:0.84rem;font-weight:600;color:var(--color-brand-700);">
                        {{ $hasSubmitted ? 'Edit Profil →' : 'Lengkapi Formulir →' }}
                    </a>
                </div>
                <div role="progressbar" aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100"
                     aria-label="Kelengkapan profil {{ $pct }} persen"
                     style="height:10px;background:var(--color-border);border-radius:999px;overflow:hidden">
                    <div style="height:100%;width:{{ $pct }}%;background:{{ $pct >= 100 ? '#16a34a' : 'var(--color-brand-600)' }};transition:width .3s"></div>
                </div>
                @if($pct >= 100)
                    <p style="margin-top:.7rem;margin-bottom:0;font-size:.85rem;color:#065f46;">
                        Seluruh data profil utama wajib Anda telah lengkap (100%). Status proses verifikasi tidak mengurangi persentase kelengkapan profil.
                    </p>
                @else
                    <div style="margin-top:.75rem;font-size:.86rem;color:var(--color-muted);">
                        <span>Bagian wajib yang belum lengkap:</span>
                        @if(!empty($detail['missing']))
                            <ul style="margin:0.35rem 0 0.5rem;padding-left:1.25rem;color:var(--color-ink);">
                                @foreach($detail['missing'] as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                        @endif
                        <a href="{{ $editProfileUrl }}" style="font-weight:600;color:var(--color-brand-700);">Lengkapi sekarang</a>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:1.5rem;margin-bottom:1.5rem">

        {{-- ================================================================
             WIDGET 3: KEGIATAN DIIKUTI (FR-18 PEMUDA — wajib)
             ================================================================ --}}
        <section aria-labelledby="kegiatan-heading">
            <div class="card" style="height:100%">
                <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;">
                    <h2 id="kegiatan-heading" class="text-h3" style="margin:0;">Kegiatan Diikuti</h2>
                    <a href="{{ $editOrgUrl }}" class="btn btn-sm btn-link" style="font-size:0.8125rem;">+ Kelola</a>
                </div>
                <div class="card-body">
                    @if(!empty($data['activities']))
                        <ul style="list-style:none;padding:0;margin:0">
                            @foreach($data['activities'] as $act)
                                <li style="padding:.5rem 0;border-bottom:1px solid var(--color-border)">
                                    <div style="font-weight:600;font-size:.9rem">{{ $act['name'] }}</div>
                                    <div style="font-size:.8125rem;color:var(--color-muted)">
                                        {{ $act['date'] ?? '' }}
                                        @if(!empty($act['status'])) · {{ $act['status'] }} @endif
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p style="color:var(--color-muted);font-size:.9rem">Belum ada kegiatan yang diikuti. <a href="{{ $editOrgUrl }}">Tambah kegiatan</a>.</p>
                    @endif
                </div>
            </div>
        </section>

        {{-- ================================================================
             WIDGET 4: STATUS KEANGGOTAAN OKP (FR-18 PEMUDA — wajib)
             ================================================================ --}}
        <section aria-labelledby="okp-heading">
            <div class="card" style="height:100%">
                <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;">
                    <h2 id="okp-heading" class="text-h3" style="margin:0;">Keanggotaan OKP</h2>
                    <a href="{{ $editOrgUrl }}" class="btn btn-sm btn-link" style="font-size:0.8125rem;">+ Kelola</a>
                </div>
                <div class="card-body">
                    @if(!empty($data['memberships']))
                        <ul style="list-style:none;padding:0;margin:0">
                            @foreach($data['memberships'] as $m)
                                <li style="padding:.5rem 0;border-bottom:1px solid var(--color-border)">
                                    <div style="display:flex;align-items:center;justify-content:space-between;gap:0.4rem;flex-wrap:wrap;">
                                        <div style="font-weight:600;font-size:.9rem">{{ $m['org_name'] }}</div>
                                        <span class="badge {{ !empty($m['is_current']) ? 'badge-success' : 'badge-neutral' }}" style="font-size:0.7rem;">
                                            {{ !empty($m['is_current']) ? 'Sedang Aktif' : 'Pernah Mengikuti' }}
                                        </span>
                                    </div>
                                    <div style="font-size:.8125rem;color:var(--color-muted)">
                                        {{ $m['position'] ?? 'Anggota' }} · {{ $m['start_year'] }}{{ !empty($m['is_current']) ? '–sekarang' : (!empty($m['end_year']) ? '–'.$m['end_year'] : '') }}
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p style="color:var(--color-muted);font-size:.9rem">Belum terdaftar di OKP mana pun. <a href="{{ $editOrgUrl }}">Tambah organisasi</a>.</p>
                    @endif
                </div>
            </div>
        </section>

        {{-- ================================================================
             WIDGET: PRESTASI SAYA (FR-03, FR-18 PEMUDA)
             ================================================================ --}}
        <section aria-labelledby="prestasi-heading">
            <div class="card" style="height:100%">
                <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;">
                    <h2 id="prestasi-heading" class="text-h3" style="margin:0;">Prestasi &amp; Penghargaan</h2>
                    <a href="{{ $editAchUrl }}" class="btn btn-sm btn-link" style="font-size:0.8125rem;">+ Kelola</a>
                </div>
                <div class="card-body">
                    @php
                        $youthAchievements = $data['achievements'] ?? [];
                        $hasAchievements = (is_countable($youthAchievements) || is_iterable($youthAchievements)) && count($youthAchievements) > 0;
                    @endphp
                    @if($hasAchievements)
                        <ul style="list-style:none;padding:0;margin:0">
                            @foreach($youthAchievements as $ach)
                                <li style="padding:.5rem 0;border-bottom:1px solid var(--color-border)">
                                    <div style="display:flex;align-items:center;gap:0.5rem;justify-content:space-between;">
                                        <div style="font-weight:600;font-size:.9rem">{{ $ach->title }}</div>
                                        <span class="badge badge-success" style="font-size:0.75rem;text-transform:capitalize;">{{ $ach->level }}</span>
                                    </div>
                                    <div style="font-size:.8125rem;color:var(--color-muted)">
                                        Tahun {{ $ach->year }} @if($ach->description) · {{ $ach->description }} @endif
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p style="color:var(--color-muted);font-size:.9rem">Belum ada riwayat prestasi yang dicatat. <a href="{{ $editAchUrl }}">Tambah prestasi</a>.</p>
                    @endif
                </div>
            </div>
        </section>

    </div>

    {{-- ================================================================
         WIDGET 5: PENGINGAT PEMBARUAN TAHUNAN (FR-18 PEMUDA wajib, FR-09)
         ================================================================ --}}
    @if(!empty($data['needs_update']))
        <div role="alert" style="background:#fef3c7;border:1px solid #d97706;border-radius:8px;padding:1rem 1.25rem;display:flex;gap:.75rem;align-items:flex-start;margin-bottom:1.5rem">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2" aria-hidden="true" style="flex-shrink:0;margin-top:1px">
                <path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
            </svg>
            <div>
                <strong>Pembaruan data diperlukan</strong>
                <p style="margin:.25rem 0 0;font-size:.9rem">Data profil Anda belum diperbarui tahun ini. Konfirmasi atau perbarui data Anda agar tetap tercatat aktif.</p>
                <a href="{{ $editProfileUrl }}" class="btn btn-primary btn-sm" style="margin-top:.5rem">Perbarui Sekarang</a>
            </div>
        </div>
    @endif

        </div>
    </div>
</div>
@endsection
