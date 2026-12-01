<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Announcement;
use App\Models\District;
use App\Models\Document;
use App\Models\Membership;
use App\Models\Organization;
use App\Models\User;
use App\Models\Village;
use App\Models\Youth;
use App\Services\NikService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UpgradeSections1234Test extends TestCase
{
    use RefreshDatabase;

    private District $district;
    private Village $village;
    private User $disporaAdmin;
    private User $operatorDesa;
    private User $okpAdmin;
    private Organization $org;

    protected function setUp(): void
    {
        parent::setUp();

        $this->district = District::create(['code' => '16.03.01', 'name' => 'Muara Enim']);
        $this->village = Village::create([
            'district_id' => $this->district->id,
            'code'        => '16.03.01.1001',
            'name'        => 'Pasar I',
        ]);

        $this->org = Organization::create([
            'name'                    => 'Karang Taruna Pasar I',
            'type'                    => 'karang_taruna',
            'local_village_id'        => $this->village->id,
            'verification_status'     => 'approved',
            'is_operationally_active' => true,
        ]);

        $this->disporaAdmin = User::create([
            'name'           => 'Admin Dispora',
            'username'       => 'admin.dispora.test',
            'user_type'      => 'admin_dispora',
            'account_status' => 'active',
            'password'       => bcrypt('secret123'),
        ]);

        $this->operatorDesa = User::create([
            'name'           => 'Operator Desa Pasar I',
            'username'       => 'op.desa.test',
            'user_type'      => 'operator_desa',
            'district_id'    => $this->district->id,
            'village_id'     => $this->village->id,
            'account_status' => 'active',
            'password'       => bcrypt('secret123'),
        ]);

        $this->okpAdmin = User::create([
            'name'            => 'Ketua KT',
            'username'        => 'ketua.kt.test',
            'user_type'       => 'admin_okp',
            'organization_id' => $this->org->id,
            'account_status'  => 'active',
            'password'        => bcrypt('secret123'),
        ]);
    }

    public function test_okp_registration_creates_pending_organization_and_dispora_can_approve(): void
    {
        $response = $this->post(route('register.okp.store'), [
            'org_name'              => 'KNPI Muara Enim Muda',
            'org_type'              => 'knpi',
            'legal_number'          => 'SK/099/KNPI-ME/2026',
            'legal_date'            => '2026-01-15',
            'local_village_id'      => $this->village->id,
            'pic_name'              => 'Budi Pengurus',
            'username'              => 'knpi_muaraenim',
            'email'                 => 'knpi@example.test',
            'password'              => 'Password123',
            'password_confirmation' => 'Password123',
        ]);

        $response->assertRedirect(route('login'));

        $org = Organization::where('name', 'KNPI Muara Enim Muda')->first();
        $this->assertNotNull($org);
        $this->assertEquals('pending_dispora', $org->verification_status);
        $this->assertEquals('pending', $org->primaryUser->account_status);

        // Dispora menyetujui OKP -> akun pengurus utama otomatis aktif
        $this->actingAs($this->disporaAdmin)
            ->post(route('dispora.organizations.status', $org), [
                'verification_status'     => 'approved',
                'is_operationally_active' => 1,
            ])
            ->assertRedirect(route('dispora.organizations.show', $org));

        $org->refresh();
        $this->assertEquals('approved', $org->verification_status);
        $this->assertTrue($org->is_operationally_active);
        $this->assertEquals('active', $org->primaryUser->fresh()->account_status);
    }

    public function test_dispora_can_crud_announcements_and_activities_and_filter_audit(): void
    {
        // Announcement CRUD
        $this->actingAs($this->disporaAdmin)
            ->post(route('dispora.announcements.store'), [
                'title'          => 'Seleksi Pemuda Pelopor 2026',
                'content'        => 'Pendaftaran dibuka mulai hari ini.',
                'is_active'      => 1,
                'show_as_banner' => 1,
            ])
            ->assertRedirect(route('dispora.announcements'));

        $ann = Announcement::where('title', 'Seleksi Pemuda Pelopor 2026')->first();
        $this->assertNotNull($ann);

        $this->actingAs($this->disporaAdmin)
            ->put(route('dispora.announcements.update', $ann), [
                'title'     => 'Seleksi Pemuda Pelopor 2026 (Update)',
                'content'   => 'Diperpanjang hingga akhir bulan.',
                'is_active' => 1,
            ])
            ->assertRedirect(route('dispora.announcements'));

        $this->assertEquals('Seleksi Pemuda Pelopor 2026 (Update)', $ann->fresh()->title);

        $this->actingAs($this->disporaAdmin)
            ->delete(route('dispora.announcements.destroy', $ann))
            ->assertRedirect(route('dispora.announcements'));
        $this->assertNull(Announcement::find($ann->id));

        // Activity CRUD
        $this->actingAs($this->disporaAdmin)
            ->post(route('dispora.activities.store'), [
                'name'            => 'Workshop Digital Marketing Pemuda',
                'start_date'      => '2026-08-10',
                'location'        => 'Aula Dispora Muara Enim',
                'activity_status' => 'official',
            ])
            ->assertRedirect(route('dispora.activities'));

        $act = Activity::where('name', 'Workshop Digital Marketing Pemuda')->first();
        $this->assertNotNull($act);

        $this->actingAs($this->disporaAdmin)
            ->put(route('dispora.activities.update', $act), [
                'name'            => 'Workshop Digital Marketing Pemuda v2',
                'start_date'      => '2026-08-12',
                'location'        => 'Gedung Kesenian',
                'activity_status' => 'verified',
            ])
            ->assertRedirect(route('dispora.activities'));

        $this->assertEquals('verified', $act->fresh()->activity_status);

        // Audit Trail filter
        $this->actingAs($this->disporaAdmin)
            ->get(route('dispora.audit', ['q' => 'activity']))
            ->assertStatus(200)
            ->assertSee('activity_created');
    }

    public function test_okp_portal_profile_officers_activities_confirmation_and_annual_report(): void
    {
        // Update OKP Profile
        $this->actingAs($this->okpAdmin)
            ->put(route('okp.profile.update'), [
                'name'         => 'Karang Taruna Pasar I Jaya',
                'type'         => 'karang_taruna',
                'legal_number' => 'SK-KT-2026',
                'description'  => 'Organisasi kepemudaan tingkat desa.',
            ])
            ->assertRedirect(route('okp.profile'));
        $this->assertEquals('Karang Taruna Pasar I Jaya', $this->org->fresh()->name);

        // Create Period & Officer
        $this->actingAs($this->okpAdmin)
            ->post(route('okp.periods.store'), [
                'label'      => 'Periode 2026-2029',
                'start_year' => 2026,
                'end_year'   => 2029,
            ])
            ->assertRedirect(route('okp.officers'));

        $period = $this->org->periods()->first();
        $this->assertNotNull($period);

        $this->actingAs($this->okpAdmin)
            ->post(route('okp.officers.store'), [
                'period_id'     => $period->id,
                'name_snapshot' => 'Dedi Pengurus',
                'position'      => 'Ketua Umum',
            ])
            ->assertRedirect(route('okp.officers'));

        // Propose Activity
        $this->actingAs($this->okpAdmin)
            ->post(route('okp.activities.store'), [
                'name'       => 'Gotong Royong Pemuda',
                'start_date' => '2026-09-01',
                'location'   => 'Lapangan Pasar I',
            ])
            ->assertRedirect(route('okp.activities'));

        // Confirm Youth Membership & Annual Report
        $nikService = app(NikService::class);
        $youth = Youth::create([
            'name'                 => 'Andi Pemuda',
            'encrypted_nik'        => $nikService->encrypt('1603010101030007'),
            'nik_fingerprint'      => $nikService->fingerprint('1603010101030007'),
            'birth_date'           => now()->subYears(21)->format('Y-m-d'),
            'gender'               => 'L',
            'identity_village_id'  => $this->village->id,
            'reporting_village_id' => $this->village->id,
            'submission_status'    => 'approved',
            'residency_status'     => 'verified_local',
        ]);

        $membership = Membership::create([
            'youth_id'            => $youth->id,
            'organization_id'     => $this->org->id,
            'position'            => 'Anggota',
            'start_year'          => 2025,
            'is_current'          => true,
            'verification_status' => 'submitted',
        ]);

        $this->actingAs($this->okpAdmin)
            ->post(route('okp.confirmation.decide', $membership), ['decision' => 'approve'])
            ->assertRedirect(route('okp.confirmation'));
        $this->assertEquals('approved', $membership->fresh()->verification_status);

        $this->actingAs($this->okpAdmin)
            ->post(route('okp.annual_report.store'), [
                'year'                    => 2026,
                'reported_members_male'   => 15,
                'reported_members_female' => 12,
            ])
            ->assertRedirect(route('okp.confirmation'));
    }

    public function test_operator_assisted_registration_exports_document_preview_and_youth_ecard(): void
    {
        // 1. Operator assisted registration
        $this->actingAs($this->operatorDesa)
            ->post(route('dashboard.operator.youth.store'), [
                'name'       => 'Siti Lapangan',
                'nik'        => '1603015201020008',
                'birth_date' => now()->subYears(20)->format('Y-m-d'),
                'gender'     => 'P',
            ])
            ->assertRedirect(route('dashboard.operator.youth'));

        $youth = Youth::where('name', 'Siti Lapangan')->first();
        $this->assertNotNull($youth);
        $this->assertEquals('pending_kecamatan', $youth->submission_status);

        // 2. Operator youth detail, exports, and aggregate reports export
        $this->actingAs($this->operatorDesa)->get(route('dashboard.operator.youth.show', $youth))->assertStatus(200)->assertSee('20 Tahun');
        $this->actingAs($this->operatorDesa)->get(route('dashboard.operator.youth.export.all', 'pdf'))->assertStatus(200);
        $this->actingAs($this->operatorDesa)->get(route('dashboard.operator.youth.export.single', [$youth, 'excel']))->assertStatus(200);
        $this->actingAs($this->operatorDesa)->get(route('dashboard.operator.reports.export', 'pdf'))->assertStatus(200);
        $this->actingAs($this->disporaAdmin)->get(route('dispora.reports.export', 'pdf'))->assertStatus(200);

        // 3. Document Preview Route authorization
        Storage::fake('private');
        Storage::disk('private')->put('documents/test.pdf', '%PDF-1.4 dummy');
        $doc = Document::create([
            'owner_type'      => Youth::class,
            'owner_id'        => $youth->id,
            'storage_key'     => 'documents/test.pdf',
            'original_name'   => 'ktp.pdf',
            'document_type'   => 'ktp',
            'mime_type'       => 'application/pdf',
            'file_size_bytes' => 14,
            'uploaded_by'     => $this->operatorDesa->id,
        ]);

        $this->actingAs($this->operatorDesa)->get(route('documents.preview', $doc))->assertStatus(200);
        $this->actingAs($this->okpAdmin)->get(route('documents.preview', $doc))->assertStatus(403);

        // 4. Youth Digital E-Card PDF
        $youthUser = User::create([
            'name'           => 'Siti Lapangan',
            'username'       => 'siti.ecard',
            'user_type'      => 'pemuda',
            'account_status' => 'active',
            'password'       => bcrypt('secret123'),
        ]);
        $youth->update(['user_id' => $youthUser->id, 'submission_status' => 'approved', 'approved_at' => now()]);

        $this->actingAs($youthUser)->get(route('youth.ecard.download'))->assertStatus(200);
    }

    public function test_kelurahan_desa_filter_works_across_dashboards_lists_reports_and_charts(): void
    {
        $village2 = Village::create([
            'district_id' => $this->district->id,
            'code'        => '16.03.01.2006',
            'name'        => 'Karang Raja',
            'type'        => 'desa',
        ]);

        $nikService = app(NikService::class);
        Youth::create([
            'name'                 => 'Pemuda Pasar Satu',
            'encrypted_nik'        => $nikService->encrypt('1603011001020081'),
            'nik_fingerprint'      => $nikService->fingerprint('1603011001020081'),
            'birth_date'           => now()->subYears(22)->format('Y-m-d'),
            'gender'               => 'L',
            'identity_village_id'  => $this->village->id,
            'reporting_village_id' => $this->village->id,
            'submission_status'    => 'approved',
            'residency_status'     => 'verified_local',
        ]);

        Youth::create([
            'name'                 => 'Pemuda Karang Raja',
            'encrypted_nik'        => $nikService->encrypt('1603011001020082'),
            'nik_fingerprint'      => $nikService->fingerprint('1603011001020082'),
            'birth_date'           => now()->subYears(23)->format('Y-m-d'),
            'gender'               => 'P',
            'identity_village_id'  => $village2->id,
            'reporting_village_id' => $village2->id,
            'submission_status'    => 'approved',
            'residency_status'     => 'verified_local',
        ]);

        // 1. Dispora Dashboard & Chart API filtered by village_id
        $this->actingAs($this->disporaAdmin)
            ->get(route('dispora.dashboard', ['district_id' => $this->district->id, 'village_id' => $village2->id]))
            ->assertStatus(200)
            ->assertSee('Desa Karang Raja');

        $this->actingAs($this->disporaAdmin)
            ->get(route('api.v1.dashboard.chart', ['type' => 'gender', 'village_id' => $village2->id]))
            ->assertStatus(200);

        // 2. Youth list & Organization list filtered by village_id
        $this->actingAs($this->disporaAdmin)
            ->get(route('dispora.youth', ['village_id' => $village2->id]))
            ->assertStatus(200)
            ->assertSee('Pemuda Karang Raja')
            ->assertDontSee('Pemuda Pasar Satu');

        $this->actingAs($this->disporaAdmin)
            ->get(route('dispora.organizations', ['village_id' => $this->village->id]))
            ->assertStatus(200)
            ->assertSee('Karang Taruna Pasar I');

        // 3. Dispora Reports & Export filtered by village_id
        $this->actingAs($this->disporaAdmin)
            ->get(route('dispora.reports', ['village_id' => $village2->id]))
            ->assertStatus(200)
            ->assertSee('Desa Karang Raja');

        $this->actingAs($this->disporaAdmin)
            ->get(route('dispora.reports.export', ['format' => 'pdf', 'village_id' => $village2->id]))
            ->assertStatus(200);

        // 4. Operator Kecamatan Dashboard, Youth list, & Reports filtered by village_id
        $opKec = User::create([
            'name'           => 'Op Kec Test',
            'username'       => 'op.kec.filter.test',
            'user_type'      => 'operator_kecamatan',
            'district_id'    => $this->district->id,
            'account_status' => 'active',
            'password'       => bcrypt('secret123'),
        ]);

        $this->actingAs($opKec)
            ->get(route('dashboard.operator.index', ['village_id' => $village2->id]))
            ->assertStatus(200)
            ->assertSee('Desa Karang Raja');

        $this->actingAs($opKec)
            ->get(route('dashboard.operator.youth', ['village_id' => $village2->id]))
            ->assertStatus(200)
            ->assertSee('Pemuda Karang Raja')
            ->assertDontSee('Pemuda Pasar Satu');

        $this->actingAs($opKec)
            ->get(route('dashboard.operator.reports', ['village_id' => $village2->id]))
            ->assertStatus(200)
            ->assertSee('Desa Karang Raja');
    }

    public function test_villages_api_and_youth_wizard_step2_save_and_upload_work(): void
    {
        // 1. Endpoint /api/v1/districts, /api/villages?district_id=... dan /api/v1/districts/{district}/villages
        $this->getJson('/api/v1/districts')
            ->assertStatus(200)
            ->assertJsonFragment([
                'id'   => $this->district->id,
                'name' => 'Muara Enim',
            ]);

        $expectedLabel = ($this->village->type === 'kelurahan' ? 'Kel. ' : 'Desa ') . $this->village->name;

        $this->getJson('/api/villages?district_id=' . $this->district->id)
            ->assertStatus(200)
            ->assertJsonFragment([
                'id'   => $this->village->id,
                'name' => $expectedLabel,
            ]);

        $this->getJson('/api/v1/districts/' . $this->district->id . '/villages')
            ->assertStatus(200)
            ->assertJsonFragment([
                'id'   => $this->village->id,
                'name' => $expectedLabel,
            ]);

        // 2. Halaman Langkah 2 Wizard Profil Pemuda + Simpan Draft + Upload KTP PDF
        $youthUser = User::create([
            'name'           => 'Pemuda Step2 Test',
            'username'       => 'pemuda.step2.test',
            'user_type'      => 'pemuda',
            'account_status' => 'active',
            'password'       => bcrypt('secret123'),
        ]);

        $nikService = app(NikService::class);
        $youth = Youth::create([
            'user_id'           => $youthUser->id,
            'name'              => 'Pemuda Step2 Test',
            'encrypted_nik'     => $nikService->encrypt('1603011508020777'),
            'nik_fingerprint'   => $nikService->fingerprint('1603011508020777'),
            'birth_date'        => '2002-08-15',
            'gender'            => 'L',
            'submission_status' => 'draft',
            'data_year'         => 2026,
            'created_by'        => $youthUser->id,
        ]);

        $this->actingAs($youthUser)
            ->get(route('youth.profile.step', ['step' => 2]))
            ->assertStatus(200)
            ->assertSee('domicile_district_id');

        $fakePdf = \Illuminate\Http\UploadedFile::fake()->createWithContent(
            'ktp-test.pdf',
            "%PDF-1.4\n1 0 obj << /Type /Catalog >> endobj\n%%EOF"
        );

        $this->actingAs($youthUser)
            ->post(route('youth.profile.save', ['step' => 2]), [
                'identity_district_id' => $this->district->id,
                'identity_village_id'  => $this->village->id,
                'identity_address'     => 'Jl. Merdeka No. 10',
                'document_type'        => 'ktp',
                'identity_document'    => $fakePdf,
                'draft_only'           => '1',
            ])
            ->assertRedirect(route('youth.profile.step', ['step' => 2]));

        $youth->refresh();
        $this->assertEquals($this->village->id, $youth->identity_village_id);
        $this->assertEquals($this->village->id, $youth->reporting_village_id);
        $this->assertEquals(1, $youth->documents()->where('document_type', 'ktp')->count());
    }

    public function test_wizard_splits_step4_achievements_and_step5_organizations_activities_and_step6_review(): void
    {
        $youthUser = User::create([
            'name'           => 'Pemuda 6 Langkah',
            'username'       => 'pemuda.sixstep.test',
            'user_type'      => 'pemuda',
            'account_status' => 'active',
            'password'       => bcrypt('secret123'),
        ]);

        $nikService = app(NikService::class);
        $youth = Youth::create([
            'user_id'              => $youthUser->id,
            'name'                 => 'Pemuda 6 Langkah',
            'encrypted_nik'        => $nikService->encrypt('1603021508030888'),
            'nik_fingerprint'      => $nikService->fingerprint('1603021508030888'),
            'birth_date'           => '2003-08-15',
            'gender'               => 'L',
            'identity_village_id'  => $this->village->id,
            'reporting_village_id' => $this->village->id,
            'submission_status'    => 'draft',
            'data_year'            => 2026,
            'created_by'           => $youthUser->id,
        ]);

        $org = Organization::create([
            'name'                => 'KNPI Kabupaten Muara Enim',
            'type'                => 'OKP',
            'local_village_id'    => $this->village->id,
            'verification_status' => 'approved',
            'created_by'          => $this->disporaAdmin->id,
        ]);

        $activity = Activity::create([
            'name'                => 'Pelatihan Pemuda Digital 2026',
            'start_date'          => '2026-06-10',
            'location'            => 'Muara Enim',
            'data_source'         => 'official',
            'verification_status' => 'approved',
            'activity_status'     => Activity::STATUS_OFFICIAL,
            'created_by'          => $this->disporaAdmin->id,
        ]);

        // 1. Langkah 4 khusus Prestasi (tidak mencampur form organisasi/kegiatan)
        $this->actingAs($youthUser)
            ->get(route('youth.profile.step', ['step' => 4]))
            ->assertStatus(200)
            ->assertSee('Langkah 4: Prestasi')
            ->assertDontSee('Riwayat Organisasi');

        // 2. Langkah 5 khusus Organisasi & Kegiatan (memuat dropdown organisasi & kegiatan Dispora)
        $this->actingAs($youthUser)
            ->get(route('youth.profile.step', ['step' => 5]))
            ->assertStatus(200)
            ->assertSee('Langkah 5: Organisasi')
            ->assertSee('KNPI Kabupaten Muara Enim')
            ->assertSee('Pelatihan Pemuda Digital 2026');

        // 3. Tambah organisasi terdaftar (Sedang Aktif) + organisasi manual (Pernah Mengikuti)
        $this->actingAs($youthUser)
            ->post(route('youth.membership.store'), [
                'org_source'           => 'registered',
                'organization_id'      => $org->id,
                'participation_status' => 'active',
                'position'             => 'Sekretaris Bidang',
                'start_year'           => 2025,
            ])
            ->assertRedirect(route('youth.profile.step', ['step' => 5]));

        $this->actingAs($youthUser)
            ->post(route('youth.membership.store'), [
                'org_source'           => 'manual',
                'proposed_org_name'    => 'Komunitas Fotografi Serasan',
                'participation_status' => 'past',
                'position'             => 'Anggota',
                'start_year'           => 2022,
                'end_year'             => 2024,
            ])
            ->assertRedirect(route('youth.profile.step', ['step' => 5]));

        $this->assertEquals(2, $youth->memberships()->count());
        $this->assertDatabaseHas('memberships', [
            'youth_id'        => $youth->id,
            'organization_id' => $org->id,
            'is_current'      => true,
        ]);
        $this->assertDatabaseHas('memberships', [
            'youth_id'          => $youth->id,
            'organization_id'   => null,
            'proposed_org_name' => 'Komunitas Fotografi Serasan',
            'is_current'        => false,
            'end_year'          => 2024,
        ]);

        // 4. Tambah kegiatan terdaftar + kegiatan manual
        $this->actingAs($youthUser)
            ->post(route('youth.participation.store'), [
                'activity_source'               => 'registered',
                'activity_id'                   => $activity->id,
                'activity_participation_status' => 'pernah_mengikuti',
            ])
            ->assertRedirect(route('youth.profile.step', ['step' => 5]));

        $this->actingAs($youthUser)
            ->post(route('youth.participation.store'), [
                'activity_source'               => 'manual',
                'custom_activity_name'          => 'Bootcamp Koding Pemuda Desa',
                'custom_organizer'              => 'Komunitas IT Enim',
                'activity_year'                 => 2026,
                'activity_participation_status' => 'sedang_mengikuti',
            ])
            ->assertRedirect(route('youth.profile.step', ['step' => 5]));

        $this->assertEquals(2, $youth->participations()->count());
        $this->assertDatabaseHas('participations', [
            'youth_id'             => $youth->id,
            'activity_id'          => null,
            'custom_activity_name' => 'Bootcamp Koding Pemuda Desa',
            'participation_status' => 'sedang_mengikuti',
        ]);

        // 5. Langkah 6 Review & Kirim menampilkan keduanya secara terpisah
        $this->actingAs($youthUser)
            ->get(route('youth.profile.step', ['step' => 6]))
            ->assertStatus(200)
            ->assertSee('Langkah 6: Review')
            ->assertSee('KNPI Kabupaten Muara Enim')
            ->assertSee('Komunitas Fotografi Serasan')
            ->assertSee('Bootcamp Koding Pemuda Desa');

        // 6. Hapus 1 organisasi dan 1 kegiatan milik sendiri berhasil
        $manualOrg = $youth->memberships()->whereNull('organization_id')->firstOrFail();
        $this->actingAs($youthUser)
            ->delete(route('youth.membership.destroy', $manualOrg->id))
            ->assertRedirect(route('youth.profile.step', ['step' => 5]));

        $manualAct = $youth->participations()->whereNull('activity_id')->firstOrFail();
        $this->actingAs($youthUser)
            ->delete(route('youth.participation.destroy', $manualAct->id))
            ->assertRedirect(route('youth.profile.step', ['step' => 5]));

        $this->assertEquals(1, $youth->memberships()->count());
        $this->assertEquals(1, $youth->participations()->count());
    }

    public function test_wizard_stages_steps_1_to_3_and_saves_permanently_only_at_step6_review(): void
    {
        $edu = \App\Models\EducationLevel::firstOrCreate(
            ['name' => 'SMA/SMK Sederajat'],
            ['sort_order' => 4, 'is_active' => true]
        );

        $youthUser = User::create([
            'name'           => 'Pemuda Final Save',
            'username'       => 'pemuda.finalsave.test',
            'user_type'      => 'pemuda',
            'account_status' => 'active',
            'password'       => bcrypt('secret123'),
        ]);

        $nikService = app(NikService::class);
        $youth = Youth::create([
            'user_id'           => $youthUser->id,
            'name'              => 'Pemuda Final Save',
            'encrypted_nik'     => $nikService->encrypt('1603021508030999'),
            'nik_fingerprint'   => $nikService->fingerprint('1603021508030999'),
            'birth_date'        => '2003-08-15',
            'gender'            => 'L',
            'submission_status' => 'draft',
            'data_year'         => 2026,
            'created_by'        => $youthUser->id,
        ]);

        // Langkah 1-3 tidak lagi menampilkan tombol "Simpan Draft"
        $this->actingAs($youthUser)
            ->get(route('youth.profile.step', ['step' => 1]))
            ->assertStatus(200)
            ->assertDontSee('Simpan Draft');

        // POST Step 1 -> staged di session, BELUM ditulis ke DB
        $this->actingAs($youthUser)
            ->post(route('youth.profile.save', ['step' => 1]), [
                'birth_place' => 'Muara Enim Kota',
                'phone'       => '081234567890',
            ])
            ->assertRedirect(route('youth.profile.step', ['step' => 2]));

        $youth->refresh();
        $this->assertNull($youth->birth_place);

        // POST Step 2 -> staged desa + dokumen PDF di session, BELUM ditulis ke DB
        $fakePdf = \Illuminate\Http\UploadedFile::fake()->createWithContent(
            'ktp-final.pdf',
            "%PDF-1.4\n1 0 obj << /Type /Catalog >> endobj\n%%EOF"
        );

        $this->actingAs($youthUser)
            ->post(route('youth.profile.save', ['step' => 2]), [
                'identity_district_id' => $this->district->id,
                'identity_village_id'  => $this->village->id,
                'identity_address'     => 'Jl. Serasan Sekundang No. 9',
                'document_type'        => 'ktp',
                'identity_document'    => $fakePdf,
            ])
            ->assertRedirect(route('youth.profile.step', ['step' => 3]));

        $youth->refresh();
        $this->assertNull($youth->identity_village_id);
        $this->assertEquals(0, $youth->documents()->count());

        // POST Step 3 -> staged pendidikan di session
        $this->actingAs($youthUser)
            ->post(route('youth.profile.save', ['step' => 3]), [
                'education_level_id' => $edu->id,
                'school_name'        => 'SMAN 1 Muara Enim',
                'student_status'     => 'tidak',
                'employment_status'  => 'wirausaha',
            ])
            ->assertRedirect(route('youth.profile.step', ['step' => 4]));

        // POST Step 4 -> staged prestasi di session (tanpa tombol Tambah ke Daftar, belum ditulis ke DB)
        $this->actingAs($youthUser)
            ->get(route('youth.profile.step', ['step' => 4]))
            ->assertStatus(200)
            ->assertDontSee('Tambah ke Daftar Prestasi');

        $this->actingAs($youthUser)
            ->post(route('youth.profile.save', ['step' => 4]), [
                'achievements' => [
                    [
                        'title'       => 'Juara 1 Pemuda Pelopor Muara Enim',
                        'level'       => 'kabupaten',
                        'year'        => 2025,
                        'description' => 'Dispora Muara Enim',
                    ],
                ],
            ])
            ->assertRedirect(route('youth.profile.step', ['step' => 5]));

        $this->assertEquals(0, $youth->achievements()->count());

        // POST Step 5 -> staged organisasi terdaftar + manual & kegiatan manual di session (belum ditulis ke DB)
        $org = Organization::create([
            'name'                => 'Karang Taruna Serasan Test',
            'type'                => 'karang_taruna',
            'local_village_id'    => $this->village->id,
            'verification_status' => 'approved',
            'created_by'          => $this->disporaAdmin->id,
        ]);

        $this->actingAs($youthUser)
            ->get(route('youth.profile.step', ['step' => 5]))
            ->assertStatus(200)
            ->assertDontSee('Tambah ke Daftar Organisasi')
            ->assertDontSee('Tambah ke Daftar Kegiatan');

        $this->actingAs($youthUser)
            ->post(route('youth.profile.save', ['step' => 5]), [
                'organizations' => [
                    [
                        'org_source'           => 'registered',
                        'organization_id'      => $org->id,
                        'participation_status' => 'active',
                        'position'             => 'Bendahara',
                        'start_year'           => 2025,
                    ],
                    [
                        'org_source'           => 'manual',
                        'proposed_org_name'    => 'Remaja Masjid Al-Falah',
                        'participation_status' => 'past',
                        'position'             => 'Anggota',
                        'start_year'           => 2022,
                        'end_year'             => 2024,
                    ],
                ],
                'activities' => [
                    [
                        'activity_source'               => 'manual',
                        'custom_activity_name'          => 'Pelatihan Desain Grafis Pemuda',
                        'custom_organizer'              => 'Komunitas Kreatif',
                        'activity_year'                 => 2026,
                        'activity_participation_status' => 'sedang_mengikuti',
                    ],
                ],
            ])
            ->assertRedirect(route('youth.profile.step', ['step' => 6]));

        $this->assertEquals(0, $youth->memberships()->count());
        $this->assertEquals(0, $youth->participations()->count());

        // GET Step 6 Review -> menampilkan seluruh data sementara (Steps 1-5) & tombol Simpan akhir + dialog konfirmasi
        $this->actingAs($youthUser)
            ->get(route('youth.profile.step', ['step' => 6]))
            ->assertStatus(200)
            ->assertSee('Muara Enim Kota')
            ->assertSee('SMAN 1 Muara Enim')
            ->assertSee('ktp-final.pdf')
            ->assertSee('Juara 1 Pemuda Pelopor Muara Enim')
            ->assertSee('Karang Taruna Serasan Test')
            ->assertSee('Remaja Masjid Al-Falah')
            ->assertSee('Pelatihan Desain Grafis Pemuda')
            ->assertSee('Simpan Data (Draft)')
            ->assertSee('Simpan &amp; Kirim Pengajuan', false)
            ->assertSee('portal-confirm-modal');

        // POST Step 6 action_mode=save_draft -> BARU menyimpan seluruh data Langkah 1-5 + PDF ke DB sekaligus
        $this->actingAs($youthUser)
            ->post(route('youth.profile.save', ['step' => 6]), [
                'action_mode' => 'save_draft',
            ])
            ->assertRedirect(route('youth.profile.step', ['step' => 6]));

        $youth->refresh();
        $this->assertEquals('Muara Enim Kota', $youth->birth_place);
        $this->assertEquals('081234567890', $youth->phone);
        $this->assertEquals($this->village->id, $youth->identity_village_id);
        $this->assertEquals($this->village->id, $youth->reporting_village_id);
        $this->assertEquals($edu->id, $youth->education_level_id);
        $this->assertEquals(1, $youth->documents()->where('document_type', 'ktp')->count());
        $this->assertEquals(1, $youth->achievements()->where('title', 'Juara 1 Pemuda Pelopor Muara Enim')->count());
        $this->assertEquals(2, $youth->memberships()->count());
        $this->assertEquals(1, $youth->participations()->where('custom_activity_name', 'Pelatihan Desain Grafis Pemuda')->count());
    }
}

