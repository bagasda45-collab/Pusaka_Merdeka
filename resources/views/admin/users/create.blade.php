@extends('layouts.app')

@section('title', 'Tambah Pengguna - Pusaka Merdeka')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div class="flex items-center justify-between gap-4">
        <h1 class="text-2xl font-bold tracking-tight">Tambah Pengguna Baru</h1>
        <a href="{{ route('admin.users.index') }}" class="pm-focus min-h-[44px] px-4 rounded-lg border border-[var(--pm-border)] text-sm font-semibold inline-flex items-center">Kembali</a>
    </div>

    @if ($errors->any())
        <div role="alert" class="p-4 rounded-xl border border-[var(--pm-red)] bg-red-50 dark:bg-red-950/30 text-sm text-[var(--pm-red)] space-y-1">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('admin.users.store') }}" class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-5">
        @csrf

        <div>
            <label for="name" class="block text-sm font-semibold mb-1.5">Nama Lengkap</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required placeholder="Nama lengkap pengguna" class="pm-focus w-full min-h-[44px] px-3.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm" />
        </div>

        <div>
            <label for="email" class="block text-sm font-semibold mb-1.5">Alamat Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required placeholder="email@sekolah.sch.id" class="pm-focus w-full min-h-[44px] px-3.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm" />
        </div>

        <div>
            <label for="role_id" class="block text-sm font-semibold mb-1.5">Role Pengguna</label>
            <select id="role_id" name="role_id" required class="pm-focus w-full min-h-[44px] px-3.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm">
                <option value="">Pilih role...</option>
                @foreach ($roles as $role)
                    <option value="{{ $role->id }}" @selected((int) old('role_id') === $role->id)>{{ $role->label }}</option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="password" class="block text-sm font-semibold mb-1.5">Kata Sandi</label>
                <input id="password" name="password" type="password" required minlength="8" placeholder="Minimal 8 karakter" class="pm-focus w-full min-h-[44px] px-3.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm" />
            </div>
            <div>
                <label for="password_confirmation" class="block text-sm font-semibold mb-1.5">Konfirmasi Kata Sandi</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" placeholder="Ulangi kata sandi" class="pm-focus w-full min-h-[44px] px-3.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm" />
            </div>
        </div>

        <div class="flex items-center gap-2">
            <input id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', true)) class="pm-focus w-4 h-4 rounded border-[var(--pm-border)] accent-[var(--pm-maroon)]" />
            <label for="is_active" class="text-sm font-medium">Aktifkan akun segera setelah dibuat</label>
        </div>

        <div class="pt-2">
            <button type="submit" class="pm-focus min-h-[44px] px-5 rounded-lg bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white text-sm font-semibold">Simpan Pengguna</button>
        </div>
    </form>
</div>
@endsection
