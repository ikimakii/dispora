<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrganizationAnnualReport extends Model
{
    protected $fillable = [
        'organization_id', 'year',
        'reported_members_total', 'reported_members_male', 'reported_members_female',
        'last_confirmed_at', 'confirmed_by',
    ];

    protected function casts(): array
    {
        return ['last_confirmed_at' => 'datetime'];
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function confirmedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }
}
