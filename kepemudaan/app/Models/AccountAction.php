<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccountAction extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'action',
        'performed_by',
        'support_request_id',
        'old_values',
        'new_values',
        'reason',
        'created_at',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
        'created_at' => 'datetime',
    ];

    public const ACTIONS = [
        'create' => 'Tambah Akun Baru',
        'update' => 'Ubah Data Akun',
        'view_contact' => 'Tampilkan Kontak Akun',
        'update_contact' => 'Ubah Kontak Akun',
        'reset_access' => 'Reset Akses / Kata Sandi Sementara',
        'suspend' => 'Nonaktifkan Akun',
        'activate' => 'Aktifkan Akun',
        'delete' => 'Hapus Akun Login',
        'reassign_scope' => 'Alihkan Penugasan Wilayah',
    ];

    /**
     * Catat aksi administratif pengguna ke tabel account_actions dan audit_logs.
     */
    public static function record(array $data): self
    {
        $data['created_at'] = $data['created_at'] ?? now();

        $action = self::create($data);

        // Sinkronisasi ke AuditLog umum
        if (class_exists(AuditLog::class)) {
            AuditLog::create([
                'user_id' => $data['performed_by'] ?? null,
                'action' => 'account_' . ($data['action'] ?? 'action'),
                'subject_type' => User::class,
                'subject_id' => $data['user_id'] ?? null,
                'ip_address' => request()->ip(),
                'user_agent' => substr(request()->userAgent() ?? '', 0, 500),
                'context' => [
                    'account_action_id' => $action->id,
                    'action_type' => $data['action'] ?? null,
                    'reason' => $data['reason'] ?? null,
                    'support_request_id' => $data['support_request_id'] ?? null,
                ],
                'logged_at' => now(),
            ]);
        }

        return $action;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function performedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'performed_by');
    }

    public function supportRequest(): BelongsTo
    {
        return $this->belongsTo(SupportRequest::class, 'support_request_id');
    }
}

