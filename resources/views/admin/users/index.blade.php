@extends('layouts.app')

@section('title', 'Kelola Pengguna - Pusaka Merdeka')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Kelola Pengguna</h1>
            <p class="text-sm text-[var(--pm-muted)] mt-1">Tambah, ubah, atur role, dan kelola status aktif akun Admin, Guru, serta Murid.</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="pm-focus min-h-[44px] px-4 rounded-lg bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white text-sm font-semibold inline-flex items-center justify-center shrink-0">
            Tambah Pengguna
        </a>
    </div>

    @if (session('success'))
        <div role="status" class="p-4 rounded-xl border border-[var(--pm-success)] bg-[var(--pm-success-soft)] text-sm font-medium text-[var(--pm-success)]">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div role="alert" class="p-4 rounded-xl border border-[var(--pm-red)] bg-red-50 dark:bg-red-950/30 text-sm font-medium text-[var(--pm-red)]">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- Filter & Pencarian -->
    <form method="GET" action="{{ route('admin.users.index') }}" class="p-4 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
        <div class="sm:col-span-5">
            <label for="q" class="block text-xs font-semibold text-[var(--pm-muted)] mb-1">Cari Nama atau Email</label>
            <input id="q" name="q" type="text" value="{{ $filters['q'] }}" placeholder="Ketik nama atau email..." class="pm-focus w-full min-h-[44px] px-3.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm" />
        </div>
        <div class="sm:col-span-3">
            <label for="role_id" class="block text-xs font-semibold text-[var(--pm-muted)] mb-1">Role</label>
            <select id="role_id" name="role_id" class="pm-focus w-full min-h-[44px] px-3 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm">
                <option value="">Semua Role</option>
                @foreach ($roles as $role)
                    <option value="{{ $role->id }}" @selected($filters['role_id'] === $role->id)>{{ $role->label }}</option>
                @endforeach
            </select>
        </div>
        <div class="sm:col-span-2">
            <label for="status" class="block text-xs font-semibold text-[var(--pm-muted)] mb-1">Status</label>
            <select id="status" name="status" class="pm-focus w-full min-h-[44px] px-3 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm">
                <option value="">Semua</option>
                <option value="active" @selected($filters['status'] === 'active')>Aktif</option>
                <option value="inactive" @selected($filters['status'] === 'inactive')>Nonaktif</option>
            </select>
        </div>
        <div class="sm:col-span-2 flex gap-2">
            <button type="submit" class="pm-focus flex-1 min-h-[44px] px-4 rounded-lg bg-[var(--pm-sky)] text-white text-sm font-semibold">Filter</button>
            @if ($filters['q'] || $filters['role_id'] || $filters['status'])
                <a href="{{ route('admin.users.index') }}" class="pm-focus min-h-[44px] px-3 rounded-lg border border-[var(--pm-border)] text-sm font-semibold inline-flex items-center">Reset</a>
            @endif
        </div>
    </form>

    <!-- Daftar Pengguna -->
    <div class="rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] overflow-hidden">
        @if ($users->isEmpty())
            <div class="p-8 text-center">
                <h2 class="text-base font-bold">Tidak ada pengguna yang cocok</h2>
                <p class="text-sm text-[var(--pm-muted)] mt-1">Ubah kata kunci pencarian atau reset filter untuk melihat seluruh akun.</p>
                <div class="mt-4">
                    <a href="{{ route('admin.users.index') }}" class="pm-focus min-h-[44px] px-4 rounded-lg border border-[var(--pm-border)] text-sm font-semibold inline-flex items-center">Tampilkan Semua Pengguna</a>
                </div>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-[var(--pm-border)] bg-[var(--pm-surface-alt)] text-xs uppercase text-[var(--pm-muted)]">
                        <tr>
                            <th class="px-5 py-3.5">Nama</th>
                            <th class="px-5 py-3.5">Email</th>
                            <th class="px-5 py-3.5">Role</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--pm-border)]">
                        @foreach ($users as $user)
                            <tr>
                                <td class="px-5 py-3.5 font-semibold">{{ $user->name }}</td>
                                <td class="px-5 py-3.5 text-[var(--pm-muted)]">{{ $user->email }}</td>
                                <td class="px-5 py-3.5">{{ $user->role?->label ?? 'Belum diatur' }}</td>
                                <td class="px-5 py-3.5">
                                    @if ($user->is_active)
                                        <span class="text-xs font-semibold text-[var(--pm-success)]">Aktif</span>
                                    @else
                                        <span class="text-xs font-semibold text-[var(--pm-red)]">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <div class="inline-flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.users.edit', $user) }}" class="pm-focus min-h-[36px] px-3 rounded-lg border border-[var(--pm-border)] hover:bg-[var(--pm-surface-alt)] text-xs font-semibold inline-flex items-center">Edit</a>

                                        @if ($user->id !== auth()->id())
                                            <form method="POST" action="{{ route('admin.users.toggle-status', $user) }}" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="pm-focus min-h-[36px] px-3 rounded-lg border border-[var(--pm-border)] hover:bg-[var(--pm-surface-alt)] text-xs font-semibold">
                                                    {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                                </button>
                                            </form>

                                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus pengguna {{ $user->name }}?')" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="pm-focus min-h-[36px] px-3 rounded-lg border border-[var(--pm-red)] text-[var(--pm-red)] hover:bg-red-50 dark:hover:bg-red-950/30 text-xs font-semibold">Hapus</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($users->hasPages())
                <div class="px-5 py-4 border-t border-[var(--pm-border)]">
                    {{ $users->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
