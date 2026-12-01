<?php

namespace Tests\Unit;

use App\Services\AgeService;
use App\Services\ReportingService;
use Carbon\Carbon;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * AT-13: Statistik & Denominator
 * - Agregat kosong menampilkan keterangan "belum ada data"
 * - Statistik mencantumkan sumber/denominator dan tanggal acuan
 * - Tidak ada angka IPP rekaan
 */
class ReportingServiceTest extends TestCase
{
    use RefreshDatabase;

    private ReportingService $reportingService;
    private Carbon $refDate;

    protected function setUp(): void
    {
        parent::setUp();
        $this->reportingService = new ReportingService(new AgeService());
        $this->refDate = Carbon::parse('2026-10-24');
    }

    public function test_empty_database_returns_no_data_state_without_division_by_zero(): void
    {
        $stats = $this->reportingService->getDashboardStats([], $this->refDate);

        $this->assertFalse($stats['has_data']);
        $this->assertEquals('Belum ada data pemuda terverifikasi untuk filter ini.', $stats['empty_message']);
        $this->assertEquals('24 Oct 2026', $stats['reference_date']);
        $this->assertEquals('Kabupaten Muara Enim', $stats['scope']);
    }
}
