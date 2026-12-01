<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * PRD v2.1 – FR-17: Tambah kolom residency_status ke tabel youths.
 * Kolom ini melacak status kependudukan lokal pemuda sebelum/sesudah
 * klaim dan verifikasi oleh operator (FR-17.5, §9.1.3).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('youths', function (Blueprint $table) {
            // Status domisili/kependudukan pemuda.
            // pending_review  = belum dikaji (default untuk semua data lama & baru)
            // claimed_local   = pemuda mengklaim berdomisili lokal, belum diverifikasi
            // verified_local  = operator sudah memverifikasi keberadaan lokal pemuda
            // outside_region  = pemuda terkonfirmasi berada di luar wilayah
            $table->enum('residency_status', [
                'pending_review',
                'claimed_local',
                'verified_local',
                'outside_region',
            ])->default('pending_review')
              ->after('submission_status')
              ->comment('Status kependudukan lokal pemuda (FR-17)');

            // Waktu ketika residency_status berubah menjadi verified_local.
            // Nullable karena hanya diisi saat status mencapai verified_local (FR-17.5, §8.6).
            $table->timestamp('verified_local_at')
                  ->nullable()
                  ->after('residency_status')
                  ->comment('Kapan residency_status berubah menjadi verified_local (FR-17.5)');
        });
    }

    public function down(): void
    {
        Schema::table('youths', function (Blueprint $table) {
            $table->dropColumn(['residency_status', 'verified_local_at']);
        });
    }
};
