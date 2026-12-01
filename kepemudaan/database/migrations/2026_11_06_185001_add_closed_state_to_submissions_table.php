<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * PRD v2.1 – FR-08 §8.5: Tambah kolom ke tabel submissions.
 *
 * Perubahan:
 * 1. Kolom `status_v2` (enum baru) menggantikan logika enum lama dengan
 *    tambahan state `closed`. SQLite tidak mendukung ALTER COLUMN pada enum,
 *    sehingga enum baru dibuat sebagai kolom terpisah. Aplikasi harus membaca
 *    `status_v2` untuk logika baru; `status` lama tetap ada untuk kompatibilitas.
 *
 * 2. `rejection_count` – jumlah penolakan; digunakan untuk menerapkan batas
 *    30 hari pengajuan ulang setelah 3x penolakan (FR-08).
 *
 * 3. `closed_at` – timestamp kapan submission ditutup secara permanen (state closed).
 *
 * Catatan desain: `closed` berarti submission ditutup paksa oleh admin/sistem
 * (berbeda dengan `rejected` yang masih bisa diajukan ulang).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            // Enum status baru dengan tambahan state 'closed'.
            // Kolom terpisah karena SQLite tidak mendukung ALTER COLUMN pada enum.
            // Nilai default 'draft' sama dengan kolom `status` lama.
            $table->enum('status_v2', [
                'draft',
                'pending_desa',
                'pending_kecamatan',
                'pending_dispora',
                'needs_revision',
                'rejected',
                'closed',    // State baru: submission ditutup permanen (FR-08)
                'approved',
            ])->default('draft')
              ->after('status')
              ->comment('Status submission v2 (tambahan state closed); menggantikan kolom status lama');

            // Jumlah penolakan kumulatif pada submission ini.
            // Digunakan untuk menerapkan penalti 30 hari pengajuan ulang (FR-08).
            $table->unsignedInteger('rejection_count')
                  ->default(0)
                  ->after('status_v2')
                  ->comment('Jumlah penolakan; >=3 → wajib tunggu 30 hari sebelum resubmit (FR-08)');

            // Waktu submission ditutup secara permanen (state closed).
            // Nullable karena hanya diisi saat status_v2 = closed.
            $table->timestamp('closed_at')
                  ->nullable()
                  ->after('rejection_count')
                  ->comment('Kapan submission ditutup permanen (state closed)');
        });
    }

    public function down(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            $table->dropColumn(['status_v2', 'rejection_count', 'closed_at']);
        });
    }
};
