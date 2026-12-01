<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VerificationAction extends Model
{
    protected $fillable = [
        'submission_id', 'stage', 'action', 'reason', 'actor_id', 'acted_at',
    ];

    protected function casts(): array
    {
        return ['acted_at' => 'datetime'];
    }

    public function submission(): BelongsTo
    {
        return $this->belongsTo(Submission::class);
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    public function getActionLabelAttribute(): string
    {
        return match ($this->action) {
            'approve' => 'Disetujui',
            'return'  => 'Dikembalikan',
            'reject'  => 'Ditolak',
            default   => $this->action,
        };
    }
}
