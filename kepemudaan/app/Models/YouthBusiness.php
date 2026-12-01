<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class YouthBusiness extends Model
{
    protected $fillable = ['youth_id', 'business_name', 'type', 'description', 'established_year'];

    public function youth(): BelongsTo
    {
        return $this->belongsTo(Youth::class);
    }
}
