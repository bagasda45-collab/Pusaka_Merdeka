@extends('layouts.app')

@section('title', 'Pancasila Challenge - Pusaka Merdeka')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">{{ $game->name }}</h1>
            <p class="text-sm text-[var(--pm-muted)] mt-1">Selesaikan misi harian dan mingguan untuk memperoleh bonus XP dan koin eksklusif.</p>
        </div>
        <a href="{{ route('murid.games.index') }}" class="pm-focus min-h-[44px] px-4 rounded-lg border border-[var(--pm-border)] text-sm font-semibold inline-flex items-center">Kembali ke Hub Game</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @forelse ($summary['active_challenges'] as $challenge)
            @php
                $pct = (int) round(($challenge->current_count / max(1, $challenge->target_count)) * 100);
                $actionUrl = match ($challenge->template->action_type) {
                    'material_complete' => route('murid.materials.index'),
                    'quiz_complete', 'quiz_high_score' => route('murid.quizzes.index'),
                    'assignment_submit' => route('murid.assignments.index'),
                    'game_win' => route('murid.games.index'),
                    default => route('murid.dashboard'),
                };
            @endphp
            <article class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] flex flex-col justify-between gap-4">
                <div class="space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-semibold uppercase text-[var(--pm-sky)]">{{ $challenge->template->period_type === 'daily' ? 'Daily Challenge' : 'Weekly Challenge' }}</span>
                        <span class="text-xs font-bold text-[var(--pm-orange)] pm-tabular">+{{ $challenge->template->xp_reward }} XP / +{{ $challenge->template->coin_reward }} Koin</span>
                    </div>
                    <h2 class="text-lg font-bold">{{ $challenge->template->title }}</h2>
                    @if ($challenge->template->description)
                        <p class="text-xs text-[var(--pm-muted)]">{{ $challenge->template->description }}</p>
                    @endif
                </div>

                <div class="space-y-2">
                    <div class="w-full h-2 rounded-full bg-[var(--pm-surface-alt)] overflow-hidden">
                        <div class="h-full {{ $challenge->status === 'completed' ? 'bg-[var(--pm-success)]' : 'bg-[var(--pm-orange)]' }}" style="width: {{ $pct }}%"></div>
                    </div>
                    <div class="flex items-center justify-between text-xs pm-tabular">
                        <span class="text-[var(--pm-muted)]">Progres: {{ $challenge->current_count }} / {{ $challenge->target_count }}</span>
                        @if ($challenge->status === 'completed')
                            <span class="font-bold text-[var(--pm-success)]">Tantangan Selesai</span>
                        @else
                            <a href="{{ $actionUrl }}" class="pm-focus font-semibold text-[var(--pm-maroon)] hover:underline">Kerjakan Misi</a>
                        @endif
                    </div>
                </div>
            </article>
        @empty
            <div class="md:col-span-2 p-8 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] text-center">
                <p class="text-sm text-[var(--pm-muted)]">Belum ada tantangan harian atau mingguan yang aktif saat ini.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
