@extends('youth.wizard.layout')

@section('step-content')
<form method="POST" action="{{ route('youth.profile.save', ['step' => 3]) }}" data-no-confirm novalidate>
    @csrf
    <div class="card-header">
        <h2 class="text-h3">Langkah 3: Pendidikan & Minat</h2>
    </div>
    <div class="card-body" style="display:flex;flex-direction:column;gap:var(--space-5);">

        {{-- Pendidikan Terakhir --}}
        <div class="form-group">
            <label for="education_level_id" class="form-label">
                Pendidikan Terakhir
                <span class="form-required">(wajib)</span>
            </label>
            <select
                id="education_level_id"
                name="education_level_id"
                class="form-control {{ $errors->has('education_level_id') ? 'is-invalid' : '' }}"
                required
            >
                <option value="">— Pilih Pendidikan —</option>
                @foreach($education_levels as $edu)
                    <option value="{{ $edu->id }}" {{ old('education_level_id', $staged['education_level_id'] ?? $youth?->education_level_id) == $edu->id ? 'selected' : '' }}>
                        {{ $edu->name }}
                    </option>
                @endforeach
            </select>
            @error('education_level_id')
                <div class="form-error" role="alert">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/></svg>
                    {{ $message }}
                </div>
            @enderror
        </div>

        {{-- Nama Sekolah/Kampus --}}
        <div class="form-group">
            <label for="school_name" class="form-label">
                Nama Sekolah / Perguruan Tinggi
                <span class="form-required" style="color:var(--color-ink-muted)">(opsional)</span>
            </label>
            <input
                type="text"
                id="school_name"
                name="school_name"
                class="form-control"
                value="{{ old('school_name', $staged['school_name'] ?? $youth?->school_name) }}"
                maxlength="200"
            >
        </div>

        {{-- Status Sekolah/Kuliah --}}
        <div class="form-group">
            <fieldset style="border:none;padding:0;margin:0;">
                <legend class="form-label">
                    Status Pendidikan Saat Ini
                    <span class="form-required" style="color:var(--color-ink-muted)">(opsional)</span>
                </legend>
                <div style="display:flex;flex-wrap:wrap;gap:var(--space-4);margin-top:var(--space-2);">
                    @foreach([
                        'sekolah' => 'Masih sekolah',
                        'kuliah'  => 'Masih kuliah',
                        'tidak'   => 'Tidak sedang sekolah/kuliah',
                    ] as $val => $label)
                        <label style="display:flex;align-items:center;gap:var(--space-2);cursor:pointer;font-size:.9375rem;">
                            <input type="radio" name="student_status" value="{{ $val }}"
                                {{ old('student_status', $staged['student_status'] ?? $youth?->student_status) === $val ? 'checked' : '' }}
                                style="width:18px;height:18px;accent-color:var(--color-brand-700);">
                            {{ $label }}
                        </label>
                    @endforeach
                </div>
            </fieldset>
        </div>

        {{-- Status Pekerjaan --}}
        <div class="form-group">
            <fieldset style="border:none;padding:0;margin:0;">
                <legend class="form-label">
                    Status Pekerjaan
                    <span class="form-required" style="color:var(--color-ink-muted)">(opsional)</span>
                </legend>
                <div style="display:flex;flex-wrap:wrap;gap:var(--space-4);margin-top:var(--space-2);">
                    @foreach([
                        'bekerja'       => 'Bekerja',
                        'wirausaha'     => 'Wirausaha',
                        'tidak_bekerja' => 'Tidak bekerja',
                        'pelajar'       => 'Pelajar/Mahasiswa',
                    ] as $val => $label)
                        <label style="display:flex;align-items:center;gap:var(--space-2);cursor:pointer;font-size:.9375rem;">
                            <input type="radio" name="employment_status" value="{{ $val }}"
                                {{ old('employment_status', $staged['employment_status'] ?? $youth?->employment_status) === $val ? 'checked' : '' }}
                                style="width:18px;height:18px;accent-color:var(--color-brand-700);">
                            {{ $label }}
                        </label>
                    @endforeach
                </div>
            </fieldset>
        </div>

        {{-- Minat/Bidang --}}
        @if($interests->count() > 0)
        <div class="form-group">
            <fieldset style="border:none;padding:0;margin:0;">
                <legend class="form-label">
                    Bidang Minat
                    <span class="form-required" style="color:var(--color-ink-muted)">(opsional, pilih yang sesuai)</span>
                </legend>
                <div style="display:flex;flex-wrap:wrap;gap:var(--space-2);margin-top:var(--space-2);">
                    @foreach($interests as $interest)
                        <label style="display:flex;align-items:center;gap:var(--space-2);background:var(--color-surface-muted);padding:var(--space-2) var(--space-3);border-radius:var(--radius-full);cursor:pointer;font-size:.875rem;border:1.5px solid transparent;transition:border-color 150ms,background 150ms;"
                            :class="checked ? 'border-brand-700' : ''">
                            <input
                                type="checkbox"
                                name="interests[]"
                                value="{{ $interest->id }}"
                                {{ $selected_interests->contains($interest->id) || in_array($interest->id, old('interests', [])) ? 'checked' : '' }}
                                style="width:16px;height:16px;accent-color:var(--color-brand-700);"
                            >
                            {{ $interest->name }}
                        </label>
                    @endforeach
                </div>
            </fieldset>
        </div>
        @endif

    </div>
    <div class="card-footer" style="display:flex;align-items:center;justify-content:space-between;gap:var(--space-3);flex-wrap:wrap;">
        <a href="{{ route('youth.profile.step', ['step' => 2]) }}" class="btn btn-secondary">
            ← Kembali
        </a>
        <div style="display:flex;align-items:center;gap:var(--space-3);">
            <span class="text-caption" style="color:var(--color-ink-muted);">Penyimpanan akhir dilakukan di Langkah 6</span>
            <button type="submit" class="btn btn-primary">
                Lanjut ke Prestasi →
            </button>
        </div>
    </div>
</form>
@endsection
