@extends('layouts.app')

@section('title', 'Penanganan Tiket ' . $supportRequest->ticket_code . ' — Dispora Muara Enim')

@section('content')
<div style="max-width: 1280px; margin: var(--space-8) auto; padding: 0 var(--space-4);">
    <div class="profile-layout">
        <div>
            <x-role-sidebar />
        </div>
        <div style="min-width: 0;" x-data="ticketDetailApp()">
    <div style="margin-bottom: var(--space-4);">
        <a href="{{ route('dispora.support.index') }}" class="btn-back">
            <x-icon name="arrow-left" size="14" />
            <span>Kembali ke Kotak Masuk Bantuan</span>
        </a>
    </div>

    {{-- Header --}}
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: var(--space-6); flex-wrap: wrap; gap: var(--space-4);">
        <div>
            <div style="display: flex; align-items: center; gap: var(--space-3); margin-bottom: var(--space-1);">
                <h1 class="text-h1" style="color: var(--color-brand-900); margin: 0; font-size: 1.75rem; font-family: monospace;">
                    {{ $supportRequest->ticket_code }}
                </h1>
                @php
                    $badge = match($supportRequest->status) {
                        'baru' => 'badge-neutral',
                        'sedang_diproses' => 'badge-info',
                        'menunggu_verifikasi' => 'badge-warning',
                        'selesai' => 'badge-success',
                        'ditolak' => 'badge-danger',
                        default => 'badge-neutral',
                    };
                @endphp
                <span class="badge {{ $badge }}" style="font-size: var(--font-size-sm); padding: 0.35rem 0.75rem;">
                    {{ \App\Models\SupportRequest::STATUSES[$supportRequest->status] ?? $supportRequest->status }}
                </span>
            </div>
            <p class="text-body" style="color: var(--color-ink-muted); margin: 0; font-size: var(--font-size-sm);">
                Diajukan pada {{ $supportRequest->created_at->translatedFormat('l, d F Y H:i') }} WIB oleh <strong>{{ $supportRequest->applicant_name }}</strong>
            </p>
        </div>
    </div>

    {{-- Flash Notifications & Errors --}}
    @if(session('success'))
        <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: var(--radius-sm); padding: var(--space-3) var(--space-4); margin-bottom: var(--space-4); color: #166534; font-size: var(--font-size-sm); display: flex; align-items: center; gap: 0.5rem;">
            <x-icon name="check-circle" size="16" />
            <div>{{ session('success') }}</div>
        </div>
    @endif

    @if($errors->any())
        <div style="background: #fef2f2; border: 1px solid #fecaca; border-radius: var(--radius-sm); padding: var(--space-3) var(--space-4); margin-bottom: var(--space-4); color: #991b1b; font-size: var(--font-size-sm);">
            <ul style="margin: 0; padding-left: var(--space-4);">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div style="display: grid; grid-template-columns: 1fr 380px; gap: var(--space-6); align-items: flex-start;" class="responsive-two-col">
        {{-- Kolom Kiri: Rincian Permohonan & Penjelasan --}}
        <div>
            <div class="card" style="padding: var(--space-6); border: 1px solid var(--color-border); margin-bottom: var(--space-6); box-shadow: var(--shadow-sm);">
                <h2 style="font-size: 1.125rem; font-weight: 700; color: var(--color-brand-900); margin: 0 0 var(--space-4) 0; border-bottom: 1px solid var(--color-border); padding-bottom: var(--space-3);">
                    Rincian Permohonan Bantuan
                </h2>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-4); margin-bottom: var(--space-4); font-size: var(--font-size-sm);">
                    <div>
                        <span style="color: var(--color-ink-muted); display: block; font-size: var(--font-size-xs);">Nama Pemohon:</span>
                        <strong style="color: var(--color-brand-900); font-size: 1rem;">{{ $supportRequest->applicant_name }}</strong>
                    </div>
                    <div>
                        <span style="color: var(--color-ink-muted); display: block; font-size: var(--font-size-xs);">Wilayah / Asal Organisasi:</span>
                        <strong style="color: var(--color-brand-900);">{{ $supportRequest->region_or_organization ?? 'Warga / Umum' }}</strong>
                    </div>
                    <div>
                        <span style="color: var(--color-ink-muted); display: block; font-size: var(--font-size-xs);">Jenis Kendala:</span>
                        <strong style="color: var(--color-brand-900);">{{ \App\Models\SupportRequest::ISSUE_TYPES[$supportRequest->issue_type] ?? $supportRequest->issue_type }}</strong>
                    </div>
                    <div>
                        <span id="contact-label" style="color: var(--color-ink-muted); display: block; font-size: var(--font-size-xs);">Kontak Pemohon (Tersamar):</span>
                        <div style="display: flex; align-items: center; gap: var(--space-2); margin-top: 2px; flex-wrap: wrap;">
                            <strong id="contact-text" style="color: var(--color-brand-900); word-break: break-word;">{{ $supportRequest->masked_contact }}</strong>
                            <button type="button" @click="openRevealModal()" class="btn btn-sm btn-secondary" style="padding: 2px 6px; font-size: 10px;" title="Buka Kontak Asli (Diaudit)">
                                <x-icon name="search" size="12" />
                                <span>Buka</span>
                            </button>
                        </div>
                    </div>
                </div>

                <div style="margin-top: var(--space-4);">
                    <span style="color: var(--color-ink-muted); display: block; font-size: var(--font-size-xs); font-weight: 600; margin-bottom: var(--space-1);">
                        Penjelasan Kendala dari Pemohon (NIK Disamarkan Otomatis):
                    </span>
                    <div style="background: #f8fafc; border: 1px solid var(--color-border); border-radius: var(--radius-sm); padding: var(--space-4); font-size: var(--font-size-sm); line-height: 1.6; white-space: pre-wrap; color: var(--color-ink);">{{ $supportRequest->description }}</div>
                </div>
            </div>

            {{-- Akun Pengguna Terkait (Jika Ditemukan / Ditautkan) --}}
            <div class="card" style="padding: var(--space-6); border: 1px solid var(--color-border); margin-bottom: var(--space-6); box-shadow: var(--shadow-sm);">
                <h2 style="font-size: 1.125rem; font-weight: 700; color: var(--color-brand-900); margin: 0 0 var(--space-3) 0;">
                    Akun Pengguna Terkait
                </h2>

                @if($supportRequest->relatedUser)
                    <div style="background: #f8fafc; border: 1px solid var(--color-border); border-radius: var(--radius-sm); padding: var(--space-4);">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-2);">
                            <div>
                                <span style="font-weight: 700; color: var(--color-brand-900);">{{ $supportRequest->relatedUser->name }}</span>
                                <span style="font-family: monospace; font-size: var(--font-size-xs); color: var(--color-ink-muted); margin-left: var(--space-2);">
                                    ({{ $supportRequest->relatedUser->username }})
                                </span>
                            </div>
                            <span class="badge badge-primary">{{ ucwords(str_replace('_', ' ', $supportRequest->relatedUser->user_type)) }}</span>
                        </div>
                        <div style="font-size: var(--font-size-xs); color: var(--color-ink-muted);">
                            Status: <strong style="color: #15803d;">{{ $supportRequest->relatedUser->account_status }}</strong> |
                            Email: {{ $supportRequest->relatedUser->masked_email }} |
                            HP: {{ $supportRequest->relatedUser->masked_phone }}
                        </div>
                    </div>
                @elseif(!empty($potentialUsers) && count($potentialUsers) > 0)
                    <div style="font-size: var(--font-size-xs); color: var(--color-ink-muted); margin-bottom: var(--space-3);">
                        Ditemukan potensi akun yang sesuai dengan nama / kontak pemohon:
                    </div>
                    @foreach($potentialUsers as $pUser)
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: var(--space-2) var(--space-3); border: 1px solid var(--color-border); border-radius: var(--radius-sm); margin-bottom: var(--space-2);">
                            <div>
                                <span style="font-weight: 600;">{{ $pUser->name }}</span>
                                <span style="font-family: monospace; font-size: 11px; color: var(--color-ink-muted);">({{ $pUser->username }})</span>
                                <span style="font-size: 10px; color: var(--color-ink-muted); margin-left: 6px;">{{ $pUser->user_type }}</span>
                            </div>
                            <button type="button" class="btn btn-sm btn-secondary" @click="selectTargetUser({{ $pUser->id }}, '{{ $pUser->username }}', '{{ $pUser->name }}')">
                                Tautkan Akun
                            </button>
                        </div>
                    @endforeach
                @else
                    <p style="font-size: var(--font-size-xs); color: var(--color-ink-muted); margin: 0;">
                        Belum ada akun pengguna yang tertaut otomatis dengan tiket ini.
                    </p>
                @endif
            </div>

            {{-- Catatan Internal Petugas --}}
            <div class="card" style="padding: var(--space-6); border: 1px solid var(--color-border); box-shadow: var(--shadow-sm);">
                <h2 style="font-size: 1.125rem; font-weight: 700; color: var(--color-brand-900); margin: 0 0 var(--space-3) 0;">
                    Riwayat & Catatan Internal Petugas (Privat)
                </h2>
                @if($supportRequest->internal_notes)
                    <div style="background: #f8fafc; border: 1px solid var(--color-border); border-radius: var(--radius-sm); padding: var(--space-4); font-size: var(--font-size-xs); line-height: 1.6; white-space: pre-wrap; margin-bottom: var(--space-4); color: var(--color-ink);">{{ $supportRequest->internal_notes }}</div>
                @else
                    <p style="font-size: var(--font-size-xs); color: var(--color-ink-muted); margin-bottom: var(--space-4);">
                        Belum ada catatan internal yang ditambahkan.
                    </p>
                @endif

                <form method="POST" action="{{ route('dispora.support.update_status', $supportRequest) }}">
                    @csrf
                    <input type="hidden" name="status" value="{{ $supportRequest->status }}">
                    <div style="margin-bottom: var(--space-3);">
                        <label class="form-label" style="display: block; font-size: var(--font-size-xs); font-weight: 600; margin-bottom: var(--space-1);">Tambah Catatan Petugas Baru:</label>
                        <textarea name="internal_notes" rows="2" class="form-control" style="width: 100%; padding: 0.5rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: var(--font-size-sm);" placeholder="Tuliskan catatan proses penanganan..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-sm btn-secondary">Simpan Catatan</button>
                </form>
            </div>
        </div>

        {{-- Kolom Kanan: Panel Verifikasi Identitas & Tindakan Administratif (AT-20) --}}
        <div>
            {{-- Panel 1: Verifikasi Identitas Pemohon (WAJIB AT-20) --}}
            <div class="card" style="padding: var(--space-5); border: 1px solid var(--color-border); margin-bottom: var(--space-6); box-shadow: var(--shadow-sm);">
                <div style="display: flex; align-items: center; gap: var(--space-2); margin-bottom: var(--space-3); color: var(--color-brand-900);">
                    <x-icon name="shield-check" size="20" />
                    <h3 style="font-size: var(--font-size-md); font-weight: 700; margin: 0;">1. Verifikasi Identitas Pemohon</h3>
                </div>

                @if($supportRequest->identity_verified_at)
                    <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: var(--radius-sm); padding: var(--space-4); margin-bottom: var(--space-3);">
                        <div style="display: flex; align-items: center; gap: var(--space-2); color: #15803d; font-weight: 700; font-size: var(--font-size-sm); margin-bottom: 4px;">
                            <x-icon name="check-circle" size="16" />
                            <span>Identitas Pemohon Telah Terverifikasi</span>
                        </div>
                        <div style="font-size: var(--font-size-xs); color: #166534; line-height: 1.5;">
                            Diverifikasi oleh: <strong>{{ $supportRequest->identityVerifiedBy?->name ?? 'Petugas Dispora' }}</strong><br>
                            Waktu: {{ $supportRequest->identity_verified_at->translatedFormat('d M Y H:i') }} WIB<br>
                            Metode: <strong>{{ $supportRequest->verification_method }}</strong>
                        </div>
                    </div>
                @else
                    <div style="background: #fffbeb; border: 1px solid #fde68a; border-radius: var(--radius-sm); padding: var(--space-3); margin-bottom: var(--space-4); font-size: var(--font-size-xs); color: #92400e;">
                        <strong>Perhatian Keamanan (AT-20):</strong> Verifikasi identitas pemohon wajib dilakukan dan dicatat sebelum melakukan tindakan reset akses atau pembaruan kontak.
                    </div>

                    <form method="POST" action="{{ route('dispora.support.verify_identity', $supportRequest) }}">
                        @csrf
                        <div style="margin-bottom: var(--space-3);">
                            <label class="form-label" style="display: block; font-size: var(--font-size-xs); font-weight: 600; margin-bottom: var(--space-1);">Metode Verifikasi Identitas *</label>
                            <select name="verification_method" required class="form-control" style="width: 100%; padding: 0.5rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: var(--font-size-xs); background: #fff;">
                                <option value="">-- Pilih Metode --</option>
                                <option value="Panggilan Telepon / WhatsApp Langsung">Panggilan Telepon / WhatsApp Langsung</option>
                                <option value="Pencocokan Dokumen Resmi (KTP/KK)">Pencocokan Dokumen Resmi (KTP/KK)</option>
                                <option value="Verifikasi Tatap Muka di Kantor Dispora">Verifikasi Tatap Muka di Kantor Dispora</option>
                                <option value="Konfirmasi Operator Wilayah Penugasan">Konfirmasi Operator Wilayah Penugasan</option>
                            </select>
                        </div>

                        <div style="margin-bottom: var(--space-3);">
                            <label class="form-label" style="display: block; font-size: var(--font-size-xs); font-weight: 600; margin-bottom: var(--space-1);">Catatan Verifikasi *</label>
                            <input type="text" name="notes" required class="form-control" style="width: 100%; padding: 0.5rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: var(--font-size-xs);" placeholder="Nama petugas yang dihubungi / bukti kecocokan...">
                        </div>

                        <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; font-size: var(--font-size-xs); padding: 0.5rem;">
                            <x-icon name="check-circle" size="14" />
                            <span>Tandai Identitas Terverifikasi</span>
                        </button>
                    </form>
                @endif
            </div>

            {{-- Panel 2: Tindakan Cepat Akun (Quick Action — AT-20) --}}
            <div class="card" style="padding: var(--space-5); border: 1px solid var(--color-border); margin-bottom: var(--space-6); box-shadow: var(--shadow-sm);">
                <div style="display: flex; align-items: center; gap: var(--space-2); margin-bottom: var(--space-3); color: var(--color-brand-900);">
                    <x-icon name="target" size="18" />
                    <h3 style="font-size: var(--font-size-md); font-weight: 700; margin: 0;">2. Tindakan Cepat Akun</h3>
                </div>

                @if(!$supportRequest->identity_verified_at)
                    <div style="font-size: var(--font-size-xs); color: var(--color-ink-muted); background: #f8fafc; border: 1px dashed var(--color-border); padding: var(--space-3); border-radius: var(--radius-sm);">
                        Tombol aksi akun terkunci. Silakan verifikasi identitas pemohon di atas terlebih dahulu untuk membuka akses tindakan.
                    </div>
                @else
                    @php
                        $targetUser = $supportRequest->relatedUser ?? ($potentialUsers[0] ?? null);
                    @endphp

                    @if($targetUser)
                        {{-- Form Aksi 1: Reset Password Sementara --}}
                        <form method="POST" action="{{ route('dispora.support.quick_action', $supportRequest) }}" style="margin-bottom: var(--space-4);"
                              data-confirm-title="Reset Kata Sandi Sementara"
                              data-confirm="Apakah Anda yakin ingin menerbitkan kata sandi sementara untuk akun {{ $targetUser->username }}?"
                              data-confirm-tone="warning"
                              data-confirm-label="Ya, Reset Sandi">
                            @csrf
                            <input type="hidden" name="action_type" value="reset_access">
                            <input type="hidden" name="user_id" value="{{ $targetUser->id }}">
                            <input type="hidden" name="reason" value="Pemenuhan tiket bantuan akun {{ $supportRequest->ticket_code }}">

                            <button type="submit" class="btn btn-secondary" style="width: 100%; justify-content: center; font-size: var(--font-size-xs); padding: 0.5rem;">
                                <x-icon name="lock" size="14" />
                                <span>Reset Kata Sandi Akun {{ $targetUser->username }}</span>
                            </button>
                        </form>

                        {{-- Form Aksi 2: Ubah Kontak Akun --}}
                        <form method="POST" action="{{ route('dispora.support.quick_action', $supportRequest) }}"
                              data-confirm-title="Perbarui Kontak Akun"
                              data-confirm="Apakah Anda yakin ingin memperbarui kontak akun {{ $targetUser->username }} dan menyelesaikan tiket ini?"
                              data-confirm-label="Ya, Simpan Kontak">
                            @csrf
                            <input type="hidden" name="action_type" value="update_contact">
                            <input type="hidden" name="user_id" value="{{ $targetUser->id }}">
                            <input type="hidden" name="reason" value="Perubahan kontak atas permohonan tiket {{ $supportRequest->ticket_code }}">

                            <div style="margin-bottom: var(--space-2);">
                                <label class="form-label" style="display: block; font-size: var(--font-size-xs); font-weight: 600; margin-bottom: var(--space-1);">Perbarui Kontak Akun Baru:</label>
                                <input type="text" name="new_contact" value="{{ $supportRequest->contact_value }}" required class="form-control" style="width: 100%; padding: 0.4rem 0.6rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: var(--font-size-xs);">
                            </div>

                            <button type="submit" class="btn btn-secondary" style="width: 100%; justify-content: center; font-size: var(--font-size-xs); padding: 0.5rem;">
                                <x-icon name="pencil" size="14" />
                                <span>Simpan Kontak Baru & Selesaikan Tiket</span>
                            </button>
                        </form>
                    @else
                        <div style="font-size: var(--font-size-xs); color: var(--color-ink-muted);">
                            Tautkan akun pengguna terlebih dahulu untuk menjalankan aksi otomatis.
                        </div>
                    @endif
                @endif
            </div>

            {{-- Panel 3: Resolusi & Penutupan Tiket Publik (FR-17) --}}
            <div class="card" style="padding: var(--space-5); border: 1px solid var(--color-border); box-shadow: var(--shadow-sm);">
                <div style="display: flex; align-items: center; gap: var(--space-2); margin-bottom: var(--space-3); color: var(--color-brand-900);">
                    <x-icon name="check-circle" size="18" />
                    <h3 style="font-size: var(--font-size-md); font-weight: 700; margin: 0;">3. Status & Resolusi Tiket</h3>
                </div>

                <form method="POST" action="{{ route('dispora.support.resolve', $supportRequest) }}">
                    @csrf
                    <div style="margin-bottom: var(--space-3);">
                        <label class="form-label" style="display: block; font-size: var(--font-size-xs); font-weight: 600; margin-bottom: var(--space-1);">Keputusan Akhir Tiket *</label>
                        <select name="status" required class="form-control" style="width: 100%; padding: 0.5rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: var(--font-size-xs); background: #fff;">
                            <option value="selesai" {{ $supportRequest->status === 'selesai' ? 'selected' : '' }}>Selesai (Permohonan Dipenuhi)</option>
                            <option value="ditolak" {{ $supportRequest->status === 'ditolak' ? 'selected' : '' }}>Tolak Permohonan (Tidak Memenuhi Syarat)</option>
                        </select>
                    </div>

                    <div style="margin-bottom: var(--space-3);">
                        <label class="form-label" style="display: block; font-size: var(--font-size-xs); font-weight: 600; margin-bottom: var(--space-1);">
                            Keterangan Publik untuk Pemohon *
                        </label>
                        <textarea name="resolution_notes" rows="3" required class="form-control" style="width: 100%; padding: 0.5rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: var(--font-size-xs);" placeholder="Pesan ini akan terbaca oleh pemohon saat memeriksa status tiket...">{{ $supportRequest->resolution_notes }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; font-size: var(--font-size-xs); padding: 0.5rem;">
                        <span>Simpan Keputusan & Tutup Tiket</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal Reveal Contact --}}
    <div x-show="showRevealModal" x-cloak x-transition.opacity class="modal-backdrop" style="z-index: 1000; backdrop-filter: blur(3px);" role="dialog" aria-modal="true" @keydown.escape.window="showRevealModal = false">
        <div class="card" style="width: 100%; max-width: 480px; padding: var(--space-6); background: var(--color-surface, #fff); box-shadow: 0 20px 50px rgba(11, 37, 69, 0.25);" @click.away="showRevealModal = false">
            <h3 style="font-size: 1.125rem; font-weight: 700; margin: 0 0 var(--space-2) 0; color: var(--color-brand-900);">Buka Kontak Pemohon Asli</h3>
            <p style="font-size: var(--font-size-xs); color: var(--color-ink-muted); margin-bottom: var(--space-4);">
                Demi privasi pemohon (AT-17, AT-20), pembukaan kontak asli tiket ini akan dicatat dalam log audit resmi.
            </p>

            <template x-if="!revealedContact">
                <div>
                    <div style="margin-bottom: var(--space-4);">
                        <label class="form-label" style="display: block; font-size: var(--font-size-xs); font-weight: 600; margin-bottom: var(--space-1);">Alasan Penayangan Kontak *</label>
                        <input type="text" x-model="revealReason" required class="form-control" style="width: 100%; padding: 0.5rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: var(--font-size-sm);" placeholder="Menghubungi pemohon untuk verifikasi identitas...">
                    </div>
                    <div style="display: flex; justify-content: flex-end; gap: var(--space-2);">
                        <button type="button" class="btn btn-secondary" @click="showRevealModal = false">Batal</button>
                        <button type="button" class="btn btn-primary" @click="submitRevealContact()" :disabled="!revealReason">Tampilkan Kontak</button>
                    </div>
                </div>
            </template>

            <template x-if="revealedContact">
                <div>
                    <div style="background: #f8fafc; border: 1px solid var(--color-border); border-radius: var(--radius-sm); padding: var(--space-4); margin-bottom: var(--space-4);">
                        <div style="font-size: 11px; color: var(--color-ink-muted); text-transform: uppercase; font-weight: 600; margin-bottom: 2px;">
                            Saluran: <span x-text="revealedContact.contact_channel"></span>
                        </div>
                        <div style="font-size: 1.125rem; font-weight: 700; color: var(--color-brand-900);" x-text="revealedContact.contact_value"></div>
                    </div>
                    <div style="display: flex; justify-content: flex-end;">
                        <button type="button" class="btn btn-secondary" @click="showRevealModal = false">Tutup</button>
                    </div>
                </div>
            </template>
        </div>
    </div>
        </div>
    </div>
</div>

<script>
function ticketDetailApp() {
    return {
        showRevealModal: false,
        revealReason: '',
        revealedContact: null,

        openRevealModal() {
            this.revealReason = '';
            this.revealedContact = null;
            this.showRevealModal = true;
        },

        async submitRevealContact() {
            try {
                const res = await fetch('{{ route('dispora.support.reveal_contact', $supportRequest) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ reason: this.revealReason }),
                });
                const data = await res.json();
                if (data.success) {
                    this.revealedContact = data;
                    document.getElementById('contact-text').textContent = data.contact_value;
                    const lbl = document.getElementById('contact-label');
                    if (lbl) lbl.textContent = 'Kontak Pemohon (Terbuka — Diaudit):';
                } else {
                    alert('Gagal membuka kontak pemohon.');
                }
            } catch (e) {
                alert('Terjadi kesalahan saat memproses permintaan.');
            }
        }
    };
}
</script>
@endsection

