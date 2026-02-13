<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return redirect('/login');
});

Route::middleware(['auth'])->group(function () {

    // ⭐ DASHBOARD = HALAMAN UTAMA DATA OBAT
    Route::get('/dashboard', [ObatController::class, 'index'])->name('dashboard');

    // DETAIL OBAT (owner & karyawan)
    Route::get('/obat/{id}', [ObatController::class, 'show'])->name('obat.show');

    // PROFILE
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    // ⭐ ADMIN = OWNER
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/penjualan/create', [PenjualanController::class, 'create'])->name('penjualan.create');
        Route::post('/penjualan/store', [PenjualanController::class, 'store'])->name('penjualan.store');
        Route::get('/laporan', [PenjualanController::class, 'laporan'])->name('laporan');
        Route::get('/export-pdf/{nota}', [PenjualanController::class, 'exportPdf'])->name('export.pdf');
    });

});

require __DIR__.'/auth.php';
