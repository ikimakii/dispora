<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportRun extends Model
{
    protected $fillable = [
        'report_code', 'report_type', 'filters', 'scope_description',
        'reference_date', 'period_label', 'storage_key', 'status',
        'generated_by', 'generated_at',
    ];

    protected function casts(): array
    {
        return [
            'filters'        => 'array',
            'reference_date' => 'datetime',
            'generated_at'   => 'datetime',
        ];
    }

    public function generator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'generated_by');
    }
}
