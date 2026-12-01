<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class YouthAchievement extends Model
{
    protected $fillable = ['youth_id', 'title', 'level', 'year', 'description'];

    public function youth(): BelongsTo
    {
        return $this->belongsTo(Youth::class);
    }
}
