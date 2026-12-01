<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Document extends Model
{
    protected $fillable = [
        'owner_type', 'owner_id',
        'storage_key', 'original_name', 'document_type',
        'mime_type', 'file_size_bytes', 'checksum', 'document_year',
        'verification_status', 'verified_by', 'verified_at', 'retention_status',
        'uploaded_by',
    ];

    protected $hidden = [
        'storage_key', // Path file TIDAK pernah diekspos ke publik (§12.3)
    ];

    protected function casts(): array
    {
        return ['verified_at' => 'datetime'];
    }

    public function owner(): MorphTo
    {
        return $this->morphTo();
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    /**
     * Label dokumen untuk tampilan.
     */
    public function getTypeLabelAttribute(): string
    {
        return match ($this->document_type) {
            'ktp'               => 'KTP',
            'kk'                => 'Kartu Keluarga',
            'kia'               => 'KIA',
            'kartu_pelajar'     => 'Kartu Pelajar',
            'legalitas_okp'     => 'Dokumen Legalitas OKP',
            'sertifikat_kegiatan' => 'Sertifikat Kegiatan',
            'bukti_prestasi'    => 'Bukti Prestasi',
            default             => 'Dokumen Lainnya',
        };
    }
}
