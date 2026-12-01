<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel keanggotaan OKP, pengurus, dokumen, dan kegiatan.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Pengurus OKP per periode
        Schema::create('organization_officers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('period_id')->constrained('organization_periods')->cascadeOnDelete();
            $table->foreignId('youth_id')->nullable()->constrained('youths')->nullOnDelete()
                ->comment('Null jika pengurus belum terdaftar sebagai pemuda di sistem');
            $table->string('name_snapshot', 200)->comment('Snapshot nama saat dicatat (BR-07: historis)');
            $table->string('position', 100)->comment('Jabatan dalam organisasi');
            $table->enum('data_source', ['linked', 'manual'])->default('manual')
                ->comment('linked=dari profil pemuda, manual=diketik langsung');
            $table->boolean('is_outside_age_range')->default(false)
                ->comment('Flag untuk pengurus yang di luar usia 16-30 (D5, BR-10)');
            $table->timestamps();

            $table->index(['period_id', 'youth_id']);
        });

        // Keanggotaan pemuda di OKP (BR-07)
        Schema::create('memberships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('youth_id')->constrained('youths')->cascadeOnDelete();
            $table->foreignId('organization_id')->nullable()->constrained('organizations')->nullOnDelete()
                ->comment('Null jika OKP tidak terdaftar (diinput manual)');
            $table->string('proposed_org_name', 200)->nullable()
                ->comment('Nama OKP yang diusulkan jika tidak terdaftar (BR-07)');
            $table->string('position', 100)->nullable()->comment('Jabatan di OKP');
            $table->year('start_year');
            $table->year('end_year')->nullable()->comment('Null jika masih aktif');
            $table->boolean('is_current')->default(true);
            $table->enum('verification_status', [
                'draft', 'submitted', 'confirmed_by_org', 'pending_dispora', 'approved', 'needs_revision', 'rejected'
            ])->default('draft');
            $table->timestamps();

            // Cegah keanggotaan identik ganda (BR-07, BR-09)
            $table->unique(['youth_id', 'organization_id', 'start_year', 'position'], 'unique_membership');
            $table->index(['youth_id', 'is_current']);
            $table->index(['organization_id', 'verification_status']);
        });

        // Dokumen (private storage) — §12.3, BR-04
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->morphs('owner'); // owner_type + owner_id (Youth, Organization, dll)
            $table->string('storage_key', 500)->comment('Nama file acak di private storage; BUKAN path publik');
            $table->string('original_name', 255)->comment('Nama file asli (untuk tampilan saja)');
            $table->enum('document_type', [
                'ktp', 'kk', 'kia', 'kartu_pelajar',
                'legalitas_okp', 'sertifikat_kegiatan', 'bukti_prestasi', 'lainnya'
            ]);
            $table->string('mime_type', 100);
            $table->unsignedInteger('file_size_bytes');
            $table->string('checksum', 64)->nullable()->comment('SHA-256 checksum');
            $table->year('document_year')->nullable();
            $table->enum('verification_status', ['pending', 'verified', 'rejected'])->default('pending');
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->enum('retention_status', ['active', 'archived', 'pending_deletion'])->default('active');
            $table->foreignId('uploaded_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->index(['owner_type', 'owner_id', 'document_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
        Schema::dropIfExists('memberships');
        Schema::dropIfExists('organization_officers');
    }
};
