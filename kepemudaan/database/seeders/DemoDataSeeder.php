<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\ActivityType;
use App\Models\Agency;
use App\Models\Announcement;
use App\Models\AuditLog;
use App\Models\District;
use App\Models\Document;
use App\Models\EducationLevel;
use App\Models\Interest;
use App\Models\Membership;
use App\Models\Organization;
use App\Models\OrganizationAnnualReport;
use App\Models\OrganizationOfficer;
use App\Models\OrganizationPeriod;
use App\Models\Participation;
use App\Models\Submission;
use App\Models\SupportRequest;
use App\Models\User;
use App\Models\VerificationAction;
use App\Models\Village;
use App\Models\Youth;
use App\Models\YouthAchievement;
use App\Models\YouthBusiness;
use App\Services\NikService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * DemoDataSeeder — Data presentasi lengkap dan realistis untuk Dinas Kepemudaan dan Olahraga
 * Kabupaten Muara Enim. Mencakup seluruh fitur:
 * - 35 Pemuda (berbagai kecamatan, usia 16-30 thn real-time, prestasi, OKP, wirausaha, kegiatan)
 * - 7 OKP (Approved & Pending Dispora) + Periode, Pengurus, Anggota, & Laporan Tahunan
 * - Antrean Verifikasi 3 tingkat (Desa, Kecamatan, Dispora) + dokumen KTP dummy di private disk
 * - 1 Pemuda Inputan Operator Tanpa Akun (khusus demo Cek NIK & Klaim Akun Profil)
 * - 4 Pengumuman Resmi, 6 Kegiatan Kepemudaan, 3 Tiket Bantuan Akun, & Audit Trail kronologis
 */
class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $nikService = app(NikService::class);

        // ---------------------------------------------------------------------
        // Referensi User & Wilayah
        // ---------------------------------------------------------------------
        $adminDispora       = User::where('username', 'admin.dispora')->firstOrFail();
        $verifikatorDispora = User::where('username', 'verifikator.dispora')->firstOrFail();
        $opKecMuaraEnim     = User::where('username', 'op.kec.muaraenim')->firstOrFail();
        $opKecLawangKidul   = User::where('username', 'op.kec.lawangkidul')->firstOrFail();
        $opDesaPasarSatu    = User::where('username', 'op.desa.pasarsatu')->firstOrFail();
        $opDesaKarangRaja   = User::where('username', 'op.desa.karangraja')->firstOrFail();
        $opDesaTanjungEnim  = User::where('username', 'op.desa.tanjungenim')->firstOrFail();

        $userPemudaDemo   = User::where('username', 'pemuda.demo')->firstOrFail();
        $userPemudaProses = User::where('username', 'pemuda.proses')->firstOrFail();
        $userPemudaRevisi = User::where('username', 'pemuda.revisi')->firstOrFail();
        $userPemudaDraft  = User::where('username', 'pemuda.draft')->firstOrFail();

        // Kode resmi Kemendagri (Wilayah.id — Kabupaten Muara Enim 16.03)
        $villages = Village::with('district')->get()->keyBy('code');
        $vPasar1       = $villages['16.03.02.1009']; // Kel. Pasar I Muara Enim
        $vPasar2       = $villages['16.03.02.1007']; // Kel. Pasar II Muara Enim
        $vTungkal      = $villages['16.03.02.1006']; // Kel. Tungkal
        $vAirLintang   = $villages['16.03.02.1016']; // Kel. Air Lintang
        $vKarangRaja   = $villages['16.03.02.2002']; // Desa Karang Raja
        $vTanjungEnim  = $villages['16.03.07.1002']; // Kel. Pasar Tanjung Enim
        $vTegalRejo    = $villages['16.03.07.2004']; // Desa Tegal Rejo
        $vLingga       = $villages['16.03.07.2005']; // Desa Lingga
        $vTanjungAgung = $villages['16.03.01.2018']; // Desa Tanjung Agung
        $vUjanMas      = $villages['16.03.11.2002']; // Desa Ujan Mas Lama
        $vGunungMegang = $villages['16.03.04.2003']; // Desa Gunung Megang Dalam
        $vRambangNiru  = $villages['16.03.03.2005']; // Desa Tebat Agung
        $vLubai        = $villages['16.03.14.2006']; // Desa Beringin
        $vGelumbang    = $villages['16.03.06.1010']; // Kel. Gelumbang
        $vLembak       = $villages['16.03.17.2012']; // Desa Lembak
        $vSemendeDL    = $villages['16.03.08.2008']; // Desa Pulau Panggung
        $vSemendeDU    = $villages['16.03.10.2006']; // Desa Aremantai
        $vPanangEnim   = $villages['16.03.27.2001']; // Desa Lebak Budi

        $eduSMA = EducationLevel::where('sort_order', 4)->first()?->id ?? 4;
        $eduD3  = EducationLevel::where('sort_order', 5)->first()?->id ?? 5;
        $eduS1  = EducationLevel::where('sort_order', 6)->first()?->id ?? 6;
        $eduS2  = EducationLevel::where('sort_order', 7)->first()?->id ?? 7;

        $interestIds = Interest::pluck('id', 'category');

        // Buat berkas PDF dummy bersih di private storage agar pratinjau dokumen verifikasi langsung tampil
        $dummyPdfPath = 'documents/demo/bukti-identitas-sample.pdf';
        if (!Storage::disk('private')->exists($dummyPdfPath)) {
            $minimalPdf = "%PDF-1.4\n1 0 obj<< /Type /Catalog /Pages 2 0 R >>endobj\n2 0 obj<< /Type /Pages /Kids [3 0 R] /Count 1 >>endobj\n3 0 obj<< /Type /Page /Parent 2 0 R /MediaBox [0 0 420 260] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>endobj\n4 0 obj<< /Length 130 >>stream\nBT /F1 14 Tf 30 210 Td (DOKUMEN IDENTITAS VERIFIKASI - DEMO DISPORA MUARA ENIM) Tj 0 -30 Td (Status: Sampel Uji Pratinjau Privat Aman) Tj ET\nendstream endobj\n5 0 obj<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>endobj\nxref\n0 6\n0000000000 65535 f \n0000000010 00000 n \n0000000060 00000 n \n0000000117 00000 n \n0000000240 00000 n \n0000000422 00000 n \ntrailer<< /Size 6 /Root 1 0 R >>\nstartxref\n490\n%%EOF";
            Storage::disk('private')->put($dummyPdfPath, $minimalPdf);
        }

        // ---------------------------------------------------------------------
        // 1. PENGUMUMAN RESMI DISPORA (4 Pengumuman)
        // ---------------------------------------------------------------------
        Announcement::create([
            'title'          => 'Pendaftaran Seleksi Pemuda Pelopor & Wirausaha Muda Muara Enim 2026 Dibuka',
            'content'        => 'Dinas Kepemudaan dan Olahraga Kabupaten Muara Enim mengajak seluruh pemuda usia 16–30 tahun untuk memutakhirkan profil serta mencatatkan prestasi dan usaha rintisan pada Portal Kepemudaan guna mengikuti seleksi Pemuda Pelopor Tingkat Kabupaten Tahun 2026.',
            'show_as_banner' => true,
            'show_as_modal'  => false,
            'is_active'      => true,
            'publish_at'     => now()->subDays(3),
            'expire_at'      => now()->addDays(45),
            'created_by'     => $adminDispora->id,
        ]);

        Announcement::create([
            'title'          => 'Pemutakhiran Data Organisasi Kepemudaan (OKP) dan Laporan Keaktifan Tahunan',
            'content'        => 'Kepada seluruh pengurus Karang Taruna, KNPI, Pramuka, dan OKP se-Kabupaten Muara Enim agar segera mengonfirmasi keanggotaan pemuda dan mengisi Laporan Keaktifan Tahunan 2026 melalui dashboard OKP masing-masing.',
            'show_as_banner' => false,
            'show_as_modal'  => false,
            'is_active'      => true,
            'publish_at'     => now()->subDays(10),
            'expire_at'      => now()->addDays(60),
            'created_by'     => $adminDispora->id,
        ]);

        Announcement::create([
            'title'          => 'Jadwal Jambore Pemuda Daerah Serasan Sekundang Tahun 2026',
            'content'        => 'Jambore Pemuda Kabupaten Muara Enim akan diselenggarakan di Bumi Perkemahan Danau Shuji Lembak dengan melibatkan perwakilan pemuda terverifikasi dari 22 Kecamatan.',
            'show_as_banner' => false,
            'show_as_modal'  => false,
            'is_active'      => true,
            'publish_at'     => now()->subDays(18),
            'expire_at'      => now()->addDays(50),
            'created_by'     => $adminDispora->id,
        ]);

        Announcement::create([
            'title'          => 'Arsip: Sosialisasi Pendataan Pemuda Berbasis NIK Terenkripsi 2025',
            'content'        => 'Kegiatan sosialisasi telah selesai dilaksanakan bersama seluruh operator desa dan kecamatan.',
            'show_as_banner' => false,
            'show_as_modal'  => false,
            'is_active'      => false,
            'publish_at'     => now()->subMonths(6),
            'expire_at'      => now()->subMonths(4),
            'created_by'     => $adminDispora->id,
        ]);

        // ---------------------------------------------------------------------
        // 2. ORGANISASI KEPEMUDAAN (7 OKP Lengkap)
        // ---------------------------------------------------------------------
        $okpKT      = Organization::where('name', 'Karang Taruna Kabupaten Muara Enim')->firstOrFail();
        $okpKNPI    = Organization::where('name', 'DPD KNPI Kabupaten Muara Enim')->firstOrFail();
        $okpPending = Organization::where('name', 'Forum Pemuda Kreatif Bukit Asam')->firstOrFail();

        $okpPramuka = Organization::create([
            'name'                    => 'Kwartir Cabang Gerakan Pramuka Muara Enim',
            'type'                    => 'pramuka',
            'description'             => 'Gerakan kepanduan dan pembinaan karakter kepemimpinan pemuda Pramuka Penegak & Pandega.',
            'local_village_id'        => $vPasar2->id,
            'legal_number'            => 'SK-KWARDA-SS/014/2023',
            'legal_date'              => '2023-08-14',
            'verification_status'     => 'approved',
            'is_operationally_active' => true,
            'verified_by'             => $adminDispora->id,
            'verified_at'             => now()->subMonths(10),
        ]);

        $okpAnsor = Organization::create([
            'name'                    => 'PC GP Ansor Kabupaten Muara Enim',
            'type'                    => 'keagamaan',
            'description'             => 'Organisasi kepemudaan keagamaan dan sosial kemasyarakatan di Kabupaten Muara Enim.',
            'local_village_id'        => $vTungkal->id,
            'legal_number'            => 'SK-PP-ANSOR/2024/118',
            'legal_date'              => '2024-03-05',
            'verification_status'     => 'approved',
            'is_operationally_active' => true,
            'verified_by'             => $adminDispora->id,
            'verified_at'             => now()->subMonths(7),
        ]);

        $okpPemudaMuh = Organization::create([
            'name'                    => 'PD Pemuda Muhammadiyah Muara Enim',
            'type'                    => 'keagamaan',
            'description'             => 'Gerakan dakwah, pendidikan, dan pemberdayaan ekonomi pemuda Kabupaten Muara Enim.',
            'local_village_id'        => $vAirLintang->id,
            'legal_number'            => 'SK-PWPM-SS/041/2024',
            'legal_date'              => '2024-05-20',
            'verification_status'     => 'approved',
            'is_operationally_active' => true,
            'verified_by'             => $adminDispora->id,
            'verified_at'             => now()->subMonths(5),
        ]);

        $okpKopiSemende = Organization::create([
            'name'                    => 'Komunitas Agribisnis & Kopi Muda Semende',
            'type'                    => 'komunitas',
            'description'             => 'Himpunan petani milenial dan pegiat hilirisasi kopi Semende dari Semende Darat Laut, Tengah, dan Ulu.',
            'local_village_id'        => $vSemendeDL->id,
            'legal_number'            => 'SK-DESA/PP-SDL/021/2025',
            'legal_date'              => '2025-01-11',
            'verification_status'     => 'approved',
            'is_operationally_active' => true,
            'verified_by'             => $adminDispora->id,
            'verified_at'             => now()->subMonths(3),
        ]);

        // Periode, Pengurus Inti & Laporan Tahunan untuk OKP
        $periodKT = OrganizationPeriod::create([
            'organization_id' => $okpKT->id,
            'label'           => 'Periode Bakti 2024–2027',
            'start_year'      => 2024,
            'end_year'        => 2027,
            'status'          => 'active',
        ]);
        foreach ([
            ['Muhammad Iqbal, S.H', 'Ketua Umum'],
            ['Rendra Saputra, S.Sos', 'Sekretaris Umum'],
            ['Lestari Wulandari, S.E', 'Bendahara Umum'],
            ['Ahmad Rizky Pratama, S.Kom', 'Ketua Bidang TI & Publikasi'],
        ] as [$officerName, $pos]) {
            OrganizationOfficer::create([
                'period_id'     => $periodKT->id,
                'name_snapshot' => $officerName,
                'position'      => $pos,
                'data_source'   => 'manual',
            ]);
        }

        OrganizationAnnualReport::create([
            'organization_id'         => $okpKT->id,
            'year'                    => 2025,
            'reported_members_total'  => 145,
            'reported_members_male'   => 85,
            'reported_members_female' => 60,
            'last_confirmed_at'       => now()->subMonths(4),
            'confirmed_by'            => $okpKT->primary_user_id,
        ]);

        $periodKNPI = OrganizationPeriod::create([
            'organization_id' => $okpKNPI->id,
            'label'           => 'Periode Kepengurusan 2023–2026',
            'start_year'      => 2023,
            'end_year'        => 2026,
            'status'          => 'active',
        ]);
        foreach ([
            ['Dian Permana, S.H', 'Ketua DPD'],
            ['Rizki Ramadhan, M.Pd', 'Sekretaris DPD'],
            ['Putri Anggraini, S.Ak', 'Bendahara DPD'],
        ] as [$officerName, $pos]) {
            OrganizationOfficer::create([
                'period_id'     => $periodKNPI->id,
                'name_snapshot' => $officerName,
                'position'      => $pos,
                'data_source'   => 'manual',
            ]);
        }

        OrganizationAnnualReport::create([
            'organization_id'         => $okpKNPI->id,
            'year'                    => 2026,
            'reported_members_total'  => 210,
            'reported_members_male'   => 125,
            'reported_members_female' => 85,
            'last_confirmed_at'       => now()->subWeeks(3),
            'confirmed_by'            => $okpKNPI->primary_user_id,
        ]);

        $periodPramuka = OrganizationPeriod::create([
            'organization_id' => $okpPramuka->id,
            'label'           => 'Masa Bakti 2023–2028',
            'start_year'      => 2023,
            'end_year'        => 2028,
            'status'          => 'active',
        ]);
        OrganizationOfficer::create([
            'period_id'     => $periodPramuka->id,
            'name_snapshot' => 'Agung Setiawan, S.Pd',
            'position'      => 'Ketua Dewan Kerja Cabang',
            'data_source'   => 'manual',
        ]);

        // ---------------------------------------------------------------------
        // 3. KEGIATAN & PELATIHAN KEPEMUDAAN (6 Kegiatan)
        // ---------------------------------------------------------------------
        $typePelatihan = ActivityType::firstOrCreate(['name' => 'Pelatihan & Workshop']);
        $typeJambore   = ActivityType::firstOrCreate(['name' => 'Jambore & Kemah Pemuda']);
        $typeBaksos    = ActivityType::firstOrCreate(['name' => 'Bakti Sosial & Gotong Royong']);
        $typeLomba     = ActivityType::firstOrCreate(['name' => 'Kompetisi & Lomba']);
        $typeSeminar   = ActivityType::firstOrCreate(['name' => 'Sosialisasi & Seminar']);

        $agencyDispora = Agency::firstOrCreate(
            ['name' => 'Dinas Kepemudaan dan Olahraga Kabupaten Muara Enim'],
            ['type' => 'Dispora', 'is_active' => true]
        );

        $actWirausaha = Activity::create([
            'name'                => 'Pelatihan Wirausaha Muda & Inkubasi Bisnis Digital 2026',
            'activity_type_id'    => $typePelatihan->id,
            'agency_id'           => $agencyDispora->id,
            'organization_id'     => $okpKNPI->id,
            'start_date'          => '2026-03-10',
            'end_date'            => '2026-03-13',
            'location'            => 'Gedung Kesenian Putri Dayang Rindu, Muara Enim',
            'description'         => 'Inkubasi bisnis digital, pengemasan produk UMKM, dan pemasaran e-commerce bagi pemuda kreatif daerah.',
            'data_source'         => 'official',
            'verification_status' => 'approved',
            'activity_status'     => Activity::STATUS_OFFICIAL,
            'created_by'          => $adminDispora->id,
        ]);

        $actJambore = Activity::create([
            'name'                => 'Jambore Pemuda Serasan Sekundang 2026',
            'activity_type_id'    => $typeJambore->id,
            'agency_id'           => $agencyDispora->id,
            'organization_id'     => $okpPramuka->id,
            'start_date'          => '2026-05-18',
            'end_date'            => '2026-05-21',
            'location'            => 'Bumi Perkemahan Danau Shuji, Kecamatan Lembak',
            'description'         => 'Perkemahan akbar kepemudaan, wawasan kebangsaan, dan pertukaran inovasi pemuda 22 kecamatan.',
            'data_source'         => 'official',
            'verification_status' => 'approved',
            'activity_status'     => Activity::STATUS_OFFICIAL,
            'created_by'          => $adminDispora->id,
        ]);

        $actBaksos = Activity::create([
            'name'                => 'Aksi Pemuda Bersih Sungai Enim & Penghijauan',
            'activity_type_id'    => $typeBaksos->id,
            'agency_id'           => $agencyDispora->id,
            'organization_id'     => $okpKT->id,
            'start_date'          => '2026-06-05',
            'end_date'            => '2026-06-05',
            'location'            => 'Bantaran Sungai Enim, Kelurahan Pasar I',
            'description'         => 'Gerakan peduli lingkungan dan penanaman 300 bibit pohon bersama Karang Taruna.',
            'data_source'         => 'official',
            'verification_status' => 'approved',
            'activity_status'     => Activity::STATUS_OFFICIAL,
            'created_by'          => $adminDispora->id,
        ]);

        $actPelopor = Activity::create([
            'name'                => 'Seleksi Pemuda Pelopor Tingkat Kabupaten Muara Enim 2026',
            'activity_type_id'    => $typeLomba->id,
            'agency_id'           => $agencyDispora->id,
            'start_date'          => '2026-07-15',
            'end_date'            => '2026-07-17',
            'location'            => 'Balai Agung Serasan Sekundang, Muara Enim',
            'description'         => 'Penilaian kepeloporan pemuda bidang pendidikan, teknologi, pangan, pengelolaan SDA, dan seni budaya.',
            'data_source'         => 'official',
            'verification_status' => 'approved',
            'activity_status'     => Activity::STATUS_OFFICIAL,
            'created_by'          => $adminDispora->id,
        ]);

        $actKepemimpinan = Activity::create([
            'name'                => 'Latihan Kepemimpinan Manajemen Organisasi (LKMO) OKP',
            'activity_type_id'    => $typeSeminar->id,
            'agency_id'           => $agencyDispora->id,
            'organization_id'     => $okpAnsor->id,
            'start_date'          => '2026-08-22',
            'end_date'            => '2026-08-23',
            'location'            => 'Aula Hotel Griya Serasan Sekundang',
            'description'         => 'Peningkatan kapasitas tata kelola administrasi dan akuntabilitas pengurus OKP daerah.',
            'data_source'         => 'official',
            'verification_status' => 'approved',
            'activity_status'     => Activity::STATUS_VERIFIED,
            'created_by'          => $adminDispora->id,
        ]);

        Activity::create([
            'name'                => 'Muara Enim Youth Tech & Creative Festival 2026',
            'activity_type_id'    => $typeLomba->id,
            'organization_id'     => $okpPending->id,
            'start_date'          => '2026-12-18',
            'end_date'            => '2026-12-20',
            'location'            => 'Taman Adipura Tanjung Enim',
            'description'         => 'Usulan festival ekonomi kreatif, hackathon pemuda, dan pameran produk UMKM generasi muda.',
            'data_source'         => 'proposed',
            'verification_status' => 'pending_dispora',
            'activity_status'     => Activity::STATUS_PROPOSED,
            'created_by'          => $okpPending->primary_user_id,
        ]);

        // ---------------------------------------------------------------------
        // 4. DATA PEMUDA LENGKAP (35 Profil — Approved, Antrean 3 Level, Revisi, Draft, & Unclaimed)
        // ---------------------------------------------------------------------

        // 4A. Pemuda Utama Demo ('pemuda.demo') — APPROVED, Prestasi Nasional & Provinsi, OKP, Wirausaha, E-Card Ready
        $nikDemo = '1603011508020001';
        $youthDemo = Youth::create([
            'user_id'              => $userPemudaDemo->id,
            'name'                 => 'Ahmad Rizky Pratama, S.Kom',
            'encrypted_nik'        => $nikService->encrypt($nikDemo),
            'nik_fingerprint'      => $nikService->fingerprint($nikDemo),
            'birth_date'           => Carbon::parse('2002-08-15'),
            'birth_place'          => 'Muara Enim',
            'gender'               => 'L',
            'identity_village_id'  => $vPasar1->id,
            'identity_address'     => 'Jl. Jenderal Sudirman No. 45 RT 02 RW 01, Pasar I',
            'domicile_village_id'  => $vPasar1->id,
            'domicile_address'     => 'Jl. Jenderal Sudirman No. 45 RT 02 RW 01, Pasar I',
            'reporting_village_id' => $vPasar1->id,
            'education_level_id'   => $eduS1,
            'school_name'          => 'Universitas Sriwijaya',
            'student_status'       => 'tidak',
            'employment_status'    => 'wirausaha',
            'data_year'            => 2026,
            'last_confirmed_at'    => now()->subDays(12),
            'submission_status'    => 'approved',
            'residency_status'     => 'verified_local',
            'verified_local_at'    => now()->subMonths(2),
            'approved_at'          => now()->subMonths(2),
            'created_by'           => $userPemudaDemo->id,
            'approved_by'          => $adminDispora->id,
            'phone'                => '081278901234',
            'email'                => 'ahmad.rizky@example.com',
        ]);
        $youthDemo->interests()->sync([$interestIds['ekonomi'] ?? 1, $interestIds['teknologi'] ?? 3]);
        YouthAchievement::create([
            'youth_id'    => $youthDemo->id,
            'title'       => 'Juara 1 Pemuda Pelopor Bidang Inovasi Teknologi',
            'level'       => 'nasional',
            'year'        => 2025,
            'description' => 'Kemenpora RI — Sistem Pemasaran Digital Kopi Semende',
        ]);
        YouthAchievement::create([
            'youth_id'    => $youthDemo->id,
            'title'       => 'Terbaik 1 Hackathon Pemuda Sumsel',
            'level'       => 'provinsi',
            'year'        => 2024,
            'description' => 'Dispora Provinsi Sumatera Selatan',
        ]);
        YouthBusiness::create([
            'youth_id'         => $youthDemo->id,
            'business_name'    => 'Serasan Digital Creative Studio',
            'type'             => 'Teknologi & Jasa Digital',
            'description'      => 'Jasa pengembangan web, branding produk UMKM, dan pemasaran digital.',
            'established_year' => 2024,
        ]);
        Membership::create([
            'youth_id'            => $youthDemo->id,
            'organization_id'     => $okpKT->id,
            'position'            => 'Ketua Bidang TI & Publikasi',
            'start_year'          => 2024,
            'is_current'          => true,
            'verification_status' => 'approved',
        ]);
        Participation::create(['youth_id' => $youthDemo->id, 'activity_id' => $actWirausaha->id, 'status' => 'verified']);
        Participation::create(['youth_id' => $youthDemo->id, 'activity_id' => $actPelopor->id, 'status' => 'verified']);

        // 4B. 23 Pemuda APPROVED & VERIFIED LOCAL tersebar lintas 12 Kecamatan (usia 17–29 thn, L & P)
        $approvedDataset = [
            ['Salsa Nabila Putri', 'P', '2004-03-21', 'Muara Enim', $vPasar1, $eduS1, 'Universitas Sriwijaya', 'kuliah', 'pelajar', $okpKNPI, 'Wakil Sekretaris', ['Juara 1 Duta Pemuda Bahari Sumsel', 'provinsi', 2025, 'Dispora Provinsi Sumsel'], null],
            ['M. Arif Budiman', 'L', '1999-11-04', 'Tanjung Enim', $vTanjungEnim, $eduS1, 'Politeknik Negeri Sriwijaya', 'tidak', 'bekerja', $okpKT, 'Koordinator Wilayah Lawang Kidul', ['Finalis Pemuda Pelopor Nasional Bidang Pangan', 'nasional', 2025, 'Kemenpora RI'], ['Kopi Tugu Bukit Asam', 'Kuliner & Kopi', 2023]],
            ['Rindi Antika Sari', 'P', '2001-07-12', 'Muara Enim', $vPasar2, $eduS1, 'UIN Raden Fatah Palembang', 'tidak', 'bekerja', $okpPramuka, 'Pembina Pramuka Penegak', ['Medali Emas Jambore Nasional Pramuka', 'nasional', 2024, 'Kwartir Nasional'], null],
            ['Dimas Anggara Putra', 'L', '2006-05-19', 'Tanjung Enim', $vLingga, $eduSMA, 'SMAN 1 Lawang Kidul', 'sekolah', 'pelajar', $okpPramuka, 'Anggota DKC', ['Juara 1 Atletik 400m POPDA Sumsel', 'provinsi', 2025, 'Dispora Provinsi Sumsel'], null],
            ['Aulia Rahmawati', 'P', '2003-09-08', 'Muara Enim', $vKarangRaja, $eduD3, 'Poltekkes Kemenkes Palembang', 'tidak', 'bekerja', $okpKT, 'Sekretaris Karang Taruna Desa', ['Juara 2 Relawan Muda Kesehatan', 'kabupaten', 2025, 'Pemkab Muara Enim'], null],
            ['Bayu Setiawan', 'L', '1998-01-27', 'Semende', $vSemendeDL, $eduS1, 'Universitas Bengkulu', 'tidak', 'wirausaha', $okpKopiSemende, 'Ketua Komunitas', ['Penghargaan Petani Milenial Terbaik Asia Tenggara (Delegasi)', 'internasional', 2025, 'ASEAN Youth Agri Forum'], ['Roastery Kopi Arabika Semende', 'Agribisnis', 2022]],
            ['Intan Permata Dewi', 'P', '2005-02-14', 'Gelumbang', $vGelumbang, $eduSMA, 'SMAN 1 Gelumbang', 'sekolah', 'pelajar', $okpKNPI, 'Anggota Bidang Seni', ['Juara 1 Tari Kreasi Serasan Sekundang', 'kabupaten', 2025, 'Dispora Muara Enim'], null],
            ['Fikri Haikal', 'L', '2000-10-30', 'Muara Enim', $vTungkal, $eduS2, 'Universitas Gadjah Mada', 'tidak', 'bekerja', $okpAnsor, 'Wakil Ketua', ['Delegasi Pertukaran Pemuda Antar Negara (PPAN)', 'internasional', 2024, 'Kemenpora RI — ASEAN-Japan'], null],
            ['Putri Melani', 'P', '2002-04-17', 'Tanjung Agung', $vTanjungAgung, $eduS1, 'Universitas Muhammadiyah Palembang', 'tidak', 'wirausaha', $okpPemudaMuh, 'Bendahara Bidang Ekonomi', ['Juara 1 Wirausaha Muda Kreatif Muara Enim', 'kabupaten', 2026, 'Dispora Muara Enim'], ['Songket & Craft Tanjung Agung', 'Kerajinan Tangan', 2024]],
            ['Reza Pahlevi', 'L', '2003-06-11', 'Ujan Mas', $vUjanMas, $eduD3, 'Politeknik Akamigas Palembang', 'tidak', 'bekerja', $okpKT, 'Anggota', ['Juara 2 Pencak Silat Porprov Sumsel', 'provinsi', 2025, 'KONI Sumatera Selatan'], null],
            ['Dewi Sartika', 'P', '1997-12-03', 'Gunung Megang', $vGunungMegang, $eduS1, 'Universitas Bina Darma', 'tidak', 'wirausaha', $okpKNPI, 'Koordinator Kecamatan', ['Juara 1 Inovasi Olahan Pangan Lokal', 'provinsi', 2024, 'Dinas Koperasi & UMKM Sumsel'], ['Keripik Nanas Gunung Megang', 'Kuliner UMKM', 2021]],
            ['Ilham Akbar', 'L', '2007-08-25', 'Muara Enim', $vAirLintang, $eduSMA, 'SMAN 1 Muara Enim', 'sekolah', 'pelajar', $okpPramuka, 'Anggota', ['Juara 1 Olimpiade Robotika Pelajar Sumsel', 'provinsi', 2026, 'Disdik Sumsel'], null],
            ['Tiara Kusuma', 'P', '2004-11-16', 'Lawang Kidul', $vTegalRejo, $eduS1, 'Universitas Sriwijaya', 'kuliah', 'pelajar', $okpKT, 'Anggota', ['Juara 2 Debat Bahasa Inggris Mahasiswa', 'nasional', 2025, 'Kemendikbudristek'], null],
            ['Yoga Pratama', 'L', '2001-03-09', 'Lembak', $vLembak, $eduSMA, 'SMKN 1 Gelumbang', 'tidak', 'wirausaha', $okpKT, 'Ketua Karang Taruna Desa', ['Juara 1 Penggerak Wisata Danau Shuji', 'kabupaten', 2025, 'Pemkab Muara Enim'], ['Wisata Kuliner Danau Shuji', 'Pariwisata & Kuliner', 2023]],
            ['Citra Kirana', 'P', '2000-05-22', 'Rambang Niru', $vRambangNiru, $eduS1, 'Universitas PGRI Palembang', 'tidak', 'bekerja', $okpPemudaMuh, 'Anggota', null, null],
            ['Rama Saputra', 'L', '2005-09-14', 'Lubai', $vLubai, $eduSMA, 'SMAN 1 Lubai', 'sekolah', 'pelajar', $okpAnsor, 'Anggota', ['Juara 3 Futsal Pemuda Cup Muara Enim', 'kabupaten', 2025, 'Dispora Muara Enim'], null],
            ['Wulan Dari', 'P', '1999-07-28', 'Semende Ulu', $vSemendeDU, $eduS1, 'Universitas Sriwijaya', 'tidak', 'wirausaha', $okpKopiSemende, 'Sekretaris Komunitas', ['Juara 2 Barista Muda Sumatera Selatan', 'provinsi', 2025, 'Asosiasi Kopi Sumsel'], ['Kedai Kopi Aremantai', 'Kuliner & Kopi', 2023]],
            ['Hafiz Maulana', 'L', '2002-12-19', 'Panang Enim', $vPanangEnim, $eduD3, 'Politeknik Negeri Sriwijaya', 'tidak', 'bekerja', $okpKNPI, 'Anggota', null, null],
            ['Nabila Azzahra', 'P', '2008-04-06', 'Muara Enim', $vPasar1, $eduSMA, 'MAN 1 Muara Enim', 'sekolah', 'pelajar', $okpPramuka, 'Anggota', ['Juara 1 MTQ Remaja Kabupaten Muara Enim', 'kabupaten', 2026, 'LPTQ Muara Enim'], null],
            ['Galih Permadi', 'L', '2003-02-11', 'Lawang Kidul', $vTanjungEnim, $eduS1, 'Institut Teknologi Sumatera', 'kuliah', 'pelajar', $okpKNPI, 'Anggota Bidang Teknologi', ['Finalis Inovasi Energi Terbarukan Mahasiswa', 'nasional', 2025, 'Kementerian ESDM'], null],
            ['Ratna Sari', 'P', '2001-08-03', 'Gelumbang', $vGelumbang, $eduS1, 'Universitas Tridinanti', 'tidak', 'bekerja', $okpKT, 'Anggota', null, null],
            ['Bima Sakti Nugraha', 'L', '2004-01-15', 'Muara Enim', $vKarangRaja, $eduD3, 'Politeknik Pariwisata Palembang', 'kuliah', 'pelajar', $okpKT, 'Anggota', ['Juara 1 Bujang Gadis Muara Enim', 'kabupaten', 2025, 'Dispar & Dispora Muara Enim'], null],
            ['Eka Fitriani', 'P', '1998-06-30', 'Tanjung Agung', $vTanjungAgung, $eduS1, 'Universitas Sriwijaya', 'tidak', 'bekerja', $okpAnsor, 'Anggota', ['Juara 2 Pemuda Pelopor Bidang Pendidikan', 'kabupaten', 2024, 'Dispora Muara Enim'], null],
        ];

        $counter = 10;
        foreach ($approvedDataset as $row) {
            [$name, $gender, $dob, $pob, $village, $eduId, $school, $studentSt, $empSt, $org, $pos, $ach, $biz] = $row;
            $nik = '160301' . ($gender === 'P' ? '52' : '12') . sprintf('%08d', $counter++);

            $y = Youth::create([
                'name'                 => $name,
                'encrypted_nik'        => $nikService->encrypt($nik),
                'nik_fingerprint'      => $nikService->fingerprint($nik),
                'birth_date'           => Carbon::parse($dob),
                'birth_place'          => $pob,
                'gender'               => $gender,
                'identity_village_id'  => $village->id,
                'identity_address'     => 'Desa/Kel. ' . $village->name . ', Kec. ' . $village->district->name,
                'domicile_village_id'  => $village->id,
                'domicile_address'     => 'Desa/Kel. ' . $village->name . ', Kec. ' . $village->district->name,
                'reporting_village_id' => $village->id,
                'education_level_id'   => $eduId,
                'school_name'          => $school,
                'student_status'       => $studentSt,
                'employment_status'    => $empSt,
                'data_year'            => 2026,
                'last_confirmed_at'    => now()->subDays(rand(5, 45)),
                'submission_status'    => 'approved',
                'residency_status'     => 'verified_local',
                'verified_local_at'    => now()->subDays(rand(15, 90)),
                'approved_at'          => now()->subDays(rand(15, 90)),
                'created_by'           => $adminDispora->id,
                'approved_by'          => $adminDispora->id,
                'phone'                => '0812789' . sprintf('%05d', $counter),
            ]);

            $y->interests()->sync([$interestIds->values()->random()]);

            if ($org) {
                Membership::create([
                    'youth_id'            => $y->id,
                    'organization_id'     => $org->id,
                    'position'            => $pos,
                    'start_year'          => 2024,
                    'is_current'          => true,
                    'verification_status' => 'approved',
                ]);
            }

            if ($ach) {
                YouthAchievement::create([
                    'youth_id'    => $y->id,
                    'title'       => $ach[0],
                    'level'       => $ach[1],
                    'year'        => $ach[2],
                    'description' => $ach[3],
                ]);
            }

            if ($biz) {
                YouthBusiness::create([
                    'youth_id'         => $y->id,
                    'business_name'    => $biz[0],
                    'type'             => $biz[1],
                    'established_year' => $biz[2],
                ]);
            }

            Participation::create([
                'youth_id'    => $y->id,
                'activity_id' => ($counter % 2 === 0) ? $actJambore->id : $actBaksos->id,
                'status'      => 'verified',
            ]);
        }

        // 4C. ANTREAN VERIFIKASI TAHAP DESA (3 Pengajuan — termasuk akun 'pemuda.proses')
        $pendingDesaList = [
            [$userPemudaProses, 'Siti Aisyah Ramadhani', 'P', '2004-06-14', 'Muara Enim', $vPasar1, '1603015406040021'],
            [null, 'Rendy Kurniawan', 'L', '2003-04-09', 'Muara Enim', $vPasar1, '1603010904030022'],
            [null, 'Vina Oktaviani', 'P', '2005-10-12', 'Tanjung Enim', $vTanjungEnim, '1603025210050023'],
        ];
        foreach ($pendingDesaList as $idx => [$usr, $name, $gender, $dob, $pob, $vlg, $nik]) {
            $y = Youth::create([
                'user_id'              => $usr?->id,
                'name'                 => $name,
                'encrypted_nik'        => $nikService->encrypt($nik),
                'nik_fingerprint'      => $nikService->fingerprint($nik),
                'birth_date'           => Carbon::parse($dob),
                'birth_place'          => $pob,
                'gender'               => $gender,
                'identity_village_id'  => $vlg->id,
                'domicile_village_id'  => $vlg->id,
                'reporting_village_id' => $vlg->id,
                'education_level_id'   => $eduSMA,
                'school_name'          => 'SMAN 1 ' . $vlg->district->name,
                'submission_status'    => 'pending_desa',
                'residency_status'     => 'pending_review',
                'data_year'            => 2026,
                'created_by'           => $usr?->id ?? $opDesaPasarSatu->id,
            ]);
            Document::create([
                'owner_type'      => Youth::class,
                'owner_id'        => $y->id,
                'storage_key'     => $dummyPdfPath,
                'original_name'   => 'ktp-' . ($idx + 1) . '.pdf',
                'document_type'   => 'ktp',
                'mime_type'       => 'application/pdf',
                'file_size_bytes' => 540,
                'uploaded_by'     => $usr?->id ?? $opDesaPasarSatu->id,
            ]);
            Submission::create([
                'subject_type'    => Youth::class,
                'subject_id'      => $y->id,
                'submission_type' => 'registration',
                'version'         => 1,
                'status'          => 'pending_desa',
                'current_stage'   => 'desa',
                'submitted_by'    => $usr?->id ?? $adminDispora->id,
                'submitted_at'    => now()->subDays(2 - min($idx, 1)),
                'is_active'       => true,
            ]);
        }

        // 4D. ANTREAN VERIFIKASI TAHAP KECAMATAN (3 Pengajuan — sudah disetujui Desa)
        $pendingKecList = [
            ['Dicky Firmansyah', 'L', '2001-09-18', 'Muara Enim', $vPasar1, $opDesaPasarSatu, '1603011809010031'],
            ['Lina Marlina', 'P', '2002-11-23', 'Muara Enim', $vKarangRaja, $opDesaKarangRaja, '1603016311020032'],
            ['Wahyu Hidayat', 'L', '2000-02-07', 'Tanjung Enim', $vTanjungEnim, $opDesaTanjungEnim, '1603020702000033'],
        ];
        foreach ($pendingKecList as $idx => [$name, $gender, $dob, $pob, $vlg, $opDesa, $nik]) {
            $y = Youth::create([
                'name'                 => $name,
                'encrypted_nik'        => $nikService->encrypt($nik),
                'nik_fingerprint'      => $nikService->fingerprint($nik),
                'birth_date'           => Carbon::parse($dob),
                'birth_place'          => $pob,
                'gender'               => $gender,
                'identity_village_id'  => $vlg->id,
                'domicile_village_id'  => $vlg->id,
                'reporting_village_id' => $vlg->id,
                'education_level_id'   => $eduS1,
                'school_name'          => 'Universitas Sriwijaya',
                'submission_status'    => 'pending_kecamatan',
                'residency_status'     => 'pending_review',
                'data_year'            => 2026,
                'created_by'           => $opDesa->id,
            ]);
            Document::create([
                'owner_type'      => Youth::class,
                'owner_id'        => $y->id,
                'storage_key'     => $dummyPdfPath,
                'original_name'   => 'ktp-kec-' . ($idx + 1) . '.pdf',
                'document_type'   => 'ktp',
                'mime_type'       => 'application/pdf',
                'file_size_bytes' => 540,
                'uploaded_by'     => $opDesa->id,
            ]);
            $sub = Submission::create([
                'subject_type'    => Youth::class,
                'subject_id'      => $y->id,
                'submission_type' => 'registration',
                'version'         => 1,
                'status'          => 'pending_kecamatan',
                'current_stage'   => 'kecamatan',
                'submitted_by'    => $adminDispora->id,
                'submitted_at'    => now()->subDays(4),
                'is_active'       => true,
            ]);
            VerificationAction::create([
                'submission_id' => $sub->id,
                'stage'         => 'desa',
                'action'        => 'approve',
                'reason'        => 'Domisili dan KTP sesuai data kependudukan desa.',
                'actor_id'      => $opDesa->id,
                'acted_at'      => now()->subDays(2),
            ]);
        }

        // 4E. ANTREAN VERIFIKASI TAHAP DISPORA (3 Pengajuan — sudah disetujui Desa & Kecamatan)
        $pendingDisporaList = [
            ['Naufal Rafi Al-Hakim', 'L', '2003-01-11', 'Muara Enim', $vPasar1, $opDesaPasarSatu, $opKecMuaraEnim, '1603011101030041'],
            ['Shinta Bela Pratiwi', 'P', '2001-05-26', 'Muara Enim', $vKarangRaja, $opDesaKarangRaja, $opKecMuaraEnim, '1603016605010042'],
            ['Aditya Nugroho', 'L', '1999-08-19', 'Tanjung Enim', $vTanjungEnim, $opDesaTanjungEnim, $opKecLawangKidul, '1603021908990043'],
        ];
        foreach ($pendingDisporaList as $idx => [$name, $gender, $dob, $pob, $vlg, $opDesa, $opKec, $nik]) {
            $y = Youth::create([
                'name'                 => $name,
                'encrypted_nik'        => $nikService->encrypt($nik),
                'nik_fingerprint'      => $nikService->fingerprint($nik),
                'birth_date'           => Carbon::parse($dob),
                'birth_place'          => $pob,
                'gender'               => $gender,
                'identity_village_id'  => $vlg->id,
                'domicile_village_id'  => $vlg->id,
                'reporting_village_id' => $vlg->id,
                'education_level_id'   => $eduS1,
                'school_name'          => 'Universitas Sriwijaya',
                'submission_status'    => 'pending_dispora',
                'residency_status'     => 'pending_review',
                'data_year'            => 2026,
                'created_by'           => $opDesa->id,
            ]);
            Document::create([
                'owner_type'      => Youth::class,
                'owner_id'        => $y->id,
                'storage_key'     => $dummyPdfPath,
                'original_name'   => 'ktp-dispora-' . ($idx + 1) . '.pdf',
                'document_type'   => 'ktp',
                'mime_type'       => 'application/pdf',
                'file_size_bytes' => 540,
                'uploaded_by'     => $opDesa->id,
            ]);
            $sub = Submission::create([
                'subject_type'    => Youth::class,
                'subject_id'      => $y->id,
                'submission_type' => 'registration',
                'version'         => 1,
                'status'          => 'pending_dispora',
                'current_stage'   => 'dispora',
                'submitted_by'    => $opDesa->id,
                'submitted_at'    => now()->subDays(5),
                'is_active'       => true,
            ]);
            VerificationAction::create([
                'submission_id' => $sub->id,
                'stage'         => 'desa',
                'action'        => 'approve',
                'reason'        => 'Diverifikasi valid di tingkat kelurahan/desa.',
                'actor_id'      => $opDesa->id,
                'acted_at'      => now()->subDays(4),
            ]);
            VerificationAction::create([
                'submission_id' => $sub->id,
                'stage'         => 'kecamatan',
                'action'        => 'approve',
                'reason'        => 'Berkas lengkap, diteruskan ke Dispora untuk pengesahan akhir.',
                'actor_id'      => $opKec->id,
                'acted_at'      => now()->subDays(2),
            ]);
        }

        // 4F. Pemuda PERLU REVISI ('pemuda.revisi')
        $nikRevisi = '1603011703020051';
        $youthRevisi = Youth::create([
            'user_id'              => $userPemudaRevisi->id,
            'name'                 => 'M. Farhan Al-Faruq',
            'encrypted_nik'        => $nikService->encrypt($nikRevisi),
            'nik_fingerprint'      => $nikService->fingerprint($nikRevisi),
            'birth_date'           => Carbon::parse('2002-03-17'),
            'birth_place'          => 'Muara Enim',
            'gender'               => 'L',
            'identity_village_id'  => $vPasar1->id,
            'domicile_village_id'  => $vPasar1->id,
            'reporting_village_id' => $vPasar1->id,
            'education_level_id'   => $eduSMA,
            'submission_status'    => 'needs_revision',
            'revision_reason'      => 'Foto KTP tampak buram pada bagian nomor NIK. Mohon unggah ulang foto KTP atau KK yang lebih terang dan jelas.',
            'residency_status'     => 'pending_review',
            'data_year'            => 2026,
            'created_by'           => $userPemudaRevisi->id,
        ]);
        $subRev = Submission::create([
            'subject_type'    => Youth::class,
            'subject_id'      => $youthRevisi->id,
            'submission_type' => 'registration',
            'version'         => 1,
            'status'          => 'needs_revision',
            'current_stage'   => 'desa',
            'submitted_by'    => $userPemudaRevisi->id,
            'submitted_at'    => now()->subDays(3),
            'is_active'       => true,
        ]);
        VerificationAction::create([
            'submission_id' => $subRev->id,
            'stage'         => 'desa',
            'action'        => 'return',
            'reason'        => 'Foto KTP tampak buram pada bagian nomor NIK. Mohon unggah ulang foto KTP/KK yang jelas.',
            'actor_id'      => $opDesaPasarSatu->id,
            'acted_at'      => now()->subDay(),
        ]);

        // 4G. Pemuda DRAFT ('pemuda.draft')
        $nikDraft = '1603015507050052';
        Youth::create([
            'user_id'              => $userPemudaDraft->id,
            'name'                 => 'Nadia Putri Maharani',
            'encrypted_nik'        => $nikService->encrypt($nikDraft),
            'nik_fingerprint'      => $nikService->fingerprint($nikDraft),
            'birth_date'           => Carbon::parse('2005-07-15'),
            'birth_place'          => 'Muara Enim',
            'gender'               => 'P',
            'identity_village_id'  => $vPasar1->id,
            'reporting_village_id' => $vPasar1->id,
            'submission_status'    => 'draft',
            'data_year'            => 2026,
            'created_by'           => $userPemudaDraft->id,
        ]);

        // 4H. Pemuda Inputan Operator Tanpa Akun (UNCLAIMED — khusus demo Cek NIK & Klaim Akun Profil!)
        // NIK: 1603011205030099 | Tanggal Lahir: 2003-05-12
        $nikUnclaimed = '1603011205030099';
        $youthUnclaimed = Youth::create([
            'user_id'              => null,
            'name'                 => 'Teguh Santoso (Inputan Operator Desa)',
            'encrypted_nik'        => $nikService->encrypt($nikUnclaimed),
            'nik_fingerprint'      => $nikService->fingerprint($nikUnclaimed),
            'birth_date'           => Carbon::parse('2003-05-12'),
            'birth_place'          => 'Muara Enim',
            'gender'               => 'L',
            'identity_village_id'  => $vPasar1->id,
            'domicile_village_id'  => $vPasar1->id,
            'reporting_village_id' => $vPasar1->id,
            'education_level_id'   => $eduSMA,
            'school_name'          => 'SMKN 1 Muara Enim',
            'submission_status'    => 'approved',
            'residency_status'     => 'verified_local',
            'verified_local_at'    => now()->subDays(10),
            'approved_at'          => now()->subDays(10),
            'data_year'            => 2026,
            'created_by'           => $opDesaPasarSatu->id,
            'approved_by'          => $adminDispora->id,
        ]);

        // 4I. Tambah 2 Klaim Keanggotaan OKP Menunggu Konfirmasi Pengurus Karang Taruna (untuk demo menu Konfirmasi OKP!)
        Membership::create([
            'youth_id'            => $youthUnclaimed->id,
            'organization_id'     => $okpKT->id,
            'position'            => 'Anggota Seksi Olahraga',
            'start_year'          => 2026,
            'is_current'          => true,
            'verification_status' => 'submitted',
        ]);
        Membership::create([
            'youth_id'            => $youthRevisi->id,
            'organization_id'     => $okpKT->id,
            'position'            => 'Anggota Muda',
            'start_year'          => 2026,
            'is_current'          => true,
            'verification_status' => 'submitted',
        ]);

        // ---------------------------------------------------------------------
        // 5. TIKET PUSAT BANTUAN AKUN (3 Tiket — Baru, Diproses, Selesai)
        // ---------------------------------------------------------------------
        $contact1 = '081278900011';
        SupportRequest::create([
            'ticket_code'            => 'HLP-202612-0001',
            'issue_type'             => 'lupa_username',
            'applicant_name'         => 'Rendy Kurniawan',
            'region_or_organization' => 'Kelurahan Pasar I, Kec. Muara Enim',
            'contact_channel'        => 'phone',
            'contact_value'          => $contact1,
            'description'            => 'Mohon bantuan pengecekan username akun saya yang dibuat saat sosialisasi desa bulan lalu.',
            'status'                 => 'baru',
        ]);

        $contact2 = 'siti.aisyah@example.com';
        SupportRequest::create([
            'ticket_code'            => 'HLP-202612-0002',
            'issue_type'             => 'ganti_kontak',
            'applicant_name'         => 'Siti Aisyah Ramadhani',
            'region_or_organization' => 'Kelurahan Pasar I, Kec. Muara Enim',
            'contact_channel'        => 'email',
            'contact_value'          => $contact2,
            'description'            => 'Nomor WhatsApp lama sudah tidak aktif, mohon pembaruan ke nomor baru.',
            'status'                 => 'sedang_diproses',
            'assigned_to'            => $verifikatorDispora->id,
            'related_user_id'        => $userPemudaProses->id,
        ]);

        $contact3 = 'ahmad.rizky@example.com';
        SupportRequest::create([
            'ticket_code'            => 'HLP-202612-0003',
            'issue_type'             => 'tidak_bisa_masuk',
            'applicant_name'         => 'Ahmad Rizky Pratama',
            'region_or_organization' => 'Karang Taruna Kab. Muara Enim',
            'contact_channel'        => 'email',
            'contact_value'          => $contact3,
            'description'            => 'Sempat salah kata sandi 3 kali saat login pertama kali.',
            'status'                 => 'selesai',
            'assigned_to'            => $adminDispora->id,
            'identity_verified_by'   => $adminDispora->id,
            'identity_verified_at'   => now()->subDays(5),
            'verification_method'    => 'Konfirmasi Tatap Muka / KTP Asli',
            'resolution_notes'       => 'Kata sandi sementara telah diberikan dan akun telah berhasil masuk kembali.',
            'related_user_id'        => $userPemudaDemo->id,
            'resolved_at'            => now()->subDays(5),
        ]);

        // ---------------------------------------------------------------------
        // 6. AUDIT TRAIL LOGS KRONOLOGIS (Transparansi & Akuntabilitas)
        // ---------------------------------------------------------------------
        $auditEntries = [
            [$adminDispora->id, 'announcement_created', Announcement::class, 1, ['new_status' => 'active'], 3],
            [$adminDispora->id, 'activity_created', Activity::class, $actWirausaha->id, ['new_status' => 'official'], 4],
            [$adminDispora->id, 'organization_status_updated', Organization::class, $okpKT->id, ['old_status' => 'pending_dispora', 'new_status' => 'approved'], 6],
            [$opDesaPasarSatu->id, 'approve_desa', Youth::class, $youthDemo->id, ['old_status' => 'pending_desa', 'new_status' => 'pending_kecamatan'], 15],
            [$opKecMuaraEnim->id, 'approve_kecamatan', Youth::class, $youthDemo->id, ['old_status' => 'pending_kecamatan', 'new_status' => 'pending_dispora'], 14],
            [$verifikatorDispora->id, 'approve_dispora', Youth::class, $youthDemo->id, ['old_status' => 'pending_dispora', 'new_status' => 'approved'], 13],
            [$opDesaPasarSatu->id, 'return_revision', Youth::class, $youthRevisi->id, ['old_status' => 'pending_desa', 'new_status' => 'needs_revision'], 1],
            [$opDesaPasarSatu->id, 'operator_created_youth', Youth::class, $youthUnclaimed->id, ['actor_role' => 'operator_desa', 'new_status' => 'approved'], 10],
            [$verifikatorDispora->id, 'access_document', Youth::class, $youthDemo->id, ['actor_role' => 'verifikator_dispora'], 2],
            [$adminDispora->id, 'support_ticket_resolved', SupportRequest::class, 3, ['new_status' => 'selesai'], 5],
        ];

        foreach ($auditEntries as [$uid, $action, $stype, $sid, $ctx, $daysAgo]) {
            AuditLog::create([
                'user_id'      => $uid,
                'action'       => $action,
                'subject_type' => $stype,
                'subject_id'   => $sid,
                'ip_address'   => '127.0.0.1',
                'user_agent'   => 'Portal Kepemudaan Muara Enim / Demo Presentasi',
                'context'      => $ctx,
                'logged_at'    => now()->subDays($daysAgo),
            ]);
        }
    }
}
