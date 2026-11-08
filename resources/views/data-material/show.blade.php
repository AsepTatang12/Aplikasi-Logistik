@extends('layouts.admin')

@section('title', 'Detail Material')
@section('subtitle', $material->nama)

@section('content')
<div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
    <div class="card p-5">
        <p class="text-[11px] uppercase tracking-wider text-[var(--muted)] font-semibold">Kode</p>
        <p class="font-display font-bold text-lg text-white mt-1">{{ $material->kode_material }}</p>
    </div>
    <div class="card p-5">
        <p class="text-[11px] uppercase tracking-wider text-[var(--muted)] font-semibold">Kategori</p>
        <p class="font-display font-bold text-lg text-white mt-1">{{ $material->kategori->nama }}</p>
    </div>
    <div class="card p-5">
        <p class="text-[11px] uppercase tracking-wider text-[var(--muted)] font-semibold">Stok Saat Ini</p>
        <p class="font-display font-bold text-lg {{ $material->is_menipis ? 'text-[var(--amber)]' : 'text-white' }} mt-1">{{ $material->stok }} {{ $material->satuan }}</p>
    </div>
    <div class="card p-5">
        <p class="text-[11px] uppercase tracking-wider text-[var(--muted)] font-semibold">Harga Satuan</p>
        <p class="font-display font-bold text-lg text-white mt-1">Rp {{ number_format($material->harga, 0, ',', '.') }}</p>
    </div>
</div>

<div class="card p-6 mb-5">
    <p class="text-sm text-[var(--muted)]">{{ $material->deskripsi ?: 'Tidak ada deskripsi tambahan untuk material ini.' }}</p>
    <a href="{{ route('data-material.edit', $material) }}" class="btn-outline text-sm mt-4 inline-block">Ubah Material</a>
</div>

<div class="grid lg:grid-cols-2 gap-5">
    <div class="card table-wrap overflow-x-auto">
        <div class="p-5 pb-0">
            <h3 class="font-display font-semibold text-white text-[15px] mb-4">Riwayat Masuk</h3>
        </div>
        <table>
            <thead><tr><th>Tanggal</th><th>Jumlah</th><th>Supplier</th></tr></thead>
            <tbody>
                @forelse($material->materialMasuks as $item)
                    <tr>
                        <td class="text-[var(--muted)]">{{ $item->tanggal->format('d M Y') }}</td>
                        <td>{{ $item->jumlah }} {{ $material->satuan }}</td>
                        <td class="text-[var(--muted)]">{{ $item->supplier->nama }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center text-[var(--muted)] py-8">Belum ada riwayat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card table-wrap overflow-x-auto">
        <div class="p-5 pb-0">
            <h3 class="font-display font-semibold text-white text-[15px] mb-4">Riwayat Keluar</h3>
        </div>
        <table>
            <thead><tr><th>Tanggal</th><th>Jumlah</th><th>Proyek</th></tr></thead>
            <tbody>
                @forelse($material->materialKeluars as $item)
                    <tr>
                        <td class="text-[var(--muted)]">{{ $item->tanggal->format('d M Y') }}</td>
                        <td>{{ $item->jumlah }} {{ $material->satuan }}</td>
                        <td class="text-[var(--muted)]">{{ $item->proyek->nama }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center text-[var(--muted)] py-8">Belum ada riwayat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
