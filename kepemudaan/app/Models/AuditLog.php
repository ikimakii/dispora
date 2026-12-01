<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * AuditLog — FR-14.
 * PENTING: tidak menyimpan isi identitas, NIK, atau dokumen.
 * Hanya metadata: siapa, apa, kapan, konteks apa.
 */
class AuditLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id', 'action', 'subject_type', 'subject_id',
        'ip_address', 'user_agent', 'context', 'logged_at',
    ];

    protected function casts(): array
    {
        return [
            'context'   => 'array',
            'logged_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Whitelist kunci konteks yang diizinkan (PRD v2.1 Lampiran D).
     * Dilarang: NIK, nama, tanggal lahir, alamat, isi file, token, password.
     */
    public const CONTEXT_WHITELIST = [
        'old_status',
        'new_status',
        'reason_code',
        'nik_check_result',
        'old_user_id',
        'new_user_id',
        'field_changed',
        'scope',
        'rejection_count',
        'attempt_count',
        'actor_role',
        'ip_hash',
        'ua_hash',
    ];

    /**
     * Catat audit secara statik.
     * NIK dan konten dokumen TIDAK boleh masuk context (FR-14, Lampiran D).
     */
    public static function record(
        string $action,
        ?int $userId = null,
        ?string $subjectType = null,
        ?int $subjectId = null,
        array $context = []
    ): void {
        static::recordWithReturn($action, $userId, $subjectType, $subjectId, $context);
    }

    /**
     * Catat audit dan kembalikan instance model (Lampiran D).
     */
    public static function recordWithReturn(
        string $action,
        ?int $userId = null,
        ?string $subjectType = null,
        ?int $subjectId = null,
        array $context = []
    ): self {
        // Filter context hanya pada whitelist aman (Lampiran D)
        $sanitizedContext = array_intersect_key($context, array_flip(self::CONTEXT_WHITELIST));

        return static::create([
            'user_id'      => $userId ?? auth()->id(),
            'action'       => $action,
            'subject_type' => $subjectType,
            'subject_id'   => $subjectId,
            'ip_address'   => request()->ip(),
            'user_agent'   => substr(request()->userAgent() ?? '', 0, 500),
            'context'      => $sanitizedContext,
            'logged_at'    => now(),
        ]);
    }

    /**
     * Method pembantu static log(array $data) (Lampiran D & FR-14).
     */
    public static function log(array $data): self
    {
        $action = $data['action'] ?? 'unknown';
        $userId = $data['user_id'] ?? $data['actor_user_id'] ?? auth()->id();
        $subjectType = $data['subject_type'] ?? null;
        $subjectId = $data['subject_id'] ?? null;
        $context = $data['context'] ?? [];

        foreach (self::CONTEXT_WHITELIST as $key) {
            if (isset($data[$key])) {
                $context[$key] = $data[$key];
            }
        }

        return static::recordWithReturn($action, $userId, $subjectType, $subjectId, $context);
    }
}
