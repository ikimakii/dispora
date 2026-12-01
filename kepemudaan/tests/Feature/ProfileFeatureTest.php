<?php

namespace Tests\Feature;

use App\Models\District;
use App\Models\Organization;
use App\Models\User;
use App\Models\Village;
use App\Models\Youth;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileFeatureTest extends TestCase
{
    use RefreshDatabase;

    private User $disporaUser;
    private User $operatorUser;
    private User $okpUser;
    private User $youthUser;
    private Youth $youthProfile;

    protected function setUp(): void
    {
        parent::setUp();

        $district = District::create(['code' => '16.03.01', 'name' => 'Muara Enim']);
        $village = Village::create(['district_id' => $district->id, 'code' => '16.03.01.1001', 'name' => 'Pasar I']);

        $okp = Organization::create([
            'name' => 'Karang Taruna Gemilang',
            'type' => 'karang_taruna',
            'verification_status' => 'approved',
            'is_operationally_active' => true,
        ]);

        $this->disporaUser = User::create([
            'name' => 'Rian Dispora',
            'username' => 'rian.dispora',
            'email' => 'rian@dispora.test',
            'phone' => '081211112222',
            'user_type' => 'admin_dispora',
            'account_status' => 'active',
            'password' => bcrypt('Password123'),
        ]);

        $this->operatorUser = User::create([
            'name' => 'Operator Pasar I',
            'username' => 'op.pasar1',
            'email' => 'op.pasar1@test.com',
            'phone' => '081233334444',
            'user_type' => 'operator_desa',
            'district_id' => $district->id,
            'village_id' => $village->id,
            'account_status' => 'active',
            'password' => bcrypt('Password123'),
        ]);

        $this->okpUser = User::create([
            'name' => 'Ketua OKP Gemilang',
            'username' => 'ketua.okp',
            'email' => 'okp@gemilang.test',
            'phone' => '081255556666',
            'user_type' => 'admin_okp',
            'organization_id' => $okp->id,
            'account_status' => 'active',
            'password' => bcrypt('Password123'),
        ]);

        $this->youthUser = User::create([
            'name' => 'Ahmad Pemuda',
            'username' => 'ahmad.pemuda',
            'email' => 'ahmad@pemuda.test',
            'phone' => '081277778888',
            'user_type' => 'pemuda',
            'account_status' => 'active',
            'password' => bcrypt('Password123'),
        ]);

        $this->youthProfile = Youth::create([
            'user_id' => $this->youthUser->id,
            'name' => 'Ahmad Pemuda',
            'encrypted_nik' => encrypt('1603010101990001'),
            'nik_fingerprint' => hash('sha256', '1603010101990001'),
            'birth_date' => '1999-01-01',
            'birth_place' => 'Muara Enim',
            'gender' => 'L',
            'phone' => '081277778888',
            'email' => 'ahmad@pemuda.test',
            'identity_village_id' => $village->id,
            'reporting_village_id' => $village->id,
            'submission_status' => 'approved',
            'residency_status' => 'verified_local',
        ]);
    }

    public function test_guest_cannot_access_profile_page(): void
    {
        $this->get('/profil')->assertRedirect('/masuk');
    }

    public function test_authenticated_user_can_view_profile_and_role_menus(): void
    {
        // 1. Admin Dispora
        $resDispora = $this->actingAs($this->disporaUser)->get('/profil');
        $resDispora->assertStatus(200)
            ->assertSee('Profil & Pengaturan Akun')
            ->assertSee('Rian Dispora')
            ->assertSee('Menu Administrator Dispora')
            ->assertSee('Ringkasan Dispora')
            ->assertSee('Manajemen Pengguna')
            ->assertSee('Audit Trail');

        // 2. Operator Desa
        $resOp = $this->actingAs($this->operatorUser)->get('/profil');
        $resOp->assertStatus(200)
            ->assertSee('Operator Pasar I')
            ->assertSee('Menu Operator Desa')
            ->assertSee('Dashboard Wilayah')
            ->assertSee('Data Pemuda Wilayah');

        // 3. Admin OKP
        $resOkp = $this->actingAs($this->okpUser)->get('/profil');
        $resOkp->assertStatus(200)
            ->assertSee('Ketua OKP Gemilang')
            ->assertSee('Menu Pengurus OKP')
            ->assertSee('Karang Taruna Gemilang')
            ->assertSee('Profil Legalitas OKP');

        // 4. Pemuda
        $resYouth = $this->actingAs($this->youthUser)->get('/profil');
        $resYouth->assertStatus(200)
            ->assertSee('Ahmad Pemuda')
            ->assertSee('Menu Pemuda Terdata')
            ->assertSee('Prestasi Pemuda');
    }

    public function test_user_can_update_profile_info(): void
    {
        $response = $this->actingAs($this->youthUser)->put('/profil', [
            'name'  => 'Ahmad Pemuda Sukses',
            'email' => 'ahmad.baru@pemuda.test',
            'phone' => '081299990000',
        ]);

        $response->assertRedirect('/profil');
        $response->assertSessionHas('success');

        // Periksa data pada tabel users
        $this->assertDatabaseHas('users', [
            'id'    => $this->youthUser->id,
            'name'  => 'Ahmad Pemuda Sukses',
            'email' => 'ahmad.baru@pemuda.test',
            'phone' => '081299990000',
        ]);

        // Periksa data pada tabel youths tersinkronisasi
        $this->assertDatabaseHas('youths', [
            'user_id' => $this->youthUser->id,
            'name'    => 'Ahmad Pemuda Sukses',
            'email'   => 'ahmad.baru@pemuda.test',
            'phone'   => '081299990000',
        ]);

        // Periksa jejak audit tercatat
        $this->assertDatabaseHas('account_actions', [
            'user_id' => $this->youthUser->id,
            'action'  => 'update',
        ]);
    }

    public function test_profile_update_validation_fails_for_invalid_email_and_duplicates(): void
    {
        // 1. Format email salah
        $resInvalid = $this->actingAs($this->disporaUser)->put('/profil', [
            'name'  => 'Rian Dispora',
            'email' => 'invalid-email-format',
            'phone' => '081211112222',
        ]);
        $resInvalid->assertSessionHasErrors('email');

        // 2. Email duplikat (sudah dipakai user lain)
        $resDuplicate = $this->actingAs($this->disporaUser)->put('/profil', [
            'name'  => 'Rian Dispora',
            'email' => 'op.pasar1@test.com',
            'phone' => '081211112222',
        ]);
        $resDuplicate->assertSessionHasErrors('email');
    }

    public function test_user_can_change_password_with_valid_current_password(): void
    {
        $response = $this->actingAs($this->disporaUser)->put('/profil/password', [
            'current_password'      => 'Password123',
            'password'              => 'BaruPass2026',
            'password_confirmation' => 'BaruPass2026',
        ]);

        $response->assertRedirect('/profil');
        $response->assertSessionHas('success');

        $this->disporaUser->refresh();
        $this->assertTrue(Hash::check('BaruPass2026', $this->disporaUser->password));

        // Jejak audit password reset tercatat
        $this->assertDatabaseHas('account_actions', [
            'user_id' => $this->disporaUser->id,
            'action'  => 'reset_access',
        ]);
    }

    public function test_password_change_fails_when_current_password_is_wrong(): void
    {
        $response = $this->actingAs($this->disporaUser)->put('/profil/password', [
            'current_password'      => 'WrongPassword123',
            'password'              => 'BaruPass2026',
            'password_confirmation' => 'BaruPass2026',
        ]);

        $response->assertSessionHasErrors('current_password');
    }

    public function test_password_change_fails_when_new_password_is_short_or_unconfirmed(): void
    {
        // Terlalu pendek (< 8 karakter)
        $resShort = $this->actingAs($this->disporaUser)->put('/profil/password', [
            'current_password'      => 'Password123',
            'password'              => 'p1',
            'password_confirmation' => 'p1',
        ]);
        $resShort->assertSessionHasErrors('password');

        // Tidak konfirmasi (password_confirmation berbeda)
        $resUnconfirmed = $this->actingAs($this->disporaUser)->put('/profil/password', [
            'current_password'      => 'Password123',
            'password'              => 'BaruPass2026',
            'password_confirmation' => 'BedaPass2026',
        ]);
        $resUnconfirmed->assertSessionHasErrors('password');
    }
}

