<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Kecamatan (22 kecamatan Muara Enim - daftar resmi diisi setelah sumber resmi tersedia)
        Schema::create('regions_districts', function (Blueprint $table) {
            $table->id();
            $table->string('code', 10)->unique()->comment('Kode Kemendagri');
            $table->string('name', 100);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Desa/Kelurahan
        Schema::create('regions_villages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('district_id')->constrained('regions_districts')->restrictOnDelete();
            $table->string('code', 15)->unique()->comment('Kode Kemendagri');
            $table->string('name', 100);
            $table->enum('type', ['desa', 'kelurahan'])->default('desa');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('regions_villages');
        Schema::dropIfExists('regions_districts');
    }
};
