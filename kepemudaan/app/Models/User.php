<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * Tipe pengguna yang valid.
     * Role tidak dapat dipilih sendiri (FR-02).
     */
    public const TYPES = [
        'admin_dispora',
        'verifikator_dispora',
        'operator_kecamatan',
        'operator_desa',
        'admin_okp',
        'pemuda',
        'pimpinan',
    ];

    public const DISPORA_TYPES = ['admin_dispora', 'verifikator_dispora', 'pimpinan'];
    public const OPERATOR_TYPES = ['operator_kecamatan', 'operator_desa'];

    protected $fillable = [
        'name',
        'username',
        'email',
        'phone',
        'password',
        'user_type',
        'account_status',
        'district_id',
        'village_id',
        'organization_id',
        'created_by',
        'assignment_letter_no',
        'assignment_start',
        'assignment_end',
        'password_reset_required',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'assignment_start' => 'date',
            'assignment_end' => 'date',
            'password_reset_required' => 'boolean',
            'password' => 'hashed',
        ];
    }

    // -------------------------------------------------------------------------
    // Relasi
    // -------------------------------------------------------------------------

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class, 'district_id');
    }

    public function village(): BelongsTo
    {
        return $this->belongsTo(Village::class, 'village_id');
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'organization_id');
    }

    public function youth(): HasOne
    {
        return $this->hasOne(Youth::class, 'user_id');
    }

    public function accountActions(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(AccountAction::class, 'user_id');
    }

    public function performedActions(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(AccountAction::class, 'performed_by');
    }

    // -------------------------------------------------------------------------
    // Helper Methods
    // -------------------------------------------------------------------------

    public function isDispora(): bool
    {
        return in_array($this->user_type, self::DISPORA_TYPES);
    }

    public function isOperator(): bool
    {
        return in_array($this->user_type, self::OPERATOR_TYPES);
    }

    public function isActive(): bool
    {
        return $this->account_status === 'active';
    }

    public function isSuspended(): bool
    {
        return $this->account_status === 'suspended';
    }

    /**
     * Kontak email tersamar default (AT-17, mis. a***@example.com).
     */
    public function getMaskedEmailAttribute(): string
    {
        if (empty($this->email)) {
            return '-';
        }
        $parts = explode('@', $this->email);
        $name = $parts[0];
        $domain = $parts[1] ?? '';
        $maskedName = substr($name, 0, 1) . '***' . (strlen($name) > 3 ? substr($name, -1) : '');
        return $maskedName . '@' . $domain;
    }

    /**
     * Kontak nomor telepon tersamar default (AT-17, mis. 0812••••789).
     */
    public function getMaskedPhoneAttribute(): string
    {
        if (empty($this->phone)) {
            return '-';
        }
        $len = strlen($this->phone);
        if ($len <= 4) {
            return '****';
        }
        return substr($this->phone, 0, 4) . '••••' . substr($this->phone, -3);
    }

    /**
     * Hitung jumlah administrator Dispora aktif saat ini (FR-16: minimal dua administrator).
     */
    public static function countActiveAdmins(): int
    {
        return self::where('user_type', 'admin_dispora')
            ->where('account_status', 'active')
            ->count();
    }

    /**
     * Validasi apakah akun ini dapat dinonaktifkan atau dihapus.
     * PRD FR-16: Administrator terakhir tidak dapat dinonaktifkan/dihapus sistem!
     */
    public function canBeSuspendedOrDeleted(): bool
    {
        if ($this->user_type === 'admin_dispora' && $this->account_status === 'active') {
            return self::countActiveAdmins() > 1;
        }
        return true;
    }

    /**
     * Mendapatkan scope wilayah pengguna untuk filter query.
     * Scope server-side (§5.2 — parameter dari klien BUKAN sumber otoritas).
     */
    public function getScopeFilter(): array
    {
        return match ($this->user_type) {
            'operator_desa'      => ['village_id' => $this->village_id],
            'operator_kecamatan' => ['district_id' => $this->district_id],
            'admin_okp'          => ['organization_id' => $this->organization_id],
            'pemuda'             => ['user_id' => $this->id],
            default              => [], // Dispora, Pimpinan: seluruh kabupaten
        };
    }
}
