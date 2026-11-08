<?php

namespace App\Http\Controllers;

use App\Models\KategoriMaterial;
use App\Models\Material;
use Illuminate\Http\Request;

class StokMaterialController extends Controller
{
    public function index(Request $request)
    {
        $materials = Material::with('kategori')
            ->when($request->q, function ($q) use ($request) {
                $q->where('nama', 'like', "%{$request->q}%")
                  ->orWhere('kode_material', 'like', "%{$request->q}%");
            })
            ->when($request->kategori_id, fn ($q) => $q->where('kategori_material_id', $request->kategori_id))
            ->when($request->status === 'menipis', fn ($q) => $q->menipis())
            ->orderBy('nama')
            ->paginate(15)
            ->withQueryString();

        $kategoris = KategoriMaterial::orderBy('nama')->get();

        $ringkasan = [
            'total_item'   => Material::count(),
            'total_stok'   => Material::sum('stok'),
            'stok_menipis' => Material::menipis()->count(),
        ];

        return view('stok-material.index', compact('materials', 'kategoris', 'ringkasan'));
    }
}
