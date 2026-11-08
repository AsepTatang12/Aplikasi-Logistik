@extends('layouts.admin')

@section('title', 'Kategori Material')
@section('subtitle', 'Kelola kategori/jenis material')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center gap-3 mb-5">
    <form method="GET" class="flex items-center gap-2 bg-[var(--panel)] border border-[var(--line)] rounded-lg px-3 py-2 w-full sm:w-72">
        @include('partials.icon', ['name'=>'search','class'=>'w-4 h-4 text-[var(--muted)]'])
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kategori…" class="bg-transparent text-sm outline-none w-full placeholder:text-[var(--muted)]">
    </form>
    <a href="{{ route('kategori-material.create') }}" class="sm:ml-auto btn-primary text-white text-sm font-semibold px-4 py-2.5 rounded-lg flex items-center justify-center gap-2">
        @include('partials.icon', ['name'=>'plus','class'=>'w-4 h-4'])
        Tambah Kategori
    </a>
</div>

<div class="card table-wrap overflow-x-auto">
    <table>
        <thead>
            <tr>
                <th>Nama Kategori</th>
                <th>Deskripsi</th>
                <th>Jumlah Material</th>
                <th class="text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kategoris as $kategori)
                <tr>
                    <td class="font-medium">{{ $kategori->nama }}</td>
                    <td class="text-[var(--muted)]">{{ $kategori->deskripsi ?: '—' }}</td>
                    <td>
                        <span class="badge bg-white/5 text-[var(--text)]">{{ $kategori->materials_count }} material</span>
                    </td>
                    <td class="text-right">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('kategori-material.edit', $kategori) }}" class="btn-outline !py-1.5 !px-3 text-xs">Ubah</a>
                            <form method="POST" action="{{ route('kategori-material.destroy', $kategori) }}" onsubmit="return confirm('Hapus kategori {{ $kategori->nama }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-outline !py-1.5 !px-3 text-xs hover:!text-[var(--red)] hover:!border-[var(--red)]/40">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-[var(--muted)] py-8">Belum ada kategori material.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pagination-wrap mt-4">
    {{ $kategoris->links() }}
</div>
@endsection
