@extends('layouts.app')

@section('title', 'Bank Kata Susun Kata - Pusaka Merdeka')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Bank Kata: Susun Kata Cepat (10 Level)</h1>
            <p class="text-sm text-[var(--pm-muted)] mt-1">Kelola daftar kosakata Pancasila, petunjuk, dan pembahasan di tiap level tanpa mengubah kode.</p>
        </div>
        <a href="{{ route('admin.games.index') }}" class="pm-focus min-h-[44px] px-4 rounded-lg border border-[var(--pm-border)] text-sm font-semibold inline-flex items-center">Kembali ke Game</a>
    </div>

    @if (session('success'))
        <div role="status" class="p-4 rounded-xl border border-[var(--pm-success)] bg-[var(--pm-success-soft)] text-sm font-medium text-[var(--pm-success)]">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div role="alert" class="p-4 rounded-xl border border-[var(--pm-red)] bg-red-50 dark:bg-red-950/30 text-sm text-[var(--pm-red)]">{{ $errors->first() }}</div>
    @endif

    <div class="space-y-5">
        @foreach ($levels as $level)
            <section class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-[var(--pm-border)]">
                    <div class="flex items-center gap-2.5">
                        <span class="w-7 h-7 rounded-lg bg-[var(--pm-maroon)] text-white text-xs font-bold flex items-center justify-center pm-tabular">{{ $level->level_number }}</span>
                        <h2 class="text-lg font-bold">{{ $level->name }}</h2>
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded bg-[var(--pm-sky-soft)] text-[var(--pm-sky)]">{{ $level->difficulty }}</span>
                    </div>
                    <span class="text-xs text-[var(--pm-muted)] pm-tabular">{{ $level->questions->count() }} Kata | Durasi {{ $level->duration_seconds }} detik</span>
                </div>

                <ul class="divide-y divide-[var(--pm-border)]">
                    @foreach ($level->questions as $q)
                        <li class="py-2.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-sm">
                            <div class="min-w-0">
                                <span class="font-bold tracking-wide text-[var(--pm-maroon)]">{{ $q->word }}</span>
                                <span class="text-xs text-[var(--pm-muted)] ml-2">{{ $q->clue }}</span>
                            </div>
                            <form method="POST" action="{{ route('admin.word-puzzle.questions.destroy', $q->id) }}" onsubmit="return confirm('Hapus kata {{ $q->word }}?')" class="shrink-0">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="pm-focus min-h-[32px] px-2.5 rounded border border-[var(--pm-red)] text-[var(--pm-red)] text-xs font-semibold">Hapus</button>
                            </form>
                        </li>
                    @endforeach
                </ul>

                <form method="POST" action="{{ route('admin.word-puzzle.questions.store', $level->id) }}" class="pt-3 border-t border-[var(--pm-border)] grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-end">
                    @csrf
                    <div class="sm:col-span-3">
                        <label class="block text-xs font-semibold mb-1">Kata Baru (A-Z)</label>
                        <input name="word" type="text" required placeholder="Contoh: GOTONGROYONG" class="pm-focus w-full min-h-[38px] px-3 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-xs uppercase" />
                    </div>
                    <div class="sm:col-span-4">
                        <label class="block text-xs font-semibold mb-1">Petunjuk</label>
                        <input name="clue" type="text" required placeholder="Petunjuk nilai Pancasila..." class="pm-focus w-full min-h-[38px] px-3 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-xs" />
                    </div>
                    <div class="sm:col-span-3">
                        <label class="block text-xs font-semibold mb-1">Penjelasan (Opsional)</label>
                        <input name="explanation" type="text" placeholder="Makna nilai Pancasila..." class="pm-focus w-full min-h-[38px] px-3 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-xs" />
                    </div>
                    <div class="sm:col-span-2">
                        <button type="submit" class="pm-focus w-full min-h-[38px] rounded-lg bg-[var(--pm-maroon)] text-white text-xs font-semibold">Tambah Kata</button>
                    </div>
                </form>
            </section>
        @endforeach
    </div>
</div>
@endsection
