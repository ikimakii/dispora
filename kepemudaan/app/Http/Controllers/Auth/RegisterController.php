<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\District;
use App\Models\Organization;
use App\Models\User;
use App\Models\Village;
use App\Models\Youth;
use App\Models\Submission;
use App\Services\DocumentService;
use App\Services\NikService;
use App\Services\AgeService;
use App\Services\SubmissionWorkflow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Carbon\Carbon;

/**
 * Controller registrasi mandiri pemuda (FR-01, FR-03).
 *
 * ATURAN:
 * - Validasi usia HANYA saat submit, bukan saat simpan draft (FR-03, BR-01)
 * - NIK TIDAK disimpan di URL atau session (BR-03)
 * - Duplikat NIK: pesan netral tanpa mengekspos pemilik (AT-02)
 * - Akun dan profil adalah SATU workflow, bukan dua antrean terpisah (FR-01)
 */
class RegisterController extends Controller
{
    public function __construct(
        private NikService $nikService,
        private AgeService $ageService,
        private SubmissionWorkflow $workflow,
    ) {}

    /**
     * Tampilkan form registrasi awal (step 1: buat akun + identitas dasar).
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Proses registrasi — buat akun + profil pemuda sekaligus.
     * Validasi usia di sini hanya untuk early reject; validasi final saat submit.
     */
    public function register(Request $request)
    {
        // Rate limiting registrasi (§12.2)
        $key = 'register.' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 3)) {
            $seconds = RateLimiter::availableIn($key);
            return back()->withErrors([
                'general' => "Terlalu banyak percobaan pendaftaran. Coba lagi dalam {$seconds} detik.",
            ]);
        }

        $validated = $request->validate([
            'name'       => ['required', 'string', 'max:200'],
            'username'   => ['required', 'string', 'max:50', 'alpha_dash', 'unique:users,username'],
            'nik'        => ['required', 'string', 'regex:/^\d{16}$/'],
            'birth_date' => ['required', 'date', 'before:today'],
            'gender'     => ['required', 'in:L,P'],
            'password'   => ['required', 'confirmed', Password::min(8)],
        ], [
            'nik.regex'  => 'NIK harus berisi 16 digit angka.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, dan tanda hubung.',
        ]);

        // Validasi usia awal (bukan final — saat submit yang final)
        $birthDate = Carbon::parse($validated['birth_date']);
        $ageCheck = $this->ageService->validateForRegistration($birthDate);
        if (!$ageCheck['valid']) {
            return back()->withErrors(['birth_date' => $ageCheck['message']])->onlyInput('name', 'username', 'birth_date', 'gender');
        }

        // Cek duplikat NIK via fingerprint (AT-02)
        // Pesan netral — TIDAK membocorkan siapa pemilik NIK yang terduplikat
        if ($this->nikService->isDuplicate($validated['nik'])) {
            RateLimiter::hit($key, 60);
            return back()->withErrors([
                'nik' => 'Data tidak dapat diproses. Hubungi petugas desa/kecamatan.',
            ])->onlyInput('name', 'username', 'birth_date', 'gender');
        }

        RateLimiter::hit($key, 60); // Track attempts
        RateLimiter::clear($key);    // Clear on success

        DB::transaction(function () use ($validated, $birthDate) {
            // Buat akun user
            $user = User::create([
                'name'           => $validated['name'],
                'username'       => $validated['username'],
                'password'       => $validated['password'],
                'user_type'      => 'pemuda',
                'account_status' => 'pending', // Pending sampai profil disetujui
            ]);

            // Buat profil pemuda dengan NIK terenkripsi
            $youth = Youth::create([
                'user_id'          => $user->id,
                'name'             => $validated['name'],
                'encrypted_nik'    => $this->nikService->encrypt($validated['nik']),
                'nik_fingerprint'  => $this->nikService->fingerprint($validated['nik']),
                'birth_date'       => $birthDate,
                'gender'           => $validated['gender'],
                'submission_status'=> 'draft',
                'created_by'       => $user->id,
            ]);

            // Login otomatis (ke halaman terbatas pending)
            Auth::login($user);
            request()->session()->regenerate();
        });

        return redirect()->route('youth.profile.step', ['step' => 2])
            ->with('success', 'Akun berhasil dibuat. Lengkapi profil Anda untuk mendaftar.');
    }

    /**
     * Registrasi OKP (FR-05).
     */
    public function showOkpRegistrationForm()
    {
        $districts = District::with(['villages' => fn($q) => $q->orderBy('name')])
            ->orderBy('name')
            ->get();

        return view('auth.register-okp', compact('districts'));
    }

    /**
     * Proses pendaftaran Organisasi Kepemudaan (OKP) beserta akun pengurus utama.
     */
    public function registerOkp(Request $request, DocumentService $documentService)
    {
        $key = 'register.okp.' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            return back()->withErrors([
                'general' => "Terlalu banyak percobaan pendaftaran OKP. Coba lagi dalam {$seconds} detik.",
            ]);
        }

        $validated = $request->validate([
            'org_name'            => ['required', 'string', 'max:200'],
            'org_type'            => ['required', 'string', 'max:100'],
            'description'         => ['nullable', 'string', 'max:1000'],
            'local_village_id'    => ['nullable', 'exists:regions_villages,id'],
            'outside_region_text' => ['nullable', 'string', 'max:300'],
            'legal_number'        => ['required', 'string', 'max:100'],
            'legal_date'          => ['nullable', 'date', 'before_or_equal:today'],
            'legal_document'      => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:3072'],
            'pic_name'            => ['required', 'string', 'max:200'],
            'username'            => ['required', 'string', 'max:50', 'alpha_dash', 'unique:users,username'],
            'email'               => ['nullable', 'email', 'max:150'],
            'phone'               => ['nullable', 'string', 'max:30'],
            'password'            => ['required', 'confirmed', Password::min(8)],
        ], [
            'org_name.required'     => 'Nama resmi organisasi wajib diisi.',
            'legal_number.required' => 'Nomor SK / Legalitas organisasi wajib diisi.',
            'username.alpha_dash'   => 'Username hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
            'username.unique'       => 'Nama pengguna sudah digunakan. Pilih nama pengguna lain.',
        ]);

        RateLimiter::hit($key, 60);

        DB::transaction(function () use ($validated, $request, $documentService) {
            $org = Organization::create([
                'name'                    => $validated['org_name'],
                'type'                    => $validated['org_type'],
                'description'             => $validated['description'] ?? null,
                'local_village_id'        => $validated['local_village_id'] ?? null,
                'outside_region_text'     => $validated['outside_region_text'] ?? null,
                'legal_number'            => $validated['legal_number'],
                'legal_date'              => $validated['legal_date'] ?? null,
                'verification_status'     => 'pending_dispora',
                'is_operationally_active' => false,
                'is_outside_region'       => empty($validated['local_village_id']) && !empty($validated['outside_region_text']),
            ]);

            $user = User::create([
                'name'            => $validated['pic_name'],
                'username'        => $validated['username'],
                'email'           => $validated['email'] ?? null,
                'phone'           => $validated['phone'] ?? null,
                'password'        => $validated['password'],
                'user_type'       => 'admin_okp',
                'organization_id' => $org->id,
                'account_status'  => 'pending',
            ]);

            $org->update([
                'primary_user_id' => $user->id,
                'created_by'      => $user->id,
            ]);

            if ($request->hasFile('legal_document')) {
                $doc = $documentService->upload(
                    $request->file('legal_document'),
                    Organization::class,
                    $org->id,
                    'legalitas_okp',
                    $user
                );
                $org->update(['legal_document_path' => $doc->storage_key]);
            }

            AuditLog::record('register_okp', $user->id, Organization::class, $org->id, [
                'new_status' => 'pending_dispora',
            ]);
        });

        RateLimiter::clear($key);

        return redirect()->route('login')
            ->with('success', 'Pendaftaran Organisasi Kepemudaan (OKP) berhasil dikirim! Pengajuan sedang menunggu verifikasi Dispora Muara Enim.');
    }
}
