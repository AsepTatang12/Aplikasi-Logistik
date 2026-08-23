@extends('layouts.admin')

@section('title', 'Detail Kategori')
@section('subtitle', $kategori->nama)

@section('content')
<div class="card p-6 mb-5">
    <div class="flex items-start justify-between">
        <div>
            <h2 class="font-display font-bold text-xl text-white">{{ $kategori->nama }}</h2>
            <p class="text-sm text-[var(--muted)] mt-1">{{ $kategori->deskripsi ?: 'Tidak ada deskripsi.' }}</p>
        </div>
        <a href="{{ route('kategori-material.edit', $kategori) }}" class="btn-outline text-sm">Ubah Kategori</a>
    </div>
</div>

<div class="card table-wrap overflow-x-auto">
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Material</th>
                <th>Satuan</th>
                <th>Stok</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kategori->materials as $material)
                <tr>
                    <td class="text-[var(--muted)]">{{ $material->kode_material }}</td>
                    <td class="font-medium">{{ $material->nama }}</td>
                    <td class="text-[var(--muted)]">{{ $material->satuan }}</td>
                    <td>{{ $material->stok }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-[var(--muted)] py-8">Belum ada material di kategori ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
