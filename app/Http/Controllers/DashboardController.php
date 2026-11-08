<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Ganti query dummy di bawah ini dengan Eloquent model kamu,
        // misal: Material::count(), MaterialMasuk::whereDate('created_at', today())->count(), dst.

        $stats = [
            'total_material'  => 128,
            'masuk_hari_ini'  => 14,
            'keluar_hari_ini' => 9,
            'stok_menipis'    => 6,
        ];

        // 7 hari terakhir untuk grafik arus material
        $chartLabels = collect(range(6, 0))->map(
            fn ($i) => Carbon::now()->subDays($i)->translatedFormat('D')
        )->toArray();
        $chartMasuk  = [12, 19, 8, 15, 22, 6, 4];
        $chartKeluar = [8, 14, 10, 9, 17, 3, 2];

        $lowStock = [
            ['nama' => 'Besi Beton 10mm',    'sisa' => 8,  'min' => 30, 'satuan' => 'batang'],
            ['nama' => 'Semen Portland 40kg','sisa' => 22, 'min' => 50, 'satuan' => 'sak'],
            ['nama' => 'Pasir Cor',           'sisa' => 4,  'min' => 15, 'satuan' => 'm³'],
            ['nama' => 'Cat Dasar Besi',      'sisa' => 6,  'min' => 20, 'satuan' => 'kaleng'],
        ];

        $proyekAktif = [
            ['nama' => 'Pembangunan Ruko Cihampelas', 'progress' => 68],
            ['nama' => 'Renovasi Gudang Rancaekek',    'progress' => 41],
            ['nama' => 'Jalan Akses Site Soreang',     'progress' => 85],
        ];

        $riwayat = [
            ['tipe' => 'masuk',  'material' => 'Besi Beton 12mm',     'jumlah' => '50 batang', 'proyek' => 'Ruko Cihampelas',  'waktu' => '09:12'],
            ['tipe' => 'keluar', 'material' => 'Semen Portland 40kg', 'jumlah' => '30 sak',    'proyek' => 'Gudang Rancaekek', 'waktu' => '09:40'],
            ['tipe' => 'keluar', 'material' => 'Pasir Cor',           'jumlah' => '3 m³',      'proyek' => 'Jalan Soreang',    'waktu' => '10:05'],
            ['tipe' => 'masuk',  'material' => 'Cat Dasar Besi',      'jumlah' => '24 kaleng', 'proyek' => 'Ruko Cihampelas',  'waktu' => '11:20'],
            ['tipe' => 'masuk',  'material' => 'Paku 5cm',            'jumlah' => '15 kg',     'proyek' => 'Gudang Rancaekek', 'waktu' => '13:02'],
        ];

        return view('dashboard', compact(
            'stats', 'chartLabels', 'chartMasuk', 'chartKeluar', 'lowStock', 'proyekAktif', 'riwayat'
        ));
    }
}
