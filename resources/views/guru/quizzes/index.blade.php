@extends('layouts.app')

@section('title', 'Kelola Kuis - Pusaka Merdeka')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Kuis Saya</h1>
            <p class="text-sm text-[var(--pm-muted)] mt-1">Buat kuis, atur durasi dan batas nilai, serta pantau hasil pengerjaan murid.</p>
        </div>
        <a href="{{ route('guru.quizzes.create') }}" class="pm-focus min-h-[44px] px-4 rounded-lg bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white text-sm font-semibold inline-flex items-center justify-center shrink-0">Buat Kuis Baru</a>
    </div>

    @if (session('success'))
        <div role="status" class="p-4 rounded-xl border border-[var(--pm-success)] bg-[var(--pm-success-soft)] text-sm font-medium text-[var(--pm-success)]">{{ session('success') }}</div>
    @endif

    @php
        $hasActiveFilter = $filters['q'] !== '' || $filters['status'] !== '' || $filters['sort'] !== 'latest';
    @endphp

    <!-- Pencarian, Filter & Sortir -->
    <form method="GET" action="{{ route('guru.quizzes.index') }}" class="p-4 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
        <div class="sm:col-span-5">
            <label for="q" class="block text-xs font-semibold text-[var(--pm-muted)] mb-1">Cari Judul atau Deskripsi Kuis</label>
            <input id="q" name="q" type="text" value="{{ $filters['q'] }}" placeholder="Ketik judul kuis..." class="pm-focus w-full min-h-[44px] px-3.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm" />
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
                <option value="latest" @selected($filters['sort'] === 'latest')>Terbaru</option>
                <option value="oldest" @selected($filters['sort'] === 'oldest')>Terlama</option>
                <option value="title_asc" @selected($filters['sort'] === 'title_asc')>Judul (A → Z)</option>
                <option value="title_desc" @selected($filters['sort'] === 'title_desc')>Judul (Z → A)</option>
                <option value="questions_desc" @selected($filters['sort'] === 'questions_desc')>Soal Terbanyak</option>
                <option value="attempts_desc" @selected($filters['sort'] === 'attempts_desc')>Pengerjaan Terbanyak</option>
            </select>
        </div>
        <div class="sm:col-span-2 flex gap-2">
            <button type="submit" class="pm-focus flex-1 min-h-[44px] px-4 rounded-lg bg-[var(--pm-sky)] text-white text-sm font-semibold">Terapkan</button>
            @if ($hasActiveFilter)
                <a href="{{ route('guru.quizzes.index') }}" class="pm-focus min-h-[44px] px-3 rounded-lg border border-[var(--pm-border)] text-sm font-semibold inline-flex items-center">Reset</a>
            @endif
        </div>
    </form>

    <div class="rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] overflow-hidden">
        @if ($quizzes->isEmpty())
            <div class="p-8 text-center">
                @if ($hasActiveFilter)
                    <h2 class="text-base font-bold">Tidak ada kuis yang cocok</h2>
                    <p class="text-sm text-[var(--pm-muted)] mt-1">Ubah kata kunci pencarian atau reset filter untuk melihat seluruh kuis Anda.</p>
                    <div class="mt-4">
                        <a href="{{ route('guru.quizzes.index') }}" class="pm-focus min-h-[44px] px-4 rounded-lg border border-[var(--pm-border)] text-sm font-semibold inline-flex items-center">Tampilkan Semua Kuis</a>
                    </div>
                @else
                    <h2 class="text-base font-bold">Anda belum membuat kuis</h2>
                    <p class="text-sm text-[var(--pm-muted)] mt-1">Buat kuis pertama untuk mengevaluasi pemahaman murid di kelas Anda.</p>
                @endif
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-[var(--pm-border)] bg-[var(--pm-surface-alt)] text-xs uppercase text-[var(--pm-muted)]">
                        <tr>
                            <th class="px-5 py-3.5">Judul Kuis</th>
                            <th class="px-5 py-3.5">Kelas</th>
                            <th class="px-5 py-3.5 text-center">Soal</th>
                            <th class="px-5 py-3.5 text-center">Pengerjaan</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--pm-border)] pm-tabular">
                        @foreach ($quizzes as $quiz)
                            <tr>
                                <td class="px-5 py-3.5 font-semibold">{{ $quiz->title }}</td>
                                <td class="px-5 py-3.5 text-[var(--pm-muted)]">{{ $quiz->schoolClass?->name ?? 'Semua Kelas' }}</td>
                                <td class="px-5 py-3.5 text-center">{{ $quiz->questions_count }}</td>
                                <td class="px-5 py-3.5 text-center">{{ $quiz->attempts_count }}</td>
                                <td class="px-5 py-3.5">
                                    <span class="text-xs font-semibold {{ $quiz->is_published ? 'text-[var(--pm-success)]' : 'text-[var(--pm-muted)]' }}">{{ $quiz->is_published ? 'Terbit' : 'Draft' }}</span>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('guru.quizzes.edit', $quiz) }}" class="pm-focus min-h-[36px] px-3 rounded-lg border border-[var(--pm-border)] text-xs font-semibold inline-flex items-center">Kelola Soal</a>
                                        <form method="POST" action="{{ route('guru.quizzes.destroy', $quiz) }}" onsubmit="return confirm('Hapus kuis {{ $quiz->title }}?')">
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
            @if ($quizzes->hasPages())
                <div class="px-5 py-4 border-t border-[var(--pm-border)]">{{ $quizzes->links() }}</div>
            @endif
        @endif
    </div>
</div>
@endsection
