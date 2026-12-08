@extends('layouts.app')

@section('title', 'Kuis Tersedia - Pusaka Merdeka')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div>
        <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Kuis Pendidikan Pancasila</h1>
        <p class="text-sm text-[var(--pm-muted)] mt-1">Kerjakan kuis untuk mengukur pemahaman Anda pada setiap bab (Nilai Akademik).</p>
    </div>

    @if ($quizzes->isEmpty())
        <div class="p-8 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] text-center">
            <h2 class="text-base font-bold">Belum ada kuis yang tersedia</h2>
            <p class="text-sm text-[var(--pm-muted)] mt-1">Guru belum mempublikasikan kuis untuk kelas Anda saat ini.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @foreach ($quizzes as $quiz)
                @php
                    $attempts = $myAttempts->get($quiz->id, collect());
                    $bestScore = $attempts->max('score');
                @endphp
                <article class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] flex flex-col justify-between gap-4">
                    <div class="space-y-2">
                        @if ($quiz->chapter)
                            <span class="text-xs font-semibold px-2.5 py-1 rounded bg-[var(--pm-sky-soft)] text-[var(--pm-sky)]">{{ $quiz->chapter->title }}</span>
                        @endif
                        <h2 class="text-lg font-bold pt-1">{{ $quiz->title }}</h2>
                        <p class="text-xs text-[var(--pm-muted)] pm-tabular">
                            {{ $quiz->questions_count }} Soal | Durasi {{ $quiz->duration_minutes }} Menit | Batas Nilai {{ $quiz->passing_score }}
                        </p>
                    </div>
                    <div class="pt-4 border-t border-[var(--pm-border)] flex items-center justify-between gap-3">
                        <div class="text-xs pm-tabular">
                            @if ($attempts->isNotEmpty())
                                <span class="text-[var(--pm-muted)]">Nilai Terbaik: </span>
                                <strong class="text-[var(--pm-text)]">{{ $bestScore }}</strong>
                            @else
                                <span class="text-[var(--pm-muted)]">Belum dikerjakan</span>
                            @endif
                        </div>
                        <a href="{{ route('murid.quizzes.show', $quiz) }}" class="pm-focus min-h-[40px] px-4 rounded-lg bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white text-xs font-semibold inline-flex items-center">
                            {{ $attempts->isNotEmpty() ? 'Lihat / Kerjakan Lagi' : 'Kerjakan Kuis' }}
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</div>
@endsection
