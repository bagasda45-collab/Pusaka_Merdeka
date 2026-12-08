@extends('layouts.app')

@section('title', 'Kelola Tugas - Pusaka Merdeka')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Kelola Tugas</h1>
            <p class="text-sm text-[var(--pm-muted)] mt-1">Buat tugas, periksa pengumpulan murid, dan berikan nilai serta feedback.</p>
        </div>
        <a href="{{ route('guru.assignments.create') }}" class="pm-focus min-h-[44px] px-4 rounded-lg bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white text-sm font-semibold inline-flex items-center justify-center shrink-0">Buat Tugas Baru</a>
    </div>

    @if (session('success'))
        <div role="status" class="p-4 rounded-xl border border-[var(--pm-success)] bg-[var(--pm-success-soft)] text-sm font-medium text-[var(--pm-success)]">{{ session('success') }}</div>
    @endif

    <div class="rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] overflow-hidden">
        @if ($assignments->isEmpty())
            <div class="p-8 text-center">
                <h2 class="text-base font-bold">Anda belum membuat tugas</h2>
                <p class="text-sm text-[var(--pm-muted)] mt-1">Buat tugas pertama untuk melatih penerapan nilai Pancasila di kelas.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-[var(--pm-border)] bg-[var(--pm-surface-alt)] text-xs uppercase text-[var(--pm-muted)]">
                        <tr>
                            <th class="px-5 py-3.5">Judul Tugas</th>
                            <th class="px-5 py-3.5">Kelas</th>
                            <th class="px-5 py-3.5">Tenggat</th>
                            <th class="px-5 py-3.5 text-center">Pengumpulan</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--pm-border)] pm-tabular">
                        @foreach ($assignments as $assignment)
                            <tr>
                                <td class="px-5 py-3.5 font-semibold">{{ $assignment->title }}</td>
                                <td class="px-5 py-3.5 text-[var(--pm-muted)]">{{ $assignment->schoolClass?->name ?? 'Semua Kelas' }}</td>
                                <td class="px-5 py-3.5 text-[var(--pm-muted)]">{{ $assignment->due_at?->format('d M Y, H:i') ?? 'Tanpa tenggat' }}</td>
                                <td class="px-5 py-3.5 text-center">{{ $assignment->submissions_count }}</td>
                                <td class="px-5 py-3.5">
                                    <span class="text-xs font-semibold {{ $assignment->is_published ? 'text-[var(--pm-success)]' : 'text-[var(--pm-muted)]' }}">{{ $assignment->is_published ? 'Terbit' : 'Draft' }}</span>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('guru.assignments.show', $assignment) }}" class="pm-focus min-h-[36px] px-3 rounded-lg bg-[var(--pm-sky-soft)] text-[var(--pm-sky)] text-xs font-semibold inline-flex items-center">Periksa</a>
                                        <a href="{{ route('guru.assignments.edit', $assignment) }}" class="pm-focus min-h-[36px] px-3 rounded-lg border border-[var(--pm-border)] text-xs font-semibold inline-flex items-center">Edit</a>
                                        <form method="POST" action="{{ route('guru.assignments.destroy', $assignment) }}" onsubmit="return confirm('Hapus tugas {{ $assignment->title }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="pm-focus min-h-[36px] px-3 rounded-lg border border-[var(--pm-red)] text-[var(--pm-red)] text-xs font-semibold">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($assignments->hasPages())
                <div class="px-5 py-4 border-t border-[var(--pm-border)]">{{ $assignments->links() }}</div>
            @endif
        @endif
    </div>
</div>
@endsection
