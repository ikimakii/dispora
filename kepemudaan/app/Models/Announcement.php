<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Announcement extends Model
{
    protected $fillable = [
        'title', 'content', 'show_as_modal', 'show_as_banner',
        'publish_at', 'expire_at', 'is_active', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'show_as_modal' => 'boolean',
            'show_as_banner'=> 'boolean',
            'is_active'     => 'boolean',
            'publish_at'    => 'datetime',
            'expire_at'     => 'datetime',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(fn($q) => $q->whereNull('publish_at')->orWhere('publish_at', '<=', now()))
            ->where(fn($q) => $q->whereNull('expire_at')->orWhere('expire_at', '>', now()));
    }
}
