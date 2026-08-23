@extends('layouts.admin')

@section('title', 'Tambah Proyek')
@section('subtitle', 'Daftarkan proyek baru')

@section('content')
<div class="card p-6 max-w-2xl">
    <form method="POST" action="{{ route('data-proyek.store') }}" class="space-y-5">
        @csrf

        <div>
            <label class="form-label">Nama Proyek</label>
            <input type="text" name="nama" value="{{ old('nama') }}" class="form-input" required>
            @error('nama') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="form-label">Lokasi</label>
            <input type="text" name="lokasi" value="{{ old('lokasi') }}" class="form-input" placeholder="mis. Cihampelas, Bandung">
            @error('lokasi') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div class="grid sm:grid-cols-2 gap-5">
            <div>
                <label class="form-label">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai') }}" class="form-input">
                @error('tanggal_mulai') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="form-label">Tanggal Selesai (estimasi)</label>
                <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}" class="form-input">
                @error('tanggal_selesai') <p class="form-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label class="form-label">Status</label>
            <select name="status" class="form-select" required>
                <option value="aktif" @selected(old('status')==='aktif')>Aktif</option>
                <option value="selesai" @selected(old('status')==='selesai')>Selesai</option>
                <option value="ditunda" @selected(old('status')==='ditunda')>Ditunda</option>
            </select>
            @error('status') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-primary text-white text-sm font-semibold px-5 py-2.5 rounded-lg">Simpan Proyek</button>
            <a href="{{ route('data-proyek.index') }}" class="btn-outline text-sm">Batal</a>
        </div>
    </form>
</div>
@endsection
