@extends('layouts.app')

@section('title', 'Daftar Tugas - Pusaka Merdeka')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div>
        <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Tugas Pembelajaran</h1>
        <p class="text-sm text-[var(--pm-muted)] mt-1">Baca instruksi, kumpulkan hasil pekerjaan, dan lihat nilai serta feedback guru.</p>
    </div>

    @if ($assignments->isEmpty())
        <div class="p-8 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] text-center">
            <h2 class="text-base font-bold">Belum ada tugas yang diberikan</h2>
            <p class="text-sm text-[var(--pm-muted)] mt-1">Guru Anda belum mempublikasikan tugas baru saat ini.</p>
        </div>
    @else
        <div class="space-y-4">
            @foreach ($assignments as $assignment)
                @php $submission = $submissions->get($assignment->id); @endphp
                <article class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="space-y-1.5 min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            @if ($assignment->chapter)
                                <span class="text-xs font-semibold text-[var(--pm-sky)]">{{ $assignment->chapter->title }}</span>
                            @endif
                            @if ($assignment->due_at)
                                <span class="text-xs text-[var(--pm-muted)]">Tenggat: {{ $assignment->due_at->format('d M Y, H:i') }}</span>
                            @endif
                        </div>
                        <h2 class="text-lg font-bold">{{ $assignment->title }}</h2>
                    </div>

                    <div class="flex items-center gap-3 shrink-0">
                        @if ($submission?->status === 'graded')
                            <span class="text-xs font-bold px-2.5 py-1 rounded bg-[var(--pm-success-soft)] text-[var(--pm-success)] pm-tabular">Nilai: {{ $submission->score }}</span>
                        @elseif ($submission)
                            <span class="text-xs font-semibold px-2.5 py-1 rounded bg-[var(--pm-sky-soft)] text-[var(--pm-sky)]">Sudah Dikumpulkan</span>
                        @else
                            <span class="text-xs font-semibold text-[var(--pm-muted)]">Belum Dikumpulkan</span>
                        @endif
                        <a href="{{ route('murid.assignments.show', $assignment) }}" class="pm-focus min-h-[40px] px-4 rounded-lg bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white text-xs font-semibold inline-flex items-center">Buka Tugas</a>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</div>
@endsection
