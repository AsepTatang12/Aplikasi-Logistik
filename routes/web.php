<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return 'Laravel berhasil berjalan!';
});

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// Rute modul lain (Material, Supplier, Proyek, dll) sengaja dinonaktifkan
// dulu supaya dashboard bisa dites tanpa perlu controller/model/migration
// modul-modul itu. Aktifkan kembali satu per satu kalau viewnya sudah siap:
//
// Route::middleware('auth')->group(function () {
//     Route::resource('material-masuk', \App\Http\Controllers\MaterialMasukController::class);
//     Route::resource('material-keluar', \App\Http\Controllers\MaterialKeluarController::class);
//     Route::get('/stok-material', [\App\Http\Controllers\StokMaterialController::class, 'index'])->name('stok-material.index');
//     Route::resource('data-material', \App\Http\Controllers\MaterialController::class);
//     Route::resource('kategori-material', \App\Http\Controllers\KategoriMaterialController::class);
//     Route::resource('data-supplier', \App\Http\Controllers\SupplierController::class);
//     Route::resource('data-proyek', \App\Http\Controllers\ProyekController::class);
//     Route::get('/laporan', [\App\Http\Controllers\LaporanController::class, 'index'])->name('laporan.index');
//     Route::get('/laporan/export', [\App\Http\Controllers\LaporanController::class, 'export'])->name('laporan.export');
//     Route::get('/profil', [\App\Http\Controllers\ProfilController::class, 'edit'])->name('profil.edit');
//     Route::put('/profil', [\App\Http\Controllers\ProfilController::class, 'update'])->name('profil.update');
// });