<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangPdfController;
use App\Http\Controllers\BarangExcelController;
use App\Filament\Pages\LaporanBarang;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profil - semua role bisa akses
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Route hanya untuk ADMIN (hak update & delete / export)
Route::middleware(['auth'])->group(function () {
    // Ekspor PDF dan Excel
    Route::get('/export-barangs', [BarangPdfController::class, 'export'])->name('barangs.export');
    Route::get('/export-barangs-excel', [BarangExcelController::class, 'export'])->name('barangs.excel');
});

// Route untuk semua role (admin, staff, kepala)
Route::middleware(['auth', 'role:admin,staff,kepala'])->group(function () {
    Route::get('/laporan-barang', LaporanBarang::class)->name('laporan-barang');
});

require __DIR__.'/auth.php';
