<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('support_requests', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_code', 32)->unique()->comment('Kode tiket publik unik (mis. HLP-202611-0001)');
            $table->string('issue_type', 50)->comment('lupa_username, lupa_kontak, ganti_kontak, tidak_bisa_masuk, hapus_akun, lainnya');
            $table->string('applicant_name', 150)->comment('Nama pemohon bantuan');
            $table->string('region_or_organization', 255)->nullable()->comment('Wilayah asal atau organisasi');
            $table->string('contact_channel', 20)->default('email')->comment('email atau phone');
            $table->text('contact_value')->comment('Nilai kontak terenkripsi');
            $table->string('contact_fingerprint', 64)->index()->comment('HMAC hash untuk verifikasi status tiket aman');
            $table->text('description')->comment('Deskripsi kendala, NIK otomatis disamarkan jika ditulis');
            $table->string('status', 30)->default('baru')->comment('baru, sedang_diproses, menunggu_verifikasi, selesai, ditolak');
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete()->comment('Petugas penangan');
            $table->foreignId('identity_verified_by')->nullable()->constrained('users')->nullOnDelete()->comment('Petugas verifikasi identitas pemohon');
            $table->timestamp('identity_verified_at')->nullable()->comment('Waktu verifikasi identitas pemohon');
            $table->string('verification_method', 150)->nullable()->comment('Metode verifikasi: panggilan telepon, tatap muka, berkas resmi');
            $table->text('internal_notes')->nullable()->comment('Catatan internal petugas (privat)');
            $table->text('resolution_notes')->nullable()->comment('Keterangan penyelesaian atau penolakan (tampak publik)');
            $table->foreignId('related_user_id')->nullable()->constrained('users')->nullOnDelete()->comment('Akun pengguna terkait jika ditemukan');
            $table->timestamp('resolved_at')->nullable()->comment('Waktu penutupan tiket');
            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index(['assigned_to', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('support_requests');
    }
};

