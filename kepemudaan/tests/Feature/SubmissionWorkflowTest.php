<?php

namespace Tests\Feature;

use App\Models\District;
use App\Models\Submission;
use App\Models\User;
use App\Models\Village;
use App\Models\Youth;
use App\Services\NikService;
use App\Services\SubmissionWorkflow;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * AT-03: Alur Verifikasi (State Machine) & Anti Self-Approval
 * - Draft -> Submit -> pending_desa -> pending_kecamatan -> pending_dispora -> approved
 * - Submitter tidak dapat menyetujui pengajuannya sendiri (AT-07, §8.2)
 * - Pengembalian berkas wajib menyertakan alasan (FR-08)
 */
class SubmissionWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private SubmissionWorkflow $workflow;
    private User $pemudaUser;
    private User $opDesaUser;
    private User $opKecUser;
    private User $disporaUser;
    private Youth $youth;
    private Submission $submission;

    protected function setUp(): void
    {
        parent::setUp();
        $this->workflow = app(SubmissionWorkflow::class);

        // Wilayah
        $district = District::create(['code' => '16.03.01', 'name' => 'Muara Enim']);
        $village = Village::create(['district_id' => $district->id, 'code' => '16.03.01.2001', 'name' => 'Pasar I']);

        // Akun-akun
        $this->pemudaUser = User::create([
            'name' => 'Pemuda Budi',
            'username' => 'pemuda.budi',
            'user_type' => 'pemuda',
            'account_status' => 'active',
            'password' => bcrypt('secret123'),
        ]);

        $this->opDesaUser = User::create([
            'name' => 'Operator Desa',
            'username' => 'op.desa.pasarsatu',
            'user_type' => 'operator_desa',
            'account_status' => 'active',
            'village_id' => $village->id,
            'password' => bcrypt('secret123'),
        ]);

        $this->opKecUser = User::create([
            'name' => 'Operator Kecamatan',
            'username' => 'op.kec.muaraenim',
            'user_type' => 'operator_kecamatan',
            'account_status' => 'active',
            'district_id' => $district->id,
            'password' => bcrypt('secret123'),
        ]);

        $this->disporaUser = User::create([
            'name' => 'Admin Dispora',
            'username' => 'admin.dispora',
            'user_type' => 'admin_dispora',
            'account_status' => 'active',
            'password' => bcrypt('secret123'),
        ]);

        $nikService = app(NikService::class);
        $testNik = '1603010101000001';

        $this->youth = Youth::create([
            'user_id' => $this->pemudaUser->id,
            'name' => 'Pemuda Budi',
            'encrypted_nik' => $nikService->encrypt($testNik),
            'nik_fingerprint' => $nikService->fingerprint($testNik),
            'birth_date' => Carbon::parse('2000-01-01'),
            'gender' => 'L',
            'reporting_village_id' => $village->id,
            'submission_status' => 'draft',
        ]);

        $this->submission = Submission::create([
            'subject_type' => Youth::class,
            'subject_id' => $this->youth->id,
            'submission_type' => 'registration',
            'status' => 'draft',
            'submitted_by' => $this->pemudaUser->id,
        ]);
    }

    public function test_submit_transitions_to_pending_desa(): void
    {
        $submitted = $this->workflow->submit($this->submission, $this->pemudaUser);

        $this->assertEquals('pending_desa', $submitted->status);
        $this->assertEquals('desa', $submitted->current_stage);
        $this->assertEquals('pending_desa', $this->youth->fresh()->submission_status);
    }

    public function test_submitter_cannot_approve_own_submission(): void
    {
        $submitted = $this->workflow->submit($this->submission, $this->pemudaUser);

        $this->expectException(\DomainException::class);
        $this->expectExceptionMessage('Anda tidak dapat menyetujui pengajuan yang Anda buat sendiri');

        $this->workflow->approve($submitted, $this->pemudaUser);
    }

    public function test_full_hierarchical_approval_flow(): void
    {
        // 1. Pemuda submit -> pending_desa
        $sub = $this->workflow->submit($this->submission, $this->pemudaUser);
        $this->assertEquals('pending_desa', $sub->status);

        // 2. Operator Desa setujui -> pending_kecamatan
        $subDesa = $this->workflow->approve($sub, $this->opDesaUser, 'Berkas lengkap dan sesuai domisili');
        $this->assertEquals('pending_kecamatan', $subDesa->status);
        $this->assertEquals('kecamatan', $subDesa->current_stage);

        // 3. Operator Kecamatan setujui -> pending_dispora
        $subKec = $this->workflow->approve($subDesa, $this->opKecUser, 'Verifikasi kecamatan lolos');
        $this->assertEquals('pending_dispora', $subKec->status);
        $this->assertEquals('dispora', $subKec->current_stage);

        // 4. Dispora setujui final -> approved
        $subFinal = $this->workflow->approve($subKec, $this->disporaUser, 'Pengesahan Dispora');
        $this->assertEquals('approved', $subFinal->status);
        $this->assertNull($subFinal->current_stage);
        $this->assertEquals('approved', $this->youth->fresh()->submission_status);
    }

    public function test_return_for_revision_requires_reason(): void
    {
        $sub = $this->workflow->submit($this->submission, $this->pemudaUser);

        $this->expectException(\DomainException::class);
        $this->expectExceptionMessage('Alasan pengembalian wajib diisi');

        $this->workflow->returnForRevision($sub, $this->opDesaUser, '   ');
    }

    public function test_return_for_revision_updates_status(): void
    {
        $sub = $this->workflow->submit($this->submission, $this->pemudaUser);
        $returned = $this->workflow->returnForRevision($sub, $this->opDesaUser, 'KTP buram tidak terbaca');

        $this->assertEquals('needs_revision', $returned->status);
        $this->assertEquals('needs_revision', $this->youth->fresh()->submission_status);
        $this->assertEquals('KTP buram tidak terbaca', $this->youth->fresh()->revision_reason);
    }
}
