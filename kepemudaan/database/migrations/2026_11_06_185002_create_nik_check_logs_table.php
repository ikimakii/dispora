<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * PRD v2.1 – FR-17 §9.1.3: Tabel log pemeriksaan NIK (nik_check_logs).
 *
 * Tabel ini mencatat setiap percobaan pengecekan NIK tanpa menyimpan
 * NIK mentah. Semua nilai sensitif di-hash sebelum disimpan:
 * - nik_fingerprint_hash : HMAC-SHA256 atas NIK ternormalisasi
 * - ip_hash              : SHA-256 atas IP address pemohon
 * - user_agent_hash      : SHA-256 atas User-Agent (opsional)
 *
 * Data di-prune otomatis setelah 90 hari (index created_at membantu query prune).
 * Tabel ini TIDAK memiliki timestamps karena hanya ada created_at (append-only log).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nik_check_logs', function (Blueprint $table) {
            $table->id();

            // Hash fingerprint NIK (HMAC-SHA256), BUKAN NIK asli (FR-17, §9.1.3).
            // Panjang 64 karakter sesuai output hex SHA-256.
            $table->string('nik_fingerprint_hash', 64)
                  ->comment('HMAC-SHA256 atas NIK ternormalisasi; bukan NIK asli (FR-17, §9.1.3)');

            // Hasil pengecekan NIK sesuai status FR-17.3:
            // Contoh nilai: not_found, found_unverified, found_verified, duplicate_flag, rate_limited, dll.
            $table->string('result_status', 50)
                  ->comment('Status hasil pengecekan sesuai FR-17.3 (mis. not_found, found_verified)');

            // Hash IP address pemohon (SHA-256), untuk rate-limiting dan audit.
            $table->string('ip_hash', 64)
                  ->comment('SHA-256 atas IP address pemohon; bukan IP asli');

            // Hash User-Agent pemohon (SHA-256), opsional.
            // Nullable karena UA bisa kosong atau tidak dikirim.
            $table->string('user_agent_hash', 64)
                  ->nullable()
                  ->comment('SHA-256 atas User-Agent; nullable jika UA tidak tersedia');

            // Hanya created_at (log append-only, tidak diperbarui).
            $table->timestamp('created_at')
                  ->useCurrent()
                  ->comment('Waktu log dibuat; digunakan untuk prune 90 hari');

            // ── Indeks ──────────────────────────────────────────────────────────
            // Untuk query "berapa kali NIK ini dicek?" (rate-limiting FR-17.3)
            $table->index('nik_fingerprint_hash', 'idx_nik_check_fingerprint');
            // Untuk query "berapa kali IP ini mencek?" (rate-limiting per-IP)
            $table->index('ip_hash', 'idx_nik_check_ip');
            // Untuk job prune data > 90 hari (§9.1.3)
            $table->index('created_at', 'idx_nik_check_created');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nik_check_logs');
    }
};
