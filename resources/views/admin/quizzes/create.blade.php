@extends('layouts.app')

@section('title', 'Buat Kuis - Pusaka Merdeka')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div class="flex items-center justify-between gap-4">
        <h1 class="text-2xl font-bold tracking-tight">Buat Kuis Baru</h1>
        <a href="{{ route('admin.quizzes.index') }}" class="pm-focus min-h-[44px] px-4 rounded-lg border border-[var(--pm-border)] text-sm font-semibold inline-flex items-center">Kembali</a>
    </div>

    @if ($errors->any())
        <div role="alert" class="p-4 rounded-xl border border-[var(--pm-red)] bg-red-50 dark:bg-red-950/30 text-sm text-[var(--pm-red)]">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('admin.quizzes.store') }}" class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-5">
        @csrf
        @include('partials.quiz-form-fields', ['quiz' => null])
        <button type="submit" class="pm-focus min-h-[44px] px-5 rounded-lg bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white text-sm font-semibold">Simpan &amp; Tambah Pertanyaan</button>
    </form>
</div>
@endsection
