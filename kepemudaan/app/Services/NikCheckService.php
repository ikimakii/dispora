<?php

namespace App\Services;

use App\Models\NikCheckLog;
use App\Models\Youth;

/**
 * NikCheckService — Layanan pengecekan status NIK untuk publik (BR-03).
 *
 * ATURAN KETAT:
 * - NIK asli TIDAK PERNAH masuk ke log, URL, atau response
 * - Hanya fingerprint hash yang disimpan di nik_check_logs
 * - Response dirancang untuk TIDAK membocorkan keberadaan NIK di database
 * - Delay minimum 300ms untuk mencegah timing attack
 */
class NikCheckService
{
    // Rate limit: maks 5 request per IP per 15 menit
    private const IP_LIMIT          = 5;
    private const IP_WINDOW_MINUTES = 15;

    // Rate limit: maks 3 request per NIK hash per 60 menit
    private const NIK_LIMIT          = 3;
    private const NIK_WINDOW_MINUTES = 60;

    // Delay minimum agar waktu respons tidak bocorkan informasi (ms)
    private const MIN_DELAY_MS = 300;

    public function __construct(
        private readonly NikService $nikService,
    ) {}

    /**
     * Periksa status NIK berdasarkan NIK dan tanggal lahir.
     *
     * @param  string $nik         NIK mentah dari input publik (16 digit)
     * @param  string $birthDate   Tanggal lahir dalam format Y-m-d
     * @param  string $ipAddress   IP address pemanggil
     * @return array{status: string, message: string, retryAfterSeconds: int|null}
     */
    public function check(string $nik, string $birthDate, string $ipAddress): array
    {
        $startTime = hrtime(true);

        // 1. Validasi format NIK
        if (!$this->nikService->validateFormat($nik)) {
            $this->delayIfNeeded($startTime);
            return $this->buildResponse('invalid_format', 'Format NIK tidak valid. NIK harus berupa 16 digit angka.');
        }

        // 2. Hitung fingerprint NIK dan hash IP
        $nikHash = $this->nikService->fingerprint($nik);
        $ipHash  = hash('sha256', $ipAddress);
        $uaHash  = hash('sha256', request()->userAgent() ?? '');

        // 3a. Cek rate limit berdasarkan IP
        $ipCount = NikCheckLog::countRecentByIp($ipHash, self::IP_WINDOW_MINUTES);
        if ($ipCount >= self::IP_LIMIT) {
            $retryAfter = self::IP_WINDOW_MINUTES * 60;
            $this->logCheck($nikHash, 'rate_limited', $ipHash, $uaHash);
            $this->delayIfNeeded($startTime);
            return $this->buildResponse(
                'rate_limited',
                'Terlalu banyak percobaan. Silakan coba lagi nanti.',
                $retryAfter
            );
        }

        // 3b. Cek rate limit berdasarkan NIK hash
        $nikCount = NikCheckLog::countRecentByNikHash($nikHash, self::NIK_WINDOW_MINUTES);
        if ($nikCount >= self::NIK_LIMIT) {
            $retryAfter = self::NIK_WINDOW_MINUTES * 60;
            $this->logCheck($nikHash, 'rate_limited', $ipHash, $uaHash);
            $this->delayIfNeeded($startTime);
            return $this->buildResponse(
                'rate_limited',
                'Terlalu banyak percobaan untuk NIK ini. Silakan coba lagi nanti.',
                $retryAfter
            );
        }

        // 4. Cari profil berdasarkan fingerprint NIK
        $youth = Youth::where('nik_fingerprint', $nikHash)->first();

        // 5 & 6. Tentukan status
        $status = $this->resolveStatus($youth, $nik, $birthDate);

        // 7. Catat log (tanpa NIK asli)
        $this->logCheck($nikHash, $status, $ipHash, $uaHash);

        // 8. Delay minimum anti-timing attack
        $this->delayIfNeeded($startTime);

        return $this->buildResponse($status, $this->messageFor($status));
    }

    // -------------------------------------------------------------------------
    // Internal
    // -------------------------------------------------------------------------

    /**
     * Tentukan status berdasarkan data youth yang ditemukan.
     * Jika NIK ada tapi birth_date tidak cocok → kembalikan not_found
     * agar tidak membocorkan bahwa NIK terdaftar (BR-03).
     */
    private function resolveStatus(?Youth $youth, string $nik, string $birthDate): string
    {
        if ($youth === null) {
            return 'not_found';
        }

        // Verifikasi birth_date — bandingkan tanpa membocorkan NIK ada
        $storedBirthDate = $youth->birth_date?->format('Y-m-d');
        if ($storedBirthDate !== $birthDate) {
            // NIK ada tapi birth_date salah → tetap not_found (BR-03)
            return 'not_found';
        }

        // Cek usia — ≥31 tahun
        if ($youth->getAgeOn() >= 31) {
            return 'registered_age_archived';
        }

        // Cek submission_status pending
        if ($youth->isPending()) {
            return 'registered_pending';
        }

        // Cek apakah sudah diklaim (ada user_id)
        if ($youth->user_id !== null) {
            return 'registered_claimed';
        }

        // Ada di database, belum diklaim
        return 'registered_unclaimed';
    }

    /**
     * Simpan log pengecekan ke database (TANPA NIK asli).
     */
    private function logCheck(string $nikHash, string $status, string $ipHash, string $uaHash): void
    {
        NikCheckLog::create([
            'nik_fingerprint_hash' => $nikHash,
            'result_status'        => $status,
            'ip_hash'              => $ipHash,
            'user_agent_hash'      => $uaHash,
        ]);
    }

    /**
     * Tambahkan delay jika waktu eksekusi belum mencapai MIN_DELAY_MS.
     * Mencegah timing attack yang dapat membedakan "NIK ditemukan" vs "tidak ditemukan".
     */
    private function delayIfNeeded(int $startTimeNs): void
    {
        $elapsedMs = (hrtime(true) - $startTimeNs) / 1_000_000;
        $remaining = self::MIN_DELAY_MS - $elapsedMs;

        if ($remaining > 0) {
            usleep((int) ($remaining * 1000));
        }
    }

    /**
     * Bangun array response standar.
     *
     * @return array{status: string, message: string, retryAfterSeconds: int|null}
     */
    private function buildResponse(string $status, string $message, ?int $retryAfterSeconds = null): array
    {
        return [
            'status'             => $status,
            'message'            => $message,
            'retryAfterSeconds'  => $retryAfterSeconds,
        ];
    }

    /**
     * Pesan ramah pengguna untuk setiap status.
     * Pesan TIDAK boleh membocorkan detail internal (BR-03).
     */
    private function messageFor(string $status): string
    {
        return match ($status) {
            'not_found'              => 'NIK belum terdaftar. Silakan lanjutkan pendaftaran.',
            'registered_unclaimed'   => 'NIK ditemukan dalam sistem. Silakan klaim akun Anda untuk melanjutkan.',
            'registered_claimed'     => 'NIK sudah terdaftar dan akun aktif. Silakan login.',
            'registered_pending'     => 'Pendaftaran Anda sedang dalam proses verifikasi. Silakan tunggu.',
            'registered_age_archived'=> 'Data tidak memenuhi syarat. Silakan hubungi Dinas Pemuda dan Olahraga.',
            'invalid_format'         => 'Format NIK tidak valid. NIK harus berupa 16 digit angka.',
            'rate_limited'           => 'Terlalu banyak percobaan. Silakan coba lagi nanti.',
            default                  => 'Terjadi kesalahan. Silakan coba lagi.',
        };
    }
}
