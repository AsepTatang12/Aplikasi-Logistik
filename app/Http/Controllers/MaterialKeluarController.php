<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\MaterialKeluar;
use App\Models\Proyek;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class MaterialKeluarController extends Controller
{
    public function index(Request $request)
    {
        $items = MaterialKeluar::with(['material', 'proyek'])
            ->when($request->q, fn ($q) => $q->where('no_referensi', 'like', "%{$request->q}%"))
            ->when($request->material_id, fn ($q) => $q->where('material_id', $request->material_id))
            ->when($request->proyek_id, fn ($q) => $q->where('proyek_id', $request->proyek_id))
            ->when($request->tanggal_dari, fn ($q) => $q->whereDate('tanggal', '>=', $request->tanggal_dari))
            ->when($request->tanggal_sampai, fn ($q) => $q->whereDate('tanggal', '<=', $request->tanggal_sampai))
            ->latest('tanggal')
            ->paginate(10)
            ->withQueryString();

        return view('material-keluar.index', compact('items'));
    }

    public function create()
    {
        $materials = Material::orderBy('nama')->get();
        $proyeks   = Proyek::where('status', 'aktif')->orderBy('nama')->get();

        return view('material-keluar.create', compact('materials', 'proyeks'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'material_id' => ['required', 'exists:materials,id'],
            'proyek_id'   => ['required', 'exists:proyeks,id'],
            'jumlah'      => ['required', 'integer', 'min:1'],
            'tanggal'     => ['required', 'date'],
            'keterangan'  => ['nullable', 'string'],
        ]);

        $material = Material::findOrFail($data['material_id']);

        if ($material->stok < $data['jumlah']) {
            throw ValidationException::withMessages([
                'jumlah' => "Stok tidak mencukupi. Sisa stok {$material->nama} saat ini: {$material->stok} {$material->satuan}.",
            ]);
        }

        DB::transaction(function () use ($data, $request) {
            $data['no_referensi'] = 'OUT-' . now()->format('Ymd') . '-' . Str::upper(Str::random(4));
            $data['user_id'] = $request->user()?->id;

            MaterialKeluar::create($data);

            Material::where('id', $data['material_id'])->decrement('stok', $data['jumlah']);
        });

        return redirect()->route('material-keluar.index')
            ->with('success', 'Material keluar berhasil dicatat dan stok telah diperbarui.');
    }

    public function show(MaterialKeluar $material_keluar)
    {
        $material_keluar->load(['material', 'proyek', 'user']);

        return view('material-keluar.show', ['item' => $material_keluar]);
    }

    public function edit(MaterialKeluar $material_keluar)
    {
        $materials = Material::orderBy('nama')->get();
        $proyeks   = Proyek::orderBy('nama')->get();

        return view('material-keluar.edit', ['item' => $material_keluar] + compact('materials', 'proyeks'));
    }

    public function update(Request $request, MaterialKeluar $material_keluar)
    {
        $data = $request->validate([
            'material_id' => ['required', 'exists:materials,id'],
            'proyek_id'   => ['required', 'exists:proyeks,id'],
            'jumlah'      => ['required', 'integer', 'min:1'],
            'tanggal'     => ['required', 'date'],
            'keterangan'  => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($data, $material_keluar) {
            // Kembalikan stok lama dulu supaya perhitungan ketersediaan akurat.
            Material::where('id', $material_keluar->material_id)->increment('stok', $material_keluar->jumlah);

            $material = Material::findOrFail($data['material_id']);
            if ($material->stok < $data['jumlah']) {
                throw ValidationException::withMessages([
                    'jumlah' => "Stok tidak mencukupi. Sisa stok {$material->nama} saat ini: {$material->stok} {$material->satuan}.",
                ]);
            }

            $material_keluar->update($data);

            Material::where('id', $data['material_id'])->decrement('stok', $data['jumlah']);
        });

        return redirect()->route('material-keluar.index')
            ->with('success', 'Material keluar berhasil diperbarui.');
    }

    public function destroy(MaterialKeluar $material_keluar)
    {
        DB::transaction(function () use ($material_keluar) {
            Material::where('id', $material_keluar->material_id)->increment('stok', $material_keluar->jumlah);
            $material_keluar->delete();
        });

        return redirect()->route('material-keluar.index')
            ->with('success', 'Data material keluar berhasil dihapus dan stok dikembalikan.');
    }
}
