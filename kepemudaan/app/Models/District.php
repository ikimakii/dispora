<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class District extends Model
{
    use HasFactory;

    protected $table = 'regions_districts';
    protected $fillable = ['code', 'name', 'is_active'];

    public function villages(): HasMany
    {
        return $this->hasMany(Village::class, 'district_id');
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'district_id');
    }
}
