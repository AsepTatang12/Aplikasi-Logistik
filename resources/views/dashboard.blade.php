@extends('layouts.admin')

@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan aktivitas logistik material — ' . now()->translatedFormat('l, d F Y'))

@section('content')
@php
    // Fallback dummy data so the view renders even before a controller passes real data.
    $stats = $stats ?? [
        'total_material'   => 128,
        'masuk_hari_ini'   => 14,
        'keluar_hari_ini'  => 9,
        'stok_menipis'     => 6,
    ];
    $chartLabels = $chartLabels ?? ['Sen','Sel','Rab','Kam','Jum','Sab','Min'];
    $chartMasuk  = $chartMasuk  ?? [12, 19, 8, 15, 22, 6, 4];
    $chartKeluar = $chartKeluar ?? [8, 14, 10, 9, 17, 3, 2];

    $lowStock = $lowStock ?? [
        ['nama' => 'Besi Beton 10mm',   'sisa' => 8,  'min' => 30, 'satuan' => 'batang'],
        ['nama' => 'Semen Portland 40kg','sisa' => 22, 'min' => 50, 'satuan' => 'sak'],
        ['nama' => 'Pasir Cor',          'sisa' => 4,  'min' => 15, 'satuan' => 'm³'],
        ['nama' => 'Cat Dasar Besi',     'sisa' => 6,  'min' => 20, 'satuan' => 'kaleng'],
    ];

    $proyekAktif = $proyekAktif ?? [
        ['nama' => 'Pembangunan Ruko Cihampelas', 'progress' => 68],
        ['nama' => 'Renovasi Gudang Rancaekek',    'progress' => 41],
        ['nama' => 'Jalan Akses Site Soreang',     'progress' => 85],
    ];

    $riwayat = $riwayat ?? [
        ['tipe' => 'masuk',  'material' => 'Besi Beton 12mm',    'jumlah' => '50 batang', 'proyek' => 'Ruko Cihampelas', 'waktu' => '09:12'],
        ['tipe' => 'keluar', 'material' => 'Semen Portland 40kg','jumlah' => '30 sak',    'proyek' => 'Gudang Rancaekek', 'waktu' => '09:40'],
        ['tipe' => 'keluar', 'material' => 'Pasir Cor',          'jumlah' => '3 m³',      'proyek' => 'Jalan Soreang',    'waktu' => '10:05'],
        ['tipe' => 'masuk',  'material' => 'Cat Dasar Besi',     'jumlah' => '24 kaleng', 'proyek' => 'Ruko Cihampelas', 'waktu' => '11:20'],
        ['tipe' => 'masuk',  'material' => 'Paku 5cm',           'jumlah' => '15 kg',     'proyek' => 'Gudang Rancaekek', 'waktu' => '13:02'],
    ];
@endphp

<!-- QUICK ACTIONS -->
<div class="flex flex-col sm:flex-row sm:items-center gap-3 mb-6">
    <div>
        <h2 class="font-display font-bold text-xl text-white">Selamat datang kembali 👋</h2>
        <p class="text-sm text-[var(--muted)] mt-0.5">Berikut ringkasan logistik material hari ini.</p>
    </div>
    <div class="sm:ml-auto flex gap-2.5">
        <a href="{{ url('/material-masuk/create') }}" class="btn-primary text-white text-sm font-semibold px-4 py-2.5 rounded-lg flex items-center gap-2">
            @include('partials.icon', ['name'=>'plus','class'=>'w-4 h-4'])
            Material Masuk
        </a>
        <a href="{{ url('/material-keluar/create') }}" class="text-sm font-semibold px-4 py-2.5 rounded-lg flex items-center gap-2 border border-[var(--line)] text-[var(--text)] hover:bg-[var(--panel-2)]">
            @include('partials.icon', ['name'=>'plus','class'=>'w-4 h-4'])
            Material Keluar
        </a>
    </div>
</div>

<!-- STAT CARDS — styled like a material delivery slip -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">

    <div class="card p-5 relative overflow-hidden">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-[11px] uppercase tracking-wider text-[var(--muted)] font-semibold">Total Material</p>
                <p class="font-display font-extrabold text-3xl text-white mt-2">{{ $stats['total_material'] }}</p>
            </div>
            <div class="w-10 h-10 rounded-lg bg-white/5 flex items-center justify-center text-[var(--text)]">
                @include('partials.icon', ['name'=>'box'])
            </div>
        </div>
        <div class="ticket-notch h-4 -mx-5 mt-4 border-t border-dashed border-[var(--line)]"></div>
        <p class="text-xs text-[var(--muted)] pt-3">Jenis material terdaftar dalam sistem</p>
    </div>

    <div class="card p-5 relative overflow-hidden">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-[11px] uppercase tracking-wider text-[var(--muted)] font-semibold">Masuk Hari Ini</p>
                <p class="font-display font-extrabold text-3xl text-white mt-2">{{ $stats['masuk_hari_ini'] }}</p>
            </div>
            <div class="w-10 h-10 rounded-lg bg-[var(--green)]/10 flex items-center justify-center text-[var(--green)]">
                @include('partials.icon', ['name'=>'arrow-down-circle'])
            </div>
        </div>
        <div class="ticket-notch h-4 -mx-5 mt-4 border-t border-dashed border-[var(--line)]"></div>
        <p class="text-xs text-[var(--green)] pt-3 flex items-center gap-1">
            @include('partials.icon', ['name'=>'trending-up','class'=>'w-3.5 h-3.5'])
            Transaksi penerimaan material
        </p>
    </div>

    <div class="card p-5 relative overflow-hidden">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-[11px] uppercase tracking-wider text-[var(--muted)] font-semibold">Keluar Hari Ini</p>
                <p class="font-display font-extrabold text-3xl text-white mt-2">{{ $stats['keluar_hari_ini'] }}</p>
            </div>
            <div class="w-10 h-10 rounded-lg bg-[var(--red-dim)] flex items-center justify-center text-[var(--red)]">
                @include('partials.icon', ['name'=>'arrow-up-circle'])
            </div>
        </div>
        <div class="ticket-notch h-4 -mx-5 mt-4 border-t border-dashed border-[var(--line)]"></div>
        <p class="text-xs text-[var(--muted)] pt-3">Transaksi pengeluaran ke proyek</p>
    </div>

    <div class="card p-5 relative overflow-hidden border-[var(--amber)]/30">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-[11px] uppercase tracking-wider text-[var(--muted)] font-semibold">Stok Menipis</p>
                <p class="font-display font-extrabold text-3xl text-white mt-2">{{ $stats['stok_menipis'] }}</p>
            </div>
            <div class="w-10 h-10 rounded-lg bg-[var(--amber)]/10 flex items-center justify-center text-[var(--amber)]">
                @include('partials.icon', ['name'=>'alert-triangle'])
            </div>
        </div>
        <div class="ticket-notch h-4 -mx-5 mt-4 border-t border-dashed border-[var(--line)]"></div>
        <p class="text-xs text-[var(--amber)] pt-3">Perlu segera dipesan ulang</p>
    </div>
</div>

<!-- CHART + LOW STOCK -->
<div class="grid grid-cols-1 xl:grid-cols-3 gap-4 mb-6">

    <div class="card p-5 xl:col-span-2">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="font-display font-semibold text-white text-[15px]">Arus Material Mingguan</h3>
                <p class="text-xs text-[var(--muted)] mt-0.5">Perbandingan material masuk vs keluar</p>
            </div>
            <div class="flex items-center gap-4 text-xs">
                <span class="flex items-center gap-1.5 text-[var(--muted)]"><span class="w-2.5 h-2.5 rounded-full bg-[var(--green)]"></span>Masuk</span>
                <span class="flex items-center gap-1.5 text-[var(--muted)]"><span class="w-2.5 h-2.5 rounded-full bg-[var(--red)]"></span>Keluar</span>
            </div>
        </div>
        <canvas id="flowChart" height="130"></canvas>
    </div>

    <div class="card p-5">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-display font-semibold text-white text-[15px]">Peringatan Stok</h3>
            <a href="{{ url('/stok-material') }}" class="text-xs text-[var(--red)] font-medium flex items-center">
                Lihat semua @include('partials.icon', ['name'=>'chevron-right','class'=>'w-3.5 h-3.5'])
            </a>
        </div>
        <div class="space-y-4">
            @foreach($lowStock as $item)
                @php $pct = min(100, round(($item['sisa'] / max($item['min'],1)) * 100)); @endphp
                <div>
                    <div class="flex justify-between text-xs mb-1.5">
                        <span class="text-[var(--text)] font-medium">{{ $item['nama'] }}</span>
                        <span class="text-[var(--muted)]">{{ $item['sisa'] }}/{{ $item['min'] }} {{ $item['satuan'] }}</span>
                    </div>
                    <div class="h-1.5 rounded-full bg-white/5 overflow-hidden">
                        <div class="h-full rounded-full bg-[var(--amber)]" style="width: {{ $pct }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<!-- RECENT TRANSACTIONS + ACTIVE PROJECTS -->
<div class="grid grid-cols-1 xl:grid-cols-3 gap-4 mb-6">

    <div class="card p-5 xl:col-span-2">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-display font-semibold text-white text-[15px]">Riwayat Transaksi Terbaru</h3>
            <a href="{{ url('/laporan') }}" class="text-xs text-[var(--red)] font-medium flex items-center">
                Lihat laporan @include('partials.icon', ['name'=>'chevron-right','class'=>'w-3.5 h-3.5'])
            </a>
        </div>
        <div class="overflow-x-auto -mx-5">
            <table class="w-full text-sm min-w-[560px]">
                <thead>
                    <tr class="text-left text-[11px] uppercase tracking-wider text-[var(--muted)] border-y border-[var(--line)]">
                        <th class="px-5 py-2.5 font-medium">Tipe</th>
                        <th class="px-5 py-2.5 font-medium">Material</th>
                        <th class="px-5 py-2.5 font-medium">Jumlah</th>
                        <th class="px-5 py-2.5 font-medium">Proyek</th>
                        <th class="px-5 py-2.5 font-medium text-right">Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($riwayat as $row)
                        <tr class="border-b border-[var(--line)] last:border-0 hover:bg-white/[0.02]">
                            <td class="px-5 py-3">
                                @if($row['tipe'] === 'masuk')
                                    <span class="inline-flex items-center gap-1.5 text-[var(--green)] bg-[var(--green)]/10 px-2.5 py-1 rounded-md text-xs font-semibold">
                                        @include('partials.icon', ['name'=>'arrow-down-circle','class'=>'w-3.5 h-3.5']) Masuk
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 text-[var(--red)] bg-[var(--red-dim)] px-2.5 py-1 rounded-md text-xs font-semibold">
                                        @include('partials.icon', ['name'=>'arrow-up-circle','class'=>'w-3.5 h-3.5']) Keluar
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-[var(--text)] font-medium">{{ $row['material'] }}</td>
                            <td class="px-5 py-3 text-[var(--muted)]">{{ $row['jumlah'] }}</td>
                            <td class="px-5 py-3 text-[var(--muted)]">{{ $row['proyek'] }}</td>
                            <td class="px-5 py-3 text-[var(--muted)] text-right">{{ $row['waktu'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card p-5">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-display font-semibold text-white text-[15px]">Proyek Aktif</h3>
            <a href="{{ url('/data-proyek') }}" class="text-xs text-[var(--red)] font-medium flex items-center">
                Kelola @include('partials.icon', ['name'=>'chevron-right','class'=>'w-3.5 h-3.5'])
            </a>
        </div>
        <div class="space-y-4">
            @foreach($proyekAktif as $p)
                <div>
                    <div class="flex justify-between text-xs mb-1.5">
                        <span class="text-[var(--text)] font-medium">{{ $p['nama'] }}</span>
                        <span class="text-[var(--muted)]">{{ $p['progress'] }}%</span>
                    </div>
                    <div class="h-1.5 rounded-full bg-white/5 overflow-hidden">
                        <div class="h-full rounded-full bg-[var(--red)]" style="width: {{ $p['progress'] }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<!-- QUICK LINKS TO MASTER DATA MODULES -->
<div class="card p-5">
    <h3 class="font-display font-semibold text-white text-[15px] mb-4">Akses Cepat</h3>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
        @foreach([
            ['icon'=>'box','label'=>'Data Material','url'=>'/data-material'],
            ['icon'=>'tag','label'=>'Kategori','url'=>'/kategori-material'],
            ['icon'=>'truck','label'=>'Supplier','url'=>'/data-supplier'],
            ['icon'=>'briefcase','label'=>'Proyek','url'=>'/data-proyek'],
            ['icon'=>'layers','label'=>'Stok Material','url'=>'/stok-material'],
            ['icon'=>'file-text','label'=>'Laporan','url'=>'/laporan'],
        ] as $link)
            <a href="{{ url($link['url']) }}" class="flex flex-col items-center gap-2 p-4 rounded-xl border border-[var(--line)] hover:border-[var(--red)]/40 hover:bg-white/[0.02] transition text-center">
                <div class="w-10 h-10 rounded-lg bg-white/5 flex items-center justify-center text-[var(--text)]">
                    @include('partials.icon', ['name'=>$link['icon']])
                </div>
                <span class="text-xs font-medium text-[var(--text)]">{{ $link['label'] }}</span>
            </a>
        @endforeach
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('flowChart');
    if (!ctx) return;
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($chartLabels),
            datasets: [
                {
                    label: 'Masuk',
                    data: @json($chartMasuk),
                    borderColor: '#33c37e',
                    backgroundColor: 'rgba(51,195,126,0.12)',
                    tension: 0.35, fill: true, pointRadius: 3, borderWidth: 2,
                },
                {
                    label: 'Keluar',
                    data: @json($chartKeluar),
                    borderColor: '#e13a2e',
                    backgroundColor: 'rgba(225,58,46,0.12)',
                    tension: 0.35, fill: true, pointRadius: 3, borderWidth: 2,
                },
            ]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false }, ticks: { color: '#8b93a1' } },
                y: { grid: { color: 'rgba(255,255,255,0.06)' }, ticks: { color: '#8b93a1' }, beginAtZero: true }
            }
        }
    });
});
</script>
@endsection
