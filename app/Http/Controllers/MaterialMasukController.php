<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\MaterialMasuk;
use App\Models\Proyek;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MaterialMasukController extends Controller
{
    public function index(Request $request)
    {
        $items = MaterialMasuk::with(['material', 'supplier', 'proyek'])
            ->when($request->q, fn ($q) => $q->where('no_referensi', 'like', "%{$request->q}%"))
            ->when($request->material_id, fn ($q) => $q->where('material_id', $request->material_id))
            ->when($request->tanggal_dari, fn ($q) => $q->whereDate('tanggal', '>=', $request->tanggal_dari))
            ->when($request->tanggal_sampai, fn ($q) => $q->whereDate('tanggal', '<=', $request->tanggal_sampai))
            ->latest('tanggal')
            ->paginate(10)
            ->withQueryString();

        return view('material-masuk.index', compact('items'));
    }

    public function create()
    {
        $materials = Material::orderBy('nama')->get();
        $suppliers = Supplier::orderBy('nama')->get();
        $proyeks   = Proyek::orderBy('nama')->get();

        return view('material-masuk.create', compact('materials', 'suppliers', 'proyeks'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'material_id' => ['required', 'exists:materials,id'],
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'proyek_id'   => ['nullable', 'exists:proyeks,id'],
            'jumlah'      => ['required', 'integer', 'min:1'],
            'tanggal'     => ['required', 'date'],
            'keterangan'  => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($data, $request) {
            $data['no_referensi'] = 'IN-' . now()->format('Ymd') . '-' . Str::upper(Str::random(4));
            $data['user_id'] = $request->user()?->id;

            MaterialMasuk::create($data);

            Material::where('id', $data['material_id'])->increment('stok', $data['jumlah']);
        });

        return redirect()->route('material-masuk.index')
            ->with('success', 'Material masuk berhasil dicatat dan stok telah diperbarui.');
    }

    public function show(MaterialMasuk $material_masuk)
    {
        $material_masuk->load(['material', 'supplier', 'proyek', 'user']);

        return view('material-masuk.show', ['item' => $material_masuk]);
    }

    public function edit(MaterialMasuk $material_masuk)
    {
        $materials = Material::orderBy('nama')->get();
        $suppliers = Supplier::orderBy('nama')->get();
        $proyeks   = Proyek::orderBy('nama')->get();

        return view('material-masuk.edit', ['item' => $material_masuk] + compact('materials', 'suppliers', 'proyeks'));
    }

    public function update(Request $request, MaterialMasuk $material_masuk)
    {
        $data = $request->validate([
            'material_id' => ['required', 'exists:materials,id'],
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'proyek_id'   => ['nullable', 'exists:proyeks,id'],
            'jumlah'      => ['required', 'integer', 'min:1'],
            'tanggal'     => ['required', 'date'],
            'keterangan'  => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($data, $material_masuk) {
            // Kembalikan stok lama, lalu terapkan stok baru — supaya konsisten
            // walaupun material atau jumlahnya diubah.
            Material::where('id', $material_masuk->material_id)->decrement('stok', $material_masuk->jumlah);

            $material_masuk->update($data);

            Material::where('id', $data['material_id'])->increment('stok', $data['jumlah']);
        });

        return redirect()->route('material-masuk.index')
            ->with('success', 'Material masuk berhasil diperbarui.');
    }

    public function destroy(MaterialMasuk $material_masuk)
    {
        DB::transaction(function () use ($material_masuk) {
            Material::where('id', $material_masuk->material_id)->decrement('stok', $material_masuk->jumlah);
            $material_masuk->delete();
        });

        return redirect()->route('material-masuk.index')
            ->with('success', 'Data material masuk berhasil dihapus dan stok disesuaikan kembali.');
    }
}
