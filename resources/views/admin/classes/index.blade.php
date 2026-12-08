@extends('layouts.app')

@section('title', 'Kelola Kelas - Pusaka Merdeka')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Kelola Kelas</h1>
            <p class="text-sm text-[var(--pm-muted)] mt-1">Buat kelas, atur guru pengajar, tambahkan murid, dan pindahkan murid antar kelas.</p>
        </div>
        <a href="{{ route('admin.classes.create') }}" class="pm-focus min-h-[44px] px-4 rounded-lg bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white text-sm font-semibold inline-flex items-center justify-center shrink-0">
            Buat Kelas Baru
        </a>
    </div>

    @if (session('success'))
        <div role="status" class="p-4 rounded-xl border border-[var(--pm-success)] bg-[var(--pm-success-soft)] text-sm font-medium text-[var(--pm-success)]">
            {{ session('success') }}
        </div>
    @endif

    <form method="GET" action="{{ route('admin.classes.index') }}" class="p-4 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
        <div class="sm:col-span-6">
            <label for="q" class="block text-xs font-semibold text-[var(--pm-muted)] mb-1">Cari Kelas</label>
            <input id="q" name="q" type="text" value="{{ $filters['q'] }}" placeholder="Nama kelas, tingkat, atau tahun ajaran..." class="pm-focus w-full min-h-[44px] px-3.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm" />
        </div>
        <div class="sm:col-span-3">
            <label for="status" class="block text-xs font-semibold text-[var(--pm-muted)] mb-1">Status</label>
            <select id="status" name="status" class="pm-focus w-full min-h-[44px] px-3 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm">
                <option value="">Semua Status</option>
                <option value="active" @selected($filters['status'] === 'active')>Aktif</option>
                <option value="inactive" @selected($filters['status'] === 'inactive')>Nonaktif</option>
            </select>
        </div>
        <div class="sm:col-span-3 flex gap-2">
            <button type="submit" class="pm-focus flex-1 min-h-[44px] px-4 rounded-lg bg-[var(--pm-sky)] text-white text-sm font-semibold">Filter</button>
            @if ($filters['q'] || $filters['status'])
                <a href="{{ route('admin.classes.index') }}" class="pm-focus min-h-[44px] px-3 rounded-lg border border-[var(--pm-border)] text-sm font-semibold inline-flex items-center">Reset</a>
            @endif
        </div>
    </form>

    <div class="rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] overflow-hidden">
        @if ($classes->isEmpty())
            <div class="p-8 text-center">
                <h2 class="text-base font-bold">Belum ada data kelas</h2>
                <p class="text-sm text-[var(--pm-muted)] mt-1">Buat kelas pertama untuk mulai menugaskan guru dan mendaftarkan murid.</p>
                <div class="mt-4">
                    <a href="{{ route('admin.classes.create') }}" class="pm-focus min-h-[44px] px-4 rounded-lg bg-[var(--pm-maroon)] text-white text-sm font-semibold inline-flex items-center">Buat Kelas Baru</a>
                </div>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-[var(--pm-border)] bg-[var(--pm-surface-alt)] text-xs uppercase text-[var(--pm-muted)]">
                        <tr>
                            <th class="px-5 py-3.5">Nama Kelas</th>
                            <th class="px-5 py-3.5">Tingkat</th>
                            <th class="px-5 py-3.5">Tahun Ajaran</th>
                            <th class="px-5 py-3.5 text-center">Guru</th>
                            <th class="px-5 py-3.5 text-center">Murid</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--pm-border)] pm-tabular">
                        @foreach ($classes as $class)
                            <tr>
                                <td class="px-5 py-3.5 font-semibold">{{ $class->name }}</td>
                                <td class="px-5 py-3.5 text-[var(--pm-muted)]">{{ $class->grade_level }}</td>
                                <td class="px-5 py-3.5 text-[var(--pm-muted)]">{{ $class->academic_year }}</td>
                                <td class="px-5 py-3.5 text-center">{{ $class->teachers_count }}</td>
                                <td class="px-5 py-3.5 text-center">{{ $class->students_count }}</td>
                                <td class="px-5 py-3.5">
                                    @if ($class->is_active)
                                        <span class="text-xs font-semibold text-[var(--pm-success)]">Aktif</span>
                                    @else
                                        <span class="text-xs font-semibold text-[var(--pm-red)]">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <div class="inline-flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.classes.show', $class) }}" class="pm-focus min-h-[36px] px-3 rounded-lg bg-[var(--pm-sky-soft)] text-[var(--pm-sky)] text-xs font-semibold inline-flex items-center">Anggota</a>
                                        <a href="{{ route('admin.classes.edit', $class) }}" class="pm-focus min-h-[36px] px-3 rounded-lg border border-[var(--pm-border)] hover:bg-[var(--pm-surface-alt)] text-xs font-semibold inline-flex items-center">Edit</a>
                                        <form method="POST" action="{{ route('admin.classes.destroy', $class) }}" onsubmit="return confirm('Hapus kelas {{ $class->name }}?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="pm-focus min-h-[36px] px-3 rounded-lg border border-[var(--pm-red)] text-[var(--pm-red)] hover:bg-red-50 dark:hover:bg-red-950/30 text-xs font-semibold">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($classes->hasPages())
                <div class="px-5 py-4 border-t border-[var(--pm-border)]">
                    {{ $classes->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
