@extends('layouts.app')

@section('title', 'Monitoring Pancasila Quest - Pusaka Merdeka')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-8">
    <div>
        <a href="{{ route('guru.games.index') }}" class="pm-focus text-xs font-semibold text-[var(--pm-maroon)] hover:underline">&larr; Kembali ke Game Kelas</a>
        <h1 class="text-2xl sm:text-3xl font-bold tracking-tight mt-1">Monitoring Pancasila Quest: Nusantara Adventure</h1>
        <p class="text-sm text-[var(--pm-muted)] mt-1">Pantau progres eksplorasi, perolehan relik, penyelesaian puzzle, dan hasil Boss Battle murid di kelas Anda.</p>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="p-5 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)]">
            <p class="text-xs font-semibold text-[var(--pm-muted)]">Total Murid Kelas</p>
            <p class="text-2xl font-extrabold mt-1 pm-tabular">{{ $summary['total_students'] }}</p>
        </div>
        <div class="p-5 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)]">
            <p class="text-xs font-semibold text-[var(--pm-muted)]">Sudah Bermain</p>
            <p class="text-2xl font-extrabold text-[var(--pm-maroon)] mt-1 pm-tabular">{{ $summary['active_players'] }}</p>
        </div>
        <div class="p-5 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)]">
            <p class="text-xs font-semibold text-[var(--pm-muted)]">Menang Boss Battle</p>
            <p class="text-2xl font-extrabold text-[var(--pm-success)] mt-1 pm-tabular">{{ $summary['boss_defeated'] }}</p>
        </div>
        <div class="p-5 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)]">
            <p class="text-xs font-semibold text-[var(--pm-muted)]">Rata-rata Skor</p>
            <p class="text-2xl font-extrabold mt-1 pm-tabular">{{ $summary['avg_score'] }}</p>
        </div>
    </div>

    @forelse ($classes as $class)
        <section class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-4">
            <h2 class="text-lg font-bold">Kelas {{ $class->name }} ({{ $class->students->count() }} Murid)</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-[var(--pm-border)] bg-[var(--pm-surface-alt)] text-xs uppercase text-[var(--pm-muted)]">
                        <tr>
                            <th class="px-4 py-3">Nama Murid</th>
                            <th class="px-4 py-3">Wilayah Terakhir</th>
                            <th class="px-4 py-3 text-right">Relik</th>
                            <th class="px-4 py-3 text-right">Puzzle</th>
                            <th class="px-4 py-3 text-right">Skor</th>
                            <th class="px-4 py-3">Boss NKRI</th>
                            <th class="px-4 py-3 text-right">Lencana</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--pm-border)] pm-tabular">
                        @forelse ($class->students as $student)
                            @php
                                $prog = $progressRows->get($student->id);
                                $relics = $relicCounts->get($student->id, 0);
                            @endphp
                            <tr>
                                <td class="px-4 py-3 font-semibold">{{ $student->name }}</td>
                                <td class="px-4 py-3 text-[var(--pm-muted)]">{{ $prog?->current_area_slug ?? 'Belum mulai' }}</td>
                                <td class="px-4 py-3 text-right font-bold">{{ $relics }}/3</td>
                                <td class="px-4 py-3 text-right">{{ count($prog?->completed_puzzles ?? []) }}/5</td>
                                <td class="px-4 py-3 text-right font-bold text-[var(--pm-maroon)]">{{ $prog?->quest_score ?? 0 }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-0.5 rounded text-xs font-semibold {{ $prog?->boss_defeated ? 'bg-[var(--pm-success-soft)] text-[var(--pm-success)]' : 'bg-[var(--pm-surface-alt)] text-[var(--pm-muted)]' }}">
                                        {{ $prog?->boss_defeated ? 'Selesai' : 'Belum' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right">{{ $achievementCounts->get($student->id, 0) }}/6</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-6 text-center text-[var(--pm-muted)]">Belum ada murid terdaftar di kelas ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    @empty
        <div class="p-8 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] text-center text-sm text-[var(--pm-muted)]">
            Anda belum memiliki kelas yang ditugaskan.
        </div>
    @endforelse
</div>
@endsection
