@extends('layouts.admin')

@section('title', 'Tambah Kategori Material')
@section('subtitle', 'Buat kategori material baru')

@section('content')
<div class="card p-6 max-w-xl">
    <form method="POST" action="{{ route('kategori-material.store') }}" class="space-y-5">
        @csrf

        <div>
            <label class="form-label">Nama Kategori</label>
            <input type="text" name="nama" value="{{ old('nama') }}" class="form-input" placeholder="mis. Besi & Baja" required>
            @error('nama') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="form-label">Deskripsi (opsional)</label>
            <textarea name="deskripsi" rows="3" class="form-textarea" placeholder="Keterangan singkat kategori ini">{{ old('deskripsi') }}</textarea>
            @error('deskripsi') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-primary text-white text-sm font-semibold px-5 py-2.5 rounded-lg">Simpan Kategori</button>
            <a href="{{ route('kategori-material.index') }}" class="btn-outline text-sm">Batal</a>
        </div>
    </form>
</div>
@endsection
