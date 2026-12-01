<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Village extends Model
{
    use HasFactory;

    protected $table = 'regions_villages';
    protected $fillable = ['district_id', 'code', 'name', 'type', 'is_active'];

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class, 'district_id');
    }

    public function youthsByIdentity(): HasMany
    {
        return $this->hasMany(Youth::class, 'identity_village_id');
    }

    public function youthsByReporting(): HasMany
    {
        return $this->hasMany(Youth::class, 'reporting_village_id');
    }
}
