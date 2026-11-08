<?php

namespace App\Http\Controllers;

use App\Models\KategoriMaterial;
use Illuminate\Http\Request;

class KategoriMaterialController extends Controller
{
    public function index(Request $request)
    {
        $kategoris = KategoriMaterial::withCount('materials')
            ->when($request->q, fn ($q) => $q->where('nama', 'like', "%{$request->q}%"))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('kategori-material.index', compact('kategoris'));
    }

    public function create()
    {
        return view('kategori-material.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'      => ['required', 'string', 'max:100', 'unique:kategori_materials,nama'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        KategoriMaterial::create($data);

        return redirect()->route('kategori-material.index')
            ->with('success', 'Kategori material berhasil ditambahkan.');
    }

    public function show(KategoriMaterial $kategori_material)
    {
        $kategori_material->load('materials');

        return view('kategori-material.show', ['kategori' => $kategori_material]);
    }

    public function edit(KategoriMaterial $kategori_material)
    {
        return view('kategori-material.edit', ['kategori' => $kategori_material]);
    }

    public function update(Request $request, KategoriMaterial $kategori_material)
    {
        $data = $request->validate([
            'nama'      => ['required', 'string', 'max:100', 'unique:kategori_materials,nama,' . $kategori_material->id],
            'deskripsi' => ['nullable', 'string'],
        ]);

        $kategori_material->update($data);

        return redirect()->route('kategori-material.index')
            ->with('success', 'Kategori material berhasil diperbarui.');
    }

    public function destroy(KategoriMaterial $kategori_material)
    {
        if ($kategori_material->materials()->exists()) {
            return back()->with('error', 'Kategori tidak bisa dihapus karena masih dipakai oleh material.');
        }

        $kategori_material->delete();

        return redirect()->route('kategori-material.index')
            ->with('success', 'Kategori material berhasil dihapus.');
    }
}
