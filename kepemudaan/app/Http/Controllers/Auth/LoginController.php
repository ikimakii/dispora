<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

/**
 * Controller login/logout.
 * Rate limiting aktif (FR-01, §12.2).
 * Pesan error TIDAK membocorkan mana yang salah (§10).
 */
class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string'],
        ]);

        // Rate limiting: 5 percobaan per menit (§12.2)
        $key = 'login.' . Str::lower($request->username) . '.' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            return back()->withErrors([
                'username' => "Terlalu banyak percobaan masuk. Coba lagi dalam {$seconds} detik.",
            ]);
        }

        $credentials = [
            'username'       => $request->username,
            'password'       => $request->password,
            'account_status' => 'active',
        ];

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::hit($key, 60);

            // Pesan generik — tidak membocorkan mana yang salah (§10)
            return back()->withErrors([
                'username' => 'Nama pengguna atau kata sandi tidak sesuai.',
            ])->onlyInput('username');
        }

        RateLimiter::clear($key);

        // Session regeneration (§12.2)
        $request->session()->regenerate();

        $user = Auth::user();
        $user->update(['last_login_at' => now()]);

        AuditLog::record('login', $user->id);

        if ($user->password_reset_required) {
            return redirect()->route('password.force_change');
        }

        // Redirect sesuai role
        return redirect()->intended($this->getHomeForUser($user));
    }

    public function logout(Request $request)
    {
        $userId = auth()->id();

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($userId) {
            AuditLog::record('logout', $userId);
        }

        return redirect()->route('home');
    }

    private function getHomeForUser(User $user): string
    {
        if ($user->user_type === 'pemuda') {
            $youth = $user->youth;
            // Jika belum pernah mengajukan formulir awal -> arahkan ke Formulir Profil Pemuda (1x saja)
            if (!$youth || !$youth->hasCompletedInitialSubmission()) {
                return route('youth.profile.step', ['step' => 1]);
            }
            // Jika sudah pernah mengajukan -> selalu ke Dashboard Pemuda
            return route('youth.dashboard');
        }

        return match ($user->user_type) {
            'admin_dispora', 'verifikator_dispora' => route('dashboard.dispora'),
            'pimpinan'        => route('dashboard.dispora'),
            'operator_desa', 'operator_kecamatan' => route('dashboard.operator'),
            'admin_okp'       => route('okp.dashboard'),
            default           => route('home'),
        };
    }
}
