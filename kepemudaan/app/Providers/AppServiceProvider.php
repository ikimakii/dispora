<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use App\Models\User;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->defineGates();
        $this->configureRateLimiting();
    }

    /**
     * Konfigurasi Rate Limiter (§FR-17.4, FR-17 PRD v3).
     */
    private function configureRateLimiting(): void
    {
        RateLimiter::for('nik-check', function (Request $request) {
            return Limit::perMinutes(15, 5)->by('ip:' . $request->ip());
        });

        RateLimiter::for('support-request', function (Request $request) {
            return Limit::perMinutes(15, 5)->by('ip:' . $request->ip());
        });
    }

    /**
     * Definisi Gate untuk otorisasi route (§5.2, FR-02, FR-16, FR-17).
     * "Kewenangan efektif = permission tindakan + scope + status workflow"
     */
    private function defineGates(): void
    {
        // Manajemen Pengguna Administrator (FR-16, AT-16)
        Gate::define('manage-users', function (User $user): bool {
            return $user->user_type === 'admin_dispora' && $user->account_status === 'active';
        });

        // Penanganan Kotak Masuk Bantuan Akun (FR-17, AT-20)
        Gate::define('handle-support', function (User $user): bool {
            return in_array($user->user_type, ['admin_dispora', 'verifikator_dispora'])
                && $user->account_status === 'active';
        });

        // Menampilkan kontak tersamar (AT-17)
        Gate::define('user.contact.view', function (User $user): bool {
            return $user->user_type === 'admin_dispora' && $user->account_status === 'active';
        });

        // Verifikasi pengajuan pemuda/OKP (FR-08)
        Gate::define('verify', function (User $user): bool {
            return in_array($user->user_type, [
                'operator_desa',
                'operator_kecamatan',
                'admin_dispora',
                'verifikator_dispora',
            ]) && $user->account_status === 'active';
        });

        // Dashboard operator wilayah
        Gate::define('access-operator-dashboard', function (User $user): bool {
            return in_array($user->user_type, [
                'operator_desa',
                'operator_kecamatan',
            ]) && $user->account_status === 'active';
        });

        // Dashboard dan fitur Dispora
        Gate::define('access-dispora-dashboard', function (User $user): bool {
            return in_array($user->user_type, [
                'admin_dispora',
                'verifikator_dispora',
                'pimpinan',
            ]) && $user->account_status === 'active';
        });

        // Manajemen OKP — hanya admin_okp yang sudah aktif
        Gate::define('manage-okp', function (User $user): bool {
            return $user->user_type === 'admin_okp'
                && $user->account_status === 'active';
        });

        // Ringkasan pimpinan
        Gate::define('view-summary', function (User $user): bool {
            return in_array($user->user_type, ['pimpinan', 'admin_dispora'])
                && $user->account_status === 'active';
        });

        // Akses dokumen identitas pemuda (permission khusus — §5.1 ADMIN_DISPORA)
        Gate::define('view-identity-document', function (User $user): bool {
            return $user->user_type === 'admin_dispora'
                && $user->hasPermissionTo('view-identity-document');
        });
    }
}
