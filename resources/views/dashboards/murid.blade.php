@extends('layouts.app')

@section('title', 'Dashboard Murid - Pusaka Merdeka')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Dashboard Murid</h1>
            <p class="text-sm text-[var(--pm-muted)] mt-1">Selamat datang, {{ auth()->user()->name }}</p>
        </div>
        <span class="text-xs font-bold px-3 py-1.5 rounded-lg bg-[var(--pm-orange-soft)] text-[var(--pm-orange)] self-start sm:self-auto">
            Level {{ $gamification['current_level']?->level_number ?? 1 }}: {{ $gamification['current_level']?->name ?? 'Beginner' }}
        </span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Kiri: Kelas & Progres Akademik -->
        <div class="lg:col-span-8 space-y-6">
            <div class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-lg font-bold">Progres Materi Belajar</h2>
                    <span class="text-sm font-bold pm-tabular">{{ $completedMaterialsCount }} / {{ $publishedMaterialsCount }} Selesai</span>
                </div>
                @php
                    $matPct = $publishedMaterialsCount > 0 ? (int) round(($completedMaterialsCount / $publishedMaterialsCount) * 100) : 0;
                @endphp
                <div class="w-full h-2.5 rounded-full bg-[var(--pm-surface-alt)] overflow-hidden">
                    <div class="h-full bg-[var(--pm-sky)]" style="width: {{ $matPct }}%"></div>
                </div>
                <div class="flex flex-wrap gap-3 pt-1">
                    <a href="{{ route('murid.materials.index') }}" class="pm-focus min-h-[44px] px-4 rounded-lg bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white text-sm font-semibold inline-flex items-center">Buka Materi Belajar</a>
                    <a href="{{ route('murid.quizzes.index') }}" class="pm-focus min-h-[44px] px-4 rounded-lg border border-[var(--pm-border)] text-sm font-semibold inline-flex items-center">Kuis Tersedia</a>
                    <a href="{{ route('murid.assignments.index') }}" class="pm-focus min-h-[44px] px-4 rounded-lg border border-[var(--pm-border)] text-sm font-semibold inline-flex items-center">Daftar Tugas</a>
                </div>
            </div>

            <div class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)]">
                <h2 class="text-lg font-bold">Kelas Anda</h2>
                @if ($classes->isEmpty())
                    <p class="text-sm text-[var(--pm-muted)] mt-3">Anda belum tergabung di kelas mana pun. Hubungi Administrator atau Guru kelas Anda.</p>
                @else
                    <ul class="mt-4 space-y-3">
                        @foreach ($classes as $class)
                            <li class="p-4 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-surface-alt)] flex items-center justify-between gap-4">
                                <div>
                                    <p class="font-semibold text-sm">Kelas {{ $class->name }}</p>
                                    <p class="text-xs text-[var(--pm-muted)]">Tingkat {{ $class->grade_level }}, Tahun Ajaran {{ $class->academic_year }}</p>
                                </div>
                                <span class="text-xs font-semibold text-[var(--pm-sky)]">Aktif</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>

        <!-- Kanan: Status Gamifikasi & Tantangan Harian -->
        <aside class="lg:col-span-4 space-y-6">
            <div class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-4">
                <div class="flex items-baseline justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase text-[var(--pm-muted)]">Total XP</p>
                        <p class="text-3xl font-bold pm-tabular mt-1">{{ $gamification['total_xp'] }} XP</p>
                    </div>
                    <div class="text-right">
                        <p class="text-lg font-bold text-[var(--pm-orange)] pm-tabular">{{ $gamification['coins'] }} Koin</p>
                        <p class="text-xs text-[var(--pm-muted)] pm-tabular">{{ $earnedBadgesCount }} Badge</p>
                    </div>
                </div>
                <div class="w-full h-2 rounded-full bg-[var(--pm-surface-alt)] overflow-hidden">
                    <div class="h-full bg-[var(--pm-orange)]" style="width: {{ $gamification['progress_percent'] }}%"></div>
                </div>
                <div class="flex gap-2 pt-2 border-t border-[var(--pm-border)]">
                    <a href="{{ route('murid.achievements') }}" class="pm-focus flex-1 min-h-[40px] px-3 rounded-lg bg-[var(--pm-orange-soft)] text-[var(--pm-orange)] text-xs font-bold inline-flex items-center justify-center">Pencapaian</a>
                    <a href="{{ route('murid.leaderboard') }}" class="pm-focus flex-1 min-h-[40px] px-3 rounded-lg border border-[var(--pm-border)] text-xs font-semibold inline-flex items-center justify-center">Leaderboard</a>
                </div>
            </div>

            <div class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-3">
                <h2 class="text-base font-bold">Tantangan Aktif</h2>
                @if ($gamification['active_challenges']->isEmpty())
                    <p class="text-xs text-[var(--pm-muted)]">Belum ada tantangan aktif.</p>
                @else
                    <ul class="space-y-2.5 text-sm">
                        @foreach ($gamification['active_challenges']->take(3) as $challenge)
                            <li class="flex items-center justify-between gap-2">
                                <span class="text-xs text-[var(--pm-muted)] truncate">{{ $challenge->template->title }}</span>
                                <span class="text-xs font-bold pm-tabular shrink-0 {{ $challenge->status === 'completed' ? 'text-[var(--pm-success)]' : '' }}">
                                    {{ $challenge->current_count }}/{{ $challenge->target_count }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </aside>
    </div>
</div>
@endsection
