<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model Activity — Kegiatan kepemudaan.
 *
 * State machine activity_status (§8.6):
 *   proposed → needs_revision → rejected
 *           ↘ verified → official
 *   official → cancelled
 *
 * CATATAN: field `verification_status` lama digantikan secara semantik oleh
 * `activity_status`. Kolom `verification_status` dipertahankan untuk
 * kompatibilitas skema existing hingga migrasi dilakukan.
 */
class Activity extends Model
{
    // State machine constants (§8.6)
    const STATUS_PROPOSED       = 'proposed';
    const STATUS_NEEDS_REVISION = 'needs_revision';
    const STATUS_REJECTED       = 'rejected';
    const STATUS_VERIFIED       = 'verified';
    const STATUS_OFFICIAL       = 'official';
    const STATUS_CANCELLED      = 'cancelled';

    protected $fillable = [
        'name', 'activity_type_id', 'agency_id', 'organization_id',
        'start_date', 'end_date', 'location', 'description',
        'data_source', 'verification_status', 'activity_status', 'created_by',
        'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'start_date'   => 'date',
            'end_date'     => 'date',
            'cancelled_at' => 'datetime',
        ];
    }

    // -------------------------------------------------------------------------
    // Relasi
    // -------------------------------------------------------------------------

    public function activityType(): BelongsTo
    {
        return $this->belongsTo(ActivityType::class, 'activity_type_id');
    }

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class, 'agency_id');
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'organization_id');
    }

    public function participations(): HasMany
    {
        return $this->hasMany(Participation::class, 'activity_id');
    }

    // -------------------------------------------------------------------------
    // Business Logic Helpers
    // -------------------------------------------------------------------------

    /**
     * Apakah kegiatan sudah berstatus official (resmi diakui).
     * Menggantikan logika lama yang mengecek data_source + verification_status.
     */
    public function isOfficial(): bool
    {
        return $this->activity_status === self::STATUS_OFFICIAL;
    }

    public function isCancelled(): bool
    {
        return $this->activity_status === self::STATUS_CANCELLED;
    }

    // -------------------------------------------------------------------------
    // Scopes
    // -------------------------------------------------------------------------

    /**
     * Hanya kegiatan berstatus official (§8.6).
     */
    public function scopeOfficial(Builder $query): Builder
    {
        return $query->where('activity_status', self::STATUS_OFFICIAL);
    }

    /**
     * Hanya kegiatan yang belum dibatalkan (cancelled_at IS NULL).
     */
    public function scopeNotCancelled(Builder $query): Builder
    {
        return $query->whereNull('cancelled_at');
    }

    /**
     * Scope untuk statistik — hanya official yang masuk (PRD v2.1 §statistik).
     */
    public function scopeForStatistics(Builder $query): Builder
    {
        return $query->where('activity_status', self::STATUS_OFFICIAL);
    }
}
