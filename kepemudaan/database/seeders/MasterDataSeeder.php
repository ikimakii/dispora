<?php

namespace Database\Seeders;

use App\Models\ActivityType;
use App\Models\EducationLevel;
use App\Models\Interest;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // Minat Pemuda
        $interests = [
            ['name' => 'Kewirausahaan & UMKM', 'category' => 'ekonomi'],
            ['name' => 'Kepemimpinan & Organisasi', 'category' => 'sosial'],
            ['name' => 'Teknologi Informasi & Digital', 'category' => 'teknologi'],
            ['name' => 'Olahraga & Prestasi', 'category' => 'olahraga'],
            ['name' => 'Seni, Budaya & Pariwisata', 'category' => 'budaya'],
            ['name' => 'Lingkungan Hidup & Kehutanan', 'category' => 'lingkungan'],
            ['name' => 'Sosial Kemanusiaan & Kerelawanan', 'category' => 'sosial'],
            ['name' => 'Keagamaan & Moralitas', 'category' => 'spiritual'],
        ];

        foreach ($interests as $item) {
            Interest::firstOrCreate(['name' => $item['name']], [
                'category' => $item['category'],
                'is_active' => true,
            ]);
        }

        // Tingkat Pendidikan
        $educationLevels = [
            ['name' => 'Tidak/Belum Sekolah', 'sort_order' => 1],
            ['name' => 'SD / Sederajat', 'sort_order' => 2],
            ['name' => 'SMP / Sederajat', 'sort_order' => 3],
            ['name' => 'SMA / SMK / MA / Sederajat', 'sort_order' => 4],
            ['name' => 'Diploma (D1 - D4)', 'sort_order' => 5],
            ['name' => 'Sarjana (S1)', 'sort_order' => 6],
            ['name' => 'Magister (S2)', 'sort_order' => 7],
            ['name' => 'Doktor (S3)', 'sort_order' => 8],
        ];

        foreach ($educationLevels as $level) {
            EducationLevel::firstOrCreate(['name' => $level['name']], [
                'sort_order' => $level['sort_order'],
                'is_active' => true,
            ]);
        }

        // Jenis Kegiatan
        $activityTypes = [
            ['name' => 'Pelatihan & Workshop'],
            ['name' => 'Sosialisasi & Seminar'],
            ['name' => 'Kompetisi & Lomba'],
            ['name' => 'Bakti Sosial & Gotong Royong'],
            ['name' => 'Musyawarah & Kongres Organisasi'],
            ['name' => 'Pertukaran Pemuda'],
            ['name' => 'Jambore & Kemah Pemuda'],
        ];

        foreach ($activityTypes as $type) {
            ActivityType::firstOrCreate(['name' => $type['name']]);
        }
    }
}
