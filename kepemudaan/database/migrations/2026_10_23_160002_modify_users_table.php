<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration untuk users (akun sistem).
 * CATATAN: NIK TIDAK disimpan di sini. NIK ada di tabel youths (terenkripsi).
 * Username tidak boleh mengekspos NIK (BR-03).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Hapus kolom default Laravel yang tidak sesuai PRD, tambah yang dibutuhkan
            // Tambah setelah kolom name
            $table->string('username', 50)->unique()->after('name')->comment('Username login, bukan NIK');
            $table->enum('account_status', ['pending', 'active', 'suspended'])->default('pending')->after('username');
            $table->enum('user_type', [
                'admin_dispora',
                'verifikator_dispora',
                'operator_kecamatan',
                'operator_desa',
                'admin_okp',
                'pemuda',
                'pimpinan',
            ])->after('account_status');

            // Scope FK - hanya satu yang aktif sesuai user_type
            $table->foreignId('district_id')->nullable()->constrained('regions_districts')->nullOnDelete()->after('user_type');
            $table->foreignId('village_id')->nullable()->constrained('regions_villages')->nullOnDelete()->after('district_id');
            $table->foreignId('organization_id')->nullable()->after('village_id'); // FK ke organizations (dibuat nanti)

            // Email/phone nullable (FR-04: operator boleh buat profil tanpa memaksa kontak)
            $table->string('email')->nullable()->change();
            $table->timestamp('email_verified_at')->nullable()->change();

            // Kontak opsional
            $table->string('phone', 20)->nullable()->after('email');

            // Aktivasi dan scope management
            $table->foreignId('created_by')->nullable()->after('phone')
                ->comment('Siapa yang membuat akun ini (admin)');
            $table->timestamp('last_login_at')->nullable()->after('created_by');
            $table->text('scope_notes')->nullable()->after('last_login_at')
                ->comment('Catatan perubahan penugasan');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'username', 'account_status', 'user_type',
                'district_id', 'village_id', 'organization_id',
                'phone', 'created_by', 'last_login_at', 'scope_notes',
            ]);
            $table->string('email')->nullable(false)->change();
        });
    }
};
