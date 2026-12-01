<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel youths — profil pemuda.
 * NIK disimpan terenkripsi; nik_fingerprint (HMAC) untuk deteksi duplikat (BR-03).
 * Umur TIDAK disimpan sebagai angka statis — selalu dihitung dari birth_date (BR-01, BR-02).
 */
return new class extends Migration
{
    public function up(): void
    {
        // Tabel minat (master)
        Schema::create('interests', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('category', 50)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Tabel tingkat pendidikan (master)
        Schema::create('education_levels', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
        });

        // Tabel utama pemuda
        Schema::create('youths', function (Blueprint $table) {
            $table->id();

            // Akun login (nullable — operator dapat membuat profil tanpa akun) (FR-04)
            $table->foreignId('user_id')->nullable()->unique()
                ->constrained('users')->nullOnDelete()
                ->comment('Akun login pemuda; NULL jika diinput operator tanpa akun');

            // Identitas — NIK terenkripsi (BR-03)
            $table->string('name', 200)->comment('Nama lengkap');
            $table->text('encrypted_nik')->comment('NIK 16 digit, dienkripsi AES-256');
            $table->string('nik_fingerprint', 64)->unique()
                ->comment('HMAC-SHA256 atas NIK ternormalisasi, untuk deteksi duplikat');
            $table->date('birth_date')->comment('Tanggal lahir; umur dihitung dari ini, bukan NIK');
            $table->string('birth_place', 100)->nullable();
            $table->enum('gender', ['L', 'P'])->comment('L=Laki-laki, P=Perempuan');

            // Wilayah (BR-06)
            $table->foreignId('identity_village_id')->nullable()
                ->constrained('regions_villages')->nullOnDelete()
                ->comment('Desa sesuai KTP/KK');
            $table->text('identity_address')->nullable()->comment('Alamat sesuai KTP/KK');
            $table->foreignId('domicile_village_id')->nullable()
                ->constrained('regions_villages')->nullOnDelete()
                ->comment('Desa domisili aktual (bisa beda dari KTP)');
            $table->text('domicile_address')->nullable();
            $table->foreignId('reporting_village_id')->nullable()
                ->constrained('regions_villages')->nullOnDelete()
                ->comment('Desa pelaporan yang telah diverifikasi untuk statistik (BR-06)');

            // Pendidikan (BR-05)
            $table->foreignId('education_level_id')->nullable()
                ->constrained('education_levels')->nullOnDelete();
            $table->string('school_name', 200)->nullable();
            $table->enum('student_status', ['sekolah', 'kuliah', 'tidak'])->nullable();
            $table->enum('employment_status', ['bekerja', 'wirausaha', 'tidak_bekerja', 'pelajar'])->nullable();

            // Status pembaruan (BR-11)
            $table->year('data_year')->nullable()->comment('Tahun data ini valid');
            $table->timestamp('last_confirmed_at')->nullable()->comment('Kapan pemuda mengkonfirmasi data masih valid');

            // Status sistem (BR-02)
            $table->enum('submission_status', [
                'draft',
                'pending_desa',
                'pending_kecamatan',
                'pending_dispora',
                'needs_revision',
                'rejected',
                'approved',
            ])->default('draft');

            // Usia: age_status dihitung, bukan disimpan (BR-02)
            // approved_at digunakan untuk menentukan kapan data resmi mulai berlaku
            $table->timestamp('approved_at')->nullable();
            $table->text('revision_reason')->nullable()->comment('Alasan dikembalikan/ditolak');

            // Operator yang membuat (jika bukan self-register)
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();

            // Kontak opsional (BR-05)
            $table->string('phone', 20)->nullable();
            $table->string('email', 150)->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Indeks performa (§12.5)
            $table->index(['reporting_village_id', 'submission_status']);
            $table->index(['submission_status', 'approved_at']);
            $table->index('birth_date');
        });

        // Minat pemuda (many-to-many)
        Schema::create('youth_interests', function (Blueprint $table) {
            $table->foreignId('youth_id')->constrained('youths')->cascadeOnDelete();
            $table->foreignId('interest_id')->constrained('interests')->cascadeOnDelete();
            $table->primary(['youth_id', 'interest_id']);
        });

        // Prestasi pemuda (opsional, BR-05)
        Schema::create('youth_achievements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('youth_id')->constrained('youths')->cascadeOnDelete();
            $table->string('title', 200);
            $table->string('level', 50)->nullable()->comment('Tingkat: desa, kecamatan, kabupaten, provinsi, nasional, internasional');
            $table->year('year')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // Usaha pemuda (opsional, BR-05)
        Schema::create('youth_businesses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('youth_id')->constrained('youths')->cascadeOnDelete();
            $table->string('business_name', 200);
            $table->string('type', 100)->nullable();
            $table->text('description')->nullable();
            $table->year('established_year')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('youth_businesses');
        Schema::dropIfExists('youth_achievements');
        Schema::dropIfExists('youth_interests');
        Schema::dropIfExists('youths');
        Schema::dropIfExists('education_levels');
        Schema::dropIfExists('interests');
    }
};
