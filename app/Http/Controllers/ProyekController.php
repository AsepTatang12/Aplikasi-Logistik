<?php

namespace App\Http\Controllers;

use App\Models\Proyek;
use Illuminate\Http\Request;

class ProyekController extends Controller
{
    public function index(Request $request)
    {
        $proyeks = Proyek::when($request->q, fn ($q) => $q->where('nama', 'like', "%{$request->q}%"))
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('data-proyek.index', compact('proyeks'));
    }

    public function create()
    {
        return view('data-proyek.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'             => ['required', 'string', 'max:150'],
            'lokasi'           => ['nullable', 'string', 'max:255'],
            'tanggal_mulai'    => ['nullable', 'date'],
            'tanggal_selesai'  => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'status'           => ['required', 'in:aktif,selesai,ditunda'],
        ]);

        Proyek::create($data);

        return redirect()->route('data-proyek.index')
            ->with('success', 'Proyek berhasil ditambahkan.');
    }

    public function show(Proyek $data_proyek)
    {
        $data_proyek->load(['materialMasuks.material', 'materialKeluars.material']);

        return view('data-proyek.show', ['proyek' => $data_proyek]);
    }

    public function edit(Proyek $data_proyek)
    {
        return view('data-proyek.edit', ['proyek' => $data_proyek]);
    }

    public function update(Request $request, Proyek $data_proyek)
    {
        $data = $request->validate([
            'nama'             => ['required', 'string', 'max:150'],
            'lokasi'           => ['nullable', 'string', 'max:255'],
            'tanggal_mulai'    => ['nullable', 'date'],
            'tanggal_selesai'  => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'status'           => ['required', 'in:aktif,selesai,ditunda'],
        ]);

        $data_proyek->update($data);

        return redirect()->route('data-proyek.index')
            ->with('success', 'Proyek berhasil diperbarui.');
    }

    public function destroy(Proyek $data_proyek)
    {
        if ($data_proyek->materialKeluars()->exists()) {
            return back()->with('error', 'Proyek tidak bisa dihapus karena memiliki riwayat material keluar.');
        }

        $data_proyek->delete();

        return redirect()->route('data-proyek.index')
            ->with('success', 'Proyek berhasil dihapus.');
    }
}
