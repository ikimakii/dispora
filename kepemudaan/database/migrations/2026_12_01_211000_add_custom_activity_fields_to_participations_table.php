<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Menambahkan dukungan input kegiatan manual (custom) dan status keikutsertaan
 * pada tabel participations untuk Langkah 5 Wizard Profil Pemuda (Organisasi & Kegiatan).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('participations', function (Blueprint $table) {
            $table->foreignId('activity_id')->nullable()->change();
            $table->string('custom_activity_name', 200)->nullable()->after('activity_id')
                ->comment('Nama kegiatan yang diinput manual jika tidak ada di daftar Dispora');
            $table->string('custom_organizer', 150)->nullable()->after('custom_activity_name')
                ->comment('Penyelenggara kegiatan manual (opsional)');
            $table->unsignedSmallInteger('activity_year')->nullable()->after('custom_organizer')
                ->comment('Tahun pelaksanaan kegiatan (opsional)');
            $table->string('participation_status', 30)->default('pernah_mengikuti')->after('activity_year')
                ->comment('Status keikutsertaan: pernah_mengikuti | sedang_mengikuti');
        });
    }

    public function down(): void
    {
        Schema::table('participations', function (Blueprint $table) {
            $table->dropColumn([
                'custom_activity_name',
                'custom_organizer',
                'activity_year',
                'participation_status',
            ]);
        });
    }
};

