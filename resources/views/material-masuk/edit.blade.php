@extends('layouts.admin')

@section('title', 'Ubah Material Masuk')
@section('subtitle', $item->no_referensi)

@section('content')
<div class="card p-6 max-w-2xl">
    <form method="POST" action="{{ route('material-masuk.update', $item) }}" class="space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="form-label">Material</label>
            <select name="material_id" class="form-select" required>
                @foreach($materials as $material)
                    <option value="{{ $material->id }}" @selected(old('material_id', $item->material_id) == $material->id)>
                        {{ $material->nama }} ({{ $material->kode_material }})
                    </option>
                @endforeach
            </select>
            @error('material_id') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div class="grid sm:grid-cols-2 gap-5">
            <div>
                <label class="form-label">Supplier</label>
                <select name="supplier_id" class="form-select" required>
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}" @selected(old('supplier_id', $item->supplier_id) == $supplier->id)>{{ $supplier->nama }}</option>
                    @endforeach
                </select>
                @error('supplier_id') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="form-label">Proyek (opsional)</label>
                <select name="proyek_id" class="form-select">
                    <option value="">— Tidak terkait proyek —</option>
                    @foreach($proyeks as $proyek)
                        <option value="{{ $proyek->id }}" @selected(old('proyek_id', $item->proyek_id) == $proyek->id)>{{ $proyek->nama }}</option>
                    @endforeach
                </select>
                @error('proyek_id') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="form-label">Jumlah</label>
                <input type="number" min="1" name="jumlah" value="{{ old('jumlah', $item->jumlah) }}" class="form-input" required>
                @error('jumlah') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal" value="{{ old('tanggal', $item->tanggal->format('Y-m-d')) }}" class="form-input" required>
                @error('tanggal') <p class="form-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label class="form-label">Keterangan (opsional)</label>
            <textarea name="keterangan" rows="3" class="form-textarea">{{ old('keterangan', $item->keterangan) }}</textarea>
            @error('keterangan') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-primary text-white text-sm font-semibold px-5 py-2.5 rounded-lg">Simpan Perubahan</button>
            <a href="{{ route('material-masuk.index') }}" class="btn-outline text-sm">Batal</a>
        </div>
    </form>
</div>
@endsection
