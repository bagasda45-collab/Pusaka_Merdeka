@extends('layouts.app')

@section('title', 'Kelola Kuis: ' . $quiz->title . ' - Pusaka Merdeka')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-8">
    <div class="flex items-center justify-between gap-4">
        <h1 class="text-2xl font-bold tracking-tight">Kelola Kuis: {{ $quiz->title }}</h1>
        <a href="{{ route('admin.quizzes.index') }}" class="pm-focus min-h-[44px] px-4 rounded-lg border border-[var(--pm-border)] text-sm font-semibold inline-flex items-center">Kembali</a>
    </div>

    @if (session('success'))
        <div role="status" class="p-4 rounded-xl border border-[var(--pm-success)] bg-[var(--pm-success-soft)] text-sm font-medium text-[var(--pm-success)]">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div role="alert" class="p-4 rounded-xl border border-[var(--pm-red)] bg-red-50 dark:bg-red-950/30 text-sm text-[var(--pm-red)]">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('admin.quizzes.update', $quiz) }}" class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-5">
        @csrf
        @method('PUT')
        @include('partials.quiz-form-fields', ['quiz' => $quiz])
        <button type="submit" class="pm-focus min-h-[44px] px-5 rounded-lg bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white text-sm font-semibold">Simpan Pengaturan Kuis</button>
    </form>

    @include('partials.quiz-questions-manager', ['quiz' => $quiz, 'routePrefix' => 'admin'])
</div>
@endsection
