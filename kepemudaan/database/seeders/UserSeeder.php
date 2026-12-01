<?php

namespace Database\Seeders;

use App\Models\District;
use App\Models\Organization;
use App\Models\User;
use App\Models\Village;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * UserSeeder — Akun lengkap seluruh peran (role) untuk presentasi resmi ke Dispora Muara Enim.
 * Kata sandi seragam seluruh akun demo: password123
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password123');

        // Kode resmi Kemendagri (Wilayah.id — Kabupaten Muara Enim 16.03)
        $kecMuaraEnim   = District::where('code', '16.03.02')->first();
        $kecLawangKidul = District::where('code', '16.03.07')->first();

        $desaPasarSatu   = Village::where('code', '16.03.02.1009')->first(); // Kel. Pasar I Muara Enim
        $desaKarangRaja  = Village::where('code', '16.03.02.2002')->first(); // Desa Karang Raja
        $desaTanjungEnim = Village::where('code', '16.03.07.1002')->first(); // Kel. Pasar Tanjung Enim

        // 1. Pimpinan / Kepala Dinas
        User::updateOrCreate(
            ['username' => 'kadin.dispora'],
            [
                'name'                 => 'Ir. Syarifudin, M.Si',
                'email'                => 'kadin@dispora.muaraenimkab.go.id',
                'phone'                => '081178001001',
                'user_type'            => 'pimpinan',
                'account_status'       => 'active',
                'assignment_letter_no' => 'SK-BUP/821/2025/001',
                'assignment_start'     => '2025-01-01',
                'password'             => $password,
            ]
        );

        // 2. Administrator Dispora (2 akun — Utama & Cadangan sesuai FR-16)
        $adminUtama = User::updateOrCreate(
            ['username' => 'admin.dispora'],
            [
                'name'                 => 'H. Rahmat Hidayat, S.Sos',
                'email'                => 'admin@dispora.muaraenimkab.go.id',
                'phone'                => '081278001002',
                'user_type'            => 'admin_dispora',
                'account_status'       => 'active',
                'assignment_letter_no' => 'SK-DISPORA/014/2025',
                'assignment_start'     => '2025-01-10',
                'password'             => $password,
            ]
        );

        User::updateOrCreate(
            ['username' => 'admin2.dispora'],
            [
                'name'                 => 'Dewi Lestari, S.Kom',
                'email'                => 'admin2@dispora.muaraenimkab.go.id',
                'phone'                => '081278001003',
                'user_type'            => 'admin_dispora',
                'account_status'       => 'active',
                'assignment_letter_no' => 'SK-DISPORA/015/2025',
                'assignment_start'     => '2025-01-10',
                'password'             => $password,
            ]
        );

        // 3. Verifikator Dispora
        User::updateOrCreate(
            ['username' => 'verifikator.dispora'],
            [
                'name'                 => 'Andi Saputra, S.IP',
                'email'                => 'verifikator@dispora.muaraenimkab.go.id',
                'phone'                => '081378001004',
                'user_type'            => 'verifikator_dispora',
                'account_status'       => 'active',
                'assignment_letter_no' => 'SK-DISPORA/022/2025',
                'assignment_start'     => '2025-02-01',
                'password'             => $password,
            ]
        );

        // 4. Operator Kecamatan (2 Kecamatan Utama)
        User::updateOrCreate(
            ['username' => 'op.kec.muaraenim'],
            [
                'name'                 => 'Hendra Wijaya, S.AP',
                'email'                => 'op.muaraenim@muaraenimkab.go.id',
                'phone'                => '081378002001',
                'user_type'            => 'operator_kecamatan',
                'district_id'          => $kecMuaraEnim?->id,
                'account_status'       => 'active',
                'assignment_letter_no' => 'SPT-KEC-ME/08/2025',
                'assignment_start'     => '2025-02-15',
                'password'             => $password,
            ]
        );

        User::updateOrCreate(
            ['username' => 'op.kec.lawangkidul'],
            [
                'name'                 => 'Rina Marlina, S.E',
                'email'                => 'op.lawangkidul@muaraenimkab.go.id',
                'phone'                => '081378002002',
                'user_type'            => 'operator_kecamatan',
                'district_id'          => $kecLawangKidul?->id,
                'account_status'       => 'active',
                'assignment_letter_no' => 'SPT-KEC-LK/09/2025',
                'assignment_start'     => '2025-02-15',
                'password'             => $password,
            ]
        );

        // 5. Operator Desa / Kelurahan (3 Wilayah)
        User::updateOrCreate(
            ['username' => 'op.desa.pasarsatu'],
            [
                'name'                 => 'Dedi Kurniawan',
                'email'                => 'op.pasarsatu@muaraenimkab.go.id',
                'phone'                => '085278003001',
                'user_type'            => 'operator_desa',
                'district_id'          => $kecMuaraEnim?->id,
                'village_id'           => $desaPasarSatu?->id,
                'account_status'       => 'active',
                'assignment_letter_no' => 'SPT-KEL-P1/03/2025',
                'assignment_start'     => '2025-03-01',
                'password'             => $password,
            ]
        );

        User::updateOrCreate(
            ['username' => 'op.desa.karangraja'],
            [
                'name'                 => 'Fajar Ramadhan',
                'email'                => 'op.karangraja@muaraenimkab.go.id',
                'phone'                => '085278003002',
                'user_type'            => 'operator_desa',
                'district_id'          => $kecMuaraEnim?->id,
                'village_id'           => $desaKarangRaja?->id,
                'account_status'       => 'active',
                'assignment_letter_no' => 'SPT-DS-KR/05/2025',
                'assignment_start'     => '2025-03-01',
                'password'             => $password,
            ]
        );

        User::updateOrCreate(
            ['username' => 'op.desa.tanjungenim'],
            [
                'name'                 => 'Yuni Kartika',
                'email'                => 'op.tanjungenim@muaraenimkab.go.id',
                'phone'                => '085278003003',
                'user_type'            => 'operator_desa',
                'district_id'          => $kecLawangKidul?->id,
                'village_id'           => $desaTanjungEnim?->id,
                'account_status'       => 'active',
                'assignment_letter_no' => 'SPT-KEL-TE/04/2025',
                'assignment_start'     => '2025-03-01',
                'password'             => $password,
            ]
        );

        // 6. Organisasi Kepemudaan (OKP) Utama + Akun Pengurus OKP
        $okpKT = Organization::updateOrCreate(
            ['name' => 'Karang Taruna Kabupaten Muara Enim'],
            [
                'type'                    => 'karang_taruna',
                'description'             => 'Wadah pengembangan generasi muda dan penggerak kesejahteraan sosial di seluruh desa/kelurahan Kabupaten Muara Enim.',
                'local_village_id'        => $desaPasarSatu?->id,
                'legal_number'            => 'SK-BUP/460/KT-ME/2024',
                'legal_date'              => '2024-02-12',
                'verification_status'     => 'approved',
                'is_operationally_active' => true,
                'is_outside_region'       => false,
                'verified_by'             => $adminUtama->id,
                'verified_at'             => now()->subMonths(6),
            ]
        );

        $userKT = User::updateOrCreate(
            ['username' => 'okp.karangtaruna'],
            [
                'name'            => 'Muhammad Iqbal, S.H (Ketua Karang Taruna)',
                'email'           => 'karangtaruna.me@example.com',
                'phone'           => '081278004001',
                'user_type'       => 'admin_okp',
                'organization_id' => $okpKT->id,
                'account_status'  => 'active',
                'password'        => $password,
            ]
        );
        $okpKT->update(['primary_user_id' => $userKT->id, 'created_by' => $userKT->id]);

        $okpKNPI = Organization::updateOrCreate(
            ['name' => 'DPD KNPI Kabupaten Muara Enim'],
            [
                'type'                    => 'knpi',
                'description'             => 'Komite Nasional Pemuda Indonesia — wadah berhimpun organisasi kepemudaan strategis tingkat Kabupaten Muara Enim.',
                'local_village_id'        => $desaPasarSatu?->id,
                'legal_number'            => 'AHU-009841.AH.01.07.2023',
                'legal_date'              => '2023-06-18',
                'verification_status'     => 'approved',
                'is_operationally_active' => true,
                'is_outside_region'       => false,
                'verified_by'             => $adminUtama->id,
                'verified_at'             => now()->subMonths(8),
            ]
        );

        $userKNPI = User::updateOrCreate(
            ['username' => 'okp.knpi'],
            [
                'name'            => 'Rizki Ramadhan, M.Pd (Sekretaris DPD KNPI)',
                'email'           => 'knpi.muaraenim@example.com',
                'phone'           => '081278004002',
                'user_type'       => 'admin_okp',
                'organization_id' => $okpKNPI->id,
                'account_status'  => 'active',
                'password'        => $password,
            ]
        );
        $okpKNPI->update(['primary_user_id' => $userKNPI->id, 'created_by' => $userKNPI->id]);

        // OKP Pending (untuk demo verifikasi OKP oleh Dispora)
        $okpPending = Organization::updateOrCreate(
            ['name' => 'Forum Pemuda Kreatif Bukit Asam'],
            [
                'type'                    => 'komunitas',
                'description'             => 'Komunitas pegiat ekonomi kreatif, fotografi, desain digital, dan UMKM muda wilayah Tanjung Enim & Lawang Kidul.',
                'local_village_id'        => $desaTanjungEnim?->id,
                'legal_number'            => 'AKTA-NOTARIS/019/FPKBA/2026',
                'legal_date'              => '2026-01-20',
                'verification_status'     => 'pending_dispora',
                'is_operationally_active' => false,
                'is_outside_region'       => false,
            ]
        );

        $userPendingOkp = User::updateOrCreate(
            ['username' => 'okp.kreatif'],
            [
                'name'            => 'Bagas Pratama (Koordinator FPKBA)',
                'email'           => 'fpkba.te@example.com',
                'phone'           => '081278004003',
                'user_type'       => 'admin_okp',
                'organization_id' => $okpPending->id,
                'account_status'  => 'pending',
                'password'        => $password,
            ]
        );
        $okpPending->update(['primary_user_id' => $userPendingOkp->id, 'created_by' => $userPendingOkp->id]);

        // 7. Akun Pemuda Demo (4 Skenario Status Lengkap)
        // A. Pemuda Terverifikasi & Berprestasi (bisa cetak Kartu Digital E-Card PDF)
        User::updateOrCreate(
            ['username' => 'pemuda.demo'],
            [
                'name'           => 'Ahmad Rizky Pratama, S.Kom',
                'email'          => 'ahmad.rizky@example.com',
                'phone'          => '081278901234',
                'user_type'      => 'pemuda',
                'account_status' => 'active',
                'password'       => $password,
            ]
        );

        // B. Pemuda Menunggu Verifikasi Desa
        User::updateOrCreate(
            ['username' => 'pemuda.proses'],
            [
                'name'           => 'Siti Aisyah Ramadhani',
                'email'          => 'siti.aisyah@example.com',
                'phone'          => '082178901112',
                'user_type'      => 'pemuda',
                'account_status' => 'pending',
                'password'       => $password,
            ]
        );

        // C. Pemuda Perlu Revisi Dokumen
        User::updateOrCreate(
            ['username' => 'pemuda.revisi'],
            [
                'name'           => 'M. Farhan Al-Faruq',
                'email'          => 'farhan.alfaruq@example.com',
                'phone'          => '082278901113',
                'user_type'      => 'pemuda',
                'account_status' => 'pending',
                'password'       => $password,
            ]
        );

        // D. Pemuda Draft (Untuk demo isi Wizard 5 Langkah)
        User::updateOrCreate(
            ['username' => 'pemuda.draft'],
            [
                'name'           => 'Nadia Putri Maharani',
                'email'          => 'nadia.putri@example.com',
                'phone'          => '085378901114',
                'user_type'      => 'pemuda',
                'account_status' => 'pending',
                'password'       => $password,
            ]
        );
    }
}
