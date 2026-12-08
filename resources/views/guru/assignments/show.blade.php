@extends('layouts.app')

@section('title', 'Pengumpulan Tugas: ' . $assignment->title . ' - Pusaka Merdeka')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">{{ $assignment->title }}</h1>
            <p class="text-sm text-[var(--pm-muted)] mt-1">
                Kelas: {{ $assignment->schoolClass?->name ?? 'Semua Kelas' }}
                @if ($assignment->due_at)
                    | Tenggat: {{ $assignment->due_at->format('d M Y, H:i') }}
                @endif
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('guru.assignments.edit', $assignment) }}" class="pm-focus min-h-[44px] px-4 rounded-lg border border-[var(--pm-border)] text-sm font-semibold inline-flex items-center">Edit Tugas</a>
            <a href="{{ route('guru.assignments.index') }}" class="pm-focus min-h-[44px] px-4 rounded-lg border border-[var(--pm-border)] text-sm font-semibold inline-flex items-center">Kembali</a>
        </div>
    </div>

    @if (session('success'))
        <div role="status" class="p-4 rounded-xl border border-[var(--pm-success)] bg-[var(--pm-success-soft)] text-sm font-medium text-[var(--pm-success)]">{{ session('success') }}</div>
    @endif

    <section class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-4">
        <h2 class="text-lg font-bold">Daftar Pengumpulan Murid ({{ $assignment->submissions->count() }})</h2>
        @if ($assignment->submissions->isEmpty())
            <p class="text-sm text-[var(--pm-muted)]">Belum ada murid yang mengumpulkan tugas ini.</p>
        @else
            <div class="space-y-4">
                @foreach ($assignment->submissions as $submission)
                    <div class="p-5 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface-alt)] space-y-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <p class="font-bold text-sm">{{ $submission->student->name }}</p>
                                <p class="text-xs text-[var(--pm-muted)]">Dikumpulkan: {{ $submission->submitted_at->format('d M Y, H:i') }}</p>
                            </div>
                            <span class="text-xs font-semibold px-2.5 py-1 rounded {{ $submission->status === 'graded' ? 'bg-[var(--pm-success-soft)] text-[var(--pm-success)]' : 'bg-[var(--pm-sky-soft)] text-[var(--pm-sky)]' }}">
                                {{ $submission->status === 'graded' ? 'Sudah Dinilai (' . $submission->score . ')' : 'Menunggu Penilaian' }}
                            </span>
                        </div>

                        @if ($submission->submission_text)
                            <p class="text-sm p-3 rounded-lg bg-[var(--pm-surface)] border border-[var(--pm-border)]">{{ $submission->submission_text }}</p>
                        @endif

                        @if ($submission->file_path)
                            <a href="{{ route('media.submissions.show', $submission) }}" target="_blank" class="pm-focus text-xs font-semibold text-[var(--pm-sky)] hover:underline inline-block">
                                Unduh Lampiran: {{ $submission->file_name }}
                            </a>
                        @endif

                        <form method="POST" action="{{ route('guru.assignments.grade', [$assignment, $submission]) }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end pt-2 border-t border-[var(--pm-border)]">
                            @csrf
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-semibold mb-1">Nilai (0-100)</label>
                                <input name="score" type="number" min="0" max="100" value="{{ $submission->score }}" required class="pm-focus w-full min-h-[40px] px-3 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-surface)] text-sm pm-tabular" />
                            </div>
                            <div class="sm:col-span-8">
                                <label class="block text-xs font-semibold mb-1">Feedback Guru</label>
                                <input name="feedback" type="text" value="{{ $submission->feedback }}" placeholder="Tulis umpan balik untuk murid..." class="pm-focus w-full min-h-[40px] px-3 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-surface)] text-sm" />
                            </div>
                            <div class="sm:col-span-2">
                                <button type="submit" class="pm-focus w-full min-h-[40px] px-3 rounded-lg bg-[var(--pm-maroon)] text-white text-xs font-semibold">Simpan Nilai</button>
                            </div>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
</div>
@endsection
