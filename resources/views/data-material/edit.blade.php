@extends('layouts.admin')

@section('title', 'Ubah Material')
@section('subtitle', $material->nama)

@section('content')
<div class="card p-6 max-w-2xl">
    <form method="POST" action="{{ route('data-material.update', $material) }}" class="space-y-5">
        @csrf
        @method('PUT')

        <div class="grid sm:grid-cols-2 gap-5">
            <div>
                <label class="form-label">Kode Material</label>
                <input type="text" name="kode_material" value="{{ old('kode_material', $material->kode_material) }}" class="form-input" required>
                @error('kode_material') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="form-label">Nama Material</label>
                <input type="text" name="nama" value="{{ old('nama', $material->nama) }}" class="form-input" required>
                @error('nama') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="form-label">Kategori</label>
                <select name="kategori_material_id" class="form-select" required>
                    @foreach($kategoris as $kategori)
                        <option value="{{ $kategori->id }}" @selected(old('kategori_material_id', $material->kategori_material_id) == $kategori->id)>{{ $kategori->nama }}</option>
                    @endforeach
                </select>
                @error('kategori_material_id') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="form-label">Satuan</label>
                <input type="text" name="satuan" value="{{ old('satuan', $material->satuan) }}" class="form-input">
                @error('satuan') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="form-label">Stok Saat Ini</label>
                <input type="text" value="{{ $material->stok }} {{ $material->satuan }}" class="form-input opacity-60" disabled>
                <p class="text-xs text-[var(--muted)] mt-1">Ubah stok lewat menu Material Masuk / Material Keluar, bukan di sini.</p>
            </div>
            <div>
                <label class="form-label">Stok Minimum</label>
                <input type="number" min="0" name="stok_minimum" value="{{ old('stok_minimum', $material->stok_minimum) }}" class="form-input" required>
                @error('stok_minimum') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="form-label">Harga Satuan (Rp)</label>
                <input type="number" min="0" step="0.01" name="harga" value="{{ old('harga', $material->harga) }}" class="form-input" required>
                @error('harga') <p class="form-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label class="form-label">Deskripsi (opsional)</label>
            <textarea name="deskripsi" rows="3" class="form-textarea">{{ old('deskripsi', $material->deskripsi) }}</textarea>
            @error('deskripsi') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-primary text-white text-sm font-semibold px-5 py-2.5 rounded-lg">Simpan Perubahan</button>
            <a href="{{ route('data-material.index') }}" class="btn-outline text-sm">Batal</a>
        </div>
    </form>
</div>
@endsection
