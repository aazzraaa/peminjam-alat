<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\AlatController;
use App\Http\Controllers\Admin\PeminjamanController;
use App\Http\Controllers\Admin\PengembalianController;
use App\Http\Controllers\Admin\LogAktivitasController;
use App\Http\Controllers\Petugas\DashboardController as PetugasDashboardController;
use App\Http\Controllers\Petugas\PeminjamanController as PetugasPeminjamanController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\Petugas\PengembalianController as PetugasPengembalianController;
use App\Http\Controllers\Petugas\LaporanController as PetugasLaporanController;
use App\Http\Controllers\Peminjam\DashboardController as PeminjamDashboardController;
use App\Http\Controllers\Peminjam\PeminjamanController as PeminjamPeminjamanController;
use App\Http\Controllers\Peminjam\KatalogAlatController;

/*
|--------------------------------------------------------------------------
| Halaman Utama
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});


/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // DASHBOARD
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // USER
        Route::get('/users', [UserController::class, 'index'])
            ->name('users.index');

        Route::post('/users', [UserController::class, 'store'])
            ->name('users.store');

        Route::put('/users/{user}', [UserController::class, 'update'])
            ->name('users.update');

        Route::delete('/users/{user}', [UserController::class, 'destroy'])
            ->name('users.destroy');

        // KATEGORI
        Route::get('/kategori', [KategoriController::class, 'index'])
            ->name('kategori.index');

        Route::post('/kategori', [KategoriController::class, 'store'])
            ->name('kategori.store');

        Route::put('/kategori/{kategori}', [KategoriController::class, 'update'])
            ->name('kategori.update');

        Route::delete('/kategori/{kategori}', [KategoriController::class, 'destroy'])
            ->name('kategori.destroy');

        // ALAT
        Route::get('/alat', [AlatController::class, 'index'])
            ->name('alat.index');

        Route::post('/alat', [AlatController::class, 'store'])
            ->name('alat.store');

        Route::put('/alat/{alat}', [AlatController::class, 'update'])
            ->name('alat.update');

        Route::delete('/alat/{alat}', [AlatController::class, 'destroy'])
            ->name('alat.destroy');

        // PEMINJAMAN
        Route::get('/peminjaman', [PeminjamanController::class, 'index'])
            ->name('peminjaman.index');

        Route::post('/peminjaman', [PeminjamanController::class, 'store'])
            ->name('peminjaman.store');

        Route::put('/peminjaman/{peminjaman}', [PeminjamanController::class, 'update'])
            ->name('peminjaman.update');

        Route::delete('/peminjaman/{peminjaman}', [PeminjamanController::class, 'destroy'])
            ->name('peminjaman.destroy');

        // PENGEMBALIAN
Route::get(
    '/pengembalian',
    [PengembalianController::class, 'index']
)->name('pengembalian.index');

Route::put(
    '/pengembalian/{pengembalian}/denda',
    [PengembalianController::class, 'updateDenda']
)->name('pengembalian.denda');

        // LOG AKTIVITAS
        Route::get(
            '/log-aktivitas',
            [LogAktivitasController::class, 'index']
        )->name('log-aktivitas.index');
    });


/*
|--------------------------------------------------------------------------
| Petugas
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])
    ->prefix('petugas')
    ->name('petugas.')
    ->group(function () {
        Route::get('/dashboard', [PetugasDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/peminjaman', [PetugasPeminjamanController::class, 'index'])
            ->name('peminjaman.index');

        Route::put('/peminjaman/{peminjaman}/approve', [PetugasPeminjamanController::class, 'approve'])
            ->name('peminjaman.approve');

        Route::put('/peminjaman/{peminjaman}/reject', [PetugasPeminjamanController::class, 'reject'])
            ->name('peminjaman.reject');

        Route::get('/pengembalian', [PetugasPengembalianController::class, 'index'])
            ->name('pengembalian.index');

        Route::post('/pengembalian/{peminjaman}', [PetugasPengembalianController::class, 'store'])
            ->name('pengembalian.store');
            Route::get('/laporan', [PetugasLaporanController::class, 'index'])
    ->name('laporan.index');
    });


/*
|--------------------------------------------------------------------------
| Dashboard Default
|--------------------------------------------------------------------------
|
| Dashboard bawaan Breeze tetap dipertahankan.
| Login akan diarahkan berdasarkan role user.
|
*/

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})
    ->middleware(['auth', 'verified'])
    ->name('dashboard');


/*
|--------------------------------------------------------------------------
| Profile
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});


/*
|--------------------------------------------------------------------------
| Peminjam
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:peminjam'])
    ->prefix('peminjam')
    ->name('peminjam.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [PeminjamDashboardController::class, 'index'])
            ->name('dashboard');

        // Katalog Alat
        Route::get('/alat', [KatalogAlatController::class, 'index'])
            ->name('alat.index');

        // Riwayat Peminjaman
        Route::get('/peminjaman', [PeminjamPeminjamanController::class, 'index'])
            ->name('peminjaman.index');

        // Form Pengajuan
        Route::get('/peminjaman/create', [PeminjamPeminjamanController::class, 'create'])
            ->name('peminjaman.create');

        // Simpan Pengajuan
        Route::post('/peminjaman', [PeminjamPeminjamanController::class, 'store'])
            ->name('peminjaman.store');
    });


/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';