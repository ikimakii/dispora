<?php

namespace App\Services;

use App\Models\User;
use App\Models\Youth;
use Illuminate\Database\Eloquent\Builder;

/**
 * ScopeResolver — memastikan query selalu terbatas pada scope yang sah (§5.2).
 *
 * PRINSIP PENTING:
 * - Scope berlaku pada: daftar, detail, hitungan, pencarian, file, grafik, export, dan endpoint
 * - Menyembunyikan tombol saja TIDAK CUKUP — server harus enforce scope (§5.2)
 * - Parameter wilayah dari klien BUKAN sumber otoritas — user session yang menentukan
 * - Keanggotaan OKP lintas wilayah TIDAK memperluas scope operator (§5.3)
 */
class ScopeResolver
{
    /**
     * Terapkan scope wilayah ke query Youth berdasarkan user yang login.
     * Ini harus dipanggil di SETIAP query yang mengekspos data pemuda (AT-04).
     */
    public function applyYouthScope(Builder $query, User $user): Builder
    {
        return match ($user->user_type) {
            'operator_desa' => $query->where('reporting_village_id', $user->village_id),

            'operator_kecamatan' => $query->whereHas(
                'reportingVillage',
                fn($q) => $q->where('district_id', $user->district_id)
            ),

            'admin_okp' => $this->applyOkpScopeToYouth($query, $user),

            'pemuda' => $query->whereHas('user', fn($q) => $q->where('id', $user->id)),

            // Dispora, pimpinan, admin: akses seluruh kabupaten
            'admin_dispora', 'verifikator_dispora', 'pimpinan' => $query,

            default => $query->whereRaw('1 = 0'), // Deny by default
        };
    }

    /**
     * Scope untuk admin OKP — hanya melihat anggota OKP sendiri (AT-05).
     * Keanggotaan TIDAK memberikan akses profil lengkap dari operator wilayah lain.
     */
    private function applyOkpScopeToYouth(Builder $query, User $user): Builder
    {
        // Admin OKP hanya bisa melihat data anggota yang terhubung ke OKP mereka
        // dan HANYA informasi yang relevan dengan keanggotaan, bukan profil penuh
        return $query->whereHas(
            'memberships',
            fn($q) => $q->where('organization_id', $user->organization_id)
                        ->where('verification_status', 'approved')
        );
    }

    /**
     * Terapkan scope ke query Organization.
     * Admin OKP hanya melihat organisasi sendiri (AT-05, AT-09).
     */
    public function applyOrganizationScope(Builder $query, User $user): Builder
    {
        return match ($user->user_type) {
            'admin_okp' => $query->where('id', $user->organization_id),
            'admin_dispora', 'verifikator_dispora', 'pimpinan' => $query,
            default => $query->whereRaw('1 = 0'),
        };
    }

    /**
     * Cek apakah user dapat mengakses Youth tertentu (AT-04, AT-05).
     */
    public function canAccessYouth(User $user, Youth $youth): bool
    {
        return match ($user->user_type) {
            'operator_desa' => $youth->reporting_village_id === $user->village_id,

            'operator_kecamatan' => $youth->reportingVillage?->district_id === $user->district_id,

            'pemuda' => $youth->user_id === $user->id,

            'admin_okp' => $youth->memberships()
                ->where('organization_id', $user->organization_id)
                ->where('verification_status', 'approved')
                ->exists(),

            'admin_dispora', 'verifikator_dispora', 'pimpinan' => true,

            default => false,
        };
    }

    /**
     * Cek apakah user dapat mengakses dokumen identitas (§5.1 — permission khusus).
     * Akses dokumen memerlukan permission eksplisit dan tercatat di audit (AT-04, AT-10).
     */
    public function canAccessIdentityDocument(User $user, Youth $youth): bool
    {
        // Dokumen identitas memerlukan permission khusus, bukan hanya karena bisa baca dashboard
        if (!$user->hasPermissionTo('access-identity-documents')) {
            return false;
        }
        return $this->canAccessYouth($user, $youth);
    }

    /**
     * Cek apakah user dapat melakukan verifikasi pada stage tertentu (AT-06).
     * Mencegah skip level atau self-approval (FR-08, §8.2).
     */
    public function canVerifyAtStage(User $user, string $stage, ?int $submitterUserId = null): bool
    {
        // Anti self-approval: petugas tidak bisa menyetujui pengajuan yang dibuatnya sendiri (AT-07)
        if ($submitterUserId && $submitterUserId === $user->id) {
            return false;
        }

        return match ($stage) {
            'desa'      => $user->user_type === 'operator_desa',
            'kecamatan' => $user->user_type === 'operator_kecamatan',
            'dispora'   => in_array($user->user_type, ['admin_dispora', 'verifikator_dispora']),
            'okp'       => $user->user_type === 'admin_okp',
            default     => false,
        };
    }
}
