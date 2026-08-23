@extends('layouts.admin')

@section('title', 'Data Proyek')
@section('subtitle', 'Kelola proyek yang menggunakan material')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center gap-3 mb-5">
    <form method="GET" class="flex flex-col sm:flex-row gap-2 w-full sm:w-auto">
        <div class="flex items-center gap-2 bg-[var(--panel)] border border-[var(--line)] rounded-lg px-3 py-2 w-full sm:w-64">
            @include('partials.icon', ['name'=>'search','class'=>'w-4 h-4 text-[var(--muted)]'])
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama proyek…" class="bg-transparent text-sm outline-none w-full placeholder:text-[var(--muted)]">
        </div>
        <select name="status" onchange="this.form.submit()" class="form-select w-full sm:w-40">
            <option value="">Semua Status</option>
            <option value="aktif" @selected(request('status')==='aktif')>Aktif</option>
            <option value="selesai" @selected(request('status')==='selesai')>Selesai</option>
            <option value="ditunda" @selected(request('status')==='ditunda')>Ditunda</option>
        </select>
    </form>
    <a href="{{ route('data-proyek.create') }}" class="sm:ml-auto btn-primary text-white text-sm font-semibold px-4 py-2.5 rounded-lg flex items-center justify-center gap-2 shrink-0">
        @include('partials.icon', ['name'=>'plus','class'=>'w-4 h-4'])
        Tambah Proyek
    </a>
</div>

<div class="card table-wrap overflow-x-auto">
    <table>
        <thead>
            <tr>
                <th>Nama Proyek</th>
                <th>Lokasi</th>
                <th>Periode</th>
                <th>Status</th>
                <th class="text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($proyeks as $proyek)
                <tr>
                    <td class="font-medium">
                        <a href="{{ route('data-proyek.show', $proyek) }}" class="hover:text-[var(--red)]">{{ $proyek->nama }}</a>
                    </td>
                    <td class="text-[var(--muted)]">{{ $proyek->lokasi ?: '—' }}</td>
                    <td class="text-[var(--muted)]">
                        {{ optional($proyek->tanggal_mulai)->format('d M Y') ?? '—' }}
                        &rarr;
                        {{ optional($proyek->tanggal_selesai)->format('d M Y') ?? '—' }}
                    </td>
                    <td>
                        @php
                            $statusColor = match($proyek->status) {
                                'aktif' => 'text-[var(--green)] bg-[var(--green)]/10',
                                'selesai' => 'text-[var(--muted)] bg-white/5',
                                default => 'text-[var(--amber)] bg-[var(--amber)]/10',
                            };
                        @endphp
                        <span class="badge {{ $statusColor }}">{{ ucfirst($proyek->status) }}</span>
                    </td>
                    <td class="text-right">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('data-proyek.edit', $proyek) }}" class="btn-outline !py-1.5 !px-3 text-xs">Ubah</a>
                            <form method="POST" action="{{ route('data-proyek.destroy', $proyek) }}" onsubmit="return confirm('Hapus proyek {{ $proyek->nama }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-outline !py-1.5 !px-3 text-xs hover:!text-[var(--red)] hover:!border-[var(--red)]/40">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-[var(--muted)] py-8">Belum ada proyek terdaftar.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pagination-wrap mt-4">
    {{ $proyeks->links() }}
</div>
@endsection
