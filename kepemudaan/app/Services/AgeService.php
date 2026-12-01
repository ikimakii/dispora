<?php

namespace App\Services;

use Carbon\Carbon;

/**
 * Service validasi usia pemuda (BR-01, BR-02, AT-01).
 *
 * ATURAN:
 * - Usia 16 ≤ age < 31 pada tanggal pengajuan (BR-01)
 * - Umur SELALU dihitung dari birth_date, TIDAK dari NIK (BR-01)
 * - Usia 30 tahun 11 bulan masih memenuhi syarat (BR-01)
 * - Tepat 31 ditolak untuk pendaftaran baru (AT-01)
 * - Profil lama berusia 31 tetap tersimpan, tidak masuk rekap aktif (BR-02, AT-01)
 */
class AgeService
{
    /**
     * Hitung umur penuh pada tanggal tertentu.
     */
    public function calculateAge(Carbon $birthDate, ?Carbon $asOf = null): int
    {
        $target = $asOf ? $asOf->copy() : now();
        if ($birthDate->greaterThan($target)) {
            return 0;
        }

        return (int) $birthDate->diff($target)->y;
    }

    /**
     * Apakah memenuhi syarat pendaftaran baru? (AT-01)
     * 16 ≤ usia < 31 (usia penuh)
     */
    public function isEligibleForRegistration(Carbon $birthDate, ?Carbon $asOf = null): bool
    {
        $age = $this->calculateAge($birthDate, $asOf);
        return $age >= 16 && $age < 31;
    }

    /**
     * Apakah masih masuk rekap pemuda aktif? (BR-02)
     * Sama dengan isEligibleForRegistration, tapi nama lebih deskriptif untuk konteks rekap.
     */
    public function isActiveAgeEligible(Carbon $birthDate, ?Carbon $asOf = null): bool
    {
        return $this->isEligibleForRegistration($birthDate, $asOf);
    }

    /**
     * Validasi birth_date untuk pendaftaran baru (AT-01).
     * Return array ['valid' => bool, 'message' => string].
     */
    public function validateForRegistration(Carbon $birthDate): array
    {
        $age = $this->calculateAge($birthDate);

        if ($age < 16) {
            return [
                'valid'   => false,
                'message' => 'Pendaftaran baru untuk usia 16–30 tahun. Anda berusia ' . $age . ' tahun.',
            ];
        }

        if ($age >= 31) {
            return [
                'valid'   => false,
                'message' => 'Pendaftaran baru untuk usia 16–30 tahun. Anda berusia ' . $age . ' tahun.',
            ];
        }

        return ['valid' => true, 'message' => ''];
    }

    /**
     * Cek eligibilitas saat persetujuan (BR-01: periksa ulang saat approval).
     */
    public function isEligibleAtApproval(Carbon $birthDate): bool
    {
        return $this->isEligibleForRegistration($birthDate);
    }

    /**
     * Batas rentang tanggal lahir untuk query pemuda eligible.
     * Digunakan untuk SQL WHERE di scope (§12.5 — indeks pada birth_date).
     */
    public function getEligibleBirthDateRange(?Carbon $asOf = null): array
    {
        $asOf = $asOf ?? now();
        return [
            'min' => $asOf->copy()->subYears(30)->subYears(1)->addDay(), // < 31 tahun
            'max' => $asOf->copy()->subYears(16),                         // ≥ 16 tahun
        ];
    }
}
