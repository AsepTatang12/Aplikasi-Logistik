@extends('layouts.admin')

@section('title', 'Ubah Kategori Material')
@section('subtitle', $kategori->nama)

@section('content')
<div class="card p-6 max-w-xl">
    <form method="POST" action="{{ route('kategori-material.update', $kategori) }}" class="space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="form-label">Nama Kategori</label>
            <input type="text" name="nama" value="{{ old('nama', $kategori->nama) }}" class="form-input" required>
            @error('nama') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="form-label">Deskripsi (opsional)</label>
            <textarea name="deskripsi" rows="3" class="form-textarea">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
            @error('deskripsi') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-primary text-white text-sm font-semibold px-5 py-2.5 rounded-lg">Simpan Perubahan</button>
            <a href="{{ route('kategori-material.index') }}" class="btn-outline text-sm">Batal</a>
        </div>
    </form>
</div>
@endsection
