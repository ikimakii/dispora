<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * PRD v2.1 – §8.6: Tambah kolom state machine baru ke tabel activities.
 *
 * Tabel activities sebelumnya hanya punya `verification_status` (draft,
 * pending_dispora, approved, rejected). PRD v2.1 menambahkan state machine
 * yang lebih kaya dengan kolom `activity_status`:
 *
 *   proposed       → Kegiatan diusulkan oleh pemuda/OKP
 *   needs_revision → Dispora meminta perbaikan data
 *   rejected       → Dispora menolak kegiatan
 *   verified       → Dispora memverifikasi (sebelum official)
 *   official       → Kegiatan resmi diterima ke katalog Dispora
 *   cancelled      → Kegiatan dibatalkan sebelum/sesudah official
 *
 * SQLite tidak mendukung ALTER COLUMN pada enum yang sudah ada,
 * sehingga `activity_status` dibuat sebagai kolom baru (tidak mengubah
 * `verification_status` lama). Aplikasi harus bermigrasi membaca `activity_status`.
 *
 * Kolom tambahan:
 * - cancelled_at     : waktu pembatalan
 * - cancelled_reason : alasan pembatalan (teks bebas)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('activities', function (Blueprint $table) {
            // State machine baru untuk kegiatan (§8.6).
            // Menggantikan logika verification_status lama; kolom lama dipertahankan
            // untuk kompatibilitas mundur selama masa transisi.
            $table->enum('activity_status', [
                'proposed',       // Diusulkan, belum direview
                'needs_revision', // Dispora minta perbaikan
                'rejected',       // Ditolak Dispora
                'verified',       // Diverifikasi Dispora, siap dipromosikan ke official
                'official',       // Kegiatan resmi di katalog Dispora
                'cancelled',      // Dibatalkan (bisa dari state manapun)
            ])->default('proposed')
              ->after('verification_status')
              ->comment('State machine kegiatan v2 (§8.6); menggantikan verification_status lama');

            // Waktu kegiatan dibatalkan. Nullable karena hanya diisi saat activity_status = cancelled.
            $table->timestamp('cancelled_at')
                  ->nullable()
                  ->after('activity_status')
                  ->comment('Waktu kegiatan dibatalkan; NULL jika belum dibatalkan');

            // Alasan pembatalan kegiatan (wajib diisi saat activity_status = cancelled).
            $table->text('cancelled_reason')
                  ->nullable()
                  ->after('cancelled_at')
                  ->comment('Alasan pembatalan; harus diisi saat activity_status = cancelled');
        });
    }

    public function down(): void
    {
        Schema::table('activities', function (Blueprint $table) {
            $table->dropColumn(['activity_status', 'cancelled_at', 'cancelled_reason']);
        });
    }
};
