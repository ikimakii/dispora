<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\District;
use App\Models\Document;
use App\Models\EducationLevel;
use App\Models\Membership;
use App\Models\Organization;
use App\Models\Participation;
use App\Models\Submission;
use App\Models\User;
use App\Models\Village;
use App\Models\Youth;
use App\Models\YouthAchievement;
use App\Services\NikService;
use App\Services\SubmissionWorkflow;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class YouthLifecycleManagementTest extends TestCase
{
    use RefreshDatabase;

    private District $district;
    private Village $village;
    private EducationLevel $education;
    private Organization $org;
    private Activity $activity;
    private User $operatorDesa;
    private User $youthUser;
    private Youth $youth;

    protected function setUp(): void
    {
        parent::setUp();

        $this->district = District::create(['code' => '16.03.01', 'name' => 'Muara Enim', 'is_active' => true]);
        $this->village  = Village::create([
            'district_id' => $this->district->id,
            'code'        => '16.03.01.1001',
            'name'        => 'Pasar I',
            'type'        => 'kelurahan',
            'is_active'   => true,
        ]);

        $this->education = EducationLevel::create([
            'code'       => 'S1',
            'name'       => 'Sarjana (S1)',
            'sort_order' => 6,
            'is_active'  => true,
        ]);

        $this->org = Organization::create([
            'name'                    => 'Karang Taruna Pasar I',
            'type'                    => 'karang_taruna',
            'local_village_id'        => $this->village->id,
            'verification_status'     => 'approved',
            'is_operationally_active' => true,
        ]);

        $this->activity = Activity::create([
            'name'             => 'Pelatihan Kepemimpinan Pemuda 2026',
            'category'         => 'pelatihan',
            'organizer_type'   => 'dispora',
            'start_date'       => now()->subDays(10)->toDateString(),
            'end_date'         => now()->subDays(8)->toDateString(),
            'location'         => 'Balai Agung Serasan Sekundang',
            'status'           => 'completed',
        ]);

        $this->operatorDesa = User::create([
            'name'           => 'Operator Kelurahan Pasar I',
            'username'       => 'op.pasar1',
            'user_type'      => 'operator_desa',
            'district_id'    => $this->district->id,
            'village_id'     => $this->village->id,
            'account_status' => 'active',
            'password'       => bcrypt('secret123'),
        ]);

        $this->youthUser = User::create([
            'name'           => 'Rizky Pratama',
            'username'       => 'rizky.pemuda',
            'user_type'      => 'pemuda',
            'account_status' => 'active',
            'password'       => bcrypt('Password123'),
        ]);

        $nikService = app(NikService::class);
        $nik = '1603011505020001';

        $this->youth = Youth::create([
            'user_id'              => $this->youthUser->id,
            'name'                 => 'Rizky Pratama',
            'encrypted_nik'        => $nikService->encrypt($nik),
            'nik_fingerprint'      => $nikService->fingerprint($nik),
            'birth_date'           => '2002-05-15',
            'birth_place'          => 'Muara Enim',
            'gender'               => 'L',
            'phone'                => '081234567890',
            'email'                => 'rizky@example.test',
            'identity_village_id'  => $this->village->id,
            'reporting_village_id' => $this->village->id,
            'education_level_id'   => $this->education->id,
            'submission_status'    => 'draft',
            'residency_status'     => 'verified_local',
            'data_year'            => now()->year,
        ]);

        Document::create([
            'owner_type'      => Youth::class,
            'owner_id'        => $this->youth->id,
            'document_type'   => 'ktp',
            'storage_key'     => 'private/test/ktp_rizky.jpg',
            'original_name'   => 'ktp_rizky.jpg',
            'mime_type'       => 'image/jpeg',
            'file_size_bytes' => 102400,
            'checksum'        => hash('sha256', 'dummy-ktp'),
            'uploaded_by'     => $this->youthUser->id,
        ]);
    }

    public function test_initial_wizard_is_one_time_only_and_login_redirects_to_dashboard_with_100_percent(): void
    {
        // 1. Sebelum submit, kelengkapan aktual sudah 100% (7/7 field wajib)
        $this->assertEquals(100, $this->youth->calculateProfileCompleteness()['percentage']);
        $this->assertFalse($this->youth->hasCompletedInitialSubmission());

        // 2. Pemuda mengajukan Formulir Profil Pemuda awal di Langkah 6
        $response = $this->actingAs($this->youthUser)
            ->post(route('youth.profile.save', ['step' => 6]), [
                'declaration' => '1',
            ]);

        $response->assertRedirect(route('youth.dashboard'));
        $this->youth->refresh();
        $this->assertEquals('pending_desa', $this->youth->submission_status);
        $this->assertTrue($this->youth->hasCompletedInitialSubmission());

        // 3. Dashboard menampilkan kelengkapan 100% dan status Menunggu Verifikasi
        $dash = $this->actingAs($this->youthUser)->get(route('youth.dashboard'));
        $dash->assertOk();
        $dash->assertSee('100%');
        $dash->assertSee('Menunggu Verifikasi (Operator Kelurahan/Desa)');
        $dash->assertSee('Edit Profil');
        $dash->assertSee('Edit Prestasi');
        $dash->assertSee('Edit Organisasi &amp; Kegiatan', false);

        // 4. Mengakses ulang wizard langkah 1..6 setelah submit harus dialihkan ke Dashboard
        $this->actingAs($this->youthUser)
            ->get(route('youth.profile.step', ['step' => 1]))
            ->assertRedirect(route('youth.dashboard'));

        $this->actingAs($this->youthUser)
            ->post(route('youth.profile.save', ['step' => 1]), ['phone' => '089999'])
            ->assertRedirect(route('youth.dashboard'));

        // 5. Logout lalu login kembali -> harus langsung ke Dashboard, BUKAN wizard awal
        $this->actingAs($this->youthUser)->post(route('logout'));

        $loginResp = $this->post('/masuk', [
            'username' => 'rizky.pemuda',
            'password' => 'Password123',
        ]);
        $loginResp->assertRedirect(route('youth.dashboard'));
    }

    public function test_separate_category_edit_pages_manage_data_without_duplicating_youth_profile(): void
    {
        // Ajukan profil terlebih dahulu
        $this->actingAs($this->youthUser)->post(route('youth.profile.save', ['step' => 6]), ['declaration' => '1']);
        $this->assertEquals(1, Youth::count());

        // 1. Edit Profil
        $this->actingAs($this->youthUser)->get(route('youth.manage.profile'))->assertOk();
        $this->actingAs($this->youthUser)->put(route('youth.manage.profile.update'), [
            'birth_place'         => 'Tanjung Enim',
            'phone'               => '081377778888',
            'email'               => 'rizky.baru@example.test',
            'identity_village_id' => $this->village->id,
            'education_level_id'  => $this->education->id,
            'school_name'         => 'Universitas Sriwijaya',
        ])->assertRedirect(route('youth.manage.profile'));

        $this->youth->refresh();
        $this->assertEquals(1, Youth::count());
        $this->assertEquals('Tanjung Enim', $this->youth->birth_place);
        $this->assertEquals('081377778888', $this->youth->phone);
        $this->assertEquals('Universitas Sriwijaya', $this->youth->school_name);

        // 2. Edit Prestasi (Tambah -> Ubah -> Hapus)
        $this->actingAs($this->youthUser)->get(route('youth.manage.achievements'))->assertOk();
        $this->actingAs($this->youthUser)->post(route('youth.manage.achievements.store'), [
            'title'       => 'Juara 1 Pemuda Pelopor',
            'level'       => 'kabupaten',
            'year'        => 2025,
            'description' => 'Bidang Pendidikan',
        ])->assertRedirect(route('youth.manage.achievements'));

        $achievement = YouthAchievement::where('youth_id', $this->youth->id)->first();
        $this->assertNotNull($achievement);

        $this->actingAs($this->youthUser)->put(route('youth.manage.achievements.update', $achievement->id), [
            'title'       => 'Juara 1 Pemuda Pelopor Provinsi',
            'level'       => 'provinsi',
            'year'        => 2025,
            'description' => 'Bidang Inovasi',
        ])->assertRedirect(route('youth.manage.achievements'));

        $achievement->refresh();
        $this->assertEquals('provinsi', $achievement->level);

        $this->actingAs($this->youthUser)
            ->delete(route('youth.manage.achievements.destroy', $achievement->id))
            ->assertRedirect(route('youth.manage.achievements'));
        $this->assertEquals(0, YouthAchievement::where('youth_id', $this->youth->id)->count());

        // 3. Edit Organisasi & Kegiatan (Terdaftar & Manual)
        $this->actingAs($this->youthUser)->get(route('youth.manage.org_activities'))->assertOk();
        $this->actingAs($this->youthUser)->post(route('youth.manage.memberships.store'), [
            'org_source'           => 'registered',
            'organization_id'      => $this->org->id,
            'participation_status' => 'active',
            'position'             => 'Sekretaris',
            'start_year'           => 2024,
        ])->assertRedirect(route('youth.manage.org_activities'));

        $membership = Membership::where('youth_id', $this->youth->id)->first();
        $this->assertNotNull($membership);

        $this->actingAs($this->youthUser)->put(route('youth.manage.memberships.update', $membership->id), [
            'participation_status' => 'past',
            'position'             => 'Ketua Bidang',
            'start_year'           => 2024,
            'end_year'             => 2025,
        ])->assertRedirect(route('youth.manage.org_activities'));

        $membership->refresh();
        $this->assertFalse((bool) $membership->is_current);
        $this->assertEquals('Ketua Bidang', $membership->position);

        $this->actingAs($this->youthUser)->post(route('youth.manage.participations.store'), [
            'activity_source'               => 'manual',
            'custom_activity_name'          => 'Bakti Sosial Pemuda Desa',
            'custom_organizer'              => 'Karang Taruna',
            'activity_year'                 => 2025,
            'activity_participation_status' => 'pernah_mengikuti',
        ])->assertRedirect(route('youth.manage.org_activities'));

        $participation = Participation::where('youth_id', $this->youth->id)->first();
        $this->assertNotNull($participation);
        $this->assertEquals('Bakti Sosial Pemuda Desa', $participation->custom_activity_name);

        // Pastikan tetap 1 data profil utama
        $this->assertEquals(1, Youth::count());
    }

    public function test_returned_and_rejected_submissions_allow_fixing_without_losing_data_or_history(): void
    {
        // 1. Submit awal
        $this->actingAs($this->youthUser)->post(route('youth.profile.save', ['step' => 6]), ['declaration' => '1']);
        $submission = Submission::where('subject_id', $this->youth->id)->firstOrFail();

        // 2. Operator Kelurahan/Desa mengembalikan (Dikembalikan / needs_revision)
        $workflow = app(SubmissionWorkflow::class);
        $workflow->returnForRevision($submission, $this->operatorDesa, 'Alamat KTP kurang lengkap, mohon tambahkan RT/RW.');

        $this->youth->refresh();
        $this->assertEquals('needs_revision', $this->youth->submission_status);
        // Kelengkapan profil tetap 100% walaupun status Dikembalikan
        $this->assertEquals(100, $this->youth->calculateProfileCompleteness()['percentage']);

        // Dashboard menampilkan alasan perbaikan + tombol Perbaiki Pengajuan + 100%
        $dash = $this->actingAs($this->youthUser)->get(route('youth.dashboard'));
        $dash->assertOk();
        $dash->assertSee('Dikembalikan');
        $dash->assertSee('Alamat KTP kurang lengkap, mohon tambahkan RT/RW.');
        $dash->assertSee('Perbaiki Pengajuan');
        $dash->assertSee('100%');

        // 3. Pemuda memperbaiki lewat halaman khusus Perbaiki Pengajuan
        $this->actingAs($this->youthUser)->get(route('youth.manage.revision'))
            ->assertOk()
            ->assertSee('Alamat KTP kurang lengkap, mohon tambahkan RT/RW.');

        $this->actingAs($this->youthUser)->post(route('youth.manage.revision.resubmit'), [
            'birth_place'         => 'Muara Enim',
            'phone'               => '081234567890',
            'email'               => 'rizky@example.test',
            'identity_village_id' => $this->village->id,
            'identity_address'    => 'Jl. Jenderal Sudirman RT 02 RW 01',
            'education_level_id'  => $this->education->id,
            'resubmission_note'   => 'RT/RW sudah ditambahkan sesuai KTP.',
        ])->assertRedirect(route('youth.dashboard'));

        $this->youth->refresh();
        $submission->refresh();
        $this->assertEquals('pending_desa', $this->youth->submission_status);
        $this->assertEquals('Jl. Jenderal Sudirman RT 02 RW 01', $this->youth->identity_address);
        $this->assertEquals(2, $submission->version);
        // Riwayat return tetap tersimpan di verification_actions
        $this->assertEquals(1, $submission->verificationActions()->where('action', 'return')->count());

        // 4. Operator menolak pengajuan (Ditolak / rejected)
        $workflow->reject($submission, $this->operatorDesa, 'Dokumen KTP buram dan tidak terbaca.');
        $this->youth->refresh();
        $this->assertEquals('rejected', $this->youth->submission_status);
        // Kelengkapan tetap 100% walaupun status Ditolak
        $this->assertEquals(100, $this->youth->calculateProfileCompleteness()['percentage']);

        $this->actingAs($this->youthUser)->get(route('youth.dashboard'))
            ->assertOk()
            ->assertSee('Ditolak')
            ->assertSee('Dokumen KTP buram dan tidak terbaca.')
            ->assertSee('Perbaiki Pengajuan');

        // 5. Pemuda memperbaiki dan mengajukan kembali -> pengajuan lama diarsipkan, versi baru dibuat
        $this->actingAs($this->youthUser)->post(route('youth.manage.revision.resubmit'), [
            'birth_place'         => 'Muara Enim',
            'phone'               => '081234567890',
            'email'               => 'rizky@example.test',
            'identity_village_id' => $this->village->id,
            'identity_address'    => 'Jl. Jenderal Sudirman RT 02 RW 01 (Diperjelas)',
            'education_level_id'  => $this->education->id,
            'resubmission_note'   => 'Sudah diperbaiki sesuai catatan penolakan.',
        ])->assertRedirect(route('youth.dashboard'));

        $this->youth->refresh();
        $submission->refresh();
        $this->assertEquals('pending_desa', $this->youth->submission_status);
        $this->assertFalse((bool) $submission->is_active);
        $this->assertEquals(2, Submission::where('subject_id', $this->youth->id)->count());

        $newSubmission = Submission::where('subject_id', $this->youth->id)->where('is_active', true)->firstOrFail();
        $this->assertEquals($submission->id, $newSubmission->parent_submission_id);
        $this->assertEquals(3, $newSubmission->version);

        // 6. Operator melihat detail pengajuan baru dan bisa melihat riwayat pengajuan sebelumnya
        $this->actingAs($this->operatorDesa)
            ->get(route('verification.show', $newSubmission->id))
            ->assertOk()
            ->assertSee('Riwayat Pengajuan Sebelumnya (1)')
            ->assertSee('Dokumen KTP buram dan tidak terbaca.');
    }

    public function test_dashboard_completeness_reflects_actual_database_fields(): void
    {
        // Hapus dokumen & pendidikan -> tersisa 5 dari 7 komponen wajib (71%)
        $this->youth->documents()->delete();
        $this->youth->update(['education_level_id' => null]);
        $this->youth->refresh();

        $detail = $this->youth->calculateProfileCompleteness();
        $this->assertEquals(5, $detail['filled']);
        $this->assertEquals(7, $detail['total']);
        $this->assertEquals(71, $detail['percentage']);
        $this->assertCount(2, $detail['missing']);

        $this->actingAs($this->youthUser)->get(route('youth.dashboard'))
            ->assertOk()
            ->assertSee('71%')
            ->assertSee('Pendidikan terakhir');
    }
}
