@extends('layouts.app')

@section('title', 'Kelola Materi Pembelajaran - Pusaka Merdeka')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Kelola Materi Pembelajaran</h1>
            <p class="text-sm text-[var(--pm-muted)] mt-1">Kelola seluruh materi, lampiran, urutan, dan status publikasi.</p>
        </div>
        <a href="{{ route('admin.materials.create') }}" class="pm-focus min-h-[44px] px-4 rounded-lg bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white text-sm font-semibold inline-flex items-center justify-center shrink-0">
            Tambah Materi
        </a>
    </div>

    @if (session('success'))
        <div role="status" class="p-4 rounded-xl border border-[var(--pm-success)] bg-[var(--pm-success-soft)] text-sm font-medium text-[var(--pm-success)]">
            {{ session('success') }}
        </div>
    @endif

    <form method="GET" action="{{ route('admin.materials.index') }}" class="p-4 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
        <div class="sm:col-span-6">
            <label for="chapter_id" class="block text-xs font-semibold text-[var(--pm-muted)] mb-1">Filter Bab</label>
            <select id="chapter_id" name="chapter_id" class="pm-focus w-full min-h-[44px] px-3 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm">
                <option value="">Semua Bab</option>
                @foreach ($chapters as $chapter)
                    <option value="{{ $chapter->id }}" @selected($filters['chapter_id'] === $chapter->id)>{{ $chapter->sort_order }}. {{ $chapter->title }}</option>
                @endforeach
            </select>
        </div>
        <div class="sm:col-span-3">
            <label for="status" class="block text-xs font-semibold text-[var(--pm-muted)] mb-1">Status</label>
            <select id="status" name="status" class="pm-focus w-full min-h-[44px] px-3 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm">
                <option value="">Semua Status</option>
                <option value="published" @selected($filters['status'] === 'published')>Terbit</option>
                <option value="draft" @selected($filters['status'] === 'draft')>Draft</option>
            </select>
        </div>
        <div class="sm:col-span-3 flex gap-2">
            <button type="submit" class="pm-focus flex-1 min-h-[44px] px-4 rounded-lg bg-[var(--pm-sky)] text-white text-sm font-semibold">Filter</button>
            @if ($filters['chapter_id'] || $filters['status'])
                <a href="{{ route('admin.materials.index') }}" class="pm-focus min-h-[44px] px-3 rounded-lg border border-[var(--pm-border)] text-sm font-semibold inline-flex items-center">Reset</a>
            @endif
        </div>
    </form>

    <div class="rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] overflow-hidden">
        @if ($materials->isEmpty())
            <div class="p-8 text-center">
                <h2 class="text-base font-bold">Belum ada materi pembelajaran</h2>
                <p class="text-sm text-[var(--pm-muted)] mt-1">Tambahkan materi pertama ke dalam bab yang tersedia.</p>
                <div class="mt-4">
                    <a href="{{ route('admin.materials.create') }}" class="pm-focus min-h-[44px] px-4 rounded-lg bg-[var(--pm-maroon)] text-white text-sm font-semibold inline-flex items-center">Tambah Materi</a>
                </div>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-[var(--pm-border)] bg-[var(--pm-surface-alt)] text-xs uppercase text-[var(--pm-muted)]">
                        <tr>
                            <th class="px-5 py-3.5">Bab</th>
                            <th class="px-5 py-3.5">Judul Materi</th>
                            <th class="px-5 py-3.5">Pembuat</th>
                            <th class="px-5 py-3.5 text-center">Lampiran</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--pm-border)] pm-tabular">
                        @foreach ($materials as $material)
                            <tr>
                                <td class="px-5 py-3.5 text-[var(--pm-muted)]">{{ $material->chapter?->title }}</td>
                                <td class="px-5 py-3.5 font-semibold">{{ $material->sort_order }}. {{ $material->title }}</td>
                                <td class="px-5 py-3.5 text-[var(--pm-muted)]">{{ $material->author?->name }}</td>
                                <td class="px-5 py-3.5 text-center">{{ $material->attachments_count }}</td>
                                <td class="px-5 py-3.5">
                                    @if ($material->is_published)
                                        <span class="text-xs font-semibold text-[var(--pm-success)]">Terbit</span>
                                    @else
                                        <span class="text-xs font-semibold text-[var(--pm-muted)]">Draft</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <div class="inline-flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.materials.edit', $material) }}" class="pm-focus min-h-[36px] px-3 rounded-lg border border-[var(--pm-border)] hover:bg-[var(--pm-surface-alt)] text-xs font-semibold inline-flex items-center">Edit</a>
                                        <form method="POST" action="{{ route('admin.materials.destroy', $material) }}" onsubmit="return confirm('Hapus materi {{ $material->title }}?')" class="inline">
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
            @if ($materials->hasPages())
                <div class="px-5 py-4 border-t border-[var(--pm-border)]">{{ $materials->links() }}</div>
            @endif
        @endif
    </div>
</div>
@endsection
