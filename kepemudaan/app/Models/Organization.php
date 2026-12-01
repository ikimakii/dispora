<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Organization extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name', 'type', 'description',
        'local_village_id', 'outside_region_text',
        'legal_number', 'legal_date', 'legal_document_path',
        'verification_status', 'is_operationally_active', 'is_outside_region',
        'primary_user_id', 'created_by', 'verified_by', 'verified_at', 'rejection_reason',
    ];

    protected function casts(): array
    {
        return [
            'legal_date'              => 'date',
            'verified_at'             => 'datetime',
            'is_operationally_active' => 'boolean',
            'is_outside_region'       => 'boolean',
        ];
    }

    public function localVillage(): BelongsTo
    {
        return $this->belongsTo(Village::class, 'local_village_id');
    }

    public function primaryUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'primary_user_id');
    }

    public function periods(): HasMany
    {
        return $this->hasMany(OrganizationPeriod::class, 'organization_id');
    }

    public function activePeriod(): HasOne
    {
        return $this->hasOne(OrganizationPeriod::class, 'organization_id')
                    ->where('status', 'active')
                    ->latestOfMany('start_year');
    }

    public function memberships(): HasMany
    {
        return $this->hasMany(Membership::class, 'organization_id');
    }

    public function annualReports(): HasMany
    {
        return $this->hasMany(OrganizationAnnualReport::class, 'organization_id');
    }

    public function isApproved(): bool
    {
        return $this->verification_status === 'approved';
    }

    /**
     * Rotasi akun utama OKP (PRD v2.1 §6.2, BR-10).
     * Hanya boleh dilakukan oleh Admin Dispora.
     * Tercatat di audit_logs dengan action = org_primary_user_rotated.
     *
     * @param int $newUserId
     * @param int $actorUserId
     * @param string $reasonCode
     * @throws \DomainException
     */
    public function rotatePrimaryUser(int $newUserId, int $actorUserId, string $reasonCode): void
    {
        $actor = User::findOrFail($actorUserId);
        if ($actor->user_type !== 'admin_dispora') {
            throw new \DomainException('Hanya Admin Dispora yang berhak melakukan rotasi primary_user_id OKP (§6.2).');
        }

        $newUser = User::findOrFail($newUserId);
        if ($newUser->user_type !== 'admin_okp') {
            throw new \DomainException('User tujuan harus memiliki tipe admin_okp.');
        }

        $oldUserId = $this->primary_user_id;

        $this->update(['primary_user_id' => $newUserId]);

        AuditLog::log([
            'actor_user_id' => $actorUserId,
            'actor_role'    => $actor->user_type,
            'action'        => 'org_primary_user_rotated',
            'subject_type'  => 'organization',
            'subject_id'    => $this->id,
            'old_user_id'   => $oldUserId,
            'new_user_id'   => $newUserId,
            'reason_code'   => $reasonCode,
        ]);
    }
}
