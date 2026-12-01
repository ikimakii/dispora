<?php

namespace Tests\Feature;

use App\Models\District;
use App\Models\Organization;
use App\Models\User;
use App\Models\Village;
use App\Models\Youth;
use App\Models\AuditLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrdV2FeaturesTest extends TestCase
{
    use RefreshDatabase;

    private User $disporaUser;
    private User $operatorUser;
    private User $okpUser;

    protected function setUp(): void
    {
        parent::setUp();

        $district = District::create(['code' => '16.03.01', 'name' => 'Muara Enim']);
        $village = Village::create(['district_id' => $district->id, 'code' => '16.03.01.1001', 'name' => 'Pasar I']);

        $okp = Organization::create([
            'name' => 'Karang Taruna Muara Enim',
            'type' => 'Karang Taruna',
            'verification_status' => 'approved',
            'is_operationally_active' => true,
        ]);

        $this->disporaUser = User::create([
            'name' => 'Admin Dispora',
            'username' => 'admin.dispora',
            'user_type' => 'admin_dispora',
            'account_status' => 'active',
            'password' => bcrypt('password'),
        ]);

        $this->operatorUser = User::create([
            'name' => 'Operator Desa',
            'username' => 'op.desa',
            'user_type' => 'operator_desa',
            'district_id' => $district->id,
            'village_id' => $village->id,
            'account_status' => 'active',
            'password' => bcrypt('password'),
        ]);

        $this->okpUser = User::create([
            'name' => 'Admin OKP',
            'username' => 'admin.okp',
            'user_type' => 'admin_okp',
            'organization_id' => $okp->id,
            'account_status' => 'active',
            'password' => bcrypt('password'),
        ]);
    }

    /**
     * FR-17: Halaman publik Cek NIK dan Klaim Profil dapat diakses.
     */
    public function test_public_nik_pages_are_accessible(): void
    {
        $response1 = $this->get('/cek-nik');
        $response1->assertStatus(200);
        $response1->assertSee('Cek Status NIK');

        $response2 = $this->get('/klaim-profil');
        $response2->assertStatus(200);
        $response2->assertSee('Pengajuan Klaim Profil');
    }

    /**
     * FR-17: Endpoint Cek NIK memvalidasi input dan mengembalikan status generik.
     */
    public function test_api_nik_check_endpoint(): void
    {
        // Validasi gagal jika input kosong
        $respInvalid = $this->postJson('/api/v1/nik/check', []);
        $respInvalid->assertStatus(422);

        // NIK yang belum pernah terdaftar
        $respValid = $this->postJson('/api/v1/nik/check', [
            'nik'        => '1603010101990001',
            'birth_date' => '1999-01-01',
        ]);
        $respValid->assertStatus(200);
        $respValid->assertJson([
            'status' => 'not_found',
        ]);
    }

    /**
     * FR-16: Badge count antrean untuk operator/verifikator.
     */
    public function test_badge_count_endpoint_requires_auth(): void
    {
        // Guest tidak bisa akses
        $this->getJson('/api/v1/dashboard/badge-count')
             ->assertStatus(401);

        // Operator bisa akses dan mendapatkan count
        $this->actingAs($this->operatorUser)
             ->getJson('/api/v1/dashboard/badge-count')
             ->assertStatus(200)
             ->assertJsonStructure(['count']);
    }

    /**
     * FR-19: Endpoint data grafik dashboard.
     */
    public function test_chart_data_endpoints(): void
    {
        $this->actingAs($this->disporaUser)
             ->getJson('/api/v1/dashboard/chart/gender')
             ->assertStatus(200)
             ->assertJsonStructure(['labels', 'datasets', 'summary', 'table_data']);

        $this->actingAs($this->disporaUser)
             ->getJson('/api/v1/dashboard/chart/age')
             ->assertStatus(200)
             ->assertJsonStructure(['labels', 'datasets']);
    }

    /**
     * FR-18: Dashboard dispatch sesuai role user.
     */
    public function test_dashboard_dispatches_to_correct_views(): void
    {
        // Operator
        $respOp = $this->actingAs($this->operatorUser)->get('/dashboard');
        $respOp->assertStatus(200);
        $respOp->assertSee('Dashboard Operator');

        // Dispora
        $respDispora = $this->actingAs($this->disporaUser)->get('/dashboard');
        $respDispora->assertStatus(200);
        $respDispora->assertSee('Dashboard Dispora');
    }

    /**
     * PRD v2.1 §6.2: Rotasi akun utama OKP oleh Admin Dispora.
     */
    public function test_okp_primary_user_rotation_by_admin_dispora(): void
    {
        $org = Organization::first();

        // Buat user pengganti
        $newAdminOkp = User::create([
            'name' => 'Admin OKP Baru',
            'username' => 'okp.baru',
            'user_type' => 'admin_okp',
            'organization_id' => $org->id,
            'account_status' => 'active',
            'password' => bcrypt('password'),
        ]);

        // Rotasi dilakukan oleh Dispora
        $org->rotatePrimaryUser($newAdminOkp->id, $this->disporaUser->id, 'officer_transition');

        $this->assertEquals($newAdminOkp->id, $org->fresh()->primary_user_id);

        // Verifikasi audit log tercatat sesuai Lampiran D
        $this->assertDatabaseHas('audit_logs', [
            'action'       => 'org_primary_user_rotated',
            'subject_type' => 'organization',
            'subject_id'   => $org->id,
        ]);
    }

    /**
     * FR-01 & FR-03: Rute YouthProfileController dapat diakses oleh user pemuda.
     */
    public function test_youth_profile_controller_routes(): void
    {
        $pemudaUser = User::create([
            'name' => 'Pemuda Test',
            'username' => 'pemuda.test',
            'user_type' => 'pemuda',
            'account_status' => 'pending',
            'password' => bcrypt('password'),
        ]);

        // Belum punya profil youth -> redirect ke step 1
        $respStatus = $this->actingAs($pemudaUser)->get('/pemuda/status');
        $respStatus->assertRedirect(route('youth.profile.step', ['step' => 1]));

        // Akses wizard step 1
        $respStep1 = $this->actingAs($pemudaUser)->get('/pemuda/profil/1');
        $respStep1->assertStatus(200);
    }

    /**
     * FR-03, BR-05, BR-12, AT-24: Pemuda dapat menambah dan menghapus prestasi pribadi.
     */
    public function test_youth_can_add_and_delete_achievement(): void
    {
        $pemudaUser = User::create([
            'name' => 'Pemuda Juara',
            'username' => 'pemuda.juara',
            'user_type' => 'pemuda',
            'account_status' => 'active',
            'password' => bcrypt('password'),
        ]);

        $youth = Youth::create([
            'user_id' => $pemudaUser->id,
            'name' => 'Pemuda Juara',
            'nik_fingerprint' => hash('sha256', '1603999999990001'),
            'encrypted_nik' => 'dummy_enc',
            'birth_date' => '2004-05-10',
            'gender' => 'L',
            'submission_status' => 'approved',
            'residency_status' => 'verified_local',
        ]);

        // Simpan prestasi
        $response = $this->actingAs($pemudaUser)->post(route('youth.achievement.store'), [
            'title'       => 'Juara 1 Inovasi Teknologi Pemuda',
            'level'       => 'kabupaten',
            'year'        => 2026,
            'description' => 'Dispora Kabupaten Muara Enim',
        ]);

        $response->assertSessionHas('achievement_success');
        $this->assertDatabaseHas('youth_achievements', [
            'youth_id' => $youth->id,
            'title'    => 'Juara 1 Inovasi Teknologi Pemuda',
            'level'    => 'kabupaten',
            'year'     => 2026,
        ]);

        $achievement = \App\Models\YouthAchievement::where('youth_id', $youth->id)->first();
        $this->assertNotNull($achievement);

        // Hapus prestasi
        $delResponse = $this->actingAs($pemudaUser)->delete(route('youth.achievement.destroy', $achievement->id));
        $delResponse->assertSessionHas('achievement_success');
        $this->assertDatabaseMissing('youth_achievements', [
            'id' => $achievement->id,
        ]);
    }

    /**
     * FR-18.1 Dispora, AT-24: Dashboard Dispora menampilkan sorotan prestasi pemuda terverifikasi lokal.
     */
    public function test_dispora_dashboard_displays_youth_achievements(): void
    {
        $pemudaUser = User::create([
            'name' => 'Pemuda Teladan',
            'username' => 'pemuda.teladan',
            'user_type' => 'pemuda',
            'account_status' => 'active',
            'password' => bcrypt('password'),
        ]);

        $youth = Youth::create([
            'user_id' => $pemudaUser->id,
            'name' => 'Pemuda Teladan',
            'nik_fingerprint' => hash('sha256', '1603999999990002'),
            'encrypted_nik' => 'dummy_enc',
            'birth_date' => '2005-01-15',
            'gender' => 'P',
            'submission_status' => 'approved',
            'residency_status' => 'verified_local',
        ]);

        \App\Models\YouthAchievement::create([
            'youth_id'    => $youth->id,
            'title'       => 'Juara 1 Duta Pemuda Pelopor',
            'level'       => 'provinsi',
            'year'        => 2026,
            'description' => 'Dispora Sumsel',
        ]);

        $response = $this->actingAs($this->disporaUser)->get(route('dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Sorotan Prestasi Pemuda Kabupaten');
        $response->assertSee('Juara 1 Duta Pemuda Pelopor');
        $response->assertSee('Pemuda Teladan');
    }

    /**
     * FR-17 & Pendaftaran Pemuda: Halaman registrasi memuat pop-up pemeriksaan NIK pra-pendaftaran.
     */
    public function test_registration_page_contains_nik_check_popup(): void
    {
        $response = $this->get(route('register'));
        $response->assertStatus(200);
        $response->assertSee('Cek NIK Pra-Pendaftaran');
        $response->assertSee('registerNikModal');
        $response->assertSee('/api/v1/nik/check');
    }
}

