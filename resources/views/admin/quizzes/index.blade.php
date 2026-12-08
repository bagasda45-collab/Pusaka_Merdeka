@extends('layouts.app')

@section('title', 'Bank Soal & Kuis - Pusaka Merdeka')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Bank Soal &amp; Kuis</h1>
            <p class="text-sm text-[var(--pm-muted)] mt-1">Kelola seluruh kuis, pertanyaan, kunci jawaban, dan pantau hasil pengerjaan.</p>
        </div>
        <a href="{{ route('admin.quizzes.create') }}" class="pm-focus min-h-[44px] px-4 rounded-lg bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white text-sm font-semibold inline-flex items-center justify-center shrink-0">Buat Kuis Baru</a>
    </div>

    @if (session('success'))
        <div role="status" class="p-4 rounded-xl border border-[var(--pm-success)] bg-[var(--pm-success-soft)] text-sm font-medium text-[var(--pm-success)]">{{ session('success') }}</div>
    @endif

    <div class="rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] overflow-hidden">
        @if ($quizzes->isEmpty())
            <div class="p-8 text-center">
                <h2 class="text-base font-bold">Belum ada kuis</h2>
                <p class="text-sm text-[var(--pm-muted)] mt-1">Buat kuis pertama dan tambahkan pertanyaan pilihan ganda.</p>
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
                                        <a href="{{ route('admin.quizzes.edit', $quiz) }}" class="pm-focus min-h-[36px] px-3 rounded-lg border border-[var(--pm-border)] text-xs font-semibold inline-flex items-center">Kelola Soal</a>
                                        <form method="POST" action="{{ route('admin.quizzes.destroy', $quiz) }}" onsubmit="return confirm('Hapus kuis {{ $quiz->title }}?')">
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
