<?php

namespace App\Console\Commands;

use App\Services\WilayahIdService;
use Illuminate\Console\Command;

class SyncWilayahMuaraEnimCommand extends Command
{
    protected $signature = 'wilayah:sync
        {--offline : Gunakan snapshot lokal database/data/muara_enim_wilayah_id.json tanpa mengakses internet}
        {--no-snapshot : Jangan menimpa file snapshot lokal saat fetch dari Wilayah.id}';

    protected $description = 'Sinkronisasi data lengkap 22 Kecamatan dan seluruh Desa/Kelurahan Kabupaten Muara Enim (16.03) dari API Wilayah.id';

    public function handle(WilayahIdService $service): int
    {
        if ($this->option('offline')) {
            $this->info('Memuat data wilayah Kabupaten Muara Enim dari snapshot lokal...');
            $payload = $service->loadSnapshotOrFetch();
        } else {
            $this->info('Mengambil data resmi Kabupaten Muara Enim (16.03) dari https://wilayah.id ...');
            try {
                $payload = $service->fetchFromApi();
            } catch (\Throwable $e) {
                $this->error('Gagal mengambil data dari Wilayah.id: ' . $e->getMessage());
                return self::FAILURE;
            }

            if (!$this->option('no-snapshot')) {
                $path = $service->saveSnapshot($payload);
                $this->info('Snapshot tersimpan di: ' . $path);
            }
        }

        $stats = $service->syncToDatabase($payload);

        $this->newLine();
        $this->info(sprintf(
            'Sinkronisasi selesai! Sumber: %s (updated_at: %s)',
            $payload['source'] ?? 'wilayah.id',
            $payload['updated_at'] ?? '-'
        ));
        $this->table(
            ['Tingkat Wilayah', 'Jumlah Aktif'],
            [
                ['Kecamatan', $stats['districts']],
                ['Total Desa & Kelurahan', $stats['villages']],
                ['  - Kelurahan (kode 1xxx)', $stats['kelurahan']],
                ['  - Desa (kode 2xxx)', $stats['desa']],
            ]
        );

        return self::SUCCESS;
    }
}

