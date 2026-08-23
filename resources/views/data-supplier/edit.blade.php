@extends('layouts.admin')

@section('title', 'Ubah Supplier')
@section('subtitle', $supplier->nama)

@section('content')
<div class="card p-6 max-w-2xl">
    <form method="POST" action="{{ route('data-supplier.update', $supplier) }}" class="space-y-5">
        @csrf
        @method('PUT')

        <div class="grid sm:grid-cols-2 gap-5">
            <div>
                <label class="form-label">Nama Supplier</label>
                <input type="text" name="nama" value="{{ old('nama', $supplier->nama) }}" class="form-input" required>
                @error('nama') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="form-label">Kontak Person</label>
                <input type="text" name="kontak_person" value="{{ old('kontak_person', $supplier->kontak_person) }}" class="form-input">
                @error('kontak_person') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="form-label">Telepon</label>
                <input type="text" name="telepon" value="{{ old('telepon', $supplier->telepon) }}" class="form-input">
                @error('telepon') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email', $supplier->email) }}" class="form-input">
                @error('email') <p class="form-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label class="form-label">Alamat</label>
            <textarea name="alamat" rows="3" class="form-textarea">{{ old('alamat', $supplier->alamat) }}</textarea>
            @error('alamat') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-primary text-white text-sm font-semibold px-5 py-2.5 rounded-lg">Simpan Perubahan</button>
            <a href="{{ route('data-supplier.index') }}" class="btn-outline text-sm">Batal</a>
        </div>
    </form>
</div>
@endsection
