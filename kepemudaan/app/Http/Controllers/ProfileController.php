<?php

namespace App\Http\Controllers;

use App\Models\AccountAction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Tampilkan halaman profil dan pengaturan akun.
     */
    public function show(Request $request): View
    {
        $user = Auth::user();
        $user->loadMissing([
            'village.district',
            'district',
            'organization',
            'youth.identityVillage.district',
        ]);

        $recentActions = AccountAction::where('user_id', $user->id)
            ->latest('id')
            ->take(10)
            ->get();

        return view('profile.show', [
            'user'          => $user,
            'recentActions' => $recentActions,
        ]);
    }

    /**
     * Perbarui informasi profil pengguna.
     */
    public function update(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^([0-9\s\-\+\(\)]*)$/'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.email'   => 'Format alamat email tidak valid.',
            'email.unique'  => 'Alamat email ini sudah terdaftar oleh pengguna lain.',
            'phone.regex'   => 'Format nomor telepon/WhatsApp hanya boleh berisi angka dan tanda hubung.',
        ]);

        $oldData = [
            'name'  => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
        ];

        $user->update([
            'name'  => $validated['name'],
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'] ?? null,
        ]);

        // Sinkronisasi dengan data profil pemuda jika role pemuda
        if ($user->youth) {
            $user->youth->update([
                'name'  => $validated['name'],
                'email' => $validated['email'] ?? null,
                'phone' => $validated['phone'] ?? null,
            ]);
        }

        // Catat aksi audit
        AccountAction::record([
            'user_id'      => $user->id,
            'action'       => 'update',
            'performed_by' => $user->id,
            'reason'       => 'Pembaruan data profil mandiri oleh pengguna.',
            'old_values'   => $oldData,
            'new_values'   => $validated,
        ]);

        return redirect()->route('profile.show')
            ->with('success', 'Data profil Anda telah berhasil diperbarui.');
    }

    /**
     * Perbarui kata sandi akun pengguna.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'current_password.required'         => 'Kata sandi saat ini wajib diisi.',
            'current_password.current_password' => 'Kata sandi saat ini yang Anda masukkan salah.',
            'password.required'                 => 'Kata sandi baru wajib diisi.',
            'password.min'                      => 'Kata sandi baru minimal 8 karakter dan kombinasi huruf serta angka.',
            'password.confirmed'                => 'Konfirmasi kata sandi baru tidak sesuai.',
        ]);

        $user->update([
            'password'                => Hash::make($request->password),
            'password_reset_required' => false,
        ]);

        // Catat aksi audit
        AccountAction::record([
            'user_id'      => $user->id,
            'action'       => 'reset_access',
            'performed_by' => $user->id,
            'reason'       => 'Pembaruan kata sandi mandiri oleh pengguna.',
            'new_values'   => ['status' => 'password_updated_successfully'],
        ]);

        return redirect()->route('profile.show')
            ->with('success', 'Kata sandi akun Anda telah berhasil diperbarui.');
    }
}

