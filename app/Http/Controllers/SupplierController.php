<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $suppliers = Supplier::when($request->q, function ($q) use ($request) {
                $q->where('nama', 'like', "%{$request->q}%")
                  ->orWhere('kontak_person', 'like', "%{$request->q}%");
            })
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('data-supplier.index', compact('suppliers'));
    }

    public function create()
    {
        return view('data-supplier.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'          => ['required', 'string', 'max:150'],
            'kontak_person' => ['nullable', 'string', 'max:100'],
            'telepon'       => ['nullable', 'string', 'max:20'],
            'email'         => ['nullable', 'email', 'max:150'],
            'alamat'        => ['nullable', 'string'],
        ]);

        Supplier::create($data);

        return redirect()->route('data-supplier.index')
            ->with('success', 'Supplier berhasil ditambahkan.');
    }

    public function show(Supplier $data_supplier)
    {
        $data_supplier->load(['materialMasuks' => fn ($q) => $q->latest()->limit(10), 'materialMasuks.material']);

        return view('data-supplier.show', ['supplier' => $data_supplier]);
    }

    public function edit(Supplier $data_supplier)
    {
        return view('data-supplier.edit', ['supplier' => $data_supplier]);
    }

    public function update(Request $request, Supplier $data_supplier)
    {
        $data = $request->validate([
            'nama'          => ['required', 'string', 'max:150'],
            'kontak_person' => ['nullable', 'string', 'max:100'],
            'telepon'       => ['nullable', 'string', 'max:20'],
            'email'         => ['nullable', 'email', 'max:150'],
            'alamat'        => ['nullable', 'string'],
        ]);

        $data_supplier->update($data);

        return redirect()->route('data-supplier.index')
            ->with('success', 'Supplier berhasil diperbarui.');
    }

    public function destroy(Supplier $data_supplier)
    {
        if ($data_supplier->materialMasuks()->exists()) {
            return back()->with('error', 'Supplier tidak bisa dihapus karena memiliki riwayat material masuk.');
        }

        $data_supplier->delete();

        return redirect()->route('data-supplier.index')
            ->with('success', 'Supplier berhasil dihapus.');
    }
}
