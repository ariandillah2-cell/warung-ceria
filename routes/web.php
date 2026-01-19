<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\DashboardController;

// ======================
// AUTH
// ======================
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'loginProcess'])->name('login.process');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// ======================
// PROTECTED ROUTES
// ======================
Route::middleware('auth')->group(function () {

    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // PRODUK
    Route::resource('produk', ProdukController::class)
        ->except(['show']);

    // KATEGORI
    Route::get('/kategori', [KategoriController::class, 'index'])
        ->name('kategori.index');

    // ======================
    // TRANSAKSI
    // ======================
    Route::prefix('transaksi')->name('transaksi.')->group(function () {

        // ✅ RIWAYAT + FILTER
        Route::get('/', [TransaksiController::class, 'index'])
            ->name('index');

        // ✅ TAMBAH TRANSAKSI
        Route::get('/create', [TransaksiController::class, 'create'])
            ->name('create');

        Route::post('/store', [TransaksiController::class, 'store'])
            ->name('store');

        // ✅ PDF STRUK (HARUS DI ATAS {id})
        Route::get('/{id}/pdf', [TransaksiController::class, 'pdf'])
            ->name('pdf');

        // ✅ DETAIL / STRUK
        Route::get('/{id}', [TransaksiController::class, 'show'])
            ->name('show');
    });
});

// ======================
// DEFAULT
// ======================
Route::get('/', function () {
    return redirect()->route('login');
});
