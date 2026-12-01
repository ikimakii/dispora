<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Membership extends Model
{
    protected $fillable = [
        'youth_id', 'organization_id', 'proposed_org_name',
        'position', 'start_year', 'end_year', 'is_current', 'verification_status',
    ];

    protected function casts(): array
    {
        return ['is_current' => 'boolean'];
    }

    public function youth(): BelongsTo
    {
        return $this->belongsTo(Youth::class);
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function getOrgDisplayNameAttribute(): string
    {
        return $this->organization?->name ?? $this->proposed_org_name ?? 'Organisasi tidak diketahui';
    }

    public function isProposedOrg(): bool
    {
        return is_null($this->organization_id) && !is_null($this->proposed_org_name);
    }
}
