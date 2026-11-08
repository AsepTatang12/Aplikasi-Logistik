@extends('layouts.admin')

@section('title', 'Detail Proyek')
@section('subtitle', $proyek->nama)

@section('content')
<div class="card p-6 mb-5">
    <div class="flex items-start justify-between flex-wrap gap-3">
        <div>
            <h2 class="font-display font-bold text-xl text-white">{{ $proyek->nama }}</h2>
            <p class="text-sm text-[var(--muted)] mt-1">{{ $proyek->lokasi ?: 'Lokasi belum diisi' }}</p>
            <p class="text-xs text-[var(--muted)] mt-2">
                {{ optional($proyek->tanggal_mulai)->format('d M Y') ?? '—' }}
                &rarr;
                {{ optional($proyek->tanggal_selesai)->format('d M Y') ?? '—' }}
            </p>
        </div>
        <a href="{{ route('data-proyek.edit', $proyek) }}" class="btn-outline text-sm">Ubah Proyek</a>
    </div>
</div>

<div class="grid lg:grid-cols-2 gap-5">
    <div class="card table-wrap overflow-x-auto">
        <div class="p-5 pb-0">
            <h3 class="font-display font-semibold text-white text-[15px] mb-4">Material Masuk ke Proyek Ini</h3>
        </div>
        <table>
            <thead>
                <tr><th>Tanggal</th><th>Material</th><th>Jumlah</th></tr>
            </thead>
            <tbody>
                @forelse($proyek->materialMasuks as $item)
                    <tr>
                        <td class="text-[var(--muted)]">{{ $item->tanggal->format('d M Y') }}</td>
                        <td class="font-medium">{{ $item->material->nama }}</td>
                        <td>{{ $item->jumlah }} {{ $item->material->satuan }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center text-[var(--muted)] py-8">Belum ada catatan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card table-wrap overflow-x-auto">
        <div class="p-5 pb-0">
            <h3 class="font-display font-semibold text-white text-[15px] mb-4">Material Keluar ke Proyek Ini</h3>
        </div>
        <table>
            <thead>
                <tr><th>Tanggal</th><th>Material</th><th>Jumlah</th></tr>
            </thead>
            <tbody>
                @forelse($proyek->materialKeluars as $item)
                    <tr>
                        <td class="text-[var(--muted)]">{{ $item->tanggal->format('d M Y') }}</td>
                        <td class="font-medium">{{ $item->material->nama }}</td>
                        <td>{{ $item->jumlah }} {{ $item->material->satuan }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center text-[var(--muted)] py-8">Belum ada catatan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
