@extends('layouts.app')

@section('title', 'Cek Status Tiket Bantuan — Portal Kepemudaan Muara Enim')
@section('description', 'Pemeriksaan status penyelesaian permintaan bantuan akun Dispora')

@section('content')
<main id="konten-utama" style="max-width: 680px; margin: var(--space-8) auto; padding: 0 var(--space-4);">
    <div style="margin-bottom: var(--space-4);">
        <a href="{{ route('support.create') }}" class="btn-back">
            <x-icon name="arrow-left" size="14" />
            <span>Kembali ke Pusat Bantuan</span>
        </a>
    </div>

    <div style="margin-bottom: var(--space-6);">
        <h1 class="text-h1" style="color: var(--color-brand-900); font-size: 1.75rem; margin-bottom: var(--space-2);">
            Cek Status Permintaan Bantuan
        </h1>
        <p class="text-body" style="color: var(--color-ink-muted); margin: 0; font-size: var(--font-size-sm);">
            Masukkan kode tiket bantuan dan kontak yang Anda cantumkan saat pengajuan untuk melihat perkembangan penanganan oleh administrator.
        </p>
    </div>

    {{-- Formulir Pencarian Status Tiket --}}
    <div class="card" style="padding: var(--space-6); border: 1px solid var(--color-border); box-shadow: var(--shadow-sm); margin-bottom: var(--space-6);">
        @if($errors->has('not_found'))
            <div style="background: #fef2f2; border: 1px solid #fecaca; border-radius: var(--radius-sm); padding: var(--space-3) var(--space-4); margin-bottom: var(--space-4); color: #991b1b; font-size: var(--font-size-sm); display: flex; gap: var(--space-2); align-items: flex-start;">
                <x-icon name="alert-circle" size="16" style="flex-shrink: 0; margin-top: 2px;" />
                <div>{{ $errors->first('not_found') }}</div>
            </div>
        @endif

        <form method="POST" action="{{ route('support.status.check') }}" data-no-confirm>
            @csrf

            <div style="margin-bottom: var(--space-4);">
                <label for="ticket_code" class="form-label" style="display: block; font-weight: 600; margin-bottom: var(--space-1); font-size: var(--font-size-sm);">
                    Kode Tiket Bantuan <span style="color: #dc2626;">*</span>
                </label>
                <input type="text" id="ticket_code" name="ticket_code" value="{{ old('ticket_code', request('code')) }}" required
                    class="form-control" style="width: 100%; padding: 0.625rem 0.75rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: var(--font-size-sm); font-family: monospace; text-transform: uppercase;"
                    placeholder="Contoh: HLP-202611-ABCDE">
            </div>

            <div style="margin-bottom: var(--space-5);">
                <label for="contact_value" class="form-label" style="display: block; font-weight: 600; margin-bottom: var(--space-1); font-size: var(--font-size-sm);">
                    Alamat Email atau Nomor HP Saat Pengajuan <span style="color: #dc2626;">*</span>
                </label>
                <input type="text" id="contact_value" name="contact_value" value="{{ old('contact_value') }}" required
                    class="form-control" style="width: 100%; padding: 0.625rem 0.75rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: var(--font-size-sm);"
                    placeholder="Masukkan email atau no. HP yang Anda daftarkan di formulir">
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.625rem; justify-content: center; font-weight: 600;">
                <x-icon name="search" size="14" />
                <span>Periksa Status Tiket</span>
            </button>
        </form>
    </div>

    {{-- Hasil Pengecekan Tiket Jika Ditemukan --}}
    @if(isset($ticket))
        <div class="card" style="padding: var(--space-6); border: 1px solid var(--color-border); box-shadow: var(--shadow-sm);">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: var(--space-4); border-bottom: 1px solid var(--color-border); padding-bottom: var(--space-3); flex-wrap: wrap; gap: var(--space-2);">
                <div>
                    <div style="font-size: var(--font-size-xs); color: var(--color-ink-muted); text-transform: uppercase; letter-spacing: 0.05em; font-weight: 600;">
                        Kode Tiket
                    </div>
                    <div style="font-size: 1.25rem; font-family: monospace; font-weight: 700; color: var(--color-brand-900);">
                        {{ $ticket->ticket_code }}
                    </div>
                </div>

                <div>
                    @php
                        $badgeClass = match($ticket->status) {
                            'baru' => 'badge-neutral',
                            'sedang_diproses' => 'badge-info',
                            'menunggu_verifikasi' => 'badge-warning',
                            'selesai' => 'badge-success',
                            'ditolak' => 'badge-danger',
                            default => 'badge-neutral',
                        };
                    @endphp
                    <span class="badge {{ $badgeClass }}" style="padding: 0.35rem 0.75rem; font-size: var(--font-size-sm);">
                        {{ \App\Models\SupportRequest::STATUSES[$ticket->status] ?? $ticket->status }}
                    </span>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: var(--space-4); margin-bottom: var(--space-4); font-size: var(--font-size-sm);">
                <div>
                    <span style="color: var(--color-ink-muted); display: block; font-size: var(--font-size-xs);">Tanggal Pengajuan</span>
                    <strong style="color: var(--color-brand-900);">{{ $ticket->created_at->translatedFormat('d F Y H:i') }} WIB</strong>
                </div>
                <div>
                    <span style="color: var(--color-ink-muted); display: block; font-size: var(--font-size-xs);">Jenis Masalah</span>
                    <strong style="color: var(--color-brand-900);">{{ \App\Models\SupportRequest::ISSUE_TYPES[$ticket->issue_type] ?? $ticket->issue_type }}</strong>
                </div>
                <div>
                    <span style="color: var(--color-ink-muted); display: block; font-size: var(--font-size-xs);">Nama Pemohon</span>
                    <strong style="color: var(--color-brand-900);">{{ $ticket->applicant_name }}</strong>
                </div>
                <div>
                    <span style="color: var(--color-ink-muted); display: block; font-size: var(--font-size-xs);">Kontak Terdaftar</span>
                    <strong style="color: var(--color-brand-900);">{{ $ticket->masked_contact }}</strong>
                </div>
            </div>

            {{-- Keterangan / Catatan Resolusi Publik --}}
            <div style="background: #f8fafc; border: 1px solid var(--color-border); border-radius: var(--radius-sm); padding: var(--space-4); margin-top: var(--space-4);">
                <div style="font-weight: 600; font-size: var(--font-size-sm); color: var(--color-brand-900); margin-bottom: var(--space-1); display: flex; align-items: center; gap: 0.5rem;">
                    <x-icon name="info" size="14" style="color: var(--color-brand-600);" />
                    <span>Catatan Perkembangan dari Administrator</span>
                </div>
                <div style="font-size: var(--font-size-sm); color: var(--color-ink); line-height: 1.6;">
                    @if($ticket->status === 'baru')
                        Permintaan bantuan Anda telah berada dalam antrean penanganan administrator Dispora. Petugas akan segera memproses sesuai jam kerja layanan.
                    @elseif($ticket->status === 'menunggu_verifikasi')
                        Petugas Dispora sedang menunggu atau sedang melakukan proses verifikasi identitas resmi dengan pemohon melalui kontak yang dicantumkan.
                    @elseif($ticket->status === 'sedang_diproses')
                        Permintaan Anda sedang dalam proses tindak lanjut oleh petugas teknis Dispora.
                    @elseif($ticket->status === 'selesai')
                        <div style="color: #15803d; font-weight: 600; margin-bottom: var(--space-1);">Permintaan telah diselesaikan pada {{ $ticket->resolved_at?->translatedFormat('d F Y H:i') ?? '-' }} WIB</div>
                        <p style="margin: 0;">{{ $ticket->resolution_notes ?? 'Tindakan pemulihan akses akun telah selesai dilakukan.' }}</p>
                    @elseif($ticket->status === 'ditolak')
                        <div style="color: #b91c1c; font-weight: 600; margin-bottom: var(--space-1);">Permintaan tidak dapat diproses</div>
                        <p style="margin: 0;">{{ $ticket->resolution_notes ?? 'Permintaan bantuan tidak dapat dipenuhi setelah proses verifikasi.' }}</p>
                    @endif
                </div>
            </div>
        </div>
    @endif
</main>
@endsection

