@extends('layouts.admin')

@section('title', 'Detail Supplier')
@section('subtitle', $supplier->nama)

@section('content')
<div class="grid lg:grid-cols-3 gap-5 mb-5">
    <div class="card p-6 lg:col-span-1">
        <h2 class="font-display font-bold text-lg text-white mb-4">{{ $supplier->nama }}</h2>
        <dl class="space-y-3 text-sm">
            <div>
                <dt class="text-[var(--muted)] text-xs uppercase tracking-wide mb-0.5">Kontak Person</dt>
                <dd>{{ $supplier->kontak_person ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-[var(--muted)] text-xs uppercase tracking-wide mb-0.5">Telepon</dt>
                <dd>{{ $supplier->telepon ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-[var(--muted)] text-xs uppercase tracking-wide mb-0.5">Email</dt>
                <dd>{{ $supplier->email ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-[var(--muted)] text-xs uppercase tracking-wide mb-0.5">Alamat</dt>
                <dd>{{ $supplier->alamat ?: '—' }}</dd>
            </div>
        </dl>
        <a href="{{ route('data-supplier.edit', $supplier) }}" class="btn-outline text-sm mt-5 inline-block">Ubah Data</a>
    </div>

    <div class="card table-wrap overflow-x-auto lg:col-span-2">
        <div class="p-5 pb-0">
            <h3 class="font-display font-semibold text-white text-[15px] mb-4">Riwayat Material Masuk Terbaru</h3>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>No. Referensi</th>
                    <th>Material</th>
                    <th>Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @forelse($supplier->materialMasuks as $item)
                    <tr>
                        <td class="text-[var(--muted)]">{{ $item->tanggal->format('d M Y') }}</td>
                        <td class="text-[var(--muted)]">{{ $item->no_referensi }}</td>
                        <td class="font-medium">{{ $item->material->nama }}</td>
                        <td>{{ $item->jumlah }} {{ $item->material->satuan }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-[var(--muted)] py-8">Belum ada riwayat material masuk dari supplier ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
