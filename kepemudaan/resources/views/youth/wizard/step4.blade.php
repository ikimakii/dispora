@extends('youth.wizard.layout')

@section('step-content')
<div class="card-header">
    <h2 class="text-h3">Langkah 4: Prestasi</h2>
</div>
<div class="card-body">

    {{-- Info --}}
    <div style="background:var(--color-info-bg);border:1px solid #bcd4f0;border-radius:var(--radius-sm);padding:var(--space-4);margin-bottom:var(--space-6);display:flex;gap:var(--space-3);color:var(--color-info-fg);">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:2px" aria-hidden="true">
            <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
        </svg>
        <p class="text-body-sm" style="margin:0;">
            Langkah ini khusus untuk mencatat <strong>prestasi, kejuaraan, inovasi, atau penghargaan</strong> yang pernah Anda raih (opsional). Anda dapat menambahkan lebih dari satu prestasi. Prestasi terverifikasi akan ditampilkan sebagai potensi pemuda daerah pada Dashboard Dispora.
        </p>
    </div>

    {{-- ─ Prestasi Pemuda (FR-03, BR-05, BR-12) ────────────────── --}}
    <section aria-labelledby="judul-prestasi">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:var(--space-3);flex-wrap:wrap;gap:var(--space-2);">
            <div>
                <h3 id="judul-prestasi" class="text-h3">Prestasi &amp; Penghargaan</h3>
                <p class="text-body-sm" style="color:var(--color-ink-muted);margin:0;">
                    Catat pencapaian kejuaraan, inovasi, atau penghargaan kepemudaan yang pernah Anda raih.
                </p>
            </div>
            @if(isset($achievements) && $achievements->count() > 0)
                <span class="badge badge-primary">{{ $achievements->count() }} Prestasi Tercatat</span>
            @endif
        </div>

        @if(session('achievement_success'))
            <div role="status" style="background:var(--color-success-bg);color:var(--color-success-fg);padding:var(--space-3) var(--space-4);border-radius:var(--radius-sm);margin-bottom:var(--space-4);font-size:0.875rem;">
                {{ session('achievement_success') }}
            </div>
        @endif

        {{-- Form Tambah Prestasi --}}
        <div style="background:var(--color-surface-muted);border:1px solid var(--color-border);border-radius:var(--radius-sm);padding:var(--space-4);margin-bottom:var(--space-5);">
            <h4 style="font-size:0.95rem;font-weight:600;margin:0 0 var(--space-3) 0;color:var(--color-ink);">+ Tambah Prestasi Baru</h4>
            <form action="{{ route('youth.achievement.store') }}" method="POST">
                @csrf
                <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(min(100%, 200px), 1fr));gap:var(--space-3);margin-bottom:var(--space-3);">
                    <div>
                        <label for="achievement_title" class="form-label" style="font-size:0.8125rem;">Nama / Judul Prestasi <span style="color:#e53e3e">*</span></label>
                        <input type="text" id="achievement_title" name="title" class="form-control form-control-sm" placeholder="Contoh: Juara 1 Lomba Inovasi Pemuda" required value="{{ old('title') }}">
                        @error('title') <span style="color:#e53e3e;font-size:0.75rem;">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label for="achievement_level" class="form-label" style="font-size:0.8125rem;">Tingkat Kejuaraan <span style="color:#e53e3e">*</span></label>
                        <select id="achievement_level" name="level" class="form-control form-control-sm" required>
                            <option value="">-- Pilih Tingkat --</option>
                            <option value="desa" {{ old('level') === 'desa' ? 'selected' : '' }}>Tingkat Desa / Kelurahan</option>
                            <option value="kecamatan" {{ old('level') === 'kecamatan' ? 'selected' : '' }}>Tingkat Kecamatan</option>
                            <option value="kabupaten" {{ old('level') === 'kabupaten' ? 'selected' : '' }}>Tingkat Kabupaten</option>
                            <option value="provinsi" {{ old('level') === 'provinsi' ? 'selected' : '' }}>Tingkat Provinsi</option>
                            <option value="nasional" {{ old('level') === 'nasional' ? 'selected' : '' }}>Tingkat Nasional</option>
                            <option value="internasional" {{ old('level') === 'internasional' ? 'selected' : '' }}>Tingkat Internasional</option>
                        </select>
                        @error('level') <span style="color:#e53e3e;font-size:0.75rem;">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label for="achievement_year" class="form-label" style="font-size:0.8125rem;">Tahun Perolehan <span style="color:#e53e3e">*</span></label>
                        <input type="number" id="achievement_year" name="year" class="form-control form-control-sm" min="2000" max="{{ date('Y') }}" value="{{ old('year', date('Y')) }}" required>
                        @error('year') <span style="color:#e53e3e;font-size:0.75rem;">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div style="margin-bottom:var(--space-3);">
                    <label for="achievement_desc" class="form-label" style="font-size:0.8125rem;">Penyelenggara / Keterangan (Opsional)</label>
                    <input type="text" id="achievement_desc" name="description" class="form-control form-control-sm" placeholder="Contoh: Dispora Provinsi Sumatera Selatan" value="{{ old('description') }}">
                    @error('description') <span style="color:#e53e3e;font-size:0.75rem;">{{ $message }}</span> @enderror
                </div>
                <button type="submit" class="btn btn-sm btn-primary">Simpan Prestasi</button>
            </form>
        </div>

        {{-- Daftar Prestasi yang Sudah Dicatat --}}
        @if(isset($achievements) && $achievements->count() > 0)
            <div style="display:flex;flex-direction:column;gap:var(--space-3);">
                @foreach($achievements as $ach)
                    <div style="display:flex;align-items:flex-start;justify-content:space-between;padding:var(--space-3) var(--space-4);background:var(--color-surface);border:1px solid var(--color-border);border-radius:var(--radius-sm);gap:var(--space-3);">
                        <div>
                            <div style="display:flex;align-items:center;gap:0.5rem;flex-wrap:wrap;">
                                <span style="font-weight:600;color:var(--color-ink);">{{ $ach->title }}</span>
                                <span class="badge badge-primary" style="font-size:0.75rem;text-transform:capitalize;">{{ $ach->level }}</span>
                                <span style="font-size:0.8125rem;color:var(--color-ink-muted);">({{ $ach->year }})</span>
                            </div>
                            @if($ach->description)
                                <p class="text-body-sm" style="color:var(--color-ink-muted);margin:0.25rem 0 0;">{{ $ach->description }}</p>
                            @endif
                        </div>
                        <form action="{{ route('youth.achievement.destroy', $ach->id) }}" method="POST" onsubmit="return confirm('Hapus data prestasi ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-link" style="color:#e53e3e;padding:0.2rem 0.5rem;font-size:0.8125rem;">Hapus</button>
                        </form>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state" style="padding:var(--space-6) var(--space-4);border:1px dashed var(--color-border);border-radius:var(--radius-sm);text-align:center;">
                <div class="empty-state__icon" style="margin:0 auto var(--space-2);">
                    <x-icon name="trophy" size="22" />
                </div>
                <p class="empty-state__title" style="font-size:0.9rem;font-weight:600;margin:0.25rem 0;">Belum ada prestasi yang ditambahkan</p>
                <p class="text-body-sm" style="color:var(--color-ink-muted);margin:0;">Jika Anda memiliki prestasi atau penghargaan, silakan tambahkan melalui formulir di atas.</p>
            </div>
        @endif
    </section>

</div>
<div class="card-footer" style="display:flex;align-items:center;justify-content:space-between;gap:var(--space-3);flex-wrap:wrap;">
    <a href="{{ route('youth.profile.step', ['step' => 3]) }}" class="btn btn-secondary">
        ← Kembali
    </a>
    <a href="{{ route('youth.profile.step', ['step' => 5]) }}" class="btn btn-primary">
        Lanjut ke Organisasi &amp; Kegiatan →
    </a>
</div>
@endsection
