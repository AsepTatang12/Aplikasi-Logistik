<?php

namespace App\Exports;

// Butuh package: composer require maatwebsite/excel
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class LaporanMaterialExport implements FromCollection, WithHeadings
{
    protected $masuk;
    protected $keluar;
    protected $dari;
    protected $sampai;

    public function __construct($masuk, $keluar, $dari, $sampai)
    {
        $this->masuk  = $masuk;
        $this->keluar = $keluar;
        $this->dari   = $dari;
        $this->sampai = $sampai;
    }

    public function headings(): array
    {
        return ['Tanggal', 'Tipe', 'No. Referensi', 'Material', 'Jumlah', 'Satuan', 'Proyek', 'Mitra/Supplier'];
    }

    public function collection()
    {
        $masukRows = $this->masuk->map(fn ($m) => [
            'tanggal'   => $m->tanggal->format('Y-m-d'),
            'tipe'      => 'Masuk',
            'referensi' => $m->no_referensi,
            'material'  => $m->material->nama,
            'jumlah'    => $m->jumlah,
            'satuan'    => $m->material->satuan,
            'proyek'    => optional($m->proyek)->nama ?? '-',
            'mitra'     => $m->supplier->nama,
        ]);

        $keluarRows = $this->keluar->map(fn ($k) => [
            'tanggal'   => $k->tanggal->format('Y-m-d'),
            'tipe'      => 'Keluar',
            'referensi' => $k->no_referensi,
            'material'  => $k->material->nama,
            'jumlah'    => $k->jumlah,
            'satuan'    => $k->material->satuan,
            'proyek'    => $k->proyek->nama,
            'mitra'     => '-',
        ]);

        return $masukRows->concat($keluarRows)->sortBy('tanggal')->values();
    }
}
