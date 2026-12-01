<?php

namespace Tests\Feature;

use App\Models\AccountAction;
use App\Models\AuditLog;
use App\Models\District;
use App\Models\SupportRequest;
use App\Models\User;
use App\Models\Youth;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class PrdV3FeaturesTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $admin2;
    private User $operator;
    private User $pemuda;
    private District $district;

    protected function setUp(): void
    {
        parent::setUp();

        $this->district = District::create(['code' => '16.03.01', 'name' => 'Muara Enim']);

        $this->admin = User::create([
            'name' => 'Admin Dispora',
            'username' => 'admin.dispora',
            'user_type' => 'admin_dispora',
            'account_status' => 'active',
            'password' => Hash::make('password123'),
        ]);

        $this->admin2 = User::create([
            'name' => 'Admin Dispora 2',
            'username' => 'admin2.dispora',
            'user_type' => 'admin_dispora',
            'account_status' => 'active',
            'password' => Hash::make('password123'),
        ]);

        $this->operator = User::create([
            'name' => 'Operator Kec',
            'username' => 'op.kec.muaraenim',
            'user_type' => 'operator_kecamatan',
            'district_id' => $this->district->id,
            'account_status' => 'active',
            'password' => Hash::make('password123'),
            'email' => 'op.kec@example.com',
            'phone' => '081234567890',
        ]);

        $this->pemuda = User::create([
            'name' => 'Pemuda Demo',
            'username' => 'pemuda.demo',
            'user_type' => 'pemuda',
            'account_status' => 'active',
            'password' => Hash::make('password123'),
            'email' => 'pemuda.demo@example.com',
            'phone' => '089912345678',
        ]);
    }

    /**
     * AT-16: Manajemen Pengguna oleh Administrator & Isolasi Hak Akses (Deny by Default).
     */
    public function test_at16_admin_can_manage_users_and_non_admins_are_forbidden(): void
    {
        // 1. Non-admin dilarang mengakses manajemen pengguna (HTTP 403)
        $this->actingAs($this->operator)->get(route('dispora.users.index'))->assertStatus(403);
        $this->actingAs($this->pemuda)->get(route('dispora.users.index'))->assertStatus(403);

        // 2. Admin Dispora dapat mengakses
        $this->actingAs($this->admin)->get(route('dispora.users.index'))->assertStatus(200);

        // 3. Admin Dispora dapat membuat akun operator baru
        $response = $this->actingAs($this->admin)->post(route('dispora.users.store'), [
            'name' => 'Operator Baru Test',
            'username' => 'op.baru.test',
            'user_type' => 'operator_kecamatan',
            'district_id' => $this->district->id,
            'email' => 'op.baru@example.com',
            'phone' => '081234567890',
            'assignment_letter_no' => 'SK/TEST/2026',
            'assignment_start' => '2026-01-01',
            'reason' => 'Penugasan operator pengujian otomatis AT-16',
        ]);

        $response->assertRedirect(route('dispora.users.index'));

        $newUser = User::where('username', 'op.baru.test')->first();
        $this->assertNotNull($newUser);
        $this->assertTrue($newUser->password_reset_required);
        $this->assertEquals('SK/TEST/2026', $newUser->assignment_letter_no);

        // Verifikasi audit log pembuatan akun
        $this->assertDatabaseHas('account_actions', [
            'user_id' => $newUser->id,
            'action' => 'create',
            'performed_by' => $this->admin->id,
        ]);

        // 4. Admin Dispora dapat memperbarui akun
        $this->actingAs($this->admin)->put(route('dispora.users.update', $newUser), [
            'name' => 'Operator Baru Update',
            'user_type' => 'operator_kecamatan',
            'district_id' => $this->district->id,
            'email' => 'op.baru.update@example.com',
            'reason' => 'Perubahan email operator',
        ])->assertRedirect(route('dispora.users.index'));

        $this->assertEquals('Operator Baru Update', $newUser->fresh()->name);

        // 5. Admin Dispora dapat menonaktifkan akun (suspend)
        $this->actingAs($this->admin)->post(route('dispora.users.toggle_status', $newUser), [
            'action' => 'suspend',
            'reason' => 'Pengujian penonaktifan operator',
        ])->assertSessionHasNoErrors();

        $this->assertEquals('suspended', $newUser->fresh()->account_status);

        // Logout admin dulu agar tidak kena redirect guest middleware
        auth()->logout();

        // Pengguna suspended ditolak saat login
        $this->post('/masuk', [
            'username' => 'op.baru.test',
            'password' => 'password123',
        ])->assertSessionHasErrors('username');
    }

    /**
     * AT-17: Kontak Tersamar Default, Audit Pembukaan Kontak, dan Wajib Ganti Password.
     */
    public function test_at17_contacts_are_masked_and_reset_forces_password_change(): void
    {
        // 1. Kontak tersamar secara default
        $this->assertStringContainsString('***', $this->operator->masked_email);
        $this->assertStringContainsString('••••', $this->operator->masked_phone);

        // 2. Pembukaan kontak asli memerlukan alasan dan dicatat dalam audit
        $revealResponse = $this->actingAs($this->admin)->postJson(route('dispora.users.reveal_contact', $this->operator), [
            'reason' => 'Verifikasi nomor kontak darurat operator',
        ]);

        $revealResponse->assertStatus(200);
        $revealResponse->assertJson([
            'success' => true,
            'username' => $this->operator->username,
            'email' => $this->operator->email,
        ]);

        $this->assertDatabaseHas('account_actions', [
            'user_id' => $this->operator->id,
            'action' => 'view_contact',
            'performed_by' => $this->admin->id,
        ]);

        // 3. Reset akses memicu password_reset_required
        $resetResponse = $this->actingAs($this->admin)->post(route('dispora.users.reset_access', $this->operator), [
            'reason' => 'Permintaan reset sandi',
        ]);
        $resetResponse->assertSessionHasNoErrors();
        $tempPass = session('temp_password');
        $this->assertNotEmpty($tempPass);

        $this->assertTrue($this->operator->fresh()->password_reset_required);

        // 4. Saat login dengan akun yang memiliki flag password_reset_required, diarahkan ke form ganti password
        $this->actingAs($this->operator->fresh());
        $this->get(route('dashboard'))->assertRedirect(route('password.force_change'));

        // 5. Mengganti password baru berhasil membersihkan flag password_reset_required
        $changePassResponse = $this->actingAs($this->operator->fresh())->post(route('password.force_change.update'), [
            'current_password' => $tempPass,
            'password' => 'PasswordBaru123!',
            'password_confirmation' => 'PasswordBaru123!',
        ]);

        $changePassResponse->assertRedirect(route('dashboard'));
        $this->assertFalse($this->operator->fresh()->password_reset_required);
    }

    /**
     * AT-18: Menghapus Akun Login Melestarikan Data Profil Pemuda & Proteksi Admin Terakhir.
     */
    public function test_at18_deleting_account_preserves_profile_and_protects_last_admin(): void
    {
        // 1. Buat pemuda dummy dengan akun login
        $tempUser = User::create([
            'name' => 'Pemuda Akun Hapus',
            'username' => 'pemuda.hapus',
            'user_type' => 'pemuda',
            'account_status' => 'active',
            'password' => Hash::make('password123'),
        ]);

        $youth = Youth::create([
            'user_id' => $tempUser->id,
            'nik_fingerprint' => hash('sha256', 'nik-temp-18'),
            'encrypted_nik' => encrypt('1603010101990099'),
            'name' => 'Ahmad Hapus Akun',
            'birth_date' => '2000-01-01',
            'gender' => 'L',
            'residency_status' => 'verified_local',
            'verification_status' => 'approved',
        ]);

        // Hapus akun login
        $deleteResponse = $this->actingAs($this->admin)->delete(route('dispora.users.destroy', $tempUser), [
            'reason' => 'Pengujian pelestarian profil saat hapus akun login AT-18',
        ]);

        $deleteResponse->assertRedirect(route('dispora.users.index'));

        // Akun login terhapus
        $this->assertDatabaseMissing('users', ['id' => $tempUser->id]);

        // Profil pemuda TETAP ADA dengan user_id diset null (AT-18)
        $this->assertDatabaseHas('youths', [
            'id' => $youth->id,
            'name' => 'Ahmad Hapus Akun',
            'user_id' => null,
        ]);

        // 2. Proteksi Administrator Terakhir: Menghapus/menonaktifkan admin terakhir ditolak
        // Buat kondisi hanya ada 1 admin aktif (suspend admin2)
        $this->admin2->update(['account_status' => 'suspended']);
        $this->assertEquals(1, User::countActiveAdmins());

        // Coba nonaktifkan admin terakhir
        $suspendAttempt = $this->actingAs($this->admin)->post(route('dispora.users.toggle_status', $this->admin), [
            'action' => 'suspend',
            'reason' => 'Mencoba menonaktifkan admin terakhir',
        ]);
        $suspendAttempt->assertSessionHasErrors('status');
        $this->assertEquals('active', $this->admin->fresh()->account_status);

        // Coba hapus admin terakhir
        $deleteAttempt = $this->actingAs($this->admin)->delete(route('dispora.users.destroy', $this->admin), [
            'reason' => 'Mencoba menghapus admin terakhir',
        ]);
        $deleteAttempt->assertSessionHasErrors('delete');
        $this->assertDatabaseHas('users', ['id' => $this->admin->id]);
    }

    /**
     * AT-19: Formulir Bantuan Publik, Masking NIK Otomatis, dan Cek Status Tiket.
     */
    public function test_at19_public_support_request_form_and_status_tracking(): void
    {
        // 1. Formulir publik dapat diakses tanpa login
        $this->get(route('support.create'))->assertStatus(200);

        // 2. Kirim permohonan bantuan dengan NIK 16 digit yang tak sengaja diketik pemohon
        $postResponse = $this->post(route('support.store'), [
            'issue_type' => 'lupa_username',
            'applicant_name' => 'Budi Pemohon Bantuan',
            'region_or_organization' => 'Kecamatan Muara Enim',
            'contact_channel' => 'email',
            'contact_value' => 'budi.pemohon@example.com',
            'description' => 'Saya lupa nama pengguna akun saya, NIK saya adalah 1603010101990001 tolong bantu.',
        ]);

        $postResponse->assertRedirect();

        $ticket = SupportRequest::where('applicant_name', 'Budi Pemohon Bantuan')->first();
        $this->assertNotNull($ticket);
        $this->assertStringStartsWith('HLP-', $ticket->ticket_code);

        // NIK 16 digit harus otomatis tersamar di dalam deskripsi (BR-03, FR-17)
        $this->assertStringNotContainsString('1603010101990001', $ticket->description);
        $this->assertStringContainsString('********', $ticket->description);

        // 3. Cek status tiket dengan Kode Tiket + Kontak Pemohon yang cocok
        $checkValid = $this->post(route('support.status.check'), [
            'ticket_code' => $ticket->ticket_code,
            'contact_value' => 'budi.pemohon@example.com',
        ]);
        $checkValid->assertStatus(200);
        $checkValid->assertSee($ticket->ticket_code);
        $checkValid->assertSee('Baru');

        // Cek status tiket dengan kontak salah ditolak
        $checkInvalid = $this->post(route('support.status.check'), [
            'ticket_code' => $ticket->ticket_code,
            'contact_value' => 'kontak.salah@example.com',
        ]);
        $checkInvalid->assertSessionHasErrors('not_found');
    }

    /**
     * AT-20: Verifikasi Identitas Pemohon Wajib Sebelum Tindakan Akun Sensitif.
     */
    public function test_at20_identity_verification_required_before_quick_action(): void
    {
        $ticket = SupportRequest::create([
            'issue_type' => 'ganti_kontak',
            'applicant_name' => 'Pemuda Demo Muara Enim',
            'contact_channel' => 'phone',
            'contact_value' => '089912345678',
            'description' => 'Permohonan penggantian nomor kontak akun.',
            'status' => SupportRequest::STATUS_BARU,
            'related_user_id' => $this->pemuda->id,
        ]);

        // 1. Menjalankan quick action SEBELUM verifikasi identitas WAJIB DITOLAK (AT-20)
        $actionBeforeVerify = $this->actingAs($this->admin)->post(route('dispora.support.quick_action', $ticket), [
            'action_type' => 'update_contact',
            'user_id' => $this->pemuda->id,
            'new_contact' => '089912345678',
            'reason' => 'Perbarui kontak langsung',
        ]);
        $actionBeforeVerify->assertSessionHasErrors('action_denied');

        // 2. Lakukan verifikasi identitas resmi
        $verifyResponse = $this->actingAs($this->admin)->post(route('dispora.support.verify_identity', $ticket), [
            'verification_method' => 'Panggilan Telepon / WhatsApp Langsung',
            'notes' => 'Telah dihubungi dan data tanggal lahir serta KTP sesuai.',
        ]);
        $verifyResponse->assertSessionHasNoErrors();

        $this->assertNotNull($ticket->fresh()->identity_verified_at);
        $this->assertEquals($this->admin->id, $ticket->fresh()->identity_verified_by);

        // 3. Menjalankan quick action SETELAH verifikasi identitas SUKSES
        $actionAfterVerify = $this->actingAs($this->admin)->post(route('dispora.support.quick_action', $ticket), [
            'action_type' => 'update_contact',
            'user_id' => $this->pemuda->id,
            'new_contact' => '089912345678',
            'reason' => 'Perbarui nomor HP pemuda',
        ]);
        $actionAfterVerify->assertSessionHasNoErrors();

        $this->assertEquals('089912345678', $this->pemuda->fresh()->phone);
        $this->assertEquals(SupportRequest::STATUS_SELESAI, $ticket->fresh()->status);
    }

    /**
     * AT-21: Tidak Ada Impersonasi (Login as User) dan Penegakan Otorisasi.
     */
    public function test_at21_no_impersonation_allowed(): void
    {
        // Pastikan tidak ada rute impersonate / login-as di sistem (AT-21)
        $this->assertFalse(Route::has('impersonate'));
        $this->assertFalse(Route::has('login-as'));
        $this->assertFalse(Route::has('user.impersonate'));
        $this->assertFalse(Route::has('admin.impersonate'));
    }
}
