<?php

namespace Tests\Unit;

use App\Services\AgeService;
use Carbon\Carbon;
use PHPUnit\Framework\TestCase;

/**
 * AT-01: Validasi Umur Pemuda (16-30 tahun)
 * Rentang umur sah 16–30 tahun dihitung tepat dari tanggal lahir terhadap tanggal acuan.
 * - 15 th 364 hari ditolak
 * - tepat 16 th diterima
 * - tepat 30 th 364 hari diterima
 * - tepat 31 th ditolak
 * - Data 30 th tidak otomatis dihapus saat ulang tahun ke-31
 */
class AgeServiceTest extends TestCase
{
    private AgeService $ageService;
    private Carbon $refDate;

    protected function setUp(): void
    {
        parent::setUp();
        $this->ageService = new AgeService();
        $this->refDate = Carbon::parse('2026-10-24');
    }

    public function test_15_years_and_364_days_is_rejected(): void
    {
        $birthDate = Carbon::parse('2010-10-25'); // 1 day before turning 16 on 2026-10-24
        $this->assertEquals(15, $this->ageService->calculateAge($birthDate, $this->refDate));
        $this->assertFalse($this->ageService->isEligibleForRegistration($birthDate, $this->refDate));
    }

    public function test_exactly_16_years_is_eligible(): void
    {
        $birthDate = Carbon::parse('2010-10-24'); // exactly 16 years old
        $this->assertEquals(16, $this->ageService->calculateAge($birthDate, $this->refDate));
        $this->assertTrue($this->ageService->isEligibleForRegistration($birthDate, $this->refDate));
    }

    public function test_30_years_and_364_days_is_eligible(): void
    {
        $birthDate = Carbon::parse('1995-10-25'); // 1 day before turning 31 on 2026-10-24
        $this->assertEquals(30, $this->ageService->calculateAge($birthDate, $this->refDate));
        $this->assertTrue($this->ageService->isEligibleForRegistration($birthDate, $this->refDate));
    }

    public function test_exactly_31_years_is_rejected(): void
    {
        $birthDate = Carbon::parse('1995-10-24'); // exactly 31 years old
        $this->assertEquals(31, $this->ageService->calculateAge($birthDate, $this->refDate));
        $this->assertFalse($this->ageService->isEligibleForRegistration($birthDate, $this->refDate));
    }

    public function test_eligible_birth_date_range_is_accurate(): void
    {
        $range = $this->ageService->getEligibleBirthDateRange($this->refDate);
        
        // Max birth date: 16 years ago from refDate
        $this->assertEquals('2010-10-24', $range['max']->toDateString());
        // Min birth date: 31 years ago + 1 day from refDate
        $this->assertEquals('1995-10-25', $range['min']->toDateString());
    }

    public function test_validation_message_formats_correctly(): void
    {
        $underage = Carbon::parse('2015-01-01');
        $resUnderage = $this->ageService->validateForRegistration($underage);
        $this->assertFalse($resUnderage['valid']);
        $this->assertStringContainsString('Pendaftaran baru untuk usia 16–30 tahun', $resUnderage['message']);

        $overage = Carbon::parse('1990-01-01');
        $resOverage = $this->ageService->validateForRegistration($overage);
        $this->assertFalse($resOverage['valid']);
        $this->assertStringContainsString('Pendaftaran baru untuk usia 16–30 tahun', $resOverage['message']);
    }
}
