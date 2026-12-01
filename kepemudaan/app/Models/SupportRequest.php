<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;

class SupportRequest extends Model
{
    use HasFactory;

    public const STATUS_BARU = 'baru';
    public const STATUS_SEDANG_DIPROSES = 'sedang_diproses';
    public const STATUS_MENUNGGU_VERIFIKASI = 'menunggu_verifikasi';
    public const STATUS_SELESAI = 'selesai';
    public const STATUS_DITOLAK = 'ditolak';

    public const STATUSES = [
        self::STATUS_BARU => 'Baru',
        self::STATUS_SEDANG_DIPROSES => 'Sedang Diproses',
        self::STATUS_MENUNGGU_VERIFIKASI => 'Menunggu Verifikasi Identitas',
        self::STATUS_SELESAI => 'Selesai',
        self::STATUS_DITOLAK => 'Ditolak',
    ];

    public const ISSUE_TYPES = [
        'lupa_username' => 'Lupa Username Login',
        'lupa_kontak' => 'Lupa Email / Nomor HP',
        'ganti_kontak' => 'Perubahan Kontak Akun',
        'tidak_bisa_masuk' => 'Kendala Masuk / Akun Terkunci',
        'hapus_akun' => 'Permohonan Penghapusan Akun Login',
        'lainnya' => 'Kendala Lainnya',
    ];

    protected $fillable = [
        'ticket_code',
        'issue_type',
        'applicant_name',
        'region_or_organization',
        'contact_channel',
        'contact_value',
        'contact_fingerprint',
        'description',
        'status',
        'assigned_to',
        'identity_verified_by',
        'identity_verified_at',
        'verification_method',
        'internal_notes',
        'resolution_notes',
        'related_user_id',
        'resolved_at',
    ];

    protected $casts = [
        'identity_verified_at' => 'datetime',
        'resolved_at' => 'datetime',
    ];

    public function setContactValueAttribute($value): void
    {
        $this->attributes['contact_value'] = !empty($value) ? encrypt($value) : null;
        if (!empty($value)) {
            $this->attributes['contact_fingerprint'] = self::generateContactFingerprint($value);
        }
    }

    public function getContactValueAttribute($value): ?string
    {
        if (empty($value)) {
            return null;
        }

        $current = $value;
        // Dekripsi berlapis dengan batas aman (menangani enkripsi standard & encryptString bila pernah terenkripsi ganda)
        for ($i = 0; $i < 2; $i++) {
            $decoded = null;
            try {
                $decoded = decrypt($current);
            } catch (\Throwable $e) {
                try {
                    $decoded = Crypt::decryptString($current);
                } catch (\Throwable $e2) {
                    break;
                }
            }

            if (!is_string($decoded) || $decoded === $current) {
                break;
            }
            $current = $decoded;
        }

        return $current;
    }

    protected static function booted(): void
    {
        static::creating(function (SupportRequest $request) {
            if (empty($request->ticket_code)) {
                $request->ticket_code = self::generateTicketCode();
            }

            // Normalisasi & buat contact fingerprint (HMAC) jika belum ada
            if (!empty($request->contact_value) && empty($request->contact_fingerprint)) {
                $request->contact_fingerprint = self::generateContactFingerprint($request->contact_value);
            }

            // Masking NIK 16-digit bila pemohon tak sengaja menulis NIK dalam deskripsi
            if (!empty($request->description)) {
                $request->description = self::maskNikInText($request->description);
            }
        });

        static::updating(function (SupportRequest $request) {
            if ($request->isDirty('description')) {
                $request->description = self::maskNikInText($request->description);
            }
        });
    }

    /**
     * Generate kode tiket publik: HLP-YYYYMM-XXXXX (acak unik).
     */
    public static function generateTicketCode(): string
    {
        $prefix = 'HLP-' . date('Ym') . '-';
        do {
            $code = $prefix . strtoupper(Str::random(5));
        } while (self::where('ticket_code', $code)->exists());

        return $code;
    }

    /**
     * Generate HMAC fingerprint dari kontak pemohon untuk pencocokan status tiket.
     */
    public static function generateContactFingerprint(string $contact): string
    {
        $normalized = strtolower(trim($contact));
        return hash_hmac('sha256', $normalized, config('app.key'));
    }

    /**
     * Samarkan seluruh rangkaian 16 digit angka (potensi NIK) di dalam teks deskripsi (FR-17, BR-03).
     */
    public static function maskNikInText(string $text): string
    {
        return preg_replace_callback('/\b\d{16}\b/', function ($matches) {
            $nik = $matches[0];
            return substr($nik, 0, 4) . '********' . substr($nik, -4);
        }, $text);
    }

    /**
     * Dapatkan kontak pemohon dalam bentuk tersamar default (AT-17).
     */
    public function getMaskedContactAttribute(): string
    {
        $contact = $this->contact_value;
        if (empty($contact)) {
            return '-';
        }

        if ($this->contact_channel === 'email' || filter_var($contact, FILTER_VALIDATE_EMAIL)) {
            $parts = explode('@', $contact);
            $name = $parts[0];
            $domain = $parts[1] ?? '';
            $maskedName = substr($name, 0, 1) . '***' . (strlen($name) > 3 ? substr($name, -1) : '');
            return $maskedName . '@' . $domain;
        }

        // Phone / nomor HP
        $len = strlen($contact);
        if ($len <= 4) {
            return '****';
        }
        return substr($contact, 0, 4) . '••••' . substr($contact, -3);
    }

    // -------------------------------------------------------------------------
    // Relasi
    // -------------------------------------------------------------------------

    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function identityVerifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'identity_verified_by');
    }

    public function relatedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'related_user_id');
    }

    public function accountActions(): HasMany
    {
        return $this->hasMany(AccountAction::class, 'support_request_id');
    }
}

