<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model ClaimRequest — Pengajuan klaim akun pemuda.
 *
 * Digunakan ketika pemuda ingin mengklaim profil yang sudah diinput operator
 * (profil dengan user_id null) ke akun mereka sendiri.
 */
class ClaimRequest extends Model
{
    protected $fillable = [
        'youth_id',
        'requested_by',
        'status',
        'document_id',
        'notes',
        'reviewed_by',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
        ];
    }

    // -------------------------------------------------------------------------
    // Relasi
    // -------------------------------------------------------------------------

    /**
     * Profil pemuda yang diklaim.
     */
    public function youth(): BelongsTo
    {
        return $this->belongsTo(Youth::class, 'youth_id');
    }

    /**
     * User yang mengajukan klaim.
     */
    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    /**
     * User (operator/admin) yang meninjau klaim.
     */
    public function reviewedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * Dokumen pendukung klaim (KTP/KK).
     */
    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class, 'document_id');
    }

    // -------------------------------------------------------------------------
    // Scopes
    // -------------------------------------------------------------------------

    /**
     * Hanya klaim yang masih menunggu review.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'pending');
    }
}
