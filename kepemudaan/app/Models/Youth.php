<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

/**
 * Model Youth — Profil Pemuda.
 *
 * PENTING:
 * - NIK TIDAK pernah diekspor ke URL, log, atau response publik (BR-03)
 * - Umur SELALU dihitung dari birth_date, tidak disimpan statis (BR-01, BR-02)
 * - age_status dihitung secara real-time
 */
class Youth extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'name',
        'encrypted_nik',
        'nik_fingerprint',
        'birth_date',
        'birth_place',
        'gender',
        'identity_village_id',
        'identity_address',
        'domicile_village_id',
        'domicile_address',
        'reporting_village_id',
        'education_level_id',
        'school_name',
        'student_status',
        'employment_status',
        'data_year',
        'last_confirmed_at',
        'submission_status',
        'approved_at',
        'revision_reason',
        'created_by',
        'approved_by',
        'phone',
        'email',
        'residency_status',
        'verified_local_at',
    ];

    protected $hidden = [
        'encrypted_nik',   // NIK tidak pernah di-expose langsung
        'nik_fingerprint', // fingerprint juga internal saja
    ];

    protected function casts(): array
    {
        return [
            'birth_date'        => 'date',
            'approved_at'       => 'datetime',
            'last_confirmed_at' => 'datetime',
            'verified_local_at' => 'datetime',
        ];
    }

    // -------------------------------------------------------------------------
    // Accessor: Umur (dihitung real-time, BR-01)
    // -------------------------------------------------------------------------

    /**
     * Hitung umur pada tanggal tertentu (default: hari ini).
     * Umur tidak disimpan sebagai angka statis (BR-01).
     */
    public function getAgeOn(?Carbon $date = null): int
    {
        $date = $date ?? now();
        return $this->birth_date->diffInYears($date);
    }

    /**
     * Apakah pemuda memenuhi syarat usia pada tanggal tertentu (BR-01).
     * 16 ≤ usia < 31
     */
    public function isAgeEligibleOn(?Carbon $date = null): bool
    {
        $age = $this->getAgeOn($date);
        return $age >= 16 && $age < 31;
    }

    /**
     * Status usia: eligible atau archived_age (BR-02).
     */
    public function getAgeStatusAttribute(): string
    {
        return $this->isAgeEligibleOn() ? 'eligible' : 'archived_age';
    }

    /**
     * NIK tersamar untuk tampilan (AT-13, DESIGN §7.4).
     * Format: 1604••••••••0001
     */
    public function getMaskedNikAttribute(): string
    {
        $nik = app(\App\Services\NikService::class)->decrypt($this->encrypted_nik);
        if (strlen($nik) === 16) {
            return substr($nik, 0, 4) . str_repeat('*', 8) . substr($nik, 12, 4);
        }
        return str_repeat('*', 16);
    }

    // -------------------------------------------------------------------------
    // Relasi
    // -------------------------------------------------------------------------

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function identityVillage(): BelongsTo
    {
        return $this->belongsTo(Village::class, 'identity_village_id');
    }

    public function domicileVillage(): BelongsTo
    {
        return $this->belongsTo(Village::class, 'domicile_village_id');
    }

    public function reportingVillage(): BelongsTo
    {
        return $this->belongsTo(Village::class, 'reporting_village_id');
    }

    public function educationLevel(): BelongsTo
    {
        return $this->belongsTo(EducationLevel::class, 'education_level_id');
    }

    public function interests(): BelongsToMany
    {
        return $this->belongsToMany(Interest::class, 'youth_interests');
    }

    public function memberships(): HasMany
    {
        return $this->hasMany(Membership::class, 'youth_id');
    }

    public function participations(): HasMany
    {
        return $this->hasMany(Participation::class, 'youth_id');
    }

    public function documents(): MorphMany
    {
        return $this->morphMany(Document::class, 'owner');
    }

    public function achievements(): HasMany
    {
        return $this->hasMany(YouthAchievement::class, 'youth_id');
    }

    public function businesses(): HasMany
    {
        return $this->hasMany(YouthBusiness::class, 'youth_id');
    }

    public function submissions(): MorphMany
    {
        return $this->morphMany(Submission::class, 'subject');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // -------------------------------------------------------------------------
    // Scopes
    // -------------------------------------------------------------------------

    /**
     * Hanya pemuda yang sudah disetujui.
     */
    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('submission_status', 'approved');
    }

    /**
     * Hanya pemuda dengan status residency verified_local.
     * (PRD v2.1 §residency)
     */
    public function scopeVerifiedLocal(Builder $query): Builder
    {
        return $query->where('residency_status', 'verified_local');
    }

    /**
     * Hanya pemuda yang memenuhi syarat usia pada tanggal tertentu (AT-01).
     */
    public function scopeAgeEligible(Builder $query, ?Carbon $date = null): Builder
    {
        $date = $date ?? now();
        // Usia >= 16: birth_date <= $date - 16 tahun
        $maxBirthDate = $date->copy()->subYears(16);
        // Usia < 31: birth_date > $date - 31 tahun (lahir setelah batas bawah)
        $minBirthDate = $date->copy()->subYears(31)->addDay();
        return $query->whereBetween('birth_date', [$minBirthDate, $maxBirthDate]);
    }

    /**
     * Filter berdasarkan scope wilayah (AT-04).
     */
    public function scopeInVillage(Builder $query, int $villageId): Builder
    {
        return $query->where('reporting_village_id', $villageId);
    }

    public function scopeInDistrict(Builder $query, int $districtId): Builder
    {
        return $query->whereHas('reportingVillage', fn($q) => $q->where('district_id', $districtId));
    }

    // -------------------------------------------------------------------------
    // Static Statistics
    // -------------------------------------------------------------------------

    /**
     * Hitung pemuda yang masuk statistik utama dashboard:
     * approved + verified_local + age eligible pada tanggal tertentu.
     * (PRD v2.1 §dashboard)
     */
    public static function countActiveStatistic(?Carbon $date = null): int
    {
        $date = $date ?? now();
        return static::query()
            ->approved()
            ->verifiedLocal()
            ->ageEligible($date)
            ->count();
    }

    // -------------------------------------------------------------------------
    // Business Logic Helpers
    // -------------------------------------------------------------------------

    public function isApproved(): bool
    {
        return $this->submission_status === 'approved';
    }

    public function isPending(): bool
    {
        return in_array($this->submission_status, [
            'pending_desa', 'pending_kecamatan', 'pending_dispora'
        ]);
    }

    public function needsUpdate(?int $year = null): bool
    {
        $year = $year ?? now()->year;
        return $this->data_year !== $year && (!$this->last_confirmed_at || $this->last_confirmed_at->year < $year);
    }

    /**
     * Apakah pemuda sudah pernah mengajukan Formulir Profil Pemuda awal.
     * Setelah diajukan pertama kali, pemuda tidak diarahkan kembali ke wizard awal
     * melainkan mengelola data melalui Dashboard dan halaman Edit per kategori.
     */
    public function hasCompletedInitialSubmission(): bool
    {
        if ($this->submission_status && $this->submission_status !== 'draft') {
            return true;
        }

        return $this->submissions()
            ->where('status', '!=', Submission::STATUS_DRAFT)
            ->exists();
    }

    /**
     * Hitung persentase kelengkapan profil secara aktual dari kolom wajib di database.
     * Status verifikasi (pending / dikembalikan / ditolak / disetujui) TIDAK mengurangi persentase.
     *
     * @return array{percentage: int, filled: int, total: int, missing: array<int, string>}
     */
    public function calculateProfileCompleteness(): array
    {
        $checks = [
            'Nama lengkap'                                    => !empty($this->name),
            'NIK 16 digit'                                    => !empty($this->encrypted_nik),
            'Tanggal lahir'                                   => !empty($this->birth_date),
            'Jenis kelamin'                                   => !empty($this->gender),
            'Kecamatan & Kelurahan/Desa KTP'                  => !empty($this->identity_village_id),
            'Pendidikan terakhir'                             => !empty($this->education_level_id),
            'Bukti identitas (KTP/KK/KIA/Kartu Pelajar)'      => $this->documents()
                ->whereIn('document_type', ['ktp', 'kk', 'kia', 'kartu_pelajar'])
                ->exists(),
        ];

        $total   = count($checks);
        $filled  = 0;
        $missing = [];

        foreach ($checks as $label => $ok) {
            if ($ok) {
                $filled++;
            } else {
                $missing[] = $label;
            }
        }

        $percentage = $total > 0 ? (int) round(($filled / $total) * 100) : 0;

        return [
            'percentage' => $percentage,
            'filled'     => $filled,
            'total'      => $total,
            'missing'    => $missing,
        ];
    }
}
