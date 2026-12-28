<?php

use App\Http\Controllers\Admin\AdmissionPathController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\InquiryController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Public\InquiryController as PublicInquiryController;
use App\Http\Controllers\Public\PageController;
use Illuminate\Support\Facades\Route;

Route::name('public.')->group(function () {
    Route::get('/', [PageController::class, 'home'])->name('home');
    Route::get('/profil', [PageController::class, 'profil'])->name('profil');
    Route::get('/jalur-seleksi', [PageController::class, 'jalurSeleksi'])->name('jalur-seleksi');
    Route::get('/program-studi', [PageController::class, 'programStudi'])->name('program-studi');
    Route::get('/fasilitas', [PageController::class, 'fasilitas'])->name('fasilitas');
    Route::get('/berita', [PageController::class, 'berita'])->name('berita');
    Route::get('/berita/{slug}', [PageController::class, 'beritaDetail'])->name('berita.detail');
    Route::get('/form-minat', [PageController::class, 'formMinat'])->name('form-minat');
    Route::post('/form-minat', [PublicInquiryController::class, 'store'])->name('form-minat.store');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:login');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

/**
 * Route terlindungi untuk area pengelola.
 * Modul konten dapat dikelola Admin dan Editor.
 */
Route::middleware(['auth', 'role:admin,editor'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('access');

        Route::resource('news', NewsController::class);
        Route::resource('announcements', AnnouncementController::class);
        Route::resource('study-programs', StudyProgramController::class)->parameters([
            'study-programs' => 'study_program',
        ]);
        Route::resource('facilities', FacilityController::class);
    });

/**
 * Modul khusus Admin: jalur seleksi, data minat calon mahasiswa, dan pengguna.
 * Penyimpanan formulir minat publik ditangani melalui route publik di atas.
 */
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('admission-paths', AdmissionPathController::class)->parameters([
            'admission-paths' => 'admission_path',
        ]);
        Route::resource('inquiries', InquiryController::class)->only([
            'index', 'show', 'edit', 'update', 'destroy',
        ]);
        Route::resource('users', UserController::class)->only([
            'index', 'create', 'store', 'edit', 'update', 'destroy',
        ]);
    });
