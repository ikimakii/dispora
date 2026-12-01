<?php

namespace Tests\Feature;

use App\Models\District;
use App\Models\Organization;
use App\Models\User;
use App\Models\Village;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RouteAccessibilityTest extends TestCase
{
    use RefreshDatabase;

    private User $disporaUser;
    private User $operatorUser;
    private User $okpUser;
    private User $pimpinanUser;

    protected function setUp(): void
    {
        parent::setUp();

        $district = District::create(['code' => '16.03.01', 'name' => 'Muara Enim']);
        $village = Village::create(['district_id' => $district->id, 'code' => '16.03.01.1001', 'name' => 'Pasar I']);

        $okp = Organization::create([
            'name' => 'Karang Taruna',
            'type' => 'karang_taruna',
            'verification_status' => 'approved',
            'is_operationally_active' => true,
        ]);

        $this->disporaUser = User::create([
            'name' => 'Admin Dispora',
            'username' => 'admin.dispora',
            'user_type' => 'admin_dispora',
            'account_status' => 'active',
            'password' => bcrypt('pass'),
        ]);

        $this->operatorUser = User::create([
            'name' => 'Operator Desa',
            'username' => 'op.desa',
            'user_type' => 'operator_desa',
            'district_id' => $district->id,
            'village_id' => $village->id,
            'account_status' => 'active',
            'password' => bcrypt('pass'),
        ]);

        $this->okpUser = User::create([
            'name' => 'Admin OKP',
            'username' => 'admin.okp',
            'user_type' => 'admin_okp',
            'organization_id' => $okp->id,
            'account_status' => 'active',
            'password' => bcrypt('pass'),
        ]);

        $this->pimpinanUser = User::create([
            'name' => 'Pimpinan',
            'username' => 'kadin.dispora',
            'user_type' => 'pimpinan',
            'account_status' => 'active',
            'password' => bcrypt('pass'),
        ]);
    }

    public function test_public_routes_are_accessible(): void
    {
        $this->get('/')->assertStatus(200);
        $this->get('/panduan')->assertStatus(200);
        $this->get('/pengumuman')->assertStatus(200);
        $this->get('/masuk')->assertStatus(200);
        $this->get('/daftar')->assertStatus(200);
        $this->get('/daftar/okp')->assertStatus(200);
    }

    public function test_operator_routes_are_accessible_by_operator(): void
    {
        $this->actingAs($this->operatorUser)->get('/operator')->assertStatus(200);
        $this->actingAs($this->operatorUser)->get('/operator/pemuda')->assertStatus(200);
        $this->actingAs($this->operatorUser)->get('/operator/laporan')->assertStatus(200);
        $this->actingAs($this->operatorUser)->get('/verifikasi/antrean')->assertStatus(200);
    }

    public function test_dispora_routes_are_accessible_by_dispora(): void
    {
        $this->actingAs($this->disporaUser)->get('/dispora/dashboard')->assertStatus(200);
        $this->actingAs($this->disporaUser)->get('/dispora/pemuda')->assertStatus(200);
        $this->actingAs($this->disporaUser)->get('/dispora/organisasi')->assertStatus(200);
        $this->actingAs($this->disporaUser)->get('/dispora/kegiatan')->assertStatus(200);
        $this->actingAs($this->disporaUser)->get('/dispora/pengumuman')->assertStatus(200);
        $this->actingAs($this->disporaUser)->get('/dispora/audit')->assertStatus(200);
        $this->actingAs($this->disporaUser)->get('/dispora/operator')->assertStatus(200);
        $this->actingAs($this->disporaUser)->get('/dispora/laporan')->assertStatus(200);
        $this->actingAs($this->disporaUser)->get('/verifikasi/antrean')->assertStatus(200);
    }

    public function test_okp_routes_are_accessible_by_okp(): void
    {
        $this->actingAs($this->okpUser)->get('/okp/dashboard')->assertStatus(200);
        $this->actingAs($this->okpUser)->get('/okp/profil')->assertStatus(200);
        $this->actingAs($this->okpUser)->get('/okp/pengurus')->assertStatus(200);
        $this->actingAs($this->okpUser)->get('/okp/anggota')->assertStatus(200);
        $this->actingAs($this->okpUser)->get('/okp/kegiatan')->assertStatus(200);
        $this->actingAs($this->okpUser)->get('/okp/konfirmasi')->assertStatus(200);
    }

    public function test_pimpinan_summary_is_accessible_by_pimpinan(): void
    {
        $this->actingAs($this->pimpinanUser)->get('/pimpinan/ringkasan')->assertStatus(200);
    }

    public function test_youth_routes_including_dashboard_and_status_are_accessible(): void
    {
        $youthUser = User::create([
            'name' => 'Pemuda Test',
            'username' => 'pemuda.test',
            'user_type' => 'pemuda',
            'account_status' => 'active',
            'password' => bcrypt('pass'),
        ]);

        \App\Models\Youth::create([
            'user_id' => $youthUser->id,
            'name' => 'Pemuda Test',
            'encrypted_nik' => encrypt('1603010101990099'),
            'nik_fingerprint' => hash('sha256', '1603010101990099'),
            'birth_date' => '1999-01-01',
            'gender' => 'L',
            'identity_village_id' => $this->operatorUser->village_id,
            'reporting_village_id' => $this->operatorUser->village_id,
            'submission_status' => 'pending_desa',
        ]);

        $this->actingAs($youthUser)->get('/pemuda/status')->assertStatus(200);
        $this->actingAs($youthUser)->get(route('youth.dashboard'))->assertStatus(200);
    }

    public function test_guest_cannot_access_protected_dashboards(): void
    {
        $this->get('/operator')->assertRedirect('/masuk');
        $this->get('/dispora/dashboard')->assertRedirect('/masuk');
        $this->get('/okp/dashboard')->assertRedirect('/masuk');
        $this->get('/pimpinan/ringkasan')->assertRedirect('/masuk');
    }

    public function test_centralized_dashboard_dispatches_for_all_roles(): void
    {
        // Dispora
        $this->actingAs($this->disporaUser)->get('/dashboard')->assertStatus(200)->assertSee('Dashboard Dispora Kabupaten');

        // Operator
        $this->actingAs($this->operatorUser)->get('/dashboard')->assertStatus(200)->assertSee('Dashboard Operator Wilayah');

        // OKP
        $this->actingAs($this->okpUser)->get('/dashboard')->assertStatus(200)->assertSee('Dashboard Organisasi Kepemudaan');

        // Pimpinan
        $this->actingAs($this->pimpinanUser)->get('/dashboard')->assertStatus(200)->assertSee('Ringkasan Eksekutif Kepemudaan');
    }

    public function test_dispora_dashboard_renders_cleanly_with_cached_achievements(): void
    {
        $youth = \App\Models\Youth::create([
            'name' => 'Budi Juara',
            'encrypted_nik' => encrypt('1603010101990001'),
            'nik_fingerprint' => hash('sha256', '1603010101990001'),
            'birth_date' => '1999-01-01',
            'birth_place' => 'Muara Enim',
            'gender' => 'L',
            'phone' => '08123456789',
            'identity_village_id' => $this->operatorUser->village_id,
            'reporting_village_id' => $this->operatorUser->village_id,
            'submission_status' => 'approved',
            'residency_status' => 'verified_local',
        ]);

        \App\Models\YouthAchievement::create([
            'youth_id' => $youth->id,
            'title' => 'Juara 1 Inovasi Pemuda',
            'level' => 'nasional',
            'year' => 2026,
            'description' => 'Tingkat Nasional Kemenpora',
        ]);

        // First visit - warms the cache
        $this->actingAs($this->disporaUser)->get('/dispora/dashboard')
            ->assertStatus(200)
            ->assertSee('Juara 1 Inovasi Pemuda');

        // Second visit - hits the cache (verifying no incomplete object unserialization error)
        $this->actingAs($this->disporaUser)->get('/dispora/dashboard')
            ->assertStatus(200)
            ->assertSee('Juara 1 Inovasi Pemuda');
    }

    public function test_dispora_youth_and_organization_search_detail_and_exports_work(): void
    {
        $youth = \App\Models\Youth::create([
            'name' => 'Rizky Pratama',
            'encrypted_nik' => encrypt('1603010101020005'),
            'nik_fingerprint' => hash('sha256', '1603010101020005'),
            'birth_date' => now()->subYears(22)->format('Y-m-d'),
            'birth_place' => 'Muara Enim',
            'gender' => 'L',
            'identity_village_id' => $this->operatorUser->village_id,
            'reporting_village_id' => $this->operatorUser->village_id,
            'submission_status' => 'approved',
            'residency_status' => 'verified_local',
        ]);

        \App\Models\YouthAchievement::create([
            'youth_id' => $youth->id,
            'title' => 'Juara 1 Pemuda Pelopor',
            'level' => 'provinsi',
            'year' => 2025,
            'description' => 'Tingkat Provinsi Sumsel',
        ]);

        $org = Organization::first();
        \App\Models\Membership::create([
            'youth_id' => $youth->id,
            'organization_id' => $org->id,
            'position' => 'Sekretaris Umum',
            'start_year' => 2024,
            'is_current' => true,
            'verification_status' => 'approved',
        ]);

        // 1. Youth Index with search & real-time age
        $this->actingAs($this->disporaUser)->get('/dispora/pemuda?q=Rizky')
            ->assertStatus(200)
            ->assertSee('Rizky Pratama')
            ->assertSee('22 Tahun')
            ->assertSee('Lihat Detail');

        // 2. Youth Detail page
        $this->actingAs($this->disporaUser)->get(route('dispora.youth.show', $youth))
            ->assertStatus(200)
            ->assertSee('Rizky Pratama')
            ->assertSee('22 Tahun')
            ->assertSee('Juara 1 Pemuda Pelopor')
            ->assertSee('Karang Taruna')
            ->assertSee('Sekretaris Umum');

        // 3. Youth Export All (PDF & Excel) and Single (PDF & Excel)
        $this->actingAs($this->disporaUser)->get(route('dispora.youth.export.all', 'pdf'))->assertStatus(200);
        $this->actingAs($this->disporaUser)->get(route('dispora.youth.export.all', 'excel'))->assertStatus(200)->assertSee('Rizky Pratama');
        $this->actingAs($this->disporaUser)->get(route('dispora.youth.export.single', [$youth, 'pdf']))->assertStatus(200);
        $this->actingAs($this->disporaUser)->get(route('dispora.youth.export.single', [$youth, 'excel']))->assertStatus(200)->assertSee('Juara 1 Pemuda Pelopor');

        // 4. Organization Index with search, Detail page, & Exports (All & Single)
        $this->actingAs($this->disporaUser)->get('/dispora/organisasi?q=Karang')
            ->assertStatus(200)
            ->assertSee('Karang Taruna')
            ->assertSee('Lihat Detail');

        $this->actingAs($this->disporaUser)->get(route('dispora.organizations.show', $org))
            ->assertStatus(200)
            ->assertSee('Karang Taruna')
            ->assertSee('Rizky Pratama');

        $this->actingAs($this->disporaUser)->get(route('dispora.organizations.export.all', 'pdf'))->assertStatus(200);
        $this->actingAs($this->disporaUser)->get(route('dispora.organizations.export.all', 'excel'))->assertStatus(200)->assertSee('Karang Taruna');
        $this->actingAs($this->disporaUser)->get(route('dispora.organizations.export.single', [$org, 'pdf']))->assertStatus(200);
        $this->actingAs($this->disporaUser)->get(route('dispora.organizations.export.single', [$org, 'excel']))->assertStatus(200)->assertSee('Karang Taruna');
    }
}
