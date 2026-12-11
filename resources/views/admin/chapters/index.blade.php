@extends('layouts.app')

@section('title', 'Kelola Bab Pembelajaran - Pusaka Merdeka')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Kelola Bab Pembelajaran</h1>
            <p class="text-sm text-[var(--pm-muted)] mt-1">Atur daftar bab, urutan tampil, dan status publikasi materi Pendidikan Pancasila.</p>
        </div>
        <a href="{{ route('admin.chapters.create') }}" class="pm-focus min-h-[44px] px-4 rounded-lg bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white text-sm font-semibold inline-flex items-center justify-center shrink-0">
            Tambah Bab
        </a>
    </div>

    @if (session('success'))
        <div role="status" class="p-4 rounded-xl border border-[var(--pm-success)] bg-[var(--pm-success-soft)] text-sm font-medium text-[var(--pm-success)]">
            {{ session('success') }}
        </div>
    @endif

    @php
        $hasActiveFilter = $filters['q'] !== '' || $filters['status'] !== '' || $filters['sort'] !== 'order_asc';
    @endphp

    <!-- Pencarian, Filter & Sortir -->
    <form method="GET" action="{{ route('admin.chapters.index') }}" class="p-4 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
        <div class="sm:col-span-5">
            <label for="q" class="block text-xs font-semibold text-[var(--pm-muted)] mb-1">Cari Judul atau Deskripsi Bab</label>
            <input id="q" name="q" type="text" value="{{ $filters['q'] }}" placeholder="Ketik kata kunci bab..." class="pm-focus w-full min-h-[44px] px-3.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm" />
        </div>
        <div class="sm:col-span-2">
            <label for="status" class="block text-xs font-semibold text-[var(--pm-muted)] mb-1">Status</label>
            <select id="status" name="status" class="pm-focus w-full min-h-[44px] px-3 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm">
                <option value="">Semua</option>
                <option value="published" @selected($filters['status'] === 'published')>Terbit</option>
                <option value="draft" @selected($filters['status'] === 'draft')>Draft</option>
            </select>
        </div>
        <div class="sm:col-span-3">
            <label for="sort" class="block text-xs font-semibold text-[var(--pm-muted)] mb-1">Urutkan</label>
            <select id="sort" name="sort" class="pm-focus w-full min-h-[44px] px-3 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm">
                <option value="order_asc" @selected($filters['sort'] === 'order_asc')>Urutan Bab (1 → 9)</option>
                <option value="order_desc" @selected($filters['sort'] === 'order_desc')>Urutan Bab (9 → 1)</option>
                <option value="title_asc" @selected($filters['sort'] === 'title_asc')>Judul (A → Z)</option>
                <option value="title_desc" @selected($filters['sort'] === 'title_desc')>Judul (Z → A)</option>
                <option value="materials_desc" @selected($filters['sort'] === 'materials_desc')>Materi Terbanyak</option>
                <option value="latest" @selected($filters['sort'] === 'latest')>Terbaru</option>
            </select>
        </div>
        <div class="sm:col-span-2 flex gap-2">
            <button type="submit" class="pm-focus flex-1 min-h-[44px] px-4 rounded-lg bg-[var(--pm-sky)] text-white text-sm font-semibold">Terapkan</button>
            @if ($hasActiveFilter)
                <a href="{{ route('admin.chapters.index') }}" class="pm-focus min-h-[44px] px-3 rounded-lg border border-[var(--pm-border)] text-sm font-semibold inline-flex items-center">Reset</a>
            @endif
        </div>
    </form>

    <div class="rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] overflow-hidden">
        @if ($chapters->isEmpty())
            <div class="p-8 text-center">
                @if ($hasActiveFilter)
                    <h2 class="text-base font-bold">Tidak ada bab yang cocok</h2>
                    <p class="text-sm text-[var(--pm-muted)] mt-1">Ubah kata kunci pencarian atau reset filter untuk melihat seluruh bab.</p>
                    <div class="mt-4">
                        <a href="{{ route('admin.chapters.index') }}" class="pm-focus min-h-[44px] px-4 rounded-lg border border-[var(--pm-border)] text-sm font-semibold inline-flex items-center">Tampilkan Semua Bab</a>
                    </div>
                @else
                    <h2 class="text-base font-bold">Belum ada bab pembelajaran</h2>
                    <p class="text-sm text-[var(--pm-muted)] mt-1">Tambahkan bab pertama untuk mulai menyusun materi pembelajaran.</p>
                    <div class="mt-4">
                        <a href="{{ route('admin.chapters.create') }}" class="pm-focus min-h-[44px] px-4 rounded-lg bg-[var(--pm-maroon)] text-white text-sm font-semibold inline-flex items-center">Tambah Bab</a>
                    </div>
                @endif
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-[var(--pm-border)] bg-[var(--pm-surface-alt)] text-xs uppercase text-[var(--pm-muted)]">
                        <tr>
                            <th class="px-5 py-3.5">Urutan</th>
                            <th class="px-5 py-3.5">Judul Bab</th>
                            <th class="px-5 py-3.5">Mata Pelajaran</th>
                            <th class="px-5 py-3.5 text-center">Materi</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--pm-border)] pm-tabular">
                        @foreach ($chapters as $chapter)
                            <tr>
                                <td class="px-5 py-3.5 font-bold">{{ $chapter->sort_order }}</td>
                                <td class="px-5 py-3.5 font-semibold">{{ $chapter->title }}</td>
                                <td class="px-5 py-3.5 text-[var(--pm-muted)]">{{ $chapter->subject?->name }}</td>
                                <td class="px-5 py-3.5 text-center">{{ $chapter->materials_count }}</td>
                                <td class="px-5 py-3.5">
                                    @if ($chapter->is_published)
                                        <span class="text-xs font-semibold text-[var(--pm-success)]">Terbit</span>
                                    @else
                                        <span class="text-xs font-semibold text-[var(--pm-muted)]">Draft</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <div class="inline-flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.chapters.edit', $chapter) }}" class="pm-focus min-h-[36px] px-3 rounded-lg border border-[var(--pm-border)] hover:bg-[var(--pm-surface-alt)] text-xs font-semibold inline-flex items-center">Edit</a>
                                        <form method="POST" action="{{ route('admin.chapters.destroy', $chapter) }}" onsubmit="return confirm('Hapus bab {{ $chapter->title }} beserta seluruh materinya?')" class="inline">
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
            @if ($chapters->hasPages())
                <div class="px-5 py-4 border-t border-[var(--pm-border)]">{{ $chapters->links() }}</div>
            @endif
        @endif
    </div>
</div>
@endsection
