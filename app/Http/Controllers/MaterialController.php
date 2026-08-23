<?php

namespace App\Http\Controllers;

use App\Models\KategoriMaterial;
use App\Models\Material;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    public function index(Request $request)
    {
        $materials = Material::with('kategori')
            ->when($request->q, function ($q) use ($request) {
                $q->where('nama', 'like', "%{$request->q}%")
                  ->orWhere('kode_material', 'like', "%{$request->q}%");
            })
            ->when($request->kategori_id, fn ($q) => $q->where('kategori_material_id', $request->kategori_id))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        $kategoris = KategoriMaterial::orderBy('nama')->get();

        return view('data-material.index', compact('materials', 'kategoris'));
    }

    public function create()
    {
        $kategoris = KategoriMaterial::orderBy('nama')->get();

        return view('data-material.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_material'         => ['required', 'string', 'max:50', 'unique:materials,kode_material'],
            'nama'                  => ['required', 'string', 'max:150'],
            'kategori_material_id'  => ['required', 'exists:kategori_materials,id'],
            'satuan'                => ['required', 'string', 'max:30'],
            'stok'                  => ['required', 'integer', 'min:0'],
            'stok_minimum'          => ['required', 'integer', 'min:0'],
            'harga'                 => ['required', 'numeric', 'min:0'],
            'deskripsi'             => ['nullable', 'string'],
        ]);

        Material::create($data);

        return redirect()->route('data-material.index')
            ->with('success', 'Material berhasil ditambahkan.');
    }

    public function show(Material $data_material)
    {
        $data_material->load('kategori');

        return view('data-material.show', ['material' => $data_material]);
    }

    public function edit(Material $data_material)
    {
        $kategoris = KategoriMaterial::orderBy('nama')->get();

        return view('data-material.edit', ['material' => $data_material, 'kategoris' => $kategoris]);
    }

    public function update(Request $request, Material $data_material)
    {
        $data = $request->validate([
            'kode_material'         => ['required', 'string', 'max:50', 'unique:materials,kode_material,' . $data_material->id],
            'nama'                  => ['required', 'string', 'max:150'],
            'kategori_material_id'  => ['required', 'exists:kategori_materials,id'],
            'satuan'                => ['required', 'string', 'max:30'],
            'stok_minimum'          => ['required', 'integer', 'min:0'],
            'harga'                 => ['required', 'numeric', 'min:0'],
            'deskripsi'             => ['nullable', 'string'],
        ]);

        // Stok aktual sengaja tidak diedit langsung di sini — perubahan stok
        // harus lewat modul Material Masuk / Material Keluar agar riwayat tetap konsisten.
        $data_material->update($data);

        return redirect()->route('data-material.index')
            ->with('success', 'Material berhasil diperbarui.');
    }

    public function destroy(Material $data_material)
    {
        if ($data_material->materialMasuks()->exists() || $data_material->materialKeluars()->exists()) {
            return back()->with('error', 'Material tidak bisa dihapus karena sudah memiliki riwayat transaksi.');
        }

        $data_material->delete();

        return redirect()->route('data-material.index')
            ->with('success', 'Material berhasil dihapus.');
    }
}
