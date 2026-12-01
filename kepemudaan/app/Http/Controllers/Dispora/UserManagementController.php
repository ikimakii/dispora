<?php

namespace App\Http\Controllers\Dispora;

use App\Http\Controllers\Controller;
use App\Models\AccountAction;
use App\Models\District;
use App\Models\Organization;
use App\Models\User;
use App\Models\Village;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    /**
     * Tampilkan daftar seluruh pengguna dengan filter role, status, dan pencarian (FR-16).
     */
    public function index(Request $request)
    {
        $query = User::with(['district', 'village', 'organization']);

        // Filter role / user_type
        if ($request->filled('role') && in_array($request->role, User::TYPES)) {
            $query->where('user_type', $request->role);
        }

        // Filter status akun
        if ($request->filled('status') && in_array($request->status, ['active', 'suspended', 'pending'])) {
            $query->where('account_status', $request->status);
        }

        // Pencarian: nama, username, wilayah (DILARANG mencari menggunakan NIK pada modul ini - FR-16)
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhereHas('district', fn($sub) => $sub->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('village', fn($sub) => $sub->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('organization', fn($sub) => $sub->where('name', 'like', "%{$search}%"));
            });
        }

        $users = $query->latest('id')->paginate(15)->withQueryString();

        $districts = District::where('is_active', true)->orderBy('name')->get();
        $organizations = Organization::orderBy('name')->get();

        // Ringkasan metrik akun
        $stats = [
            'total_users' => User::count(),
            'active_operators' => User::whereIn('user_type', User::OPERATOR_TYPES)->where('account_status', 'active')->count(),
            'suspended_users' => User::where('account_status', 'suspended')->count(),
            'active_admins' => User::countActiveAdmins(),
        ];

        return view('dispora.users.index', compact('users', 'districts', 'organizations', 'stats'));
    }

    /**
     * Simpan pembuatan akun operator/verifikator/pimpinan baru (FR-16).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'username' => 'required|string|max:50|unique:users,username|regex:/^[a-zA-Z0-9._-]+$/',
            'user_type' => ['required', Rule::in(User::TYPES)],
            'email' => 'nullable|email|max:150',
            'phone' => 'nullable|string|max:20',
            'district_id' => 'nullable|exists:regions_districts,id',
            'village_id' => 'nullable|exists:regions_villages,id',
            'organization_id' => 'nullable|exists:organizations,id',
            'assignment_letter_no' => 'nullable|string|max:100',
            'assignment_start' => 'nullable|date',
            'assignment_end' => 'nullable|date|after_or_equal:assignment_start',
            'reason' => 'required|string|max:255',
        ], [
            'username.regex' => 'Username hanya boleh memuat huruf, angka, titik, tanda hubung, dan garis bawah (bukan NIK).',
            'reason.required' => 'Alasan pembuatan akun wajib diisi untuk pencatatan audit.',
        ]);

        // Tetapkan password acak sementara
        $tempPassword = Str::password(10, true, true, false, false);

        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'user_type' => $validated['user_type'],
            'district_id' => $validated['district_id'] ?? null,
            'village_id' => $validated['village_id'] ?? null,
            'organization_id' => $validated['organization_id'] ?? null,
            'assignment_letter_no' => $validated['assignment_letter_no'] ?? null,
            'assignment_start' => $validated['assignment_start'] ?? null,
            'assignment_end' => $validated['assignment_end'] ?? null,
            'account_status' => 'active',
            'password_reset_required' => true,
            'password' => Hash::make($tempPassword),
            'created_by' => Auth::id(),
        ]);

        // Catat audit
        AccountAction::record([
            'user_id' => $user->id,
            'action' => 'create',
            'performed_by' => Auth::id(),
            'new_values' => [
                'username' => $user->username,
                'user_type' => $user->user_type,
                'district_id' => $user->district_id,
                'village_id' => $user->village_id,
                'assignment_letter_no' => $user->assignment_letter_no,
            ],
            'reason' => $validated['reason'],
        ]);

        return redirect()->route('dispora.users.index')
            ->with('success', "Akun {$user->username} berhasil dibuat. Kata sandi sementara: {$tempPassword} (Pengguna wajib mengganti kata sandi saat pertama kali masuk).");
    }

    /**
     * Perbarui data akun, role, scope wilayah, atau kontak (FR-16).
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'nullable|email|max:150',
            'phone' => 'nullable|string|max:20',
            'user_type' => ['required', Rule::in(User::TYPES)],
            'district_id' => 'nullable|exists:regions_districts,id',
            'village_id' => 'nullable|exists:regions_villages,id',
            'organization_id' => 'nullable|exists:organizations,id',
            'assignment_letter_no' => 'nullable|string|max:100',
            'assignment_start' => 'nullable|date',
            'assignment_end' => 'nullable|date|after_or_equal:assignment_start',
            'reason' => 'required|string|max:255',
        ], [
            'reason.required' => 'Alasan perubahan data akun wajib dicantumkan untuk pencatatan audit.',
        ]);

        // Cegah perubahan yang menyebabkan tidak ada admin Dispora aktif
        if ($user->user_type === 'admin_dispora' && $validated['user_type'] !== 'admin_dispora') {
            if (!$user->canBeSuspendedOrDeleted()) {
                return back()->withErrors(['user_type' => 'Tidak dapat mengubah role administrator terakhir. Sistem mensyaratkan minimal 2 akun administrator aktif (FR-16).']);
            }
        }

        $oldValues = [
            'name' => $user->name,
            'email' => $user->masked_email,
            'phone' => $user->masked_phone,
            'user_type' => $user->user_type,
            'district_id' => $user->district_id,
            'village_id' => $user->village_id,
            'assignment_letter_no' => $user->assignment_letter_no,
        ];

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'user_type' => $validated['user_type'],
            'district_id' => $validated['district_id'] ?? null,
            'village_id' => $validated['village_id'] ?? null,
            'organization_id' => $validated['organization_id'] ?? null,
            'assignment_letter_no' => $validated['assignment_letter_no'] ?? null,
            'assignment_start' => $validated['assignment_start'] ?? null,
            'assignment_end' => $validated['assignment_end'] ?? null,
        ]);

        $newValues = [
            'name' => $user->name,
            'email' => $user->masked_email,
            'phone' => $user->masked_phone,
            'user_type' => $user->user_type,
            'district_id' => $user->district_id,
            'village_id' => $user->village_id,
            'assignment_letter_no' => $user->assignment_letter_no,
        ];

        AccountAction::record([
            'user_id' => $user->id,
            'action' => 'update',
            'performed_by' => Auth::id(),
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'reason' => $validated['reason'],
        ]);

        return redirect()->route('dispora.users.index')
            ->with('success', "Data akun {$user->username} berhasil diperbarui.");
    }

    /**
     * Tampilkan data kontak (email/HP) tidak tersamar dengan otorisasi khusus dan pencatatan audit (AT-17).
     */
    public function revealContact(Request $request, User $user)
    {
        $validated = $request->validate([
            'reason' => 'required|string|max:255',
        ], [
            'reason.required' => 'Alasan pembukaan kontak wajib diisi untuk pencatatan audit.',
        ]);

        AccountAction::record([
            'user_id' => $user->id,
            'action' => 'view_contact',
            'performed_by' => Auth::id(),
            'reason' => $validated['reason'],
        ]);

        return response()->json([
            'success' => true,
            'user_id' => $user->id,
            'username' => $user->username,
            'email' => $user->email ?? 'Tidak ada email tercatat',
            'phone' => $user->phone ?? 'Tidak ada nomor telepon tercatat',
        ]);
    }

    /**
     * Memicu reset akses dan pembuatan kata sandi sementara yang wajib diganti saat masuk (FR-16, AT-17).
     */
    public function resetAccess(Request $request, User $user)
    {
        $validated = $request->validate([
            'reason' => 'required|string|max:255',
        ], [
            'reason.required' => 'Alasan reset akses akun wajib dicantumkan.',
        ]);

        $tempPassword = Str::password(10, true, true, false, false);

        $user->update([
            'password' => Hash::make($tempPassword),
            'password_reset_required' => true,
        ]);

        AccountAction::record([
            'user_id' => $user->id,
            'action' => 'reset_access',
            'performed_by' => Auth::id(),
            'reason' => $validated['reason'],
        ]);

        return back()->with('success', "Akses akun {$user->username} telah direset. Kata sandi sementara: {$tempPassword} (Harus diganti pengguna saat masuk).")
            ->with('temp_password', $tempPassword);
    }

    /**
     * Nonaktifkan atau aktifkan akun pengguna (suspend/activate) (FR-16, AT-16).
     */
    public function toggleStatus(Request $request, User $user)
    {
        $validated = $request->validate([
            'reason' => 'required|string|max:255',
            'action' => 'required|in:suspend,activate',
        ]);

        if ($validated['action'] === 'suspend') {
            if (!$user->canBeSuspendedOrDeleted()) {
                return back()->withErrors(['status' => 'Tidak dapat menonaktifkan akun administrator terakhir. Sistem mensyaratkan minimal 2 akun administrator aktif (FR-16).']);
            }
            $user->update(['account_status' => 'suspended']);
            $actionName = 'suspend';
            $msg = "Akun {$user->username} berhasil dinonaktifkan (suspended).";
        } else {
            $user->update(['account_status' => 'active']);
            $actionName = 'activate';
            $msg = "Akun {$user->username} berhasil diaktifkan kembali.";
        }

        AccountAction::record([
            'user_id' => $user->id,
            'action' => $actionName,
            'performed_by' => Auth::id(),
            'reason' => $validated['reason'],
        ]);

        return back()->with('success', $msg);
    }

    /**
     * Hapus akun login sistem tanpa menghapus data profil pemuda / OKP (AT-18).
     */
    public function destroy(Request $request, User $user)
    {
        $validated = $request->validate([
            'reason' => 'required|string|max:255',
        ], [
            'reason.required' => 'Alasan penghapusan akun login wajib diisi.',
        ]);

        if (!$user->canBeSuspendedOrDeleted()) {
            return back()->withErrors(['delete' => 'Tidak dapat menghapus akun administrator terakhir. Sistem mensyaratkan minimal 2 akun administrator aktif (FR-16).']);
        }

        // Simpan snapshot untuk audit sebelum dihapus
        $snapshot = [
            'username' => $user->username,
            'name' => $user->name,
            'user_type' => $user->user_type,
            'district_id' => $user->district_id,
            'village_id' => $user->village_id,
        ];

        // AT-18: Menghapus akun login TIDAK menghapus profil pemuda atau data OKP
        if ($user->youth) {
            $user->youth->update(['user_id' => null]);
        }

        if ($user->organization && $user->organization->primary_user_id === $user->id) {
            $user->organization->update(['primary_user_id' => null]);
        }

        AccountAction::record([
            'user_id' => $user->id,
            'action' => 'delete',
            'performed_by' => Auth::id(),
            'old_values' => $snapshot,
            'reason' => $validated['reason'],
        ]);

        $user->delete();

        return redirect()->route('dispora.users.index')
            ->with('success', "Akun login {$snapshot['username']} berhasil dihapus tanpa menghapus profil terkait (AT-18).");
    }

    /**
     * Alihkan penugasan wilayah operator (mutasi/rotasi) tanpa kehilangan riwayat (FR-16).
     */
    public function reassignScope(Request $request, User $user)
    {
        $validated = $request->validate([
            'district_id' => 'required|exists:regions_districts,id',
            'village_id' => 'nullable|exists:regions_villages,id',
            'assignment_letter_no' => 'required|string|max:100',
            'assignment_start' => 'required|date',
            'assignment_end' => 'nullable|date|after_or_equal:assignment_start',
            'reason' => 'required|string|max:255',
        ], [
            'assignment_letter_no.required' => 'Nomor surat tugas mutasi penugasan wajib disertakan.',
            'reason.required' => 'Alasan mutasi penugasan wilayah wajib dicatat.',
        ]);

        $oldScope = [
            'district_id' => $user->district_id,
            'village_id' => $user->village_id,
            'assignment_letter_no' => $user->assignment_letter_no,
        ];

        $user->update([
            'district_id' => $validated['district_id'],
            'village_id' => $validated['village_id'] ?? null,
            'assignment_letter_no' => $validated['assignment_letter_no'],
            'assignment_start' => $validated['assignment_start'],
            'assignment_end' => $validated['assignment_end'] ?? null,
        ]);

        AccountAction::record([
            'user_id' => $user->id,
            'action' => 'reassign_scope',
            'performed_by' => Auth::id(),
            'old_values' => $oldScope,
            'new_values' => [
                'district_id' => $user->district_id,
                'village_id' => $user->village_id,
                'assignment_letter_no' => $user->assignment_letter_no,
            ],
            'reason' => $validated['reason'],
        ]);

        return back()->with('success', "Penugasan wilayah operator {$user->username} berhasil dialihkan.");
    }
}

