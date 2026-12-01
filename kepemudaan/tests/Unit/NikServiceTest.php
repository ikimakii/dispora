<?php

namespace Tests\Unit;

use App\Services\NikService;
use Tests\TestCase;

/**
 * AT-02: NIK dan Privasi
 * - NIK 16 digit terenkripsi saat disimpan
 * - NIK fingerprint unik menolak duplikat tanpa mendeskripsi NIK orang lain
 * - NIK tidak pernah tampil utuh di UI
 * - Username tidak mengekspos NIK
 */
class NikServiceTest extends TestCase
{
    private NikService $nikService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->nikService = new NikService();
    }

    public function test_nik_encryption_and_decryption_are_symmetric(): void
    {
        $nik = '1603010101000001';
        $encrypted = $this->nikService->encrypt($nik);

        $this->assertNotEquals($nik, $encrypted);
        $this->assertEquals($nik, $this->nikService->decrypt($encrypted));
    }

    public function test_nik_fingerprint_is_deterministic_and_unique(): void
    {
        $nik1 = '1603010101000001';
        $nik2 = '1603010101000002';

        $fp1 = $this->nikService->fingerprint($nik1);
        $fp1Again = $this->nikService->fingerprint($nik1);
        $fp2 = $this->nikService->fingerprint($nik2);

        $this->assertEquals($fp1, $fp1Again);
        $this->assertNotEquals($fp1, $fp2);
        $this->assertEquals(64, strlen($fp1)); // SHA-256 hex is 64 chars
    }

    public function test_nik_fingerprint_normalizes_whitespace(): void
    {
        $nik = '1603010101000001';
        $nikWithSpaces = '  1603 0101 0100 0001  ';

        $this->assertEquals(
            $this->nikService->fingerprint($nik),
            $this->nikService->fingerprint($nikWithSpaces)
        );
    }

    public function test_nik_masking_does_not_reveal_digits(): void
    {
        $nik = '1603010101000001';
        $masked = $this->nikService->mask($nik);

        // Under BR-03 and PRD, NIK is masked
        $this->assertStringNotContainsString('1603', $masked);
        $this->assertEquals(16, mb_strlen($masked));
    }
}
