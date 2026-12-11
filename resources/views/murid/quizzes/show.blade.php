@extends('layouts.app')

@section('title', $quiz->title . ' - Pusaka Merdeka')
@section('hide_sidebar', true)

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div class="flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">{{ $quiz->title }}</h1>
            <p class="text-sm text-[var(--pm-muted)] mt-1 pm-tabular">{{ $quiz->questions->count() }} Soal | Durasi {{ $quiz->duration_minutes }} Menit | Batas Lulus {{ $quiz->passing_score }}</p>
        </div>
        <a href="{{ route('murid.quizzes.index') }}" class="pm-focus min-h-[44px] px-4 rounded-lg border border-[var(--pm-border)] text-sm font-semibold inline-flex items-center shrink-0">Kembali</a>
    </div>

    @if ($errors->any())
        <div role="alert" class="p-4 rounded-xl border border-[var(--pm-red)] bg-red-50 dark:bg-red-950/30 text-sm text-[var(--pm-red)]">{{ $errors->first() }}</div>
    @endif

    @if ($attempts->isNotEmpty())
        <section class="p-5 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-3">
            <h2 class="text-base font-bold">Riwayat Pengerjaan Anda</h2>
            <ul class="divide-y divide-[var(--pm-border)] text-sm pm-tabular">
                @foreach ($attempts as $attempt)
                    <li class="py-2.5 flex items-center justify-between gap-3">
                        <span class="text-[var(--pm-muted)]">{{ $attempt->submitted_at?->format('d M Y, H:i') }} ({{ $attempt->correct_count }}/{{ $attempt->total_questions }} benar)</span>
                        <div class="flex items-center gap-3">
                            <span class="font-bold {{ $attempt->score >= $quiz->passing_score ? 'text-[var(--pm-success)]' : 'text-[var(--pm-red)]' }}">Nilai: {{ $attempt->score }}</span>
                            <a href="{{ route('murid.quizzes.result', [$quiz, $attempt]) }}" class="pm-focus text-xs font-semibold text-[var(--pm-sky)] hover:underline">Detail</a>
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    @if ($quiz->questions->isEmpty())
        <div class="p-8 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] text-center">
            <p class="text-sm text-[var(--pm-muted)]">Kuis ini belum memiliki pertanyaan.</p>
        </div>
    @else
        <form method="POST" action="{{ route('murid.quizzes.submit', $quiz) }}" class="space-y-5">
            @csrf
            @foreach ($quiz->questions as $index => $question)
                <fieldset class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-3">
                    <legend class="font-bold text-base">{{ $index + 1 }}. {{ $question->question_text }}</legend>
                    <div class="space-y-2 pt-2">
                        @foreach ($question->options as $option)
                            <label class="flex items-center gap-3 p-3 rounded-lg border border-[var(--pm-border)] hover:bg-[var(--pm-surface-alt)] cursor-pointer text-sm">
                                <input type="radio" name="answers[{{ $question->id }}]" value="{{ $option->id }}" required class="pm-focus w-4 h-4 accent-[var(--pm-maroon)]" />
                                <span>{{ $option->option_text }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>
            @endforeach

            <button type="submit" class="pm-focus min-h-[44px] px-6 rounded-lg bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white text-sm font-semibold">
                Kumpulkan Jawaban Kuis
            </button>
        </form>
    @endif
</div>
@endsection
