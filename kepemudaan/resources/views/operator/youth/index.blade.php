@extends('layouts.app')

@section('title', 'Data Pemuda Wilayah')
@section('description', 'Daftar pemuda dalam scope kewenangan operator')

@section('content')
@php
    $youths = $youths ?? app(\App\Services\ScopeResolver::class)->applyYouthScope(\App\Models\Youth::with(['reportingVillage.district', 'educationLevel', 'achievements', 'memberships']), auth()->user())->paginate(15);
    $villages = $villages ?? collect();
    $educationLevels = $educationLevels ?? \App\Models\EducationLevel::orderBy('id')->get();
    $filters = $filters ?? ['q' => '', 'status' => '', 'gender' => ''];
    $statusLabels = [
        'approved'          => ['label' => 'Disetujui', 'class' => 'badge-success'],
        'pending_desa'      => ['label' => 'Menunggu Desa', 'class' => 'badge-info'],
        'pending_kecamatan' => ['label' => 'Menunggu Kecamatan', 'class' => 'badge-info'],
        'pending_dispora'   => ['label' => 'Menunggu Dispora', 'class' => 'badge-warning'],
        'needs_revision'    => ['label' => 'Perlu Revisi', 'class' => 'badge-warning'],
        'rejected'          => ['label' => 'Ditolak', 'class' => 'badge-danger'],
        'draft'             => ['label' => 'Draft', 'class' => 'badge-neutral'],
    ];
@endphp

<div style="max-width: 1280px; margin: var(--space-8) auto; padding: 0 var(--space-4);" x-data="{ showAddYouth: {{ $errors->any() ? 'true' : 'false' }} }">
    <div style="margin-bottom: var(--space-4);">
        <a href="{{ route('dashboard.operator.index') }}" class="btn-back">
            <x-icon name="arrow-left" size="14" />
            <span>Kembali ke Dashboard Operator</span>
        </a>
    </div>

    <div class="profile-layout">
        <div>
            <x-role-sidebar />
        </div>

        <div style="min-width: 0;">
            {{-- Header & Tombol Cetak + Input Operator --}}
            <div style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: var(--space-4); margin-bottom: var(--space-6);">
                <div>
                    <nav aria-label="Breadcrumb" class="page-header__breadcrumb">
                        <a href="{{ route('dashboard.operator.index') }}">Dashboard</a> / <span>Data Pemuda Wilayah</span>
                    </nav>
                    <h1 class="text-h1" style="color: var(--color-heading); margin-bottom: var(--space-1);">
                        Data Pemuda Wilayah
                    </h1>
                    <p class="text-body" style="color: var(--color-ink-muted); margin: 0;">
                        Daftar pemuda pada wilayah tugas Anda, dilengkapi umur real-time, input lapangan, detail, dan ekspor PDF/Excel.
                    </p>
                </div>

                <div style="display: flex; gap: var(--space-2); flex-wrap: wrap;">
                    <button type="button" @click="showAddYouth = !showAddYouth" class="btn btn-accent btn-sm" style="display: inline-flex; align-items: center; gap: 0.35rem;">
                        <x-icon name="user-plus" size="15" />
                        <span x-text="showAddYouth ? 'Tutup Form Input' : 'Input Pemuda Lapangan'"></span>
                    </button>
                    <a href="{{ route('dashboard.operator.youth.export.all', array_merge(['format' => 'pdf'], request()->query())) }}" class="btn btn-primary btn-sm" style="display: inline-flex; align-items: center; gap: 0.35rem;">
                        <x-icon name="printer" size="15" />
                        <span>Cetak PDF</span>
                    </a>
                    <a href="{{ route('dashboard.operator.youth.export.all', array_merge(['format' => 'excel'], request()->query())) }}" class="btn btn-secondary btn-sm" style="display: inline-flex; align-items: center; gap: 0.35rem; border-color: #15803d; color: #15803d;">
                        <x-icon name="file-spreadsheet" size="15" />
                        <span>Unduh Excel</span>
                    </a>
                </div>
            </div>

            {{-- Form Assisted Registration (Input Pemuda oleh Operator) --}}
            <div x-show="showAddYouth" x-cloak class="card" style="margin-bottom: var(--space-6); border-top: 3px solid var(--color-accent-400);">
                <div class="card-header">
                    <div>
                        <h2 class="text-h3" style="margin: 0; color: var(--color-heading);">Input Data Pemuda Lapangan (Assisted Registration)</h2>
                        <span style="font-size: 0.8125rem; color: var(--color-ink-muted);">Pemuda yang diinput dapat mengklaim akunnya secara mandiri kapan saja melalui menu Klaim Akun Profil.</span>
                    </div>
                </div>
                <form method="POST" action="{{ route('dashboard.operator.youth.store') }}">
                    @csrf
                    <div class="card-body">
                        @if($errors->any())
                            <div role="alert" style="background: var(--color-danger-bg); border: 1px solid var(--color-danger-border); color: var(--color-danger-fg); padding: var(--space-3); border-radius: var(--radius-sm); margin-bottom: var(--space-4); font-size: 0.875rem;">
                                {{ $errors->first() }}
                            </div>
                        @endif
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 210px), 1fr)); gap: var(--space-4);">
                            <div class="form-group">
                                <label class="form-label">Nama Lengkap <span class="form-required">(wajib)</span></label>
                                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">NIK 16 Digit <span class="form-required">(wajib)</span></label>
                                <input type="text" name="nik" class="form-control" value="{{ old('nik') }}" required maxlength="16" pattern="\d{16}" inputmode="numeric" placeholder="1603xxxxxxxxxxxx">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Tanggal Lahir (16–30 Thn) <span class="form-required">(wajib)</span></label>
                                <input type="date" name="birth_date" class="form-control" value="{{ old('birth_date') }}" required max="{{ now()->subYears(16)->format('Y-m-d') }}" min="{{ now()->subYears(30)->format('Y-m-d') }}">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Tempat Lahir</label>
                                <input type="text" name="birth_place" class="form-control" value="{{ old('birth_place') }}" placeholder="Muara Enim">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Jenis Kelamin <span class="form-required">(wajib)</span></label>
                                <select name="gender" class="form-control" required>
                                    <option value="L" {{ old('gender') === 'L' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="P" {{ old('gender') === 'P' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>
                            @if(auth()->user()->user_type === 'operator_kecamatan' && $villages->count() > 0)
                                <div class="form-group">
                                    <label class="form-label">Desa / Kelurahan</label>
                                    <select name="village_id" class="form-control" required>
                                        @foreach($villages as $v)
                                            <option value="{{ $v->id }}">{{ $v->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif
                            <div class="form-group">
                                <label class="form-label">Pendidikan Terakhir</label>
                                <select name="education_level_id" class="form-control">
                                    <option value="">Pilih pendidikan...</option>
                                    @foreach($educationLevels as $ed)
                                        <option value="{{ $ed->id }}">{{ $ed->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">No. Telepon / WA</label>
                                <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx">
                            </div>
                        </div>
                    </div>
                    <div class="card-footer" style="display: flex; justify-content: flex-end; gap: var(--space-2);">
                        <button type="button" @click="showAddYouth = false" class="btn btn-secondary btn-sm">Batal</button>
                        <button type="submit" class="btn btn-primary btn-sm">Simpan Data Pemuda</button>
                    </div>
                </form>
            </div>

            {{-- Search & Filter --}}
            <div class="card" style="padding: var(--space-4); margin-bottom: var(--space-5);">
                <form method="GET" action="{{ route('dashboard.operator.youth') }}" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 170px), 1fr)); gap: var(--space-3); align-items: end;">
                    <div class="form-group">
                        <label class="form-label" style="font-size: 0.75rem;">Cari Nama / Sekolah / Desa</label>
                        <input type="text" name="q" value="{{ $filters['q'] }}" class="form-control" placeholder="Kata kunci..." style="min-height: 38px; font-size: 0.875rem;">
                    </div>
                    @if(auth()->user()->user_type === 'operator_kecamatan' && $villages->count() > 0)
                        <div class="form-group">
                            <label class="form-label" style="font-size: 0.75rem;">Kelurahan / Desa</label>
                            <select name="village_id" class="form-control" style="min-height: 38px; font-size: 0.875rem;">
                                <option value="">Semua Kelurahan / Desa</option>
                                @foreach($villages as $v)
                                    <option value="{{ $v->id }}" {{ (string) ($filters['village_id'] ?? '') === (string) $v->id ? 'selected' : '' }}>
                                        {{ ($v->type === 'kelurahan' ? 'Kel. ' : 'Desa ') . $v->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                    <div class="form-group">
                        <label class="form-label" style="font-size: 0.75rem;">Status</label>
                        <select name="status" class="form-control" style="min-height: 38px; font-size: 0.875rem;">
                            <option value="">Semua Status</option>
                            @foreach($statusLabels as $key => $info)
                                <option value="{{ $key }}" {{ $filters['status'] === $key ? 'selected' : '' }}>{{ $info['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label" style="font-size: 0.75rem;">Gender</label>
                        <select name="gender" class="form-control" style="min-height: 38px; font-size: 0.875rem;">
                            <option value="">Semua</option>
                            <option value="L" {{ $filters['gender'] === 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ $filters['gender'] === 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    <div style="display: flex; gap: 0.35rem;">
                        <button type="submit" class="btn btn-primary btn-sm" style="flex: 1; justify-content: center;">Cari</button>
                        @if($filters['q'] || !empty($filters['village_id']) || $filters['status'] || $filters['gender'])
                            <a href="{{ route('dashboard.operator.youth') }}" class="btn btn-secondary btn-sm">Reset</a>
                        @endif
                    </div>
                </form>
            </div>

            {{-- Tabel Pemuda Wilayah --}}
            <div class="card">
                <div class="table-wrap" style="border: none;">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nama Pemuda</th>
                                <th>NIK (Tersamar)</th>
                                <th>Umur Real-time</th>
                                <th>Desa / Kelurahan</th>
                                <th>Status</th>
                                <th style="text-align: right;">Aksi &amp; Cetak</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($youths as $y)
                                @php
                                    $ageYears = $y->birth_date ? $y->getAgeOn() : null;
                                    $stInfo = $statusLabels[$y->submission_status] ?? ['label' => $y->submission_status, 'class' => 'badge-neutral'];
                                @endphp
                                <tr>
                                    <td>
                                        <div style="font-weight: 600; color: var(--color-heading);">{{ $y->name }}</div>
                                        <div style="font-size: 0.75rem; color: var(--color-ink-muted);">{{ $y->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</div>
                                    </td>
                                    <td style="font-family: var(--font-mono); font-size: 0.8125rem;">{{ $y->masked_nik }}</td>
                                    <td style="white-space: nowrap;">
                                        <strong>{{ !is_null($ageYears) ? $ageYears . ' Tahun' : '—' }}</strong>
                                        <div style="font-size: 0.75rem; color: var(--color-ink-muted);">{{ $y->birth_date?->format('d M Y') ?? '—' }}</div>
                                    </td>
                                    <td>{{ $y->reportingVillage?->name ?? '—' }}</td>
                                    <td>
                                        <span class="badge {{ $stInfo['class'] }}" style="font-size: 0.75rem;">{{ $stInfo['label'] }}</span>
                                    </td>
                                    <td style="text-align: right; white-space: nowrap;">
                                        <div style="display: inline-flex; gap: 0.3rem;">
                                            <a href="{{ route('dashboard.operator.youth.show', $y) }}" class="btn btn-primary btn-sm">Detail</a>
                                            <a href="{{ route('dashboard.operator.youth.export.single', [$y, 'pdf']) }}" class="btn btn-secondary btn-sm">PDF</a>
                                            <a href="{{ route('dashboard.operator.youth.export.single', [$y, 'excel']) }}" class="btn btn-secondary btn-sm" style="color: #15803d;">Excel</a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" style="padding: var(--space-8); text-align: center; color: var(--color-ink-muted);">
                                        Belum ada data pemuda dalam wilayah ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if(method_exists($youths, 'hasPages') && $youths->hasPages())
                    <div style="padding: var(--space-4) var(--space-5); border-top: 1px solid var(--color-border);">
                        {{ $youths->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
