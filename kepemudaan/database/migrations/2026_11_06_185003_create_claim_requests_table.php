<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * PRD v2.1 – FR-17.5: Tabel tiket klaim domisili (claim_requests).
 *
 * Ketika sistem mendeteksi bahwa pemuda memiliki NIK terdaftar tetapi
 * residency_status = pending_review atau outside_region, pemuda (atau operator)
 * dapat mengajukan "klaim lokal" melalui tabel ini.
 *
 * Constraint penting:
 * - Hanya satu tiket klaim aktif (status = pending) per youth_id.
 *   Implementasi: unique partial index di SQLite via raw SQL setelah create.
 *
 * FK nullable:
 * - requested_by  : null jika pemuda belum memiliki akun saat klaim diajukan
 * - document_id   : null jika dokumen pendukung belum diunggah
 * - reviewed_by   : null sebelum direview operator
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('claim_requests', function (Blueprint $table) {
            $table->id();

            // Profil pemuda yang diklaim.
            $table->foreignId('youth_id')
                  ->constrained('youths')
                  ->cascadeOnDelete()
                  ->comment('Profil pemuda yang diajukan klaimnya');

            // Akun yang mengajukan klaim.
            // Nullable jika pemuda belum memiliki akun saat klaim diajukan (FR-17.5).
            $table->foreignId('requested_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete()
                  ->comment('Akun pemohon; NULL jika pemuda belum punya akun saat pengajuan');

            // Status tiket klaim.
            // pending  = menunggu review operator
            // approved = operator menyetujui klaim → residency_status pemuda → verified_local
            // rejected = operator menolak klaim
            $table->enum('status', ['pending', 'approved', 'rejected'])
                  ->default('pending')
                  ->comment('Status tiket klaim: pending | approved | rejected');

            // Dokumen pendukung yang diunggah pemuda (mis. KTP, KK).
            // Nullable karena dokumen bisa diunggah setelah klaim dibuat.
            $table->foreignId('document_id')
                  ->nullable()
                  ->constrained('documents')
                  ->nullOnDelete()
                  ->comment('Dokumen pendukung klaim (mis. KTP/KK); nullable');

            // Catatan dari pemohon atau reviewer.
            $table->text('notes')
                  ->nullable()
                  ->comment('Catatan tambahan dari pemohon atau operator reviewer');

            // Operator yang mereview tiket ini.
            $table->foreignId('reviewed_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete()
                  ->comment('Operator yang mereview klaim; NULL sebelum direview');

            // Waktu review dilakukan.
            $table->timestamp('reviewed_at')
                  ->nullable()
                  ->comment('Waktu tiket direview (approved/rejected)');

            $table->timestamps();

            // Indeks performa
            $table->index(['youth_id', 'status'], 'idx_claim_youth_status');
            $table->index('status', 'idx_claim_status');
        });

        // Unique partial index: satu tiket klaim aktif (pending) per youth_id.
        // SQLite mendukung partial index dengan WHERE clause.
        // MySQL 8.0+ tidak mendukung partial unique index dengan WHERE clause secara langsung.
        if (config('database.default') === 'sqlite' || \Illuminate\Support\Facades\DB::getDriverName() === 'sqlite') {
            \Illuminate\Support\Facades\DB::statement(
                "CREATE UNIQUE INDEX IF NOT EXISTS uq_claim_requests_youth_pending
                 ON claim_requests (youth_id)
                 WHERE status = 'pending'"
            );
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('claim_requests');
    }
};
