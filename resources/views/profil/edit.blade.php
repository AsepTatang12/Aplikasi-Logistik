@extends('layouts.admin')

@section('title', 'Profil Saya')
@section('subtitle', 'Kelola informasi akun dan password')

@section('content')
<div class="card p-6 max-w-xl">
    <div class="flex items-center gap-4 mb-6">
        <div class="w-14 h-14 rounded-full bg-[var(--red-dim)] flex items-center justify-center font-display font-bold text-[var(--red)] text-lg">
            {{ strtoupper(substr($user->name, 0, 2)) }}
        </div>
        <div>
            <p class="font-display font-semibold text-white">{{ $user->name }}</p>
            <p class="text-xs text-[var(--muted)]">{{ $user->email }}</p>
        </div>
    </div>

    <form method="POST" action="{{ route('profil.update') }}" class="space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-input" required>
            @error('name') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="form-label">Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-input" required>
            @error('email') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div class="ticket-notch h-4 -mx-6 border-t border-dashed border-[var(--line)]"></div>

        <p class="text-xs text-[var(--muted)] pt-2 -mb-1">Kosongkan bagian di bawah ini kalau tidak ingin mengganti password.</p>

        <div>
            <label class="form-label">Password Saat Ini</label>
            <input type="password" name="current_password" class="form-input" autocomplete="current-password">
            @error('current_password') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div class="grid sm:grid-cols-2 gap-5">
            <div>
                <label class="form-label">Password Baru</label>
                <input type="password" name="password" class="form-input" autocomplete="new-password">
                @error('password') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="form-label">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" class="form-input" autocomplete="new-password">
            </div>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-primary text-white text-sm font-semibold px-5 py-2.5 rounded-lg">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
