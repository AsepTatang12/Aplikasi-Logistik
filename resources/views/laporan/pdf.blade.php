<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #222; }
        h1 { font-size: 18px; margin-bottom: 0; }
        p.sub { color: #666; margin-top: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 14px; }
        th, td { border: 1px solid #ddd; padding: 6px 8px; text-align: left; }
        th { background: #f2f2f2; }
        h2 { font-size: 14px; margin-top: 24px; }
    </style>
</head>
<body>
    <h1>Laporan Arus Material — Tagamon Artha Selaras</h1>
    <p class="sub">Periode: {{ $dari }} s/d {{ $sampai }}</p>

    <h2>Material Masuk</h2>
    <table>
        <thead>
            <tr><th>Tanggal</th><th>No. Referensi</th><th>Material</th><th>Jumlah</th><th>Supplier</th><th>Proyek</th></tr>
        </thead>
        <tbody>
            @forelse($masuk as $row)
                <tr>
                    <td>{{ $row->tanggal->format('d-m-Y') }}</td>
                    <td>{{ $row->no_referensi }}</td>
                    <td>{{ $row->material->nama }}</td>
                    <td>{{ $row->jumlah }} {{ $row->material->satuan }}</td>
                    <td>{{ $row->supplier->nama }}</td>
                    <td>{{ optional($row->proyek)->nama ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="6">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h2>Material Keluar</h2>
    <table>
        <thead>
            <tr><th>Tanggal</th><th>No. Referensi</th><th>Material</th><th>Jumlah</th><th>Proyek</th></tr>
        </thead>
        <tbody>
            @forelse($keluar as $row)
                <tr>
                    <td>{{ $row->tanggal->format('d-m-Y') }}</td>
                    <td>{{ $row->no_referensi }}</td>
                    <td>{{ $row->material->nama }}</td>
                    <td>{{ $row->jumlah }} {{ $row->material->satuan }}</td>
                    <td>{{ $row->proyek->nama }}</td>
                </tr>
            @empty
                <tr><td colspan="5">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
