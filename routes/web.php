<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\MovementController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\EnsureRole;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'show'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->name('login.store');
    Route::get('/lupa-sandi', [AuthController::class, 'forgot'])->name('password.request');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', DashboardController::class)->name('dashboard');
    Route::get('/transaksi', [MovementController::class, 'index'])->name('movements.index');
    Route::post('/transaksi', [MovementController::class, 'store'])->name('movements.store');
    Route::get('/barang', [ItemController::class, 'index'])->name('items.index');
    Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');

    // Khusus Admin (AUTH-3)
    Route::middleware(EnsureRole::class.':admin')->group(function () {
        Route::post('/barang', [ItemController::class, 'store'])->name('items.store');
        Route::put('/barang/{item}', [ItemController::class, 'update'])->name('items.update');
        Route::delete('/barang/{item}', [ItemController::class, 'destroy'])->name('items.destroy');

        Route::get('/master', [MasterController::class, 'index'])->name('master.index');
        Route::post('/master/kategori', [MasterController::class, 'storeCategory'])->name('master.categories.store');
        Route::put('/master/kategori/{category}', [MasterController::class, 'updateCategory'])->name('master.categories.update');
        Route::delete('/master/kategori/{category}', [MasterController::class, 'destroyCategory'])->name('master.categories.destroy');
        Route::post('/master/satuan', [MasterController::class, 'storeUnit'])->name('master.units.store');
        Route::put('/master/satuan/{unit}', [MasterController::class, 'updateUnit'])->name('master.units.update');
        Route::delete('/master/satuan/{unit}', [MasterController::class, 'destroyUnit'])->name('master.units.destroy');

        Route::get('/pengguna', [UserController::class, 'index'])->name('users.index');
        Route::post('/pengguna', [UserController::class, 'store'])->name('users.store');
        Route::put('/pengguna/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/pengguna/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });
});
