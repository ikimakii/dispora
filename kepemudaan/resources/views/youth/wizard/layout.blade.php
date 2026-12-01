@extends('layouts.app')

@section('title', 'Profil Pemuda — Langkah ' . $step . ' dari 6')

@section('content')
<div style="max-width:820px;margin:0 auto;padding:var(--space-8) var(--space-4);">

    {{-- Tombol Kembali --}}
    <div style="margin-bottom: var(--space-4);">
        <a href="{{ route('dashboard') }}" class="btn-back">
            <x-icon name="arrow-left" size="14" />
            <span>Kembali ke Dashboard</span>
        </a>
    </div>

    {{-- Breadcrumb --}}
    <nav aria-label="Jejak navigasi" style="margin-bottom:var(--space-4);">
        <ol class="page-header__breadcrumb" style="list-style:none;padding:0;margin:0;">
            <li><a href="{{ route('youth.status') }}">Status Pengajuan</a></li>
            <li aria-hidden="true">/</li>
            <li aria-current="page">Formulir Profil</li>
        </ol>
    </nav>

    {{-- Judul --}}
    <h1 class="text-h1" style="color:var(--color-brand-900);margin-bottom:var(--space-6)">
        Profil Pemuda
    </h1>

    {{-- Penunjuk langkah (6 Langkah Terstruktur) --}}
    @php
        $steps = [
            1 => 'Identitas',
            2 => 'Wilayah & Dokumen',
            3 => 'Pendidikan & Minat',
            4 => 'Prestasi',
            5 => 'Organisasi & Kegiatan',
            6 => 'Review & Kirim',
        ];
    @endphp

    <div aria-label="Kemajuan pengisian formulir" style="margin-bottom:var(--space-6);">
        {{-- Teks progres untuk semua ukuran layar --}}
        <p class="text-body-sm" style="color:var(--color-ink-muted);margin-bottom:var(--space-2);">
            Langkah {{ $step }} dari {{ count($steps) }}: <strong>{{ $steps[$step] }}</strong>
        </p>

        {{-- Progress bar --}}
        <div class="wizard-progress-bar" aria-hidden="true">
            <div class="wizard-progress-bar__fill" style="width:{{ (($step - 1) / (count($steps) - 1)) * 100 }}%"></div>
        </div>

        {{-- Step indicators (tersembunyi di layar kecil kecuali yang aktif) --}}
        <div class="wizard-steps" role="list" aria-label="Langkah formulir" style="margin-top:var(--space-3);padding-bottom:var(--space-1);">
            @foreach($steps as $n => $label)
                @php
                    $state = $n < $step ? 'done' : ($n === $step ? 'active' : '');
                @endphp
                <a href="{{ route('youth.profile.step', ['step' => $n]) }}"
                   class="wizard-step {{ $state }}"
                   role="listitem"
                   style="text-decoration:none;"
                   @if($n === $step) aria-current="step" @endif>
                    <div class="wizard-step__indicator" aria-hidden="true">
                        @if($n < $step)
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
                        @else
                            {{ $n }}
                        @endif
                    </div>
                    <span class="wizard-step__label">{{ $label }}</span>
                </a>
                @if(!$loop->last)
                    <div class="wizard-connector {{ $n < $step ? 'done' : '' }}" aria-hidden="true"></div>
                @endif
            @endforeach
        </div>
    </div>

    {{-- Kotak revisi (bila needs_revision) --}}
    @if(isset($revision_reason) && $revision_reason)
        <div role="alert" style="background:var(--color-warning-bg);border:1px solid #e0c070;border-left:4px solid var(--color-warning-fg);border-radius:var(--radius-sm);padding:var(--space-4);margin-bottom:var(--space-6);">
            <div style="display:flex;gap:var(--space-3);color:var(--color-warning-fg);">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:2px" aria-hidden="true">
                    <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                    <line x1="12" y1="9" x2="12" y2="13"/>
                    <line x1="12" y1="17" x2="12.01" y2="17"/>
                </svg>
                <div>
                    <p style="font-weight:600;margin-bottom:var(--space-1);">Pengajuan perlu diperbaiki</p>
                    <p class="text-body-sm">{{ $revision_reason }}</p>
                </div>
            </div>
        </div>
    @endif

    {{-- Flash: draft tersimpan --}}
    @if(session('draft_saved'))
        <div role="status" style="display:flex;align-items:center;gap:var(--space-2);background:var(--color-success-bg);color:var(--color-success-fg);border-radius:var(--radius-sm);padding:var(--space-2) var(--space-4);margin-bottom:var(--space-4);font-size:.875rem;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
            {{ session('draft_saved') }}
        </div>
    @endif

    {{-- Error ringkasan --}}
    @if($errors->any())
        <div role="alert" aria-live="polite" style="background:var(--color-danger-bg);border:1px solid #f0b8b9;border-radius:var(--radius-sm);padding:var(--space-3) var(--space-4);margin-bottom:var(--space-4);">
            <p style="color:var(--color-danger-fg);font-weight:600;margin-bottom:var(--space-2);font-size:.9375rem;">Terdapat kesalahan pada isian berikut:</p>
            <ul style="color:var(--color-danger-fg);font-size:.875rem;list-style:disc;padding-left:1.25rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Konten langkah --}}
    <div class="card">
        @yield('step-content')
    </div>

</div>
@endsection
