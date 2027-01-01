<?php

use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\Admin\GaleriController;
use App\Http\Controllers\Admin\PenggunaController;
use App\Http\Controllers\Admin\ReferensiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PortalController;
use Illuminate\Support\Facades\Route;

// ---------- Halaman depan (semua orang) ----------
Route::get('/', [PortalController::class, 'beranda'])->name('beranda');
Route::get('/berita/{berita:slug}', [PortalController::class, 'detail'])->name('berita.detail');
Route::get('/galeri', [PortalController::class, 'galeri'])->name('galeri');
Route::view('/tentang', 'portal.tentang')->name('tentang');

// ---------- Login dan daftar ----------
Route::middleware('guest')->group(function () {
    Route::view('/masuk', 'auth.masuk')->name('login');
    Route::post('/masuk', [AuthController::class, 'masuk'])->middleware('throttle:6,1');
    Route::view('/daftar', 'auth.daftar')->name('daftar');
    Route::post('/daftar', [AuthController::class, 'daftar'])->middleware('throttle:6,1');
});
Route::post('/keluar', [AuthController::class, 'keluar'])->middleware('auth')->name('keluar');

// ---------- Back-end ----------
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    // Admin dan penulis
    Route::resource('berita', BeritaController::class)->except('show')->parameters(['berita' => 'berita']);

    Route::view('/kata-sandi', 'admin.kata-sandi')->name('kata-sandi');
    Route::put('/kata-sandi', [AuthController::class, 'gantiKataSandi'])->middleware('throttle:6,1')->name('kata-sandi.update');

    // Khusus admin
    Route::middleware('role:admin')->group(function () {
        Route::resource('galeri', GaleriController::class)->except('show')->parameters(['galeri' => 'galeri']);

        Route::controller(ReferensiController::class)->whereIn('jenis', ['kategori', 'kecamatan'])->group(function () {
            Route::get('/{jenis}', 'index')->name('referensi.index');
            Route::post('/{jenis}', 'store')->name('referensi.store');
            Route::put('/{jenis}/{id}', 'update')->name('referensi.update');
            Route::delete('/{jenis}/{id}', 'destroy')->name('referensi.destroy');
        });

        Route::get('/pengguna', [PenggunaController::class, 'index'])->name('pengguna.index');
        Route::put('/pengguna/{pengguna}', [PenggunaController::class, 'update'])->name('pengguna.update');
        Route::delete('/pengguna/{pengguna}', [PenggunaController::class, 'destroy'])->name('pengguna.destroy');
    });
});
