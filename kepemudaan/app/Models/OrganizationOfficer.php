<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrganizationOfficer extends Model
{
    protected $fillable = [
        'period_id', 'youth_id', 'name_snapshot', 'position',
        'data_source', 'is_outside_age_range',
    ];

    protected function casts(): array
    {
        return ['is_outside_age_range' => 'boolean'];
    }

    public function period(): BelongsTo
    {
        return $this->belongsTo(OrganizationPeriod::class, 'period_id');
    }

    public function youth(): BelongsTo
    {
        return $this->belongsTo(Youth::class, 'youth_id');
    }
}
