<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriMaterialController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\MaterialKeluarController;
use App\Http\Controllers\MaterialMasukController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\ProyekController;
use App\Http\Controllers\StokMaterialController;
use App\Http\Controllers\SupplierController;

Route::get('/', function () {
    return 'Laravel berhasil berjalan!';
});

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('material-masuk', MaterialMasukController::class);
    Route::resource('material-keluar', MaterialKeluarController::class);
    Route::get('/stok-material', [StokMaterialController::class, 'index'])->name('stok-material.index');

    Route::resource('data-material', MaterialController::class);
    Route::resource('kategori-material', KategoriMaterialController::class);
    Route::resource('data-supplier', SupplierController::class);
    Route::resource('data-proyek', ProyekController::class);

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/export', [LaporanController::class, 'export'])->name('laporan.export');

    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
});
