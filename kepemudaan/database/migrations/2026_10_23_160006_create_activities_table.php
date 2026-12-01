<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel kegiatan/pelatihan dan partisipasi pemuda (FR-07).
 */
return new class extends Migration
{
    public function up(): void
    {
        // Instansi penyelenggara kegiatan
        Schema::create('agencies', function (Blueprint $table) {
            $table->id();
            $table->string('name', 200)->unique();
            $table->string('type', 100)->nullable()->comment('Misal: Dispora, OPD, Swasta, dll');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Jenis kegiatan (master)
        Schema::create('activity_types', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('category', 50)->nullable()
                ->comment('Misal: kewirausahaan, kepemimpinan, olahraga, seni');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Katalog kegiatan/pelatihan
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->string('name', 200);
            $table->foreignId('activity_type_id')->nullable()->constrained('activity_types')->nullOnDelete();
            $table->foreignId('agency_id')->nullable()->constrained('agencies')->nullOnDelete();
            $table->foreignId('organization_id')->nullable()->constrained('organizations')->nullOnDelete()
                ->comment('OKP penyelenggara jika ada');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('location', 200)->nullable();
            $table->text('description')->nullable();
            $table->enum('data_source', ['official', 'proposed'])->default('proposed')
                ->comment('proposed=usulan pemuda, official=resmi dari Dispora');
            $table->enum('verification_status', [
                'draft', 'pending_dispora', 'approved', 'rejected'
            ])->default('draft');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['verification_status', 'start_date']);
            $table->index('activity_type_id');
        });

        // Partisipasi pemuda di kegiatan (FR-07)
        Schema::create('participations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('youth_id')->constrained('youths')->cascadeOnDelete();
            $table->foreignId('activity_id')->constrained('activities')->cascadeOnDelete();
            $table->foreignId('evidence_document_id')->nullable()->constrained('documents')->nullOnDelete()
                ->comment('Sertifikat kegiatan (opsional, AT-10)');
            $table->enum('status', ['pending', 'verified', 'rejected'])->default('pending');
            $table->timestamps();

            // Satu pemuda hanya bisa ikut satu kegiatan sekali (FR-07)
            $table->unique(['youth_id', 'activity_id'], 'unique_youth_activity');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('participations');
        Schema::dropIfExists('activities');
        Schema::dropIfExists('activity_types');
        Schema::dropIfExists('agencies');
    }
};
