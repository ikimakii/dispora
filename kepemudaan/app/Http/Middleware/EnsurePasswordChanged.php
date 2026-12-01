<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsurePasswordChanged
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user = Auth::user();

            // Jika akun dinonaktifkan (suspended) di tengah sesi, paksa keluar segera
            if ($user->account_status === 'suspended') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return redirect()->route('login')->withErrors([
                    'username' => 'Akun Anda telah dinonaktifkan oleh Administrator. Silakan hubungi Pusat Bantuan Akun Dispora.',
                ]);
            }

            // Jika akun memiliki flag password_reset_required (FR-16, AT-17)
            if ($user->password_reset_required) {
                if (!$request->routeIs('password.force_change*') && !$request->routeIs('logout')) {
                    return redirect()->route('password.force_change');
                }
            }
        }

        return $next($request);
    }
}

