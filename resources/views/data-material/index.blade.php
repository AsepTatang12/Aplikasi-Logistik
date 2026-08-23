@extends('layouts.admin')

@section('title', 'Data Material')
@section('subtitle', 'Kelola daftar material logistik')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center gap-3 mb-5">
    <form method="GET" class="flex flex-col sm:flex-row gap-2 w-full sm:w-auto">
        <div class="flex items-center gap-2 bg-[var(--panel)] border border-[var(--line)] rounded-lg px-3 py-2 w-full sm:w-64">
            @include('partials.icon', ['name'=>'search','class'=>'w-4 h-4 text-[var(--muted)]'])
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode / nama material…" class="bg-transparent text-sm outline-none w-full placeholder:text-[var(--muted)]">
        </div>
        <select name="kategori_id" onchange="this.form.submit()" class="form-select w-full sm:w-48">
            <option value="">Semua Kategori</option>
            @foreach($kategoris as $kategori)
                <option value="{{ $kategori->id }}" @selected(request('kategori_id') == $kategori->id)>{{ $kategori->nama }}</option>
            @endforeach
        </select>
    </form>
    <a href="{{ route('data-material.create') }}" class="sm:ml-auto btn-primary text-white text-sm font-semibold px-4 py-2.5 rounded-lg flex items-center justify-center gap-2 shrink-0">
        @include('partials.icon', ['name'=>'plus','class'=>'w-4 h-4'])
        Tambah Material
    </a>
</div>

<div class="card table-wrap overflow-x-auto">
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Material</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Harga</th>
                <th class="text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($materials as $material)
                <tr>
                    <td class="text-[var(--muted)]">{{ $material->kode_material }}</td>
                    <td class="font-medium">
                        <a href="{{ route('data-material.show', $material) }}" class="hover:text-[var(--red)]">{{ $material->nama }}</a>
                    </td>
                    <td class="text-[var(--muted)]">{{ $material->kategori->nama }}</td>
                    <td>
                        <span class="badge {{ $material->is_menipis ? 'bg-[var(--amber)]/10 text-[var(--amber)]' : 'bg-white/5 text-[var(--text)]' }}">
                            {{ $material->stok }} {{ $material->satuan }}
                        </span>
                    </td>
                    <td class="text-[var(--muted)]">Rp {{ number_format($material->harga, 0, ',', '.') }}</td>
                    <td class="text-right">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('data-material.edit', $material) }}" class="btn-outline !py-1.5 !px-3 text-xs">Ubah</a>
                            <form method="POST" action="{{ route('data-material.destroy', $material) }}" onsubmit="return confirm('Hapus material {{ $material->nama }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-outline !py-1.5 !px-3 text-xs hover:!text-[var(--red)] hover:!border-[var(--red)]/40">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-[var(--muted)] py-8">Belum ada material terdaftar.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pagination-wrap mt-4">
    {{ $materials->links() }}
</div>
@endsection
