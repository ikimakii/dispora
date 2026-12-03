@extends('layouts.app')

@section('title', 'Periksa Pengajuan')

@section('content')
<div style="max-width: 1280px; margin: var(--space-8) auto; padding: 0 var(--space-4);">
    <div class="profile-layout">
        <div>
            <x-role-sidebar />
        </div>
        <div style="min-width: 0;">

    {{-- Tombol Kembali --}}
    <div style="margin-bottom: var(--space-4);">
        <a href="{{ route('verification.queue') }}" class="btn-back">
            <x-icon name="arrow-left" size="14" />
            <span>Kembali ke Antrean Verifikasi</span>
        </a>
    </div>

    {{-- Breadcrumb --}}
    <nav aria-label="Jejak navigasi" style="margin-bottom:var(--space-4);">
        <ol class="page-header__breadcrumb" style="list-style:none;padding:0;margin:0;">
            <li><a href="{{ route('verification.queue') }}">Antrean Verifikasi</a></li>
            <li aria-hidden="true">/</li>
            <li aria-current="page">Periksa Pengajuan #{{ $submission->id }}</li>
        </ol>
    </nav>

    <h1 class="text-h1" style="color:var(--color-brand-900);margin-bottom:var(--space-6);">Periksa Pengajuan</h1>

    {{-- Error --}}
    @if($errors->any())
        <div role="alert" style="background:var(--color-danger-bg);border:1px solid #f0b8b9;border-radius:var(--radius-sm);padding:var(--space-4);margin-bottom:var(--space-6);">
            <p style="color:var(--color-danger-fg);font-weight:600;margin-bottom:var(--space-2);">Terdapat kesalahan:</p>
            <ul style="color:var(--color-danger-fg);font-size:.875rem;list-style:disc;padding-left:1.25rem;">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Konten Utama Data Pengajuan --}}
    <div style="display:grid;grid-template-columns:1fr;gap:var(--space-6);">

        {{-- Panel Data pengajuan --}}
        <div>
            <div class="card" style="margin-bottom:var(--space-6);">
                <div class="card-header">
                    <div style="display:flex;align-items:center;gap:var(--space-2);flex-wrap:wrap;">
                        <h2 class="text-h3" style="margin:0;">Data Pemuda</h2>
                        <span class="badge badge-neutral" style="font-size:0.75rem;">Versi #{{ $submission->version ?? 1 }}</span>
                    </div>
                    @php
                        $statusMap = [
                            'pending_desa'      => ['label' => 'Menunggu pemeriksaan Operator Kelurahan/Desa', 'class' => 'badge-info'],
                            'pending_kecamatan' => ['label' => 'Menunggu pemeriksaan Operator Kecamatan', 'class' => 'badge-info'],
                            'pending_dispora'   => ['label' => 'Menunggu pemeriksaan Dispora', 'class' => 'badge-info'],
                        ];
                        $statusInfo = $statusMap[$submission->status] ?? ['label' => $submission->status, 'class' => 'badge-neutral'];
                    @endphp
                    <span class="badge {{ $statusInfo['class'] }}">{{ $statusInfo['label'] }}</span>
                </div>
                <div class="card-body">
                    @if($subject)
                        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:var(--space-5);">
                            <div>
                                <p class="text-caption" style="color:var(--color-ink-muted);">Nama Lengkap</p>
                                <p class="text-body" style="font-weight:500;">{{ $subject->name }}</p>
                            </div>
                            <div>
                                <p class="text-caption" style="color:var(--color-ink-muted);">NIK</p>
                                <p class="text-body" style="font-family:var(--font-mono);font-weight:500;">
                                    {{-- NIK tersamar secara default (AT-13) --}}
                                    {{ $subject->masked_nik }}
                                </p>
                                <p class="text-caption" style="color:var(--color-ink-muted);">Tersamar untuk keamanan</p>
                            </div>
                            <div>
                                <p class="text-caption" style="color:var(--color-ink-muted);">Tanggal Lahir</p>
                                <p class="text-body" style="font-weight:500;">
                                    {{ $subject->birth_date?->translatedFormat('j F Y') ?? '—' }}
                                    <span style="color:var(--color-ink-muted);font-size:.875rem;">({{ $subject->getAgeOn() }} tahun)</span>
                                </p>
                            </div>
                            <div>
                                <p class="text-caption" style="color:var(--color-ink-muted);">Jenis Kelamin</p>
                                <p class="text-body" style="font-weight:500;">
                                    {{ $subject->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}
                                </p>
                            </div>
                            <div>
                                <p class="text-caption" style="color:var(--color-ink-muted);">Kecamatan & Desa</p>
                                <p class="text-body" style="font-weight:500;">
                                    {{ $subject->identityVillage?->district?->name ?? '—' }},
                                    {{ $subject->identityVillage?->name ?? '—' }}
                                </p>
                            </div>
                            <div>
                                <p class="text-caption" style="color:var(--color-ink-muted);">Pendidikan</p>
                                <p class="text-body" style="font-weight:500;">{{ $subject->educationLevel?->name ?? '—' }}</p>
                            </div>
                        </div>
                    @else
                        <div class="empty-state"><p>Data pemuda tidak ditemukan.</p></div>
                    @endif
                </div>
            </div>

            {{-- Dokumen --}}
            <div class="card" style="margin-bottom:var(--space-6);">
                <div class="card-header">
                    <h2 class="text-h3">Dokumen Identitas</h2>
                </div>
                <div class="card-body">
                    @php
                        $identityDocs = $subject?->documents()?->whereIn('document_type', ['ktp','kk','kia','kartu_pelajar'])?->get() ?? collect();
                    @endphp
                    @if($identityDocs->count() > 0)
                        @foreach($identityDocs as $doc)
                            <div style="display:flex;align-items:center;gap:var(--space-4);padding:var(--space-3);background:var(--color-surface-muted);border-radius:var(--radius-sm);margin-bottom:var(--space-2);">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--color-brand-700)" stroke-width="2" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                                <div style="flex:1;">
                                    <p style="font-weight:500;">{{ strtoupper($doc->document_type) }}</p>
                                    <p class="text-caption" style="color:var(--color-ink-muted);">{{ number_format($doc->file_size / 1024, 0) }} KB</p>
                                </div>
                                {{-- Dokumen hanya via endpoint berotorisasi, bukan URL publik --}}
                                <a href="{{ route('documents.preview', $doc->id) }}" class="btn btn-secondary btn-sm" target="_blank" rel="noopener">
                                    Lihat
                                </a>
                            </div>
                        @endforeach
                    @else
                        <div class="empty-state" style="padding:var(--space-4) 0;">
                            <p class="empty-state__title">Belum ada dokumen</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Riwayat verifikasi --}}
            <div class="card">
                <div class="card-header">
                    <h2 class="text-h3">Riwayat Pemeriksaan</h2>
                </div>
                <div class="card-body">
                    @if($submission->verificationActions->count() > 0)
                        <div class="timeline">
                            @foreach($submission->verificationActions as $action)
                                <div class="timeline-item">
                                    <div class="timeline-dot {{ $action->action === 'approve' ? 'done' : ($action->action === 'reject' ? 'danger' : 'warning') }}" aria-hidden="true">
                                        @if($action->action === 'approve')
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
                                        @else
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                        @endif
                                    </div>
                                    <div class="timeline-content">
                                        <p style="font-weight:600;color:var(--color-ink);font-size:.9375rem;">
                                            {{ match($action->action) {
                                                'approve' => 'Disetujui',
                                                'return', 'return_revision' => 'Dikembalikan untuk perbaikan',
                                                'reject' => 'Ditolak',
                                                'submit' => 'Dikirim pemohon',
                                                default => $action->action,
                                            } }}
                                            <span style="font-weight:400;color:var(--color-ink-muted);">
                                                — {{ match($action->stage) {
                                                    'desa'      => 'Operator Kelurahan/Desa',
                                                    'kecamatan' => 'Operator Kecamatan',
                                                    'dispora'   => 'Verifikator Dispora',
                                                    'pemohon'   => 'Pemohon',
                                                    default     => $action->stage,
                                                } }} — {{ $action->created_at->translatedFormat('j M Y, H.i') }} WIB
                                            </span>
                                        </p>
                                        @if($action->reason)
                                            <p class="text-body-sm" style="margin-top:.25rem;color:var(--color-ink-muted);">{{ $action->reason }}</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-body-sm" style="color:var(--color-ink-muted);">Belum ada riwayat pemeriksaan.</p>
                    @endif
                </div>
            </div>

            {{-- Riwayat Pengajuan Sebelumnya (arsip versi lama / pengajuan ulang) --}}
            @if(isset($previousSubmissions) && $previousSubmissions->count() > 0)
                <div class="card" style="margin-top:var(--space-6);">
                    <div class="card-header">
                        <h2 class="text-h3" style="margin:0;">Riwayat Pengajuan Sebelumnya ({{ $previousSubmissions->count() }})</h2>
                    </div>
                    <div class="card-body" style="display:flex;flex-direction:column;gap:var(--space-4);">
                        @foreach($previousSubmissions as $prev)
                            <div style="border:1px solid var(--color-border);border-radius:var(--radius-sm);padding:var(--space-4);background:var(--color-surface-muted);">
                                <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:0.5rem;margin-bottom:0.5rem;">
                                    <div style="font-weight:600;color:var(--color-ink);">
                                        Pengajuan #{{ $prev->id }} (Versi #{{ $prev->version ?? 1 }})
                                    </div>
                                    <span class="badge {{ $prev->status === 'rejected' ? 'badge-danger' : ($prev->status === 'approved' ? 'badge-success' : 'badge-neutral') }}">
                                        {{ match($prev->status) {
                                            'rejected' => 'Ditolak (Arsip)',
                                            'approved' => 'Disetujui',
                                            'needs_revision' => 'Dikembalikan',
                                            default => $prev->status,
                                        } }}
                                    </span>
                                </div>
                                <p class="text-caption" style="color:var(--color-ink-muted);margin:0 0 0.5rem;">
                                    Diajukan: {{ $prev->submitted_at?->translatedFormat('j M Y, H.i') ?? $prev->created_at?->translatedFormat('j M Y, H.i') }} WIB
                                </p>
                                @if($prev->verificationActions->count() > 0)
                                    <ul style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:0.35rem;">
                                        @foreach($prev->verificationActions as $pAct)
                                            <li style="font-size:0.85rem;color:var(--color-ink);">
                                                <strong>{{ match($pAct->action) {
                                                    'approve' => 'Disetujui',
                                                    'return', 'return_revision' => 'Dikembalikan',
                                                    'reject' => 'Ditolak',
                                                    'submit' => 'Dikirim',
                                                    default => $pAct->action,
                                                } }}</strong>
                                                ({{ match($pAct->stage) {
                                                    'desa' => 'Operator Kelurahan/Desa',
                                                    'kecamatan' => 'Operator Kecamatan',
                                                    'dispora' => 'Verifikator Dispora',
                                                    'pemohon' => 'Pemohon',
                                                    default => $pAct->stage,
                                                } }} · {{ $pAct->created_at->translatedFormat('j M Y, H.i') }})
                                                @if($pAct->reason)
                                                    — <span style="color:var(--color-ink-muted);">{{ $pAct->reason }}</span>
                                                @endif
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Bilah aksi lengket --}}
    @if($canApprove)
    <div class="sticky-action-bar">
        <a href="{{ route('verification.queue') }}" class="btn btn-secondary">
            ← Kembali
        </a>

        {{-- Tombol Kembalikan --}}
        <button type="button" class="btn btn-secondary" style="border-color:var(--color-warning-fg);color:var(--color-warning-fg);"
            onclick="document.getElementById('modal-kembalikan').style.display='flex'">
            Kembalikan untuk Perbaikan
        </button>

        {{-- Tombol Tolak --}}
        <button type="button" class="btn btn-danger"
            onclick="document.getElementById('modal-tolak').style.display='flex'">
            Tolak
        </button>

        {{-- Tombol Setujui (Modal Konfirmasi Kustom) --}}
        <button type="button" class="btn btn-primary"
            onclick="document.getElementById('modal-setujui').style.display='flex'">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
            Setujui
        </button>
    </div>
    @endif
        </div>
    </div>
</div>

{{-- Modal Konfirmasi Setujui (Menggantikan window.confirm bawaan browser) --}}
<div id="modal-setujui" class="modal-backdrop" style="display:none;" role="dialog" aria-modal="true" aria-labelledby="judul-modal-setujui">
    <div class="modal" style="max-width: 440px;">
        <div class="modal-header">
            <h2 class="text-h3" id="judul-modal-setujui" style="margin: 0; color: var(--color-heading);">Konfirmasi Persetujuan</h2>
        </div>
        <form method="POST" action="{{ route('verification.approve', $submission->id) }}" id="form-setujui" data-no-confirm>
            @csrf
            <div class="modal-body">
                <p class="text-body" style="color: var(--color-ink); margin: 0;">
                    Apakah Anda yakin ingin <strong>menyetujui</strong> pengajuan ini dan meneruskannya ke tahap verifikasi berikutnya?
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('modal-setujui').style.display='none'">
                    Batal
                </button>
                <button type="submit" class="btn btn-primary">
                    Ya, Setujui Pengajuan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Kembalikan --}}
<div id="modal-kembalikan" class="modal-backdrop" style="display:none;" role="dialog" aria-modal="true" aria-labelledby="judul-modal-kembalikan">
    <div class="modal">
        <div class="modal-header">
            <h2 class="text-h3" id="judul-modal-kembalikan">Kembalikan untuk Perbaikan</h2>
        </div>
        <form method="POST" action="{{ route('verification.return', $submission->id) }}" data-no-confirm>
            @csrf
            <div class="modal-body">
                <p class="text-body" style="color:var(--color-ink-muted);margin-bottom:var(--space-4);">
                    Pengajuan akan dikembalikan ke pemohon dengan alasan yang Anda berikan. Pemohon dapat memperbaiki dan mengirim ulang.
                </p>
                <div class="form-group">
                    <label for="reason-kembalikan" class="form-label">
                        Alasan pengembalian
                        <span class="form-required">(wajib, minimal 10 karakter)</span>
                    </label>
                    <textarea
                        id="reason-kembalikan"
                        name="reason"
                        class="form-control"
                        rows="4"
                        required
                        minlength="10"
                        maxlength="1000"
                        placeholder="Jelaskan apa yang perlu diperbaiki oleh pemohon…"
                    ></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('modal-kembalikan').style.display='none'">
                    Batal
                </button>
                <button type="submit" class="btn btn-primary" style="background:var(--color-warning-fg);border-color:var(--color-warning-fg);">
                    Kembalikan Pengajuan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Tolak --}}
<div id="modal-tolak" class="modal-backdrop" style="display:none;" role="dialog" aria-modal="true" aria-labelledby="judul-modal-tolak">
    <div class="modal">
        <div class="modal-header">
            <h2 class="text-h3" id="judul-modal-tolak" style="color:var(--color-danger-fg);">Tolak Pengajuan</h2>
        </div>
        <form method="POST" action="{{ route('verification.reject', $submission->id) }}" data-no-confirm>
            @csrf
            <div class="modal-body">
                <p class="text-body" style="color:var(--color-ink-muted);margin-bottom:var(--space-4);">
                    <strong>Pengajuan versi ini akan ditandai Ditolak</strong> dan tersimpan dalam riwayat. Pemohon akan menerima pemberitahuan disertai alasan penolakan Anda dan dapat memperbaiki data untuk mengajukan versi baru.
                </p>
                <div class="form-group">
                    <label for="reason-tolak" class="form-label">
                        Alasan penolakan
                        <span class="form-required">(wajib, minimal 10 karakter)</span>
                    </label>
                    <textarea
                        id="reason-tolak"
                        name="reason"
                        class="form-control"
                        rows="4"
                        required
                        minlength="10"
                        maxlength="1000"
                        placeholder="Jelaskan alasan penolakan secara terperinci…"
                    ></textarea>
                </div>
            </div>
            <div class="modal-footer">
                {{-- Fokus awal pada Batal untuk aksi berbahaya (DESIGN.md §7.11) --}}
                <button type="button" class="btn btn-secondary" autofocus onclick="document.getElementById('modal-tolak').style.display='none'">
                    Batal
                </button>
                <button type="submit" class="btn btn-danger">
                    Tolak Pengajuan
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
// Tutup modal dengan Esc
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        document.getElementById('modal-kembalikan').style.display = 'none';
        document.getElementById('modal-tolak').style.display = 'none';
    }
});
</script>
@endpush
@endsection
