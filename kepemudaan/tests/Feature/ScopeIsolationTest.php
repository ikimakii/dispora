<?php

namespace Tests\Feature;

use App\Models\District;
use App\Models\Organization;
use App\Models\User;
use App\Models\Village;
use App\Models\Youth;
use App\Models\Membership;
use App\Services\NikService;
use App\Services\ScopeResolver;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * AT-04 & AT-05: Isolasi Scope Operator & OKP
 * - Operator desa hanya melihat pemuda di desanya
 * - Operator kecamatan hanya melihat pemuda di kecamatannya
 * - Admin Dispora melihat seluruh kabupaten
 * - Admin OKP hanya melihat anggota OKP yang bersangkutan
 */
class ScopeIsolationTest extends TestCase
{
    use RefreshDatabase;

    private ScopeResolver $scopeResolver;
    private User $opDesaPasar1;
    private User $opDesaPasar2;
    private User $opKecMuaraEnim;
    private User $opKecLawangKidul;
    private User $disporaUser;
    private User $okpUser;
    private Youth $youthPasar1;
    private Youth $youthPasar2;
    private Youth $youthLawangKidul;

    protected function setUp(): void
    {
        parent::setUp();
        $this->scopeResolver = app(ScopeResolver::class);

        // 2 Kecamatan
        $kecMuaraEnim = District::create(['code' => '16.03.01', 'name' => 'Muara Enim']);
        $kecLawangKidul = District::create(['code' => '16.03.02', 'name' => 'Lawang Kidul']);

        // 2 Desa di Muara Enim, 1 Desa di Lawang Kidul
        $desaPasar1 = Village::create(['district_id' => $kecMuaraEnim->id, 'code' => '16.03.01.2001', 'name' => 'Pasar I']);
        $desaPasar2 = Village::create(['district_id' => $kecMuaraEnim->id, 'code' => '16.03.01.2002', 'name' => 'Pasar II']);
        $desaLingga = Village::create(['district_id' => $kecLawangKidul->id, 'code' => '16.03.02.2001', 'name' => 'Lingga']);

        // Akun-akun operator
        $this->opDesaPasar1 = User::create([
            'name' => 'Op Pasar 1',
            'username' => 'op.pasar1',
            'user_type' => 'operator_desa',
            'village_id' => $desaPasar1->id,
            'account_status' => 'active',
            'password' => bcrypt('pass'),
        ]);

        $this->opDesaPasar2 = User::create([
            'name' => 'Op Pasar 2',
            'username' => 'op.pasar2',
            'user_type' => 'operator_desa',
            'village_id' => $desaPasar2->id,
            'account_status' => 'active',
            'password' => bcrypt('pass'),
        ]);

        $this->opKecMuaraEnim = User::create([
            'name' => 'Op Kec ME',
            'username' => 'op.kec.me',
            'user_type' => 'operator_kecamatan',
            'district_id' => $kecMuaraEnim->id,
            'account_status' => 'active',
            'password' => bcrypt('pass'),
        ]);

        $this->opKecLawangKidul = User::create([
            'name' => 'Op Kec LK',
            'username' => 'op.kec.lk',
            'user_type' => 'operator_kecamatan',
            'district_id' => $kecLawangKidul->id,
            'account_status' => 'active',
            'password' => bcrypt('pass'),
        ]);

        $this->disporaUser = User::create([
            'name' => 'Admin Dispora',
            'username' => 'admin.dispora',
            'user_type' => 'admin_dispora',
            'account_status' => 'active',
            'password' => bcrypt('pass'),
        ]);

        // OKP
        $okp = Organization::create([
            'name' => 'Karang Taruna Muara Enim',
            'type' => 'karang_taruna',
            'verification_status' => 'approved',
            'is_operationally_active' => true,
        ]);

        $this->okpUser = User::create([
            'name' => 'Admin KT',
            'username' => 'admin.kt',
            'user_type' => 'admin_okp',
            'organization_id' => $okp->id,
            'account_status' => 'active',
            'password' => bcrypt('pass'),
        ]);

        $nikService = app(NikService::class);

        // 3 Pemuda
        $this->youthPasar1 = Youth::create([
            'name' => 'Ahmad (Pasar 1)',
            'encrypted_nik' => $nikService->encrypt('1603010101000001'),
            'nik_fingerprint' => $nikService->fingerprint('1603010101000001'),
            'birth_date' => Carbon::parse('2000-01-01'),
            'gender' => 'L',
            'reporting_village_id' => $desaPasar1->id,
            'submission_status' => 'approved',
        ]);

        $this->youthPasar2 = Youth::create([
            'name' => 'Bambang (Pasar 2)',
            'encrypted_nik' => $nikService->encrypt('1603010101000002'),
            'nik_fingerprint' => $nikService->fingerprint('1603010101000002'),
            'birth_date' => Carbon::parse('2001-02-02'),
            'gender' => 'L',
            'reporting_village_id' => $desaPasar2->id,
            'submission_status' => 'approved',
        ]);

        $this->youthLawangKidul = Youth::create([
            'name' => 'Citra (Lingga)',
            'encrypted_nik' => $nikService->encrypt('1603020101000003'),
            'nik_fingerprint' => $nikService->fingerprint('1603020101000003'),
            'birth_date' => Carbon::parse('2002-03-03'),
            'gender' => 'P',
            'reporting_village_id' => $desaLingga->id,
            'submission_status' => 'approved',
        ]);

        // Ahmad adalah anggota OKP Karang Taruna
        Membership::create([
            'youth_id' => $this->youthPasar1->id,
            'organization_id' => $okp->id,
            'start_year' => 2024,
            'verification_status' => 'approved',
            'is_active' => true,
        ]);
    }

    public function test_operator_desa_only_sees_youth_in_assigned_village(): void
    {
        $query = Youth::query();
        $this->scopeResolver->applyYouthScope($query, $this->opDesaPasar1);
        $ids = $query->pluck('id')->all();

        $this->assertContains($this->youthPasar1->id, $ids);
        $this->assertNotContains($this->youthPasar2->id, $ids);
        $this->assertNotContains($this->youthLawangKidul->id, $ids);
    }

    public function test_operator_kecamatan_only_sees_youth_in_assigned_district(): void
    {
        // Kecamatan Muara Enim mencakup Pasar 1 dan Pasar 2, tetapi BUKAN Lingga (Lawang Kidul)
        $query = Youth::query();
        $this->scopeResolver->applyYouthScope($query, $this->opKecMuaraEnim);
        $ids = $query->pluck('id')->all();

        $this->assertContains($this->youthPasar1->id, $ids);
        $this->assertContains($this->youthPasar2->id, $ids);
        $this->assertNotContains($this->youthLawangKidul->id, $ids);
    }

    public function test_dispora_sees_all_youths(): void
    {
        $query = Youth::query();
        $this->scopeResolver->applyYouthScope($query, $this->disporaUser);
        $ids = $query->pluck('id')->all();

        $this->assertContains($this->youthPasar1->id, $ids);
        $this->assertContains($this->youthPasar2->id, $ids);
        $this->assertContains($this->youthLawangKidul->id, $ids);
    }

    public function test_admin_okp_only_sees_their_verified_members(): void
    {
        $query = Youth::query();
        $this->scopeResolver->applyYouthScope($query, $this->okpUser);
        $ids = $query->pluck('id')->all();

        $this->assertContains($this->youthPasar1->id, $ids);
        $this->assertNotContains($this->youthPasar2->id, $ids);
        $this->assertNotContains($this->youthLawangKidul->id, $ids);
    }
}
