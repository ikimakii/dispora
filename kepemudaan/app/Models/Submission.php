<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Submission extends Model
{
    // Status constants
    const STATUS_DRAFT             = 'draft';
    const STATUS_PENDING_DESA      = 'pending_desa';
    const STATUS_PENDING_KECAMATAN = 'pending_kecamatan';
    const STATUS_PENDING_DISPORA   = 'pending_dispora';
    const STATUS_NEEDS_REVISION    = 'needs_revision';
    const STATUS_REJECTED          = 'rejected';
    const STATUS_APPROVED          = 'approved';
    const STATUS_CLOSED            = 'closed';

    protected $fillable = [
        'subject_type', 'subject_id', 'submission_type', 'version',
        'payload_summary', 'status', 'status_v2', 'rejection_count', 'closed_at',
        'current_stage', 'submitted_by', 'submitted_at', 'parent_submission_id', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'payload_summary' => 'array',
            'submitted_at'    => 'datetime',
            'closed_at'       => 'datetime',
            'is_active'       => 'boolean',
            'rejection_count' => 'integer',
        ];
    }

    public function subject()
    {
        return $this->morphTo('subject', 'subject_type', 'subject_id');
    }

    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function verificationActions(): HasMany
    {
        return $this->hasMany(VerificationAction::class, 'submission_id');
    }

    public function revisions(): HasMany
    {
        return $this->hasMany(Revision::class, 'submission_id');
    }

    public function lastAction(): BelongsTo
    {
        // Mengambil aksi verifikasi terbaru
        return $this->hasOne(VerificationAction::class, 'submission_id')->latestOfMany('acted_at');
    }

    public function isEditable(): bool
    {
        return in_array($this->status, ['draft', 'needs_revision']);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'draft'              => 'Draft',
            'pending_desa'       => 'Menunggu pemeriksaan Operator Kelurahan/Desa',
            'pending_kecamatan'  => 'Menunggu pemeriksaan Operator Kecamatan',
            'pending_dispora'    => 'Menunggu pemeriksaan Dispora',
            'needs_revision'     => 'Perlu perbaikan',
            'rejected'           => 'Ditolak',
            'approved'           => 'Disetujui',
            'closed'             => 'Ditutup',
            default              => $this->status,
        };
    }

    // -------------------------------------------------------------------------
    // Scopes
    // -------------------------------------------------------------------------

    /**
     * Hanya submission yang aktif (is_active = true).
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    // -------------------------------------------------------------------------
    // Business Logic
    // -------------------------------------------------------------------------

    /**
     * Cek apakah batas penolakan telah tercapai dalam 30 hari terakhir.
     * Jika rejection_count >= 1 dalam 30 hari untuk subject yang sama,
     * submission baru tidak bisa dibuat kecuali ADMIN_DISPORA membuka blokir
     * dengan mengubah status ke 'closed'.
     * (PRD v2.1 §rejection-limit)
     */
    public function isRejectionLimitReached(): bool
    {
        return static::query()
            ->where('subject_type', $this->subject_type)
            ->where('subject_id', $this->subject_id)
            ->where('status', self::STATUS_REJECTED)
            ->where('submitted_at', '>=', now()->subDays(30))
            ->exists();
    }
}
