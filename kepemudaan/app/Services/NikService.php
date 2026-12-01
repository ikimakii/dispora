<?php

namespace App\Services;

use Illuminate\Support\Facades\Crypt;

/**
 * Service untuk handle NIK secara aman (BR-03).
 *
 * ATURAN KETAT:
 * - NIK TIDAK PERNAH disimpan di log, URL, atau session
 * - NIK disimpan terenkripsi di database
 * - nik_fingerprint (HMAC) digunakan untuk deteksi duplikat
 * - Fungsi ini TIDAK pernah dipanggil dari context publik
 */
class NikService
{
    private string $encryptionKey;
    private string $hmacKey;

    public function __construct()
    {
        $this->encryptionKey = config('services.nik.encryption_key')
            ?? throw new \RuntimeException('NIK_ENCRYPTION_KEY tidak dikonfigurasi');
        $this->hmacKey = config('services.nik.hmac_key')
            ?? throw new \RuntimeException('NIK_HMAC_KEY tidak dikonfigurasi');
    }

    /**
     * Normalisasi NIK: hanya 16 digit angka.
     * Pertahankan angka nol awal (BR-03).
     */
    public function normalize(string $nik): string
    {
        $nik = preg_replace('/[^0-9]/', '', $nik);
        if (strlen($nik) !== 16) {
            throw new \InvalidArgumentException('NIK harus 16 digit angka');
        }
        return $nik;
    }

    /**
     * Validasi format NIK (bukan validasi Dukcapil — BR-03).
     */
    public function validateFormat(string $nik): bool
    {
        return (bool) preg_match('/^\d{16}$/', $nik);
    }

    /**
     * Enkripsi NIK untuk disimpan di database.
     * Menggunakan AES-256 via Laravel Crypt (WAJIB ada APP_KEY).
     */
    public function encrypt(string $nik): string
    {
        $normalized = $this->normalize($nik);
        return Crypt::encryptString($normalized);
    }

    /**
     * Dekripsi NIK dari database.
     * JANGAN gunakan di controller publik atau response JSON.
     */
    public function decrypt(string $encryptedNik): string
    {
        return Crypt::decryptString($encryptedNik);
    }

    /**
     * Buat fingerprint HMAC-SHA256 untuk deteksi duplikat.
     * Fingerprint tidak dapat dikembalikan ke NIK asli.
     */
    public function fingerprint(string $nik): string
    {
        $normalized = $this->normalize($nik);
        return hash_hmac('sha256', $normalized, $this->hmacKey);
    }

    /**
     * Cek apakah NIK sudah terdaftar (via fingerprint, bukan NIK asli).
     * Tidak membocorkan siapa pemiliknya (AT-02).
     */
    public function isDuplicate(string $nik, ?int $excludeYouthId = null): bool
    {
        $fingerprint = $this->fingerprint($nik);

        $query = \App\Models\Youth::where('nik_fingerprint', $fingerprint);
        if ($excludeYouthId) {
            $query->where('id', '!=', $excludeYouthId);
        }

        return $query->exists();
    }

    /**
     * Tampilkan NIK tersamar untuk UI (AT-13, DESIGN §7.4).
     * Format: 1604••••••••0001
     * NIK asli TIDAK dipanggil — hanya menggunakan parameter posisi.
     */
    public function mask(string $encryptedNik): string
    {
        try {
            $nik = $this->decrypt($encryptedNik);
            if (strlen($nik) === 16) {
                return substr($nik, 0, 4) . '********' . substr($nik, 12, 4);
            }
        } catch (\Exception $e) {
            // Jika dekripsi gagal, tampilkan placeholder
        }
        return '****************';
    }
}
