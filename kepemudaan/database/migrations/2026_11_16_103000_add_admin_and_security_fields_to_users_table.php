<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('assignment_letter_no', 100)->nullable()->after('scope_notes')
                ->comment('Nomor surat keputusan/penugasan operator (PRD v3 U1)');
            $table->date('assignment_start')->nullable()->after('assignment_letter_no')
                ->comment('Tanggal mulai masa penugasan');
            $table->date('assignment_end')->nullable()->after('assignment_start')
                ->comment('Tanggal berakhir masa penugasan');
            $table->boolean('password_reset_required')->default(false)->after('assignment_end')
                ->comment('Wajib mengganti kata sandi pada saat login pertama setelah reset (FR-16, AT-17)');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'assignment_letter_no',
                'assignment_start',
                'assignment_end',
                'password_reset_required',
            ]);
        });
    }
};

