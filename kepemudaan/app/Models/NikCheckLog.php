<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

/**
 * Model NikCheckLog — Log pemeriksaan NIK publik (BR-03).
 *
 * ATURAN KETAT:
 * - NIK asli TIDAK PERNAH masuk ke tabel ini
 * - Hanya fingerprint hash (HMAC-SHA256) dan IP hash (SHA-256) yang disimpan
 * - Digunakan untuk rate limiting dan audit trail publik
 */
class NikCheckLog extends Model
{
    // Hanya created_at, tidak ada updated_at
    const UPDATED_AT = null;

    protected $fillable = [
        'nik_fingerprint_hash',
        'result_status',
        'ip_hash',
        'user_agent_hash',
    ];

    // -------------------------------------------------------------------------
    // Scopes
    // -------------------------------------------------------------------------

    /**
     * Filter berdasarkan IP hash tertentu.
     */
    public function scopeForIpHash(Builder $query, string $ipHash): Builder
    {
        return $query->where('ip_hash', $ipHash);
    }

    /**
     * Filter dalam N menit terakhir.
     */
    public function scopeInLastMinutes(Builder $query, int $minutes): Builder
    {
        return $query->where('created_at', '>=', now()->subMinutes($minutes));
    }

    // -------------------------------------------------------------------------
    // Static helpers
    // -------------------------------------------------------------------------

    /**
     * Hitung berapa kali IP tertentu melakukan pengecekan dalam N menit terakhir.
     */
    public static function countRecentByIp(string $ipHash, int $minutes): int
    {
        return static::forIpHash($ipHash)
            ->inLastMinutes($minutes)
            ->count();
    }

    /**
     * Hitung berapa kali NIK hash tertentu dicek dalam N menit terakhir.
     */
    public static function countRecentByNikHash(string $nikHash, int $minutes): int
    {
        return static::where('nik_fingerprint_hash', $nikHash)
            ->inLastMinutes($minutes)
            ->count();
    }
}
