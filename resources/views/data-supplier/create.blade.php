@extends('layouts.admin')

@section('title', 'Tambah Supplier')
@section('subtitle', 'Daftarkan supplier baru')

@section('content')
<div class="card p-6 max-w-2xl">
    <form method="POST" action="{{ route('data-supplier.store') }}" class="space-y-5">
        @csrf

        <div class="grid sm:grid-cols-2 gap-5">
            <div>
                <label class="form-label">Nama Supplier</label>
                <input type="text" name="nama" value="{{ old('nama') }}" class="form-input" required>
                @error('nama') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="form-label">Kontak Person</label>
                <input type="text" name="kontak_person" value="{{ old('kontak_person') }}" class="form-input">
                @error('kontak_person') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="form-label">Telepon</label>
                <input type="text" name="telepon" value="{{ old('telepon') }}" class="form-input" placeholder="08xxxxxxxxxx">
                @error('telepon') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-input">
                @error('email') <p class="form-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label class="form-label">Alamat</label>
            <textarea name="alamat" rows="3" class="form-textarea">{{ old('alamat') }}</textarea>
            @error('alamat') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-primary text-white text-sm font-semibold px-5 py-2.5 rounded-lg">Simpan Supplier</button>
            <a href="{{ route('data-supplier.index') }}" class="btn-outline text-sm">Batal</a>
        </div>
    </form>
</div>
@endsection
