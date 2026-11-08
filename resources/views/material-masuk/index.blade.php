@extends('layouts.admin')

@section('title', 'Material Masuk')
@section('subtitle', 'Riwayat penerimaan material dari supplier')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center gap-3 mb-5">
    <form method="GET" class="flex flex-col sm:flex-row gap-2 w-full sm:w-auto">
        <div class="flex items-center gap-2 bg-[var(--panel)] border border-[var(--line)] rounded-lg px-3 py-2 w-full sm:w-56">
            @include('partials.icon', ['name'=>'search','class'=>'w-4 h-4 text-[var(--muted)]'])
            <input type="text" name="q" value="{{ request('q') }}" placeholder="No. referensi…" class="bg-transparent text-sm outline-none w-full placeholder:text-[var(--muted)]">
        </div>
        <input type="date" name="tanggal_dari" value="{{ request('tanggal_dari') }}" class="form-input w-full sm:w-auto">
        <input type="date" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}" class="form-input w-full sm:w-auto">
        <button type="submit" class="btn-outline text-sm shrink-0">Terapkan</button>
    </form>
    <a href="{{ route('material-masuk.create') }}" class="sm:ml-auto btn-primary text-white text-sm font-semibold px-4 py-2.5 rounded-lg flex items-center justify-center gap-2 shrink-0">
        @include('partials.icon', ['name'=>'plus','class'=>'w-4 h-4'])
        Catat Material Masuk
    </a>
</div>

<div class="card table-wrap overflow-x-auto">
    <table>
        <thead>
            <tr>
                <th>No. Referensi</th>
                <th>Tanggal</th>
                <th>Material</th>
                <th>Jumlah</th>
                <th>Supplier</th>
                <th>Proyek</th>
                <th class="text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $item)
                <tr>
                    <td class="text-[var(--muted)]">
                        <a href="{{ route('material-masuk.show', $item) }}" class="hover:text-[var(--red)]">{{ $item->no_referensi }}</a>
                    </td>
                    <td class="text-[var(--muted)]">{{ $item->tanggal->format('d M Y') }}</td>
                    <td class="font-medium">{{ $item->material->nama }}</td>
                    <td>
                        <span class="badge bg-[var(--green)]/10 text-[var(--green)]">+{{ $item->jumlah }} {{ $item->material->satuan }}</span>
                    </td>
                    <td class="text-[var(--muted)]">{{ $item->supplier->nama }}</td>
                    <td class="text-[var(--muted)]">{{ optional($item->proyek)->nama ?? '—' }}</td>
                    <td class="text-right">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('material-masuk.edit', $item) }}" class="btn-outline !py-1.5 !px-3 text-xs">Ubah</a>
                            <form method="POST" action="{{ route('material-masuk.destroy', $item) }}" onsubmit="return confirm('Hapus data ini? Stok akan disesuaikan kembali.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-outline !py-1.5 !px-3 text-xs hover:!text-[var(--red)] hover:!border-[var(--red)]/40">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-[var(--muted)] py-8">Belum ada riwayat material masuk.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pagination-wrap mt-4">
    {{ $items->links() }}
</div>
@endsection
