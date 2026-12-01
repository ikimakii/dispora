<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('account_actions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete()->comment('Akun pengguna sasaran');
            $table->string('action', 50)->comment('create, update, view_contact, update_contact, reset_access, suspend, activate, delete, reassign_scope');
            $table->foreignId('performed_by')->nullable()->constrained('users')->nullOnDelete()->comment('Administrator yang melakukan tindakan');
            $table->foreignId('support_request_id')->nullable()->constrained('support_requests')->nullOnDelete()->comment('Tiket bantuan terkait jika ada');
            $table->json('old_values')->nullable()->comment('Nilai lama yang tersamar');
            $table->json('new_values')->nullable()->comment('Nilai baru yang tersamar');
            $table->string('reason', 255)->comment('Alasan tindakan administratif');
            $table->timestamp('created_at')->useCurrent();

            $table->index(['user_id', 'created_at']);
            $table->index(['performed_by', 'created_at']);
            $table->index('action');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('account_actions');
    }
};

