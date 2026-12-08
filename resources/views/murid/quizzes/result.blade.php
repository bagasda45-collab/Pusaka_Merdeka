@extends('layouts.app')

@section('title', 'Hasil Kuis: ' . $quiz->title . ' - Pusaka Merdeka')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Hasil Kuis: {{ $quiz->title }}</h1>
            <p class="text-sm text-[var(--pm-muted)] mt-1">Dikumpulkan pada {{ $attempt->submitted_at?->format('d M Y, H:i') }}</p>
        </div>
        <a href="{{ route('murid.quizzes.index') }}" class="pm-focus min-h-[44px] px-4 rounded-lg border border-[var(--pm-border)] text-sm font-semibold inline-flex items-center">Semua Kuis</a>
    </div>

    <div class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] flex flex-wrap items-center justify-between gap-4 pm-tabular">
        <div>
            <p class="text-xs font-semibold uppercase text-[var(--pm-muted)]">Nilai Akademik Anda</p>
            <p class="text-4xl font-bold mt-1 {{ $attempt->score >= $quiz->passing_score ? 'text-[var(--pm-success)]' : 'text-[var(--pm-red)]' }}">{{ $attempt->score }}</p>
        </div>
        <div class="text-sm text-right">
            <p>Jawaban Benar: <strong>{{ $attempt->correct_count }} / {{ $attempt->total_questions }}</strong></p>
            <p class="text-xs text-[var(--pm-muted)] mt-1">Batas Lulus: {{ $quiz->passing_score }}</p>
        </div>
    </div>

    <div class="space-y-4">
        @foreach ($attempt->answers as $index => $answer)
            <div class="p-5 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-2">
                <div class="flex items-start justify-between gap-3">
                    <p class="font-semibold text-sm">{{ $index + 1 }}. {{ $answer->question->question_text }}</p>
                    <span class="text-xs font-bold shrink-0 {{ $answer->is_correct ? 'text-[var(--pm-success)]' : 'text-[var(--pm-red)]' }}">
                        {{ $answer->is_correct ? 'Benar' : 'Salah' }}
                    </span>
                </div>
                <p class="text-xs text-[var(--pm-muted)]">Jawaban Anda: <strong>{{ $answer->option?->option_text ?? 'Tidak dijawab' }}</strong></p>
                @if ($answer->question->explanation)
                    <p class="text-xs p-2.5 rounded bg-[var(--pm-surface-alt)] text-[var(--pm-muted)]">Pembahasan: {{ $answer->question->explanation }}</p>
                @endif
            </div>
        @endforeach
    </div>
</div>
@endsection
