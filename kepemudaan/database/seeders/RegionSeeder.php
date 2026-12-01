<?php

namespace Database\Seeders;

use App\Services\WilayahIdService;
use Illuminate\Database\Seeder;

class RegionSeeder extends Seeder
{
    /**
     * Memuat seluruh 22 Kecamatan dan 256 Desa/Kelurahan resmi Kabupaten Muara Enim
     * (kode Kemendagri 16.03) bersumber dari API Wilayah.id (https://wilayah.id).
     *
     * Menggunakan snapshot lokal database/data/muara_enim_wilayah_id.json agar cepat
     * dan tetap berjalan offline; jalankan `php artisan wilayah:sync` untuk pembaruan live.
     */
    public function run(): void
    {
        $service = app(WilayahIdService::class);
        $payload = $service->loadSnapshotOrFetch();
        $service->syncToDatabase($payload);
    }
}
