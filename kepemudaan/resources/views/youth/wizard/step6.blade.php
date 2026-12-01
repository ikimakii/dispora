@extends('youth.wizard.layout')

@section('step-content')
@php
    $r = $review ?? [
        'name'                 => $youth?->name ?? '—',
        'birth_date'           => $youth?->birth_date?->translatedFormat('j F Y') ?? '—',
        'gender'               => $youth?->gender === 'L' ? 'Laki-laki' : ($youth?->gender === 'P' ? 'Perempuan' : '—'),
        'birth_place'          => $youth?->birth_place ?? '—',
        'phone'                => $youth?->phone ?? '—',
        'email'                => $youth?->email ?? '—',
        'identity_district'    => $youth?->identityVillage?->district?->name ?? '—',
        'identity_village'     => $youth?->identityVillage?->name ?? '—',
        'domicile_village'     => $youth?->domicileVillage?->name ?? null,
        'has_document'         => (bool) $youth?->documents()?->whereIn('document_type', ['ktp','kk','kia','kartu_pelajar'])?->exists(),
        'staged_document_name' => null,
        'education_name'       => $youth?->educationLevel?->name ?? '—',
        'school_name'          => $youth?->school_name ?? '—',
        'student_status'       => $youth?->student_status,
        'employment_status'    => $youth?->employment_status,
    ];
@endphp

<div class="card-header" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:var(--space-2);">
    <h2 class="text-h3" style="margin:0;">Langkah 6: Review &amp; Kirim</h2>
    @if(!empty($has_staged_changes))
        <span class="badge badge-warning">Ada perubahan siap disimpan</span>
    @endif
</div>
<div class="card-body">

    @if(!empty($has_staged_changes))
        <div role="status" style="background:var(--color-info-bg);border:1px solid #bcd4f0;border-radius:var(--radius-sm);padding:var(--space-3) var(--space-4);margin-bottom:var(--space-5);color:var(--color-info-fg);font-size:0.875rem;display:flex;gap:0.6rem;align-items:flex-start;">
            <x-icon name="info" size="18" style="flex-shrink:0;margin-top:2px;" />
            <div>
                <strong>Periksa kembali seluruh data Anda.</strong> Seluruh isian dari Langkah 1–5 sudah disiapkan dan akan disimpan permanen setelah Anda menekan tombol <strong>Simpan</strong> di bagian bawah halaman ini.
            </div>
        </div>
    @endif

    {{-- Daftar kelengkapan --}}
    <div style="margin-bottom:var(--space-6);">
        <h3 class="text-h3" style="margin-bottom:var(--space-4);">Kelengkapan Pengajuan</h3>

        @if(!empty($completeness['missing']))
            <div role="alert" style="background:var(--color-warning-bg);border:1px solid #e0c070;border-radius:var(--radius-sm);padding:var(--space-4);margin-bottom:var(--space-4);">
                <p style="color:var(--color-warning-fg);font-weight:600;margin-bottom:var(--space-2);">
                    Isian berikut belum dilengkapi untuk dikirim ke verifikator (Anda tetap dapat menyimpan sementara sebagai Draft):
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
                <p style="color:var(--color-success-fg);font-weight:500;margin:0;">Semua isian wajib sudah dilengkapi. Data siap disimpan dan dikirim untuk verifikasi.</p>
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
                    <p class="text-body-sm" style="font-weight:500;margin:0;">{{ $r['name'] }}</p>
                </div>
                <div>
                    <p class="text-caption" style="color:var(--color-ink-muted);margin:0;">Tanggal Lahir</p>
                    <p class="text-body-sm" style="font-weight:500;margin:0;">{{ $r['birth_date'] }}</p>
                </div>
                <div>
                    <p class="text-caption" style="color:var(--color-ink-muted);margin:0;">Jenis Kelamin</p>
                    <p class="text-body-sm" style="font-weight:500;margin:0;">{{ $r['gender'] }}</p>
                </div>
                <div>
                    <p class="text-caption" style="color:var(--color-ink-muted);margin:0;">Tempat Lahir</p>
                    <p class="text-body-sm" style="font-weight:500;margin:0;">{{ $r['birth_place'] ?: '—' }}</p>
                </div>
                <div>
                    <p class="text-caption" style="color:var(--color-ink-muted);margin:0;">No. HP</p>
                    <p class="text-body-sm" style="font-weight:500;margin:0;">{{ $r['phone'] ?: '—' }}</p>
                </div>
                <div>
                    <p class="text-caption" style="color:var(--color-ink-muted);margin:0;">Email</p>
                    <p class="text-body-sm" style="font-weight:500;margin:0;">{{ $r['email'] ?: '—' }}</p>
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
                    <p class="text-body-sm" style="font-weight:500;margin:0;">{{ $r['identity_district'] }}</p>
                </div>
                <div>
                    <p class="text-caption" style="color:var(--color-ink-muted);margin:0;">Desa/Kelurahan (KTP)</p>
                    <p class="text-body-sm" style="font-weight:500;margin:0;">{{ $r['identity_village'] }}</p>
                </div>
                @if(!empty($r['domicile_village']))
                    <div>
                        <p class="text-caption" style="color:var(--color-ink-muted);margin:0;">Domisili</p>
                        <p class="text-body-sm" style="font-weight:500;margin:0;">{{ $r['domicile_village'] }}</p>
                    </div>
                @endif
                <div>
                    <p class="text-caption" style="color:var(--color-ink-muted);margin:0;">Dokumen Identitas</p>
                    @if($r['has_document'])
                        <span class="badge badge-success">
                            <x-icon name="check" size="14" /> {{ $r['staged_document_name'] ? 'Siap Disimpan (' . $r['staged_document_name'] . ')' : 'Tersedia' }}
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
                    <p class="text-body-sm" style="font-weight:500;margin:0;">{{ $r['education_name'] }}</p>
                </div>
                <div>
                    <p class="text-caption" style="color:var(--color-ink-muted);margin:0;">Sekolah / Kampus</p>
                    <p class="text-body-sm" style="font-weight:500;margin:0;">{{ $r['school_name'] ?: '—' }}</p>
                </div>
                <div>
                    <p class="text-caption" style="color:var(--color-ink-muted);margin:0;">Status Pendidikan</p>
                    <p class="text-body-sm" style="font-weight:500;margin:0;">
                        @switch($r['student_status'])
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
                @php
                    $achList = $youth?->achievements()->latest('year')->get() ?? collect();
                    $stagedAchList = $r['staged_achievements'] ?? [];
                @endphp
                @if($achList->count() > 0 || count($stagedAchList) > 0)
                    <ul style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:0.45rem;">
                        @foreach($achList as $a)
                            <li class="text-body-sm" style="display:flex;align-items:center;gap:0.5rem;flex-wrap:wrap;">
                                <strong>{{ $a->title }}</strong>
                                <span class="badge badge-primary" style="font-size:0.7rem;text-transform:capitalize;">{{ $a->level }}</span>
                                <span style="color:var(--color-ink-muted);">({{ $a->year }})</span>
                            </li>
                        @endforeach
                        @foreach($stagedAchList as $sa)
                            <li class="text-body-sm" style="display:flex;align-items:center;gap:0.5rem;flex-wrap:wrap;">
                                <strong>{{ $sa['title'] }}</strong>
                                <span class="badge badge-primary" style="font-size:0.7rem;text-transform:capitalize;">{{ $sa['level'] }}</span>
                                <span style="color:var(--color-ink-muted);">({{ $sa['year'] }})</span>
                                <span class="badge badge-info" style="font-size:0.68rem;">Siap Disimpan</span>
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
                    @php
                        $orgList = $youth?->memberships()->with('organization')->get() ?? collect();
                        $stagedOrgList = $r['staged_memberships'] ?? [];
                    @endphp
                    @if($orgList->count() > 0 || count($stagedOrgList) > 0)
                        <ul style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:0.4rem;">
                            @foreach($orgList as $m)
                                <li class="text-body-sm">
                                    <strong>{{ $m->org_display_name }}</strong>
                                    <span style="color:var(--color-ink-muted);">
                                        ({{ $m->is_current ? 'Sedang Aktif' : 'Pernah Mengikuti' }})
                                    </span>
                                </li>
                            @endforeach
                            @foreach($stagedOrgList as $sm)
                                <li class="text-body-sm">
                                    <strong>{{ $sm['name'] }}</strong>
                                    <span style="color:var(--color-ink-muted);">
                                        ({{ $sm['is_current'] ? 'Sedang Aktif' : 'Pernah Mengikuti' }})
                                    </span>
                                    @if($sm['is_manual'])
                                        <span class="badge badge-warning" style="font-size:0.65rem;">Manual</span>
                                    @endif
                                    <span class="badge badge-info" style="font-size:0.65rem;">Siap Disimpan</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-body-sm" style="color:var(--color-ink-muted);margin:0;">0 Organisasi</p>
                    @endif
                </div>
                <div>
                    <p class="text-caption" style="color:var(--color-ink-muted);margin:0 0 0.35rem 0;">Keikutsertaan Kegiatan</p>
                    @php
                        $actList = $youth?->participations()->with('activity')->get() ?? collect();
                        $stagedActList = $r['staged_participations'] ?? [];
                    @endphp
                    @if($actList->count() > 0 || count($stagedActList) > 0)
                        <ul style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:0.4rem;">
                            @foreach($actList as $p)
                                <li class="text-body-sm">
                                    <strong>{{ $p->activity_display_name }}</strong>
                                    <span style="color:var(--color-ink-muted);">({{ $p->participation_status_label }})</span>
                                </li>
                            @endforeach
                            @foreach($stagedActList as $sp)
                                <li class="text-body-sm">
                                    <strong>{{ $sp['name'] }}</strong>
                                    <span style="color:var(--color-ink-muted);">({{ $sp['status_label'] }})</span>
                                    @if($sp['is_manual'])
                                        <span class="badge badge-warning" style="font-size:0.65rem;">Manual</span>
                                    @endif
                                    <span class="badge badge-info" style="font-size:0.65rem;">Siap Disimpan</span>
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

    {{-- Tombol Simpan Akhir & Kirim Pengajuan (Hanya di Langkah 6: Review & Kirim) --}}
    <form method="POST" action="{{ route('youth.profile.save', ['step' => 6]) }}">
        @csrf
        <div style="text-align:center;padding:var(--space-5);background:var(--color-surface-muted);border:1px solid var(--color-border);border-radius:var(--radius-sm);">
            <p class="text-body-sm" style="color:var(--color-ink-muted);margin:0 auto var(--space-4);max-width:540px;line-height:1.55;">
                Dengan menyimpan dan mengirim pengajuan, Anda menyatakan bahwa seluruh data yang diisi adalah benar
                dan dapat dipertanggungjawabkan. Pihak Operator Kelurahan/Desa akan memeriksa pengajuan Anda.
            </p>

            <div style="display:flex;align-items:center;justify-content:center;gap:var(--space-3);flex-wrap:wrap;">
                <button
                    type="submit"
                    name="action_mode"
                    value="save_draft"
                    class="btn btn-secondary"
                    data-confirm-title="Simpan Draft Profil Pemuda"
                    data-confirm="Apakah Anda yakin ingin menyimpan seluruh data yang telah diisi sebagai draft di database?"
                    data-confirm-label="Ya, Simpan Draft"
                >
                    Simpan Data (Draft)
                </button>

                @if($completeness['can_submit'])
                    <button
                        type="submit"
                        name="action_mode"
                        value="submit"
                        class="btn btn-primary btn-lg"
                        id="tombol-kirim-pengajuan"
                        data-confirm-title="Simpan & Kirim Pengajuan Verifikasi"
                        data-confirm="Seluruh data akan disimpan permanen dan langsung dikirim ke pihak Operator Kelurahan/Desa untuk proses verifikasi. Apakah Anda yakin ingin melanjutkan?"
                        data-confirm-label="Ya, Simpan & Kirim"
                    >
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="22" y1="2" x2="11" y2="13"/>
                            <polygon points="22 2 15 22 11 13 2 9 22 2"/>
                        </svg>
                        Simpan &amp; Kirim Pengajuan
                    </button>
                @else
                    <button type="button" class="btn btn-primary btn-lg" disabled aria-disabled="true" title="Lengkapi semua isian wajib terlebih dahulu">
                        Simpan &amp; Kirim Pengajuan
                    </button>
                @endif
            </div>

            @if(!$completeness['can_submit'])
                <p class="text-body-sm" style="color:var(--color-danger-fg);margin:var(--space-3) 0 0;">
                    Lengkapi seluruh isian wajib untuk mengaktifkan pengiriman ke verifikator, atau klik <strong>Simpan Data (Draft)</strong> terlebih dahulu.
                </p>
            @endif
        </div>
    </form>

</div>
<div class="card-footer" style="display:flex;align-items:center;gap:var(--space-3);">
    <a href="{{ route('youth.profile.step', ['step' => 5]) }}" class="btn btn-secondary">
        ← Kembali ke Organisasi &amp; Kegiatan
    </a>
</div>
@endsection
