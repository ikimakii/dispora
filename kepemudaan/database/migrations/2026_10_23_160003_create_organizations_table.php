<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel organizations — OKP (Organisasi Kepemudaan).
 * Dibuat sebelum FK di users untuk organization_id.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organizations', function (Blueprint $table) {
            $table->id();
            $table->string('name', 200);
            $table->string('type', 100)->nullable()->comment('Jenis/bidang OKP');
            $table->text('description')->nullable();

            // Alamat/kedudukan
            $table->foreignId('local_village_id')->nullable()
                ->constrained('regions_villages')->nullOnDelete()
                ->comment('Desa jika OKP dalam kabupaten');
            $table->text('outside_region_text')->nullable()
                ->comment('Alamat jika OKP luar kabupaten (bukan FK wilayah)');

            // Legalitas
            $table->string('legal_number', 100)->nullable()->comment('Nomor SK/legalitas');
            $table->date('legal_date')->nullable();
            $table->string('legal_document_path', 500)->nullable()->comment('Path dokumen legalitas (private)');

            // Status
            $table->enum('verification_status', [
                'draft', 'pending_dispora', 'needs_revision', 'rejected', 'approved'
            ])->default('draft');
            $table->boolean('is_operationally_active')->default(false)
                ->comment('Aktif/tidak aktif operasional (terpisah dari verifikasi)');
            $table->boolean('is_outside_region')->default(false)
                ->comment('OKP luar kabupaten Muara Enim');

            // Akun utama OKP
            $table->foreignId('primary_user_id')->nullable()->unique()
                ->constrained('users')->nullOnDelete()
                ->comment('Satu akun utama per OKP (BR-10)');

            // Audit trail
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->text('rejection_reason')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['verification_status', 'is_operationally_active']);
        });

        // Periode kepengurusan OKP
        Schema::create('organization_periods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained('organizations')->cascadeOnDelete();
            $table->string('label', 100)->comment('Misal: Periode 2024-2026');
            $table->year('start_year');
            $table->year('end_year')->nullable();
            $table->enum('status', ['active', 'ended'])->default('active');
            $table->timestamps();

            $table->index(['organization_id', 'status']);
        });

        // Laporan tahunan agregat OKP (bukan data individu)
        Schema::create('organization_annual_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained('organizations')->cascadeOnDelete();
            $table->year('year');
            $table->unsignedInteger('reported_members_total')->nullable()
                ->comment('Jumlah anggota dilaporkan organisasi — BUKAN jumlah individu unik');
            $table->unsignedInteger('reported_members_male')->nullable();
            $table->unsignedInteger('reported_members_female')->nullable();
            $table->timestamp('last_confirmed_at')->nullable();
            $table->foreignId('confirmed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['organization_id', 'year']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('organization_annual_reports');
        Schema::dropIfExists('organization_periods');
        Schema::dropIfExists('organizations');
    }
};
