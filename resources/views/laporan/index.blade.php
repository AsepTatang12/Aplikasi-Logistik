@extends('layouts.admin')

@section('title', 'Laporan')
@section('subtitle', 'Laporan arus material masuk & keluar')

@section('content')
<form method="GET" class="flex flex-col sm:flex-row sm:items-end gap-3 mb-5">
    <div>
        <label class="form-label">Dari Tanggal</label>
        <input type="date" name="tanggal_dari" value="{{ $dari }}" class="form-input">
    </div>
    <div>
        <label class="form-label">Sampai Tanggal</label>
        <input type="date" name="tanggal_sampai" value="{{ $sampai }}" class="form-input">
    </div>
    <div class="flex-1 min-w-[180px]">
        <label class="form-label">Material (opsional)</label>
        <select name="material_id" class="form-select">
            <option value="">Semua material</option>
            @foreach($materials as $material)
                <option value="{{ $material->id }}" @selected(request('material_id') == $material->id)>{{ $material->nama }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="btn-primary text-white text-sm font-semibold px-5 py-2.5 rounded-lg">Terapkan</button>
</form>

<div class="grid sm:grid-cols-3 gap-4 mb-5">
    <div class="card p-5">
        <p class="text-[11px] uppercase tracking-wider text-[var(--muted)] font-semibold">Total Masuk</p>
        <p class="font-display font-extrabold text-2xl text-[var(--green)] mt-1">{{ $ringkasan['total_masuk'] }}</p>
    </div>
    <div class="card p-5">
        <p class="text-[11px] uppercase tracking-wider text-[var(--muted)] font-semibold">Total Keluar</p>
        <p class="font-display font-extrabold text-2xl text-[var(--red)] mt-1">{{ $ringkasan['total_keluar'] }}</p>
    </div>
    <div class="card p-5">
        <p class="text-[11px] uppercase tracking-wider text-[var(--muted)] font-semibold">Jumlah Transaksi</p>
        <p class="font-display font-extrabold text-2xl text-white mt-1">{{ $ringkasan['transaksi'] }}</p>
    </div>
</div>

<div class="flex justify-end gap-2 mb-5">
    <a href="{{ route('laporan.export', array_merge(request()->query(), ['format' => 'pdf'])) }}" class="btn-outline text-sm flex items-center gap-2">
        @include('partials.icon', ['name'=>'download','class'=>'w-4 h-4'])
        Cetak PDF
    </a>
    <a href="{{ route('laporan.export', array_merge(request()->query(), ['format' => 'excel'])) }}" class="btn-outline text-sm flex items-center gap-2">
        @include('partials.icon', ['name'=>'download','class'=>'w-4 h-4'])
        Ekspor Excel
    </a>
</div>

<div class="card table-wrap overflow-x-auto mb-5">
    <div class="p-5 pb-0">
        <h3 class="font-display font-semibold text-white text-[15px] mb-4">Material Masuk ({{ $dari }} — {{ $sampai }})</h3>
    </div>
    <table>
        <thead><tr><th>Tanggal</th><th>No. Referensi</th><th>Material</th><th>Jumlah</th><th>Supplier</th><th>Proyek</th></tr></thead>
        <tbody>
            @forelse($masuk as $row)
                <tr>
                    <td class="text-[var(--muted)]">{{ $row->tanggal->format('d M Y') }}</td>
                    <td class="text-[var(--muted)]">{{ $row->no_referensi }}</td>
                    <td class="font-medium">{{ $row->material->nama }}</td>
                    <td>{{ $row->jumlah }} {{ $row->material->satuan }}</td>
                    <td class="text-[var(--muted)]">{{ $row->supplier->nama }}</td>
                    <td class="text-[var(--muted)]">{{ optional($row->proyek)->nama ?? '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-[var(--muted)] py-8">Tidak ada data pada rentang ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="card table-wrap overflow-x-auto">
    <div class="p-5 pb-0">
        <h3 class="font-display font-semibold text-white text-[15px] mb-4">Material Keluar ({{ $dari }} — {{ $sampai }})</h3>
    </div>
    <table>
        <thead><tr><th>Tanggal</th><th>No. Referensi</th><th>Material</th><th>Jumlah</th><th>Proyek</th></tr></thead>
        <tbody>
            @forelse($keluar as $row)
                <tr>
                    <td class="text-[var(--muted)]">{{ $row->tanggal->format('d M Y') }}</td>
                    <td class="text-[var(--muted)]">{{ $row->no_referensi }}</td>
                    <td class="font-medium">{{ $row->material->nama }}</td>
                    <td>{{ $row->jumlah }} {{ $row->material->satuan }}</td>
                    <td class="text-[var(--muted)]">{{ $row->proyek->nama }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-[var(--muted)] py-8">Tidak ada data pada rentang ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
