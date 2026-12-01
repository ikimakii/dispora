<?php

namespace App\Services;

use App\Models\District;
use App\Models\Village;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

/**
 * Integrasi API Wilayah.id (https://wilayah.id) untuk data resmi
 * 22 Kecamatan dan seluruh Desa/Kelurahan di Kabupaten Muara Enim (kode Kemendagri 16.03).
 *
 * Sumber data: Kepmendagri No 300.2.2-2138 Tahun 2025 via Wilayah.id (statis JSON, gratis, tanpa API key).
 */
class WilayahIdService
{
    public const BASE_URL = 'https://wilayah.id/api';
    public const REGENCY_CODE = '16.03';

    public static function snapshotPath(): string
    {
        return database_path('data/muara_enim_wilayah_id.json');
    }

    /**
     * Ambil seluruh daftar Kecamatan (22) beserta Desa/Kelurahan (256) Kabupaten Muara Enim
     * langsung dari endpoint live Wilayah.id.
     */
    public function fetchFromApi(): array
    {
        $districtsResp = Http::timeout(15)
            ->retry(2, 400)
            ->acceptJson()
            ->get(self::BASE_URL . '/districts/' . self::REGENCY_CODE . '.json');

        $districtsResp->throw();

        $districtsJson = $districtsResp->json();
        $districtsList = $districtsJson['data'] ?? [];
        $updatedAt     = $districtsJson['meta']['updated_at'] ?? now()->toDateString();

        $resultDistricts = [];

        foreach ($districtsList as $d) {
            $districtCode = trim((string) ($d['code'] ?? ''));
            $districtName = trim((string) ($d['name'] ?? ''));
            if ($districtCode === '' || $districtName === '') {
                continue;
            }

            $villagesResp = Http::timeout(15)
                ->retry(2, 400)
                ->acceptJson()
                ->get(self::BASE_URL . '/villages/' . $districtCode . '.json');

            $villagesResp->throw();
            $villagesList = $villagesResp->json('data') ?? [];

            $villages = [];
            foreach ($villagesList as $v) {
                $vCode = trim((string) ($v['code'] ?? ''));
                $vName = trim((string) ($v['name'] ?? ''));
                if ($vCode === '' || $vName === '') {
                    continue;
                }

                $villages[] = [
                    'code' => $vCode,
                    'name' => $vName,
                    'type' => self::detectVillageType($vCode),
                ];
            }

            $resultDistricts[] = [
                'code'     => $districtCode,
                'name'     => $districtName,
                'villages' => $villages,
            ];
        }

        return [
            'source'       => 'https://wilayah.id',
            'regency_code' => self::REGENCY_CODE,
            'regency_name' => 'Kabupaten Muara Enim',
            'updated_at'   => $updatedAt,
            'synced_at'    => now()->toIso8601String(),
            'districts'    => $resultDistricts,
        ];
    }

    /**
     * Simpan snapshot JSON resmi dari Wilayah.id ke database/data/muara_enim_wilayah_id.json
     * agar Seeder tetap cepat, deterministik, dan aman secara offline.
     */
    public function saveSnapshot(array $payload, ?string $path = null): string
    {
        $target = $path ?? self::snapshotPath();
        $dir = dirname($target);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        file_put_contents(
            $target,
            json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL
        );

        return $target;
    }

    /**
     * Muat data dari snapshot lokal jika tersedia, atau fetch live dari Wilayah.id.
     */
    public function loadSnapshotOrFetch(): array
    {
        $path = self::snapshotPath();
        if (is_file($path)) {
            $decoded = json_decode((string) file_get_contents($path), true);
            if (is_array($decoded) && !empty($decoded['districts'])) {
                return $decoded;
            }
        }

        $payload = $this->fetchFromApi();
        $this->saveSnapshot($payload, $path);
        return $payload;
    }

    /**
     * Sinkronisasi data Wilayah.id ke tabel regions_districts & regions_villages
     * secara idempoten dan aman terhadap foreign key yang sudah ada.
     *
     * @return array{districts: int, villages: int, kelurahan: int, desa: int}
     */
    public function syncToDatabase(array $payload): array
    {
        $districtsData = $payload['districts'] ?? [];
        $stats = ['districts' => 0, 'villages' => 0, 'kelurahan' => 0, 'desa' => 0];

        DB::transaction(function () use ($districtsData, &$stats) {
            // Tahap 1: Jika ada kode lama yang bentrok dengan kode Kemendagri baru
            // (mis. migrasi dari kode placeholder lama 16.03.01=Muara Enim -> 16.03.02=Muara Enim),
            // pindahkan sementara kode lama agar tidak melanggar constraint UNIQUE.
            $existingDistricts = District::all();
            foreach ($existingDistricts as $ed) {
                $ed->code = 't_' . $ed->id;
                $ed->saveQuietly();
            }

            $existingVillages = Village::all();
            foreach ($existingVillages as $ev) {
                $ev->code = 't_' . $ev->id;
                $ev->saveQuietly();
            }

            // Index lookup berdasarkan nama ternormalisasi agar ID & relasi lama tetap utuh
            $districtByNormName = $existingDistricts->keyBy(fn (District $d) => self::normalizeName($d->name));

            foreach ($districtsData as $dData) {
                $dCode = $dData['code'];
                $dName = $dData['name'];
                $dNorm = self::normalizeName($dName);

                $district = $districtByNormName->get($dNorm);
                if ($district) {
                    $district->update([
                        'code'      => $dCode,
                        'name'      => $dName,
                        'is_active' => true,
                    ]);
                } else {
                    $district = District::create([
                        'code'      => $dCode,
                        'name'      => $dName,
                        'is_active' => true,
                    ]);
                }

                $stats['districts']++;

                // Lookup desa/kelurahan lama dalam kecamatan ini berdasarkan nama ternormalisasi
                $existingInDistrict = Village::where('district_id', $district->id)->get();
                $villageByNormName = $existingInDistrict->keyBy(fn (Village $v) => self::normalizeName($v->name));

                foreach ($dData['villages'] ?? [] as $vData) {
                    $vCode = $vData['code'];
                    $vName = $vData['name'];
                    $vType = $vData['type'] ?? self::detectVillageType($vCode);
                    $vNorm = self::normalizeName($vName);

                    // Tangani alias nama lama (contoh: "Pasar I" -> "Pasar I Muara Enim")
                    $village = $villageByNormName->get($vNorm)
                        ?? $this->findLegacyAliasVillage($existingInDistrict, $vNorm);

                    if ($village) {
                        $village->update([
                            'district_id' => $district->id,
                            'code'        => $vCode,
                            'name'        => $vName,
                            'type'        => $vType,
                            'is_active'   => true,
                        ]);
                        // Hapus dari koleksi kandidat agar tidak tertimpa dua kali
                        $existingInDistrict = $existingInDistrict->reject(fn (Village $item) => $item->id === $village->id);
                        $villageByNormName->forget(self::normalizeName($village->name));
                    } else {
                        Village::create([
                            'district_id' => $district->id,
                            'code'        => $vCode,
                            'name'        => $vName,
                            'type'        => $vType,
                            'is_active'   => true,
                        ]);
                    }

                    $stats['villages']++;
                    if ($vType === 'kelurahan') {
                        $stats['kelurahan']++;
                    } else {
                        $stats['desa']++;
                    }
                }
            }

            // Hapus sisa data placeholder yang tidak direferensikan, atau nonaktifkan bila masih memiliki relasi
            foreach (Village::where('code', 'like', 't_%')->get() as $orphanVillage) {
                try {
                    $orphanVillage->delete();
                } catch (\Throwable $e) {
                    $orphanVillage->update(['is_active' => false]);
                }
            }
            foreach (District::where('code', 'like', 't_%')->get() as $orphanDistrict) {
                try {
                    $orphanDistrict->delete();
                } catch (\Throwable $e) {
                    $orphanDistrict->update(['is_active' => false]);
                }
            }
        });

        return $stats;
    }

    /**
     * Deteksi otomatis tipe 'kelurahan' vs 'desa' dari segmen ke-4 kode Kemendagri:
     * 16.03.XX.1YYY -> kelurahan, 16.03.XX.2YYY -> desa.
     */
    public static function detectVillageType(string $kemendagriCode): string
    {
        $parts = explode('.', $kemendagriCode);
        $last  = end($parts) ?: '';
        return str_starts_with($last, '1') ? 'kelurahan' : 'desa';
    }

    private static function normalizeName(string $name): string
    {
        $name = mb_strtolower(trim($name));
        $name = preg_replace('/^(kel\.|kelurahan|desa)\s+/u', '', $name);
        $name = preg_replace('/\s+/u', ' ', $name);
        return trim($name);
    }

    private function findLegacyAliasVillage($candidates, string $officialNormName): ?Village
    {
        foreach ($candidates as $candidate) {
            if (!str_starts_with((string) $candidate->code, 't_')) {
                continue;
            }
            $candNorm = self::normalizeName($candidate->name);
            // Contoh: "pasar i" cocok dengan "pasar i muara enim"
            if ($candNorm !== '' && str_starts_with($officialNormName, $candNorm . ' ')) {
                return $candidate;
            }
        }

        return null;
    }
}
