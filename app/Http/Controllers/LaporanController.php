<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\MaterialKeluar;
use App\Models\MaterialMasuk;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /**
     * Tampilkan laporan arus material masuk & keluar dalam rentang tanggal tertentu.
     */
    public function index(Request $request)
    {
        $dari   = $request->tanggal_dari ?? now()->startOfMonth()->toDateString();
        $sampai = $request->tanggal_sampai ?? now()->toDateString();

        $masuk = MaterialMasuk::with(['material', 'supplier', 'proyek'])
            ->whereBetween('tanggal', [$dari, $sampai])
            ->when($request->material_id, fn ($q) => $q->where('material_id', $request->material_id))
            ->orderBy('tanggal')
            ->get();

        $keluar = MaterialKeluar::with(['material', 'proyek'])
            ->whereBetween('tanggal', [$dari, $sampai])
            ->when($request->material_id, fn ($q) => $q->where('material_id', $request->material_id))
            ->orderBy('tanggal')
            ->get();

        $ringkasan = [
            'total_masuk'  => $masuk->sum('jumlah'),
            'total_keluar' => $keluar->sum('jumlah'),
            'transaksi'    => $masuk->count() + $keluar->count(),
        ];

        $materials = Material::orderBy('nama')->get();

        return view('laporan.index', compact('masuk', 'keluar', 'ringkasan', 'materials', 'dari', 'sampai'));
    }

    /**
     * Ekspor laporan ke PDF atau Excel sesuai parameter ?format=pdf|excel.
     *
     * Butuh salah satu package berikut sebelum dipakai:
     *   composer require barryvdh/laravel-dompdf   -> untuk export PDF
     *   composer require maatwebsite/excel         -> untuk export Excel
     */
    public function export(Request $request)
    {
        $request->validate([
            'format' => ['required', 'in:pdf,excel'],
        ]);

        $dari   = $request->tanggal_dari ?? now()->startOfMonth()->toDateString();
        $sampai = $request->tanggal_sampai ?? now()->toDateString();

        $masuk = MaterialMasuk::with(['material', 'supplier', 'proyek'])
            ->whereBetween('tanggal', [$dari, $sampai])
            ->orderBy('tanggal')
            ->get();

        $keluar = MaterialKeluar::with(['material', 'proyek'])
            ->whereBetween('tanggal', [$dari, $sampai])
            ->orderBy('tanggal')
            ->get();

        $filename = 'laporan-material-' . $dari . '_sampai_' . $sampai;

        if ($request->format === 'pdf') {
            // Perlu: composer require barryvdh/laravel-dompdf
            $pdf = \Pdf::loadView('laporan.pdf', compact('masuk', 'keluar', 'dari', 'sampai'));

            return $pdf->download($filename . '.pdf');
        }

        // Perlu: composer require maatwebsite/excel
        return \Excel::download(
            new \App\Exports\LaporanMaterialExport($masuk, $keluar, $dari, $sampai),
            $filename . '.xlsx'
        );
    }
}
