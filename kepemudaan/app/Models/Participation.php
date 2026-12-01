<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Participation extends Model
{
    public const PARTICIPATION_STATUSES = [
        'sedang_mengikuti' => 'Sedang Aktif / Mengikuti',
        'pernah_mengikuti' => 'Pernah Mengikuti',
    ];

    protected $fillable = [
        'youth_id',
        'activity_id',
        'custom_activity_name',
        'custom_organizer',
        'activity_year',
        'participation_status',
        'evidence_document_id',
        'status',
    ];

    public function youth(): BelongsTo
    {
        return $this->belongsTo(Youth::class);
    }

    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class);
    }

    public function evidenceDocument(): BelongsTo
    {
        return $this->belongsTo(Document::class, 'evidence_document_id');
    }

    public function getActivityDisplayNameAttribute(): string
    {
        return $this->activity?->name ?? $this->custom_activity_name ?? 'Kegiatan Pemuda';
    }

    public function isCustomActivity(): bool
    {
        return is_null($this->activity_id) && !is_null($this->custom_activity_name);
    }

    public function getParticipationStatusLabelAttribute(): string
    {
        return self::PARTICIPATION_STATUSES[$this->participation_status] ?? 'Pernah Mengikuti';
    }
}
