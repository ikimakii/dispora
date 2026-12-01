<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel pendukung: pengumuman, audit log, laporan, snapshot.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Pengumuman (FR-12)
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->string('title', 200);
            $table->text('content')->comment('Konten aman (sanitized HTML atau teks)');
            $table->boolean('show_as_modal')->default(false)
                ->comment('Tampil sebagai modal (tidak berulang dalam sesi)');
            $table->boolean('show_as_banner')->default(true)
                ->comment('Tampil sebagai banner yang bisa ditutup');
            $table->timestamp('publish_at')->nullable()->comment('Jadwal tayang');
            $table->timestamp('expire_at')->nullable()->comment('Kapan selesai tayang');
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->index(['is_active', 'publish_at', 'expire_at']);
        });

        // Audit log (FR-14) — TANPA isi identitas/dokumen
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 100)->comment('input, update, submit, approve, reject, access_document, generate_pdf, dll');
            $table->string('subject_type', 100)->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->json('context')->nullable()
                ->comment('Metadata konteks (bukan isi NIK/dokumen): misal field yang berubah, scope, dll');
            $table->timestamp('logged_at');

            $table->index(['user_id', 'logged_at']);
            $table->index(['subject_type', 'subject_id']);
            $table->index('action');
        });

        // Laporan yang sudah dijalankan (FR-11)
        Schema::create('report_runs', function (Blueprint $table) {
            $table->id();
            $table->string('report_code', 50)->unique()->comment('Kode laporan unik');
            $table->string('report_type', 100)->comment('Jenis laporan: pemuda_wilayah, okp_profil, kegiatan, dll');
            $table->json('filters')->nullable()->comment('Kriteria filter yang digunakan');
            $table->string('scope_description', 200)->nullable();
            $table->timestamp('reference_date')->nullable()->comment('Tanggal acuan statistik');
            $table->string('period_label', 100)->nullable();
            $table->string('storage_key', 500)->nullable()->comment('Path file PDF (private storage)');
            $table->enum('status', ['pending', 'processing', 'done', 'failed'])->default('pending');
            $table->foreignId('generated_by')->constrained('users')->restrictOnDelete();
            $table->timestamp('generated_at')->nullable();
            $table->timestamps();
        });

        // Snapshot rekap tahunan (§10 — laporan historis dapat direproduksi)
        Schema::create('annual_snapshots', function (Blueprint $table) {
            $table->id();
            $table->year('year');
            $table->string('scope_type', 50)->comment('kabupaten, kecamatan, desa');
            $table->unsignedBigInteger('scope_id')->nullable()->comment('ID wilayah; null untuk kabupaten');
            $table->timestamp('cutoff_at')->comment('Waktu cut-off resmi snapshot');
            $table->json('definition')->comment('Definisi dan kriteria yang digunakan');
            $table->json('aggregates')->comment('Hasil agregat (jumlah, gender, usia, dll)');
            $table->string('data_version', 20)->nullable()->comment('Versi sumber data');
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->unique(['year', 'scope_type', 'scope_id', 'cutoff_at']);
        });

        // FK untuk organization_id di users (dibuat setelah organizations ada)
        Schema::table('users', function (Blueprint $table) {
            $table->foreign('organization_id')->references('id')->on('organizations')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['organization_id']);
        });
        Schema::dropIfExists('annual_snapshots');
        Schema::dropIfExists('report_runs');
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('announcements');
    }
};
