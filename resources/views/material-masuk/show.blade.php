@extends('layouts.admin')

@section('title', 'Detail Material Masuk')
@section('subtitle', $item->no_referensi)

@section('content')
<div class="card p-6 max-w-xl">
    <div class="flex items-center justify-between mb-5">
        <span class="badge bg-[var(--green)]/10 text-[var(--green)]">
            @include('partials.icon', ['name'=>'arrow-down-circle','class'=>'w-4 h-4'])
            Material Masuk
        </span>
        <span class="text-xs text-[var(--muted)]">{{ $item->no_referensi }}</span>
    </div>

    <dl class="space-y-4 text-sm">
        <div class="flex justify-between"><dt class="text-[var(--muted)]">Material</dt><dd class="font-medium">{{ $item->material->nama }}</dd></div>
        <div class="flex justify-between"><dt class="text-[var(--muted)]">Jumlah</dt><dd class="font-medium">{{ $item->jumlah }} {{ $item->material->satuan }}</dd></div>
        <div class="flex justify-between"><dt class="text-[var(--muted)]">Supplier</dt><dd class="font-medium">{{ $item->supplier->nama }}</dd></div>
        <div class="flex justify-between"><dt class="text-[var(--muted)]">Proyek</dt><dd class="font-medium">{{ optional($item->proyek)->nama ?? '—' }}</dd></div>
        <div class="flex justify-between"><dt class="text-[var(--muted)]">Tanggal</dt><dd class="font-medium">{{ $item->tanggal->format('d M Y') }}</dd></div>
        <div class="flex justify-between"><dt class="text-[var(--muted)]">Dicatat Oleh</dt><dd class="font-medium">{{ optional($item->user)->name ?? '—' }}</dd></div>
    </dl>

    @if($item->keterangan)
        <div class="ticket-notch h-4 -mx-6 mt-5 border-t border-dashed border-[var(--line)]"></div>
        <p class="text-sm text-[var(--muted)] pt-4">{{ $item->keterangan }}</p>
    @endif

    <a href="{{ route('material-masuk.index') }}" class="btn-outline text-sm mt-6 inline-block">Kembali ke Riwayat</a>
</div>
@endsection
