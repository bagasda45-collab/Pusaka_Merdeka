@extends('layouts.app')

@section('title', $assignment->title . ' - Pusaka Merdeka')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div class="flex items-center justify-between gap-4">
        <a href="{{ route('murid.assignments.index') }}" class="pm-focus min-h-[44px] px-4 rounded-lg border border-[var(--pm-border)] text-sm font-semibold inline-flex items-center">Kembali ke Daftar Tugas</a>
        @if ($submission?->status === 'graded')
            <span class="text-xs font-bold px-3 py-1.5 rounded-lg bg-[var(--pm-success-soft)] text-[var(--pm-success)] pm-tabular">Nilai: {{ $submission->score }}</span>
        @endif
    </div>

    @if (session('success'))
        <div role="status" class="p-4 rounded-xl border border-[var(--pm-success)] bg-[var(--pm-success-soft)] text-sm font-medium text-[var(--pm-success)]">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div role="alert" class="p-4 rounded-xl border border-[var(--pm-red)] bg-red-50 dark:bg-red-950/30 text-sm text-[var(--pm-red)]">{{ $errors->first() }}</div>
    @endif

    <article class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-4">
        <h1 class="text-2xl font-bold tracking-tight">{{ $assignment->title }}</h1>
        <p class="text-xs text-[var(--pm-muted)]">
            Guru: {{ $assignment->author?->name }}
            @if ($assignment->due_at)
                | Tenggat: {{ $assignment->due_at->format('d M Y, H:i') }}
            @endif
        </p>
        <div class="text-sm leading-relaxed pt-2 border-t border-[var(--pm-border)]">
            {!! nl2br(e($assignment->description)) !!}
        </div>
        @if ($assignment->attachment_path)
            <div class="pt-2">
                <a href="{{ route('media.assignments.show', $assignment) }}" target="_blank" class="pm-focus text-sm font-semibold text-[var(--pm-sky)] hover:underline">
                    Unduh Lampiran Tugas: {{ $assignment->attachment_name }}
                </a>
            </div>
        @endif
    </article>

    @if ($submission?->status === 'graded')
        <section class="p-6 rounded-xl border border-[var(--pm-success)] bg-[var(--pm-surface)] space-y-2">
            <h2 class="text-base font-bold">Penilaian Guru</h2>
            <p class="text-sm">Nilai Akademik: <strong class="pm-tabular">{{ $submission->score }} / 100</strong></p>
            @if ($submission->feedback)
                <p class="text-sm text-[var(--pm-muted)]">Feedback: {{ $submission->feedback }}</p>
            @endif
        </section>
    @endif

    <form method="POST" action="{{ route('murid.assignments.submit', $assignment) }}" enctype="multipart/form-data" class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-4">
        @csrf
        <h2 class="text-lg font-bold">{{ $submission ? 'Perbarui Pengumpulan Tugas' : 'Kumpulkan Tugas' }}</h2>

        <div>
            <label for="submission_text" class="block text-sm font-semibold mb-1.5">Jawaban Tertulis</label>
            <textarea id="submission_text" name="submission_text" rows="5" placeholder="Tulis jawaban atau ringkasan tugas Anda di sini..." class="pm-focus w-full p-3.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm">{{ old('submission_text', $submission?->submission_text) }}</textarea>
        </div>

        <div>
            <label for="file" class="block text-sm font-semibold mb-1.5">Unggah File Tugas (Opsional)</label>
            <input id="file" name="file" type="file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" class="pm-focus block w-full text-sm text-[var(--pm-muted)] file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border file:border-[var(--pm-border)] file:text-xs file:font-semibold" />
            @if ($submission?->file_name)
                <p class="text-xs text-[var(--pm-muted)] mt-1">File saat ini: {{ $submission->file_name }}</p>
            @endif
        </div>

        <button type="submit" class="pm-focus min-h-[44px] px-5 rounded-lg bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white text-sm font-semibold">
            {{ $submission ? 'Perbarui Pengumpulan' : 'Kumpulkan Tugas' }}
        </button>
    </form>
</div>
@endsection
