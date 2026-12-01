<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * SessionIdleTimeout — Timeout sesi berdasarkan tipe akun (§12.2, AT-16).
 *
 * Ketentuan:
 * - Operator / Dispora (akses data & dokumen): idle timeout 30 menit (1800 detik).
 * - Pemuda / Akun biasa: idle timeout 2 jam (7200 detik).
 */
class SessionIdleTimeout
{
    /**
     * Timeout dalam detik per role / tipe user.
     */
    private const OPERATOR_TIMEOUT_SECONDS = 1800; // 30 menit
    private const YOUTH_TIMEOUT_SECONDS    = 7200; // 2 jam

    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user = Auth::user();

            $timeout = match ($user->user_type) {
                'operator_desa',
                'operator_kecamatan',
                'admin_dispora',
                'verifikator_dispora' => self::OPERATOR_TIMEOUT_SECONDS,
                default               => self::YOUTH_TIMEOUT_SECONDS,
            };

            $lastActivity = session('last_activity_time');

            if ($lastActivity && (time() - $lastActivity > $timeout)) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Sesi Anda telah berakhir karena tidak ada aktivitas.',
                    ], 401);
                }

                return redirect()->route('login')->with(
                    'warning',
                    'Sesi Anda telah berakhir karena tidak ada aktivitas selama ' . ($timeout / 60) . ' menit.'
                );
            }

            session(['last_activity_time' => time()]);
        }

        return $next($request);
    }
}

