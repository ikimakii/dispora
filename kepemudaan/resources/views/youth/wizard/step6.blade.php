@extends('youth.wizard.layout')

@section('step-content')
<div class="card-header">
    <h2 class="text-h3">Langkah 6: Review &amp; Kirim</h2>
</div>
<div class="card-body">

    {{-- Daftar kelengkapan --}}
    <div style="margin-bottom:var(--space-6);">
        <h3 class="text-h3" style="margin-bottom:var(--space-4);">Kelengkapan Pengajuan</h3>

        @if(!empty($completeness['missing']))
            <div role="alert" style="background:var(--color-warning-bg);border:1px solid #e0c070;border-radius:var(--radius-sm);padding:var(--space-4);margin-bottom:var(--space-4);">
                <p style="color:var(--color-warning-fg);font-weight:600;margin-bottom:var(--space-2);">
                    Isian berikut belum dilengkapi:
                </p>
                <ul style="color:var(--color-warning-fg);font-size:.875rem;list-style:disc;padding-left:1.25rem;display:flex;flex-direction:column;gap:var(--space-1);">
                    @foreach($completeness['missing'] as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>
        @else
            <div style="display:flex;align-items:center;gap:var(--space-3);background:var(--color-success-bg);border-radius:var(--radius-sm);padding:var(--space-3) var(--space-4);margin-bottom:var(--space-4);">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--color-success-fg)" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                <p style="color:var(--color-success-fg);font-weight:500;margin:0;">Semua isian wajib sudah dilengkapi. Pengajuan siap dikirim.</p>
            </div>
        @endif
    </div>

    {{-- Ringkasan isian --}}
    <div style="display:flex;flex-direction:column;gap:var(--space-4);margin-bottom:var(--space-6);">
        <h3 class="text-h3">Ringkasan Data</h3>

        {{-- 1. Identitas --}}
        <div style="border:1px solid var(--color-border);border-radius:var(--radius-sm);">
            <div style="display:flex;align-items:center;justify-content:space-between;padding:var(--space-3) var(--space-4);background:var(--color-surface-muted);border-radius:var(--radius-sm) var(--radius-sm) 0 0;">
                <p style="font-weight:600;color:var(--color-ink);margin:0;">1. Identitas Dasar</p>
                <a href="{{ route('youth.profile.step', ['step' => 1]) }}" class="btn btn-link btn-sm" style="font-size:.8125rem;">Ubah</a>
            </div>
            <div style="padding:var(--space-4);display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%, 170px),1fr));gap:var(--space-3);">
                <div>
                    <p class="text-caption" style="color:var(--color-ink-muted);margin:0;">Nama Lengkap</p>
                    <p class="text-body-sm" style="font-weight:500;margin:0;">{{ $youth?->name ?? '—' }}</p>
                </div>
                <div>
                    <p class="text-caption" style="color:var(--color-ink-muted);margin:0;">Tanggal Lahir</p>
                    <p class="text-body-sm" style="font-weight:500;margin:0;">{{ $youth?->birth_date?->translatedFormat('j F Y') ?? '—' }}</p>
                </div>
                <div>
                    <p class="text-caption" style="color:var(--color-ink-muted);margin:0;">Jenis Kelamin</p>
                    <p class="text-body-sm" style="font-weight:500;margin:0;">{{ $youth?->gender === 'L' ? 'Laki-laki' : ($youth?->gender === 'P' ? 'Perempuan' : '—') }}</p>
                </div>
                <div>
                    <p class="text-caption" style="color:var(--color-ink-muted);margin:0;">Tempat Lahir</p>
                    <p class="text-body-sm" style="font-weight:500;margin:0;">{{ $youth?->birth_place ?? '—' }}</p>
                </div>
            </div>
        </div>

        {{-- 2. Wilayah --}}
        <div style="border:1px solid var(--color-border);border-radius:var(--radius-sm);">
            <div style="display:flex;align-items:center;justify-content:space-between;padding:var(--space-3) var(--space-4);background:var(--color-surface-muted);border-radius:var(--radius-sm) var(--radius-sm) 0 0;">
                <p style="font-weight:600;color:var(--color-ink);margin:0;">2. Wilayah &amp; Dokumen</p>
                <a href="{{ route('youth.profile.step', ['step' => 2]) }}" class="btn btn-link btn-sm" style="font-size:.8125rem;">Ubah</a>
            </div>
            <div style="padding:var(--space-4);display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%, 170px),1fr));gap:var(--space-3);">
                <div>
                    <p class="text-caption" style="color:var(--color-ink-muted);margin:0;">Kecamatan (KTP)</p>
                    <p class="text-body-sm" style="font-weight:500;margin:0;">{{ $youth?->identityVillage?->district?->name ?? '—' }}</p>
                </div>
                <div>
                    <p class="text-caption" style="color:var(--color-ink-muted);margin:0;">Desa/Kelurahan (KTP)</p>
                    <p class="text-body-sm" style="font-weight:500;margin:0;">{{ $youth?->identityVillage?->name ?? '—' }}</p>
                </div>
                <div>
                    <p class="text-caption" style="color:var(--color-ink-muted);margin:0;">Dokumen Identitas</p>
                    @php
                        $hasDoc = $youth?->documents()?->whereIn('document_type', ['ktp','kk','kia','kartu_pelajar'])?->exists();
                    @endphp
                    @if($hasDoc)
                        <span class="badge badge-success">
                            <x-icon name="check" size="14" /> Tersedia
                        </span>
                    @else
                        <span class="badge badge-danger">
                            <x-icon name="alert-triangle" size="14" /> Belum ada
                        </span>
                    @endif
                </div>
            </div>
        </div>

        {{-- 3. Pendidikan --}}
        <div style="border:1px solid var(--color-border);border-radius:var(--radius-sm);">
            <div style="display:flex;align-items:center;justify-content:space-between;padding:var(--space-3) var(--space-4);background:var(--color-surface-muted);border-radius:var(--radius-sm) var(--radius-sm) 0 0;">
                <p style="font-weight:600;color:var(--color-ink);margin:0;">3. Pendidikan &amp; Minat</p>
                <a href="{{ route('youth.profile.step', ['step' => 3]) }}" class="btn btn-link btn-sm" style="font-size:.8125rem;">Ubah</a>
            </div>
            <div style="padding:var(--space-4);display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%, 170px),1fr));gap:var(--space-3);">
                <div>
                    <p class="text-caption" style="color:var(--color-ink-muted);margin:0;">Pendidikan Terakhir</p>
                    <p class="text-body-sm" style="font-weight:500;margin:0;">{{ $youth?->educationLevel?->name ?? '—' }}</p>
                </div>
                <div>
                    <p class="text-caption" style="color:var(--color-ink-muted);margin:0;">Status Pendidikan</p>
                    <p class="text-body-sm" style="font-weight:500;margin:0;">
                        @switch($youth?->student_status)
                            @case('sekolah') Masih sekolah @break
                            @case('kuliah')  Masih kuliah  @break
                            @case('tidak')   Tidak sedang sekolah/kuliah @break
                            @default —
                        @endswitch
                    </p>
                </div>
            </div>
        </div>

        {{-- 4. Prestasi --}}
        <div style="border:1px solid var(--color-border);border-radius:var(--radius-sm);">
            <div style="display:flex;align-items:center;justify-content:space-between;padding:var(--space-3) var(--space-4);background:var(--color-surface-muted);border-radius:var(--radius-sm) var(--radius-sm) 0 0;">
                <p style="font-weight:600;color:var(--color-ink);margin:0;">4. Prestasi (Opsional)</p>
                <a href="{{ route('youth.profile.step', ['step' => 4]) }}" class="btn btn-link btn-sm" style="font-size:.8125rem;">Ubah</a>
            </div>
            <div style="padding:var(--space-4);">
                @php $achList = $youth?->achievements()->latest('year')->get() ?? collect(); @endphp
                @if($achList->count() > 0)
                    <ul style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:0.4rem;">
                        @foreach($achList as $a)
                            <li class="text-body-sm" style="display:flex;align-items:center;gap:0.5rem;flex-wrap:wrap;">
                                <strong>{{ $a->title }}</strong>
                                <span class="badge badge-primary" style="font-size:0.7rem;text-transform:capitalize;">{{ $a->level }}</span>
                                <span style="color:var(--color-ink-muted);">({{ $a->year }})</span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-body-sm" style="color:var(--color-ink-muted);margin:0;">Belum ada prestasi dicatat.</p>
                @endif
            </div>
        </div>

        {{-- 5. Organisasi & Kegiatan --}}
        <div style="border:1px solid var(--color-border);border-radius:var(--radius-sm);">
            <div style="display:flex;align-items:center;justify-content:space-between;padding:var(--space-3) var(--space-4);background:var(--color-surface-muted);border-radius:var(--radius-sm) var(--radius-sm) 0 0;">
                <p style="font-weight:600;color:var(--color-ink);margin:0;">5. Organisasi &amp; Kegiatan (Opsional)</p>
                <a href="{{ route('youth.profile.step', ['step' => 5]) }}" class="btn btn-link btn-sm" style="font-size:.8125rem;">Ubah</a>
            </div>
            <div style="padding:var(--space-4);display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%, 220px),1fr));gap:var(--space-4);">
                <div>
                    <p class="text-caption" style="color:var(--color-ink-muted);margin:0 0 0.35rem 0;">Riwayat Organisasi</p>
                    @php $orgList = $youth?->memberships()->with('organization')->get() ?? collect(); @endphp
                    @if($orgList->count() > 0)
                        <ul style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:0.35rem;">
                            @foreach($orgList as $m)
                                <li class="text-body-sm">
                                    <strong>{{ $m->org_display_name }}</strong>
                                    <span style="color:var(--color-ink-muted);">
                                        ({{ $m->is_current ? 'Sedang Aktif' : 'Pernah Mengikuti' }})
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-body-sm" style="color:var(--color-ink-muted);margin:0;">0 Organisasi</p>
                    @endif
                </div>
                <div>
                    <p class="text-caption" style="color:var(--color-ink-muted);margin:0 0 0.35rem 0;">Keikutsertaan Kegiatan</p>
                    @php $actList = $youth?->participations()->with('activity')->get() ?? collect(); @endphp
                    @if($actList->count() > 0)
                        <ul style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:0.35rem;">
                            @foreach($actList as $p)
                                <li class="text-body-sm">
                                    <strong>{{ $p->activity_display_name }}</strong>
                                    <span style="color:var(--color-ink-muted);">({{ $p->participation_status_label }})</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-body-sm" style="color:var(--color-ink-muted);margin:0;">0 Kegiatan</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Tombol kirim --}}
    @if($completeness['can_submit'])
        <form method="POST" action="{{ route('youth.profile.save', ['step' => 6]) }}">
            @csrf
            <div style="text-align:center;">
                <p class="text-body" style="color:var(--color-ink-muted);margin-bottom:var(--space-4);max-width:480px;margin-left:auto;margin-right:auto;">
                    Dengan mengirim pengajuan, Anda menyatakan bahwa data yang diisi adalah benar
                    dan dapat dipertanggungjawabkan. Petugas desa akan memeriksa pengajuan ini.
                </p>
                <button type="submit" class="btn btn-primary btn-lg" id="tombol-kirim-pengajuan">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="22" y1="2" x2="11" y2="13"/>
                        <polygon points="22 2 15 22 11 13 2 9 22 2"/>
                    </svg>
                    Kirim Pengajuan
                </button>
            </div>
        </form>
    @else
        <div style="text-align:center;padding:var(--space-4);">
            <button type="button" class="btn btn-primary btn-lg" disabled aria-disabled="true" title="Lengkapi semua isian wajib terlebih dahulu">
                Kirim Pengajuan
            </button>
            <p class="text-body-sm" style="color:var(--color-danger-fg);margin-top:var(--space-2);">
                Lengkapi semua isian wajib sebelum mengirim.
            </p>
        </div>
    @endif

</div>
<div class="card-footer" style="display:flex;align-items:center;gap:var(--space-3);">
    <a href="{{ route('youth.profile.step', ['step' => 5]) }}" class="btn btn-secondary">
        ← Kembali ke Organisasi &amp; Kegiatan
    </a>
</div>
@endsection

