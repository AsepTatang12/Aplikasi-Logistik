@extends('layouts.admin')

@section('title', 'Data Supplier')
@section('subtitle', 'Kelola daftar supplier/pemasok material')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center gap-3 mb-5">
    <form method="GET" class="flex items-center gap-2 bg-[var(--panel)] border border-[var(--line)] rounded-lg px-3 py-2 w-full sm:w-72">
        @include('partials.icon', ['name'=>'search','class'=>'w-4 h-4 text-[var(--muted)]'])
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama / kontak…" class="bg-transparent text-sm outline-none w-full placeholder:text-[var(--muted)]">
    </form>
    <a href="{{ route('data-supplier.create') }}" class="sm:ml-auto btn-primary text-white text-sm font-semibold px-4 py-2.5 rounded-lg flex items-center justify-center gap-2">
        @include('partials.icon', ['name'=>'plus','class'=>'w-4 h-4'])
        Tambah Supplier
    </a>
</div>

<div class="card table-wrap overflow-x-auto">
    <table>
        <thead>
            <tr>
                <th>Nama Supplier</th>
                <th>Kontak Person</th>
                <th>Telepon</th>
                <th>Email</th>
                <th class="text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($suppliers as $supplier)
                <tr>
                    <td class="font-medium">
                        <a href="{{ route('data-supplier.show', $supplier) }}" class="hover:text-[var(--red)]">{{ $supplier->nama }}</a>
                    </td>
                    <td class="text-[var(--muted)]">{{ $supplier->kontak_person ?: '—' }}</td>
                    <td class="text-[var(--muted)]">{{ $supplier->telepon ?: '—' }}</td>
                    <td class="text-[var(--muted)]">{{ $supplier->email ?: '—' }}</td>
                    <td class="text-right">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('data-supplier.edit', $supplier) }}" class="btn-outline !py-1.5 !px-3 text-xs">Ubah</a>
                            <form method="POST" action="{{ route('data-supplier.destroy', $supplier) }}" onsubmit="return confirm('Hapus supplier {{ $supplier->nama }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-outline !py-1.5 !px-3 text-xs hover:!text-[var(--red)] hover:!border-[var(--red)]/40">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-[var(--muted)] py-8">Belum ada supplier terdaftar.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pagination-wrap mt-4">
    {{ $suppliers->links() }}
</div>
@endsection
