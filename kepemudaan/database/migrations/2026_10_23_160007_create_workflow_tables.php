<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel workflow: submissions, revisions, verification_actions.
 * Memastikan alur state machine desa→kecamatan→Dispora sesuai §8.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Tabel pengajuan utama (setiap objek yang perlu verifikasi)
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();

            // Polymorphic: Youth, Organization, Membership, dll
            $table->string('subject_type', 100)->comment('Model yang diajukan');
            $table->unsignedBigInteger('subject_id');
            $table->index(['subject_type', 'subject_id']);

            $table->string('submission_type', 50)->comment('Jenis pengajuan: registration, update, membership, activity');
            $table->unsignedInteger('version')->default(1)->comment('Versi pengajuan');

            // Payload perubahan (tanpa data sensitif, hanya referensi) (§9.1)
            $table->json('payload_summary')->nullable()
                ->comment('Ringkasan perubahan; BUKAN isi dokumen/NIK');

            // Status & stage
            $table->enum('status', [
                'draft',
                'pending_desa',
                'pending_kecamatan',
                'pending_dispora',
                'needs_revision',
                'rejected',
                'approved',
            ])->default('draft');
            $table->string('current_stage', 50)->nullable()
                ->comment('Stage saat ini: desa, kecamatan, dispora');

            // Pengajuan
            $table->foreignId('submitted_by')->constrained('users')->restrictOnDelete();
            $table->timestamp('submitted_at')->nullable();

            // Apakah ini pengganti submission sebelumnya (untuk koreksi)
            $table->foreignId('parent_submission_id')->nullable()->constrained('submissions')->nullOnDelete();

            // Pembatasan: satu submission aktif per objek+jenis (§8.5)
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index(['status', 'current_stage']);
            $table->index(['subject_type', 'subject_id', 'submission_type', 'is_active']);
        });

        // Aksi verifikasi per level (§8.1, FR-08)
        Schema::create('verification_actions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('submission_id')->constrained('submissions')->cascadeOnDelete();
            $table->enum('stage', ['desa', 'kecamatan', 'dispora', 'okp'])
                ->comment('Level yang melakukan tindakan');
            $table->enum('action', ['approve', 'return', 'reject'])
                ->comment('return=kembalikan dengan alasan, reject=tolak');
            $table->text('reason')->nullable()->comment('Wajib untuk return dan reject (FR-08)');
            $table->foreignId('actor_id')->constrained('users')->restrictOnDelete()
                ->comment('Petugas yang melakukan tindakan');
            $table->timestamp('acted_at');
            $table->timestamps();

            $table->index(['submission_id', 'stage']);
        });

        // Revisi payload untuk koreksi data yang sudah approved (§8.5)
        Schema::create('revisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('submission_id')->constrained('submissions')->cascadeOnDelete();
            $table->string('field_key', 100)->comment('Field yang direvisi');
            $table->text('old_value')->nullable()->comment('Nilai sebelumnya (referensi, bukan raw data sensitif)');
            $table->text('new_value')->nullable()->comment('Nilai baru yang diusulkan');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamps();
        });

        // Konfirmasi data tahunan (FR-09, BR-11)
        Schema::create('annual_confirmations', function (Blueprint $table) {
            $table->id();
            $table->morphs('confirmable'); // Youth atau Organization
            $table->year('year');
            $table->enum('confirmed_by_type', ['self', 'operator'])
                ->comment('Dikonfirmasi sendiri atau oleh operator');
            $table->foreignId('confirmed_by')->constrained('users')->restrictOnDelete();
            $table->timestamp('confirmed_at');
            $table->timestamps();

            $table->unique(['confirmable_type', 'confirmable_id', 'year']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('annual_confirmations');
        Schema::dropIfExists('revisions');
        Schema::dropIfExists('verification_actions');
        Schema::dropIfExists('submissions');
    }
};
