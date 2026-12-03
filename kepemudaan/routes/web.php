<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Youth\YouthProfileController;
use App\Http\Controllers\Youth\YouthManageController;
use App\Http\Controllers\Youth\YouthCardController;
use App\Http\Controllers\VerificationController;
use App\Http\Controllers\NikCheckController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\Dispora\DataRegistryController;
use App\Http\Controllers\Dispora\ManagementController;
use App\Http\Controllers\Dispora\UserManagementController;
use App\Http\Controllers\Operator\OperatorController;
use App\Http\Controllers\Okp\OkpPortalController;
use App\Http\Controllers\SupportRequestController;
use App\Http\Controllers\Auth\ForcePasswordChangeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Api\RegionController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Portal Kepemudaan Muara Enim
| Semua rute berbasis Controller (cacheable via php artisan route:cache).
| Semua scope diterapkan di sisi server — jangan andalkan menyembunyikan UI saja.
|
*/

// ========================================================================
// PUBLIC (tanpa auth)
// ========================================================================

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/panduan', [HomeController::class, 'guide'])->name('guide');
Route::get('/pengumuman', [HomeController::class, 'announcements'])->name('announcements');

// ========================================================================
// DASHBOARD TERPUSAT, PROFIL & PRATINJAU DOKUMEN PRIVAT
// ========================================================================

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profil Pengguna & Pengaturan Akun
    Route::get('/profil', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Pratinjau dokumen privat berotorisasi (KTP/KK/SK OKP)
    Route::get('/dokumen/{document}/pratinjau', [DocumentController::class, 'preview'])->name('documents.preview');
});

// ========================================================================
// FR-17: CEK NIK — Publik (tanpa auth)
// ========================================================================

Route::get('/cek-nik', [NikCheckController::class, 'showPage'])->name('nik.check.page');
Route::get('/klaim-profil', [NikCheckController::class, 'showClaimForm'])->name('nik.claim.form');

Route::get('/api/villages', [RegionController::class, 'villages'])->name('api.villages');

Route::prefix('api/v1')->name('api.v1.')->group(function () {
    Route::get('/districts', [RegionController::class, 'districts'])
        ->name('districts.index');

    Route::get('/districts/{district}/villages', [RegionController::class, 'villagesByDistrict'])
        ->name('districts.villages');

    Route::post('/nik/check', [NikCheckController::class, 'check'])
        ->name('nik.check')
        ->middleware('throttle:nik-check');

    Route::post('/nik/claim', [NikCheckController::class, 'submitClaim'])
        ->name('nik.claim');

    Route::middleware('auth')->group(function () {
        Route::get('/dashboard/badge-count', [DashboardController::class, 'badgeCount'])
            ->name('dashboard.badge');

        Route::get('/dashboard/chart/{type}', [DashboardController::class, 'chartData'])
            ->name('dashboard.chart')
            ->where('type', 'gender|age|district|trend|education|verification');
    });
});

// ========================================================================
// PUSAT BANTUAN AKUN — FR-17 PRD v3 (Publik tanpa auth & Status Tiket)
// ========================================================================

Route::get('/bantuan-akun', [SupportRequestController::class, 'create'])->name('support.create');
Route::post('/bantuan-akun', [SupportRequestController::class, 'store'])
    ->name('support.store')
    ->middleware('throttle:support-request');
Route::get('/bantuan-akun/sukses', [SupportRequestController::class, 'success'])->name('support.success');
Route::get('/bantuan-akun/status', [SupportRequestController::class, 'statusForm'])->name('support.status');
Route::post('/bantuan-akun/status', [SupportRequestController::class, 'checkStatus'])
    ->name('support.status.check')
    ->middleware('throttle:support-request');

// ========================================================================
// AUTENTIKASI
// ========================================================================

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/masuk', [LoginController::class, 'login']);

    Route::get('/daftar', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/daftar', [RegisterController::class, 'register']);

    Route::get('/daftar/okp', [RegisterController::class, 'showOkpRegistrationForm'])->name('register.okp');
    Route::post('/daftar/okp', [RegisterController::class, 'registerOkp'])->name('register.okp.store');
});

Route::post('/keluar', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/ganti-password', [ForcePasswordChangeController::class, 'show'])->name('password.force_change');
    Route::post('/ganti-password', [ForcePasswordChangeController::class, 'update'])->name('password.force_change.update');
});

// ========================================================================
// PEMUDA (auth — termasuk pending)
// ========================================================================

Route::middleware('auth')->prefix('pemuda')->name('youth.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'youthDashboard'])->name('dashboard');
    Route::get('/status', [YouthProfileController::class, 'status'])->name('status');
    Route::get('/kartu-digital', [YouthCardController::class, 'download'])->name('ecard.download');

    Route::get('/profil/{step}', [YouthProfileController::class, 'step'])
        ->name('profile.step')
        ->where('step', '[1-6]');
    Route::post('/profil/{step}', [YouthProfileController::class, 'saveStep'])
        ->name('profile.save')
        ->where('step', '[1-6]');

    Route::post('/prestasi', [YouthProfileController::class, 'storeAchievement'])->name('achievement.store');
    Route::delete('/prestasi/{achievement}', [YouthProfileController::class, 'destroyAchievement'])->name('achievement.destroy');

    Route::post('/organisasi', [YouthProfileController::class, 'storeMembership'])->name('membership.store');
    Route::delete('/organisasi/{membership}', [YouthProfileController::class, 'destroyMembership'])->name('membership.destroy');

    Route::post('/kegiatan', [YouthProfileController::class, 'storeParticipation'])->name('participation.store');
    Route::delete('/kegiatan/{participation}', [YouthProfileController::class, 'destroyParticipation'])->name('participation.destroy');

    // Pengelolaan Data Terpisah Pasca Pengajuan Awal (Edit Profil, Edit Prestasi, Edit Organisasi & Kegiatan, Perbaiki Pengajuan)
    Route::prefix('edit')->name('manage.')->group(function () {
        Route::get('/profil', [YouthManageController::class, 'editProfile'])->name('profile');
        Route::put('/profil', [YouthManageController::class, 'updateProfile'])->name('profile.update');

        Route::get('/prestasi', [YouthManageController::class, 'editAchievements'])->name('achievements');
        Route::post('/prestasi', [YouthManageController::class, 'storeAchievement'])->name('achievements.store');
        Route::put('/prestasi/{achievement}', [YouthManageController::class, 'updateAchievement'])->name('achievements.update');
        Route::delete('/prestasi/{achievement}', [YouthManageController::class, 'destroyAchievement'])->name('achievements.destroy');

        Route::get('/organisasi-kegiatan', [YouthManageController::class, 'editOrgActivities'])->name('org_activities');
        Route::post('/organisasi', [YouthManageController::class, 'storeMembership'])->name('memberships.store');
        Route::put('/organisasi/{membership}', [YouthManageController::class, 'updateMembership'])->name('memberships.update');
        Route::delete('/organisasi/{membership}', [YouthManageController::class, 'destroyMembership'])->name('memberships.destroy');

        Route::post('/kegiatan', [YouthManageController::class, 'storeParticipation'])->name('participations.store');
        Route::put('/kegiatan/{participation}', [YouthManageController::class, 'updateParticipation'])->name('participations.update');
        Route::delete('/kegiatan/{participation}', [YouthManageController::class, 'destroyParticipation'])->name('participations.destroy');
    });

    // Perbaikan & Pengajuan Ulang ketika status Dikembalikan / Ditolak
    Route::get('/perbaiki-pengajuan', [YouthManageController::class, 'showRevision'])->name('manage.revision');
    Route::post('/perbaiki-pengajuan', [YouthManageController::class, 'resubmit'])->name('manage.revision.resubmit');
});

// ========================================================================
// VERIFIKASI — operator desa, kecamatan, Dispora (FR-08)
// ========================================================================

Route::middleware(['auth', 'can:verify'])->prefix('verifikasi')->name('verification.')->group(function () {
    Route::get('/antrean', [VerificationController::class, 'queue'])->name('queue');
    Route::get('/antrean/{submission}', [VerificationController::class, 'show'])->name('show');
    Route::post('/antrean/{submission}/setujui', [VerificationController::class, 'approve'])->name('approve');
    Route::post('/antrean/{submission}/kembalikan', [VerificationController::class, 'returnForRevision'])->name('return');
    Route::post('/antrean/{submission}/tolak', [VerificationController::class, 'reject'])->name('reject');
});

// ========================================================================
// DASHBOARD OPERATOR (desa & kecamatan)
// ========================================================================

Route::middleware(['auth', 'can:access-operator-dashboard'])->prefix('operator')->name('dashboard.operator.')->group(function () {
    Route::get('/', [DashboardController::class, 'operatorDashboard'])->name('index');
    Route::get('/pemuda', [OperatorController::class, 'youthIndex'])->name('youth');
    Route::post('/pemuda', [OperatorController::class, 'youthStore'])->name('youth.store');
    Route::get('/pemuda/export/{format}', [OperatorController::class, 'youthExportAll'])
        ->name('youth.export.all')
        ->where('format', 'pdf|excel');
    Route::get('/pemuda/{youth}', [OperatorController::class, 'youthShow'])->name('youth.show');
    Route::get('/pemuda/{youth}/export/{format}', [OperatorController::class, 'youthExportSingle'])
        ->name('youth.export.single')
        ->where('format', 'pdf|excel');
    Route::get('/laporan', [OperatorController::class, 'reportsIndex'])->name('reports');
    Route::get('/laporan/export/{format}', [OperatorController::class, 'reportsExport'])
        ->name('reports.export')
        ->where('format', 'pdf|excel');
});

Route::redirect('/dashboard/operator', '/operator')->name('dashboard.operator');

// ========================================================================
// DASHBOARD DISPORA / VERIFIKATOR
// ========================================================================

Route::middleware(['auth', 'can:access-dispora-dashboard'])->prefix('dispora')->name('dispora.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'disporaDashboard'])->name('dashboard');

    // Data Pemuda Kabupaten: Pencarian, Detail, & Ekspor Cetak (PDF/Excel)
    Route::get('/pemuda', [DataRegistryController::class, 'youthIndex'])->name('youth');
    Route::get('/pemuda/export/{format}', [DataRegistryController::class, 'youthExportAll'])
        ->name('youth.export.all')
        ->where('format', 'pdf|excel');
    Route::get('/pemuda/{youth}', [DataRegistryController::class, 'youthShow'])->name('youth.show');
    Route::get('/pemuda/{youth}/export/{format}', [DataRegistryController::class, 'youthExportSingle'])
        ->name('youth.export.single')
        ->where('format', 'pdf|excel');

    // Data Organisasi Kepemudaan (OKP): Pencarian, Detail, Verifikasi, & Ekspor Cetak (PDF/Excel)
    Route::get('/organisasi', [DataRegistryController::class, 'organizationIndex'])->name('organizations');
    Route::get('/organisasi/export/{format}', [DataRegistryController::class, 'organizationExportAll'])
        ->name('organizations.export.all')
        ->where('format', 'pdf|excel');
    Route::get('/organisasi/{organization}', [DataRegistryController::class, 'organizationShow'])->name('organizations.show');
    Route::post('/organisasi/{organization}/status', [ManagementController::class, 'organizationUpdateStatus'])->name('organizations.status');
    Route::get('/organisasi/{organization}/export/{format}', [DataRegistryController::class, 'organizationExportSingle'])
        ->name('organizations.export.single')
        ->where('format', 'pdf|excel');

    // Kegiatan & Pelatihan (CRUD)
    Route::get('/kegiatan', [ManagementController::class, 'activitiesIndex'])->name('activities');
    Route::post('/kegiatan', [ManagementController::class, 'activityStore'])->name('activities.store');
    Route::put('/kegiatan/{activity}', [ManagementController::class, 'activityUpdate'])->name('activities.update');
    Route::delete('/kegiatan/{activity}', [ManagementController::class, 'activityDestroy'])->name('activities.destroy');

    // Pengumuman Resmi (CRUD)
    Route::get('/pengumuman', [ManagementController::class, 'announcementsIndex'])->name('announcements');
    Route::post('/pengumuman', [ManagementController::class, 'announcementStore'])->name('announcements.store');
    Route::put('/pengumuman/{announcement}', [ManagementController::class, 'announcementUpdate'])->name('announcements.update');
    Route::delete('/pengumuman/{announcement}', [ManagementController::class, 'announcementDestroy'])->name('announcements.destroy');

    // Audit Trail, Operator Wilayah, & Laporan Kabupaten
    Route::get('/audit', [ManagementController::class, 'auditIndex'])->name('audit');
    Route::get('/operator', [ManagementController::class, 'operatorsIndex'])->name('operators');
    Route::get('/laporan', [ManagementController::class, 'reportsIndex'])->name('reports');
    Route::get('/laporan/export/{format}', [ManagementController::class, 'reportsExport'])
        ->name('reports.export')
        ->where('format', 'pdf|excel');

    // FR-16: Manajemen Pengguna oleh Administrator
    Route::middleware('can:manage-users')->group(function () {
        Route::get('/pengguna', [UserManagementController::class, 'index'])->name('users.index');
        Route::post('/pengguna', [UserManagementController::class, 'store'])->name('users.store');
        Route::put('/pengguna/{user}', [UserManagementController::class, 'update'])->name('users.update');
        Route::post('/pengguna/{user}/lihat-kontak', [UserManagementController::class, 'revealContact'])->name('users.reveal_contact');
        Route::post('/pengguna/{user}/reset-akses', [UserManagementController::class, 'resetAccess'])->name('users.reset_access');
        Route::post('/pengguna/{user}/status', [UserManagementController::class, 'toggleStatus'])->name('users.toggle_status');
        Route::delete('/pengguna/{user}', [UserManagementController::class, 'destroy'])->name('users.destroy');
        Route::post('/pengguna/{user}/alihkan-wilayah', [UserManagementController::class, 'reassignScope'])->name('users.reassign_scope');
    });

    // FR-17: Kotak Masuk Bantuan Akun Dispora
    Route::middleware('can:handle-support')->group(function () {
        Route::get('/bantuan', [SupportRequestController::class, 'index'])->name('support.index');
        Route::get('/bantuan/{supportRequest}', [SupportRequestController::class, 'show'])->name('support.show');
        Route::post('/bantuan/{supportRequest}/status', [SupportRequestController::class, 'updateStatus'])->name('support.update_status');
        Route::post('/bantuan/{supportRequest}/verifikasi-identitas', [SupportRequestController::class, 'verifyIdentity'])->name('support.verify_identity');
        Route::post('/bantuan/{supportRequest}/selesaikan', [SupportRequestController::class, 'resolve'])->name('support.resolve');
        Route::post('/bantuan/{supportRequest}/lihat-kontak', [SupportRequestController::class, 'revealContact'])->name('support.reveal_contact');
        Route::post('/bantuan/{supportRequest}/tindakan-cepat', [SupportRequestController::class, 'quickAction'])->name('support.quick_action');
    });
});

Route::redirect('/dashboard/dispora', '/dispora/dashboard')->name('dashboard.dispora');

// ========================================================================
// OKP
// ========================================================================

Route::middleware(['auth', 'can:manage-okp'])->prefix('okp')->name('okp.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'okpDashboard'])->name('dashboard');
    Route::get('/profil', [OkpPortalController::class, 'profile'])->name('profile');
    Route::put('/profil', [OkpPortalController::class, 'updateProfile'])->name('profile.update');
    Route::get('/pengurus', [OkpPortalController::class, 'officers'])->name('officers');
    Route::post('/pengurus/periode', [OkpPortalController::class, 'storePeriod'])->name('periods.store');
    Route::post('/pengurus', [OkpPortalController::class, 'storeOfficer'])->name('officers.store');
    Route::delete('/pengurus/{officer}', [OkpPortalController::class, 'destroyOfficer'])->name('officers.destroy');
    Route::get('/anggota', [OkpPortalController::class, 'members'])->name('members');
    Route::get('/kegiatan', [OkpPortalController::class, 'activities'])->name('activities');
    Route::post('/kegiatan', [OkpPortalController::class, 'storeActivity'])->name('activities.store');
    Route::get('/konfirmasi', [OkpPortalController::class, 'confirmation'])->name('confirmation');
    Route::post('/konfirmasi/{membership}', [OkpPortalController::class, 'confirmMembership'])->name('confirmation.decide');
    Route::post('/laporan-tahunan', [OkpPortalController::class, 'storeAnnualReport'])->name('annual_report.store');
});

// ========================================================================
// PIMPINAN
// ========================================================================

Route::middleware(['auth', 'can:view-summary'])->prefix('pimpinan')->name('pimpinan.')->group(function () {
    Route::get('/ringkasan', [DashboardController::class, 'pimpinanSummary'])->name('summary');
});
