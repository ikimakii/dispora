<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ForcePasswordChangeController extends Controller
{
    /**
     * Tampilkan halaman formulir wajib ganti kata sandi.
     */
    public function show()
    {
        $user = Auth::user();
        if (!$user->password_reset_required) {
            return redirect()->route('dashboard');
        }

        return view('auth.force-password-change');
    }

    /**
     * Simpan kata sandi baru dan bersihkan status password_reset_required.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'current_password.current_password' => 'Kata sandi saat ini / sementara tidak cocok.',
            'password.min' => 'Kata sandi baru minimal 8 karakter dan kombinasi huruf serta angka.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak sesuai.',
        ]);

        $user->update([
            'password' => Hash::make($request->password),
            'password_reset_required' => false,
        ]);

        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'password_reset_completed',
            'subject_type' => get_class($user),
            'subject_id' => $user->id,
            'ip_address' => $request->ip(),
            'user_agent' => substr($request->userAgent() ?? '', 0, 500),
            'context' => ['status' => 'password_reset_required_cleared'],
            'logged_at' => now(),
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Kata sandi Anda telah berhasil diperbarui. Selamat datang di Portal Kepemudaan.');
    }
}

