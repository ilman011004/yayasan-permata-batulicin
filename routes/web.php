<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\PublicAgendaController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\YayasanController;
use App\Http\Controllers\KontakController;

/*
|--------------------------------------------------------------------------
| PUBLIC PAGES
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])
    ->name('beranda');

/*
|--------------------------------------------------------------------------
| TENTANG KAMI (PUBLIC)
|--------------------------------------------------------------------------
*/

Route::get('/tentang-kami', [YayasanController::class, 'index'])
    ->name('tentang.kami');

Route::get('/tentang-kami/bcc', [YayasanController::class, 'bcc'])
    ->name('tentang.bcc');

/*
|--------------------------------------------------------------------------
| PUBLIC BERITA
|--------------------------------------------------------------------------
*/

Route::get('/berita', [NewsController::class, 'publicIndex'])
    ->name('berita');

Route::get('/berita/{id}', [NewsController::class, 'show'])
    ->name('berita.detail');

/*
|--------------------------------------------------------------------------
| PUBLIC GALERI
|--------------------------------------------------------------------------
*/

Route::get('/galeri', [GalleryController::class, 'publicIndex'])
    ->name('galeri');

/*
|--------------------------------------------------------------------------
| PUBLIC AGENDA
|--------------------------------------------------------------------------
*/

Route::get('/agenda', [PublicAgendaController::class, 'index'])
    ->name('agenda');

/*
|--------------------------------------------------------------------------
| AUTH (LOGIN, REGISTER, LOGOUT)
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'loginForm'])
    ->middleware('guest')
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('guest');

Route::get('/register', [AuthController::class, 'registerForm'])
    ->middleware('guest')
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->middleware('guest');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| ADMIN AREA (AUTH + ROLE ADMIN)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->group(function () {

        /* ===== DASHBOARD ===== */
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('admin.dashboard');

        /* ===== AGENDA ===== */
        Route::resource('agenda', AgendaController::class)
            ->names('admin.agenda');

        /* ===== PARTICIPANT ===== */
        Route::get('/participants', [ParticipantController::class, 'adminIndex'])
            ->name('admin.participants.index');

        Route::post('/participant/{id}/approve',
            [ParticipantController::class, 'approve'])
            ->name('participant.approve');

        Route::post('/participant/{id}/reject',
            [ParticipantController::class, 'reject'])
            ->name('participant.reject');

        /* ===== NEWS ===== */
        Route::resource('news', NewsController::class)
            ->names('admin.news');

        /* ===== GALLERY ===== */
        Route::resource('galleries', GalleryController::class)
            ->names('admin.galleries')
            ->except(['show','edit','update']);
});

/*
|--------------------------------------------------------------------------
| USER AREA (LOGIN REQUIRED)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile-saya', [ProfileController::class, 'index'])
        ->name('profile.user');

    Route::put('/profile-update', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::get('/agenda/{agenda}/daftar',
        [ParticipantController::class, 'create'])
        ->name('agenda.daftar');

    Route::post('/agenda/{agenda}/daftar',
        [ParticipantController::class, 'store'])
        ->name('agenda.daftar.store');
});

// FORM
Route::post('/kontak/kirim', [KontakController::class, 'kirim'])->name('kontak.kirim');

// ADMIN
Route::get('/admin/pesan', [KontakController::class, 'index'])->name('admin.pesan');
Route::get('/admin/pesan/{id}', [KontakController::class, 'show'])->name('admin.pesan.detail');
Route::delete('/admin/pesan/{id}', [KontakController::class, 'destroy'])->name('admin.pesan.hapus');
Route::post('/admin/pesan/{id}/reply', [KontakController::class, 'reply'])
    ->name('admin.pesan.reply');