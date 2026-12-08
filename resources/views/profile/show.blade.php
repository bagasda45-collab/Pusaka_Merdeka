@extends('layouts.app')

@section('title', 'Profil Akun - Pusaka Merdeka')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div>
        <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Profil Pengguna</h1>
        <p class="text-sm text-[var(--pm-muted)] mt-1">Kelola informasi akun dan keamanan kata sandi Anda.</p>
    </div>

    @if (session('success'))
        <div role="status" class="p-4 rounded-xl border border-[var(--pm-success)] bg-[var(--pm-success-soft)] text-sm font-medium text-[var(--pm-success)]">{{ session('success') }}</div>
    @endif

    <div class="grid md:grid-cols-2 gap-6">
        <form method="POST" action="{{ route('profile.update') }}" class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-4">
            @csrf
            @method('PATCH')
            <h2 class="text-base font-bold">Informasi Akun</h2>
            <div>
                <label class="block text-xs font-semibold text-[var(--pm-muted)] mb-1">Peran</label>
                <p class="text-sm font-bold">{{ $user->role?->label ?? '-' }}</p>
            </div>
            <div>
                <label for="name" class="block text-xs font-semibold mb-1">Nama Lengkap</label>
                <input id="name" name="name" type="text" required value="{{ old('name', $user->name) }}" class="pm-focus w-full min-h-[42px] px-3 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm">
                @error('name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="email" class="block text-xs font-semibold mb-1">Email</label>
                <input id="email" name="email" type="email" required value="{{ old('email', $user->email) }}" class="pm-focus w-full min-h-[42px] px-3 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm">
                @error('email') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="pm-focus min-h-[42px] px-5 rounded-lg bg-[var(--pm-maroon)] text-white text-xs font-semibold">Simpan Profil</button>
        </form>

        <form method="POST" action="{{ route('profile.password') }}" class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-4">
            @csrf
            @method('PATCH')
            <h2 class="text-base font-bold">Ubah Kata Sandi</h2>
            <div>
                <label for="current_password" class="block text-xs font-semibold mb-1">Kata Sandi Saat Ini</label>
                <input id="current_password" name="current_password" type="password" required class="pm-focus w-full min-h-[42px] px-3 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm">
                @error('current_password') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="block text-xs font-semibold mb-1">Kata Sandi Baru (min. 8 karakter)</label>
                <input id="password" name="password" type="password" required class="pm-focus w-full min-h-[42px] px-3 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm">
                @error('password') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password_confirmation" class="block text-xs font-semibold mb-1">Konfirmasi Kata Sandi Baru</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required class="pm-focus w-full min-h-[42px] px-3 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm">
            </div>
            <button type="submit" class="pm-focus min-h-[42px] px-5 rounded-lg bg-[var(--pm-maroon)] text-white text-xs font-semibold">Perbarui Kata Sandi</button>
        </form>
    </div>

    @if ($user->hasRole('murid'))
        <section class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] grid sm:grid-cols-3 gap-4">
            <div>
                <p class="text-xs font-semibold text-[var(--pm-muted)]">Total XP</p>
                <p class="text-xl font-extrabold text-[var(--pm-maroon)] mt-1 pm-tabular">{{ $totalXp }} XP</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-[var(--pm-muted)]">Koin Virtual</p>
                <p class="text-xl font-extrabold mt-1 pm-tabular">{{ $coinBalance }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-[var(--pm-muted)]">Badge Diperoleh</p>
                <p class="text-xl font-extrabold mt-1 pm-tabular">{{ $user->badges->count() }}</p>
            </div>
        </section>
    @endif
</div>
@endsection
