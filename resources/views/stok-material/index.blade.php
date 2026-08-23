@extends('layouts.admin')

@section('title', 'Stok Material')
@section('subtitle', 'Pantau ketersediaan stok seluruh material')

@section('content')
<div class="grid sm:grid-cols-3 gap-4 mb-5">
    <div class="card p-5">
        <p class="text-[11px] uppercase tracking-wider text-[var(--muted)] font-semibold">Total Jenis Material</p>
        <p class="font-display font-extrabold text-2xl text-white mt-1">{{ $ringkasan['total_item'] }}</p>
    </div>
    <div class="card p-5">
        <p class="text-[11px] uppercase tracking-wider text-[var(--muted)] font-semibold">Total Unit Stok</p>
        <p class="font-display font-extrabold text-2xl text-white mt-1">{{ $ringkasan['total_stok'] }}</p>
    </div>
    <div class="card p-5 border-[var(--amber)]/30">
        <p class="text-[11px] uppercase tracking-wider text-[var(--muted)] font-semibold">Stok Menipis</p>
        <p class="font-display font-extrabold text-2xl text-[var(--amber)] mt-1">{{ $ringkasan['stok_menipis'] }}</p>
    </div>
</div>

<form method="GET" class="flex flex-col sm:flex-row gap-2 mb-5">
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
    <select name="status" onchange="this.form.submit()" class="form-select w-full sm:w-48">
        <option value="">Semua Status</option>
        <option value="menipis" @selected(request('status')==='menipis')>Stok Menipis Saja</option>
    </select>
</form>

<div class="card table-wrap overflow-x-auto">
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Material</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Stok Minimum</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($materials as $material)
                <tr>
                    <td class="text-[var(--muted)]">{{ $material->kode_material }}</td>
                    <td class="font-medium">{{ $material->nama }}</td>
                    <td class="text-[var(--muted)]">{{ $material->kategori->nama }}</td>
                    <td>{{ $material->stok }} {{ $material->satuan }}</td>
                    <td class="text-[var(--muted)]">{{ $material->stok_minimum }} {{ $material->satuan }}</td>
                    <td>
                        @if($material->is_menipis)
                            <span class="badge bg-[var(--amber)]/10 text-[var(--amber)]">
                                @include('partials.icon', ['name'=>'alert-triangle','class'=>'w-3.5 h-3.5'])
                                Menipis
                            </span>
                        @else
                            <span class="badge bg-[var(--green)]/10 text-[var(--green)]">Aman</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-[var(--muted)] py-8">Tidak ada material yang cocok dengan filter ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pagination-wrap mt-4">
    {{ $materials->links() }}
</div>
@endsection
