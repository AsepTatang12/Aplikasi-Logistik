@extends('layouts.admin')

@section('title', 'Tambah Material')
@section('subtitle', 'Daftarkan material baru ke sistem')

@section('content')
<div class="card p-6 max-w-2xl">
    <form method="POST" action="{{ route('data-material.store') }}" class="space-y-5">
        @csrf

        <div class="grid sm:grid-cols-2 gap-5">
            <div>
                <label class="form-label">Kode Material</label>
                <input type="text" name="kode_material" value="{{ old('kode_material') }}" class="form-input" placeholder="mis. MAT-001" required>
                @error('kode_material') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="form-label">Nama Material</label>
                <input type="text" name="nama" value="{{ old('nama') }}" class="form-input" placeholder="mis. Besi Beton 10mm" required>
                @error('nama') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="form-label">Kategori</label>
                <select name="kategori_material_id" class="form-select" required>
                    <option value="">Pilih kategori</option>
                    @foreach($kategoris as $kategori)
                        <option value="{{ $kategori->id }}" @selected(old('kategori_material_id') == $kategori->id)>{{ $kategori->nama }}</option>
                    @endforeach
                </select>
                @error('kategori_material_id') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="form-label">Satuan</label>
                <input type="text" name="satuan" value="{{ old('satuan') }}" class="form-input" placeholder="mis. batang, sak, m³, kg">
                @error('satuan') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="form-label">Stok Awal</label>
                <input type="number" min="0" name="stok" value="{{ old('stok', 0) }}" class="form-input" required>
                @error('stok') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="form-label">Stok Minimum</label>
                <input type="number" min="0" name="stok_minimum" value="{{ old('stok_minimum', 0) }}" class="form-input" required>
                <p class="text-xs text-[var(--muted)] mt-1">Sistem akan menandai "stok menipis" bila stok ≤ nilai ini.</p>
                @error('stok_minimum') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div class="sm:col-span-2">
                <label class="form-label">Harga Satuan (Rp)</label>
                <input type="number" min="0" step="0.01" name="harga" value="{{ old('harga', 0) }}" class="form-input" required>
                @error('harga') <p class="form-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label class="form-label">Deskripsi (opsional)</label>
            <textarea name="deskripsi" rows="3" class="form-textarea">{{ old('deskripsi') }}</textarea>
            @error('deskripsi') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-primary text-white text-sm font-semibold px-5 py-2.5 rounded-lg">Simpan Material</button>
            <a href="{{ route('data-material.index') }}" class="btn-outline text-sm">Batal</a>
        </div>
    </form>
</div>
@endsection
