@extends('layouts.app')

@section('title', 'Pencapaian & Tantangan - Pusaka Merdeka')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Pencapaian &amp; Tantangan</h1>
            <p class="text-sm text-[var(--pm-muted)] mt-1">Pantau level, perolehan XP, koin virtual, badge, serta misi harian dan mingguan Anda.</p>
        </div>
        <a href="{{ route('murid.leaderboard') }}" class="pm-focus min-h-[44px] px-4 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-surface)] text-sm font-semibold inline-flex items-center">Lihat Leaderboard</a>
    </div>

    <!-- Ringkasan XP, Level, & Koin -->
    <section class="p-6 rounded-2xl border border-[var(--pm-border)] bg-[var(--pm-surface)] grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
        <div class="md:col-span-8 space-y-3">
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-xs font-bold px-2.5 py-1 rounded bg-[var(--pm-orange-soft)] text-[var(--pm-orange)]">
                    Level {{ $summary['current_level']?->level_number ?? 1 }}: {{ $summary['current_level']?->name ?? 'Beginner' }}
                </span>
                @if ($summary['next_level'])
                    <span class="text-xs text-[var(--pm-muted)] pm-tabular">{{ $summary['xp_to_next'] }} XP lagi menuju {{ $summary['next_level']->name }}</span>
                @else
                    <span class="text-xs text-[var(--pm-success)] font-semibold">Level tertinggi tercapai</span>
                @endif
            </div>
            <p class="text-3xl font-bold pm-tabular">{{ $summary['total_xp'] }} XP</p>
            <div class="w-full h-2.5 rounded-full bg-[var(--pm-surface-alt)] overflow-hidden">
                <div class="h-full bg-[var(--pm-orange)]" style="width: {{ $summary['progress_percent'] }}%"></div>
            </div>
        </div>
        <div class="md:col-span-4 md:border-l md:border-[var(--pm-border)] md:pl-6">
            <p class="text-xs font-semibold uppercase text-[var(--pm-muted)]">Saldo Koin Virtual</p>
            <p class="text-3xl font-bold text-[var(--pm-orange)] mt-1 pm-tabular">{{ $summary['coins'] }} Koin</p>
            <p class="text-xs text-[var(--pm-muted)] mt-1">Terpisah dari nilai akademik rapor.</p>
        </div>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Tantangan Harian & Mingguan -->
        <section class="lg:col-span-6 p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-4">
            <h2 class="text-lg font-bold">Tantangan Aktif</h2>
            @if ($summary['active_challenges']->isEmpty())
                <p class="text-sm text-[var(--pm-muted)]">Belum ada tantangan aktif saat ini.</p>
            @else
                <ul class="space-y-3">
                    @foreach ($summary['active_challenges'] as $challenge)
                        @php $pct = (int) round(($challenge->current_count / max(1, $challenge->target_count)) * 100); @endphp
                        <li class="p-4 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface-alt)] space-y-2">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <span class="text-xs font-semibold uppercase text-[var(--pm-sky)]">{{ $challenge->template->period_type === 'daily' ? 'Harian' : 'Mingguan' }}</span>
                                    <p class="font-bold text-sm mt-0.5">{{ $challenge->template->title }}</p>
                                </div>
                                <span class="text-xs font-bold pm-tabular {{ $challenge->status === 'completed' ? 'text-[var(--pm-success)]' : 'text-[var(--pm-orange)]' }}">
                                    {{ $challenge->status === 'completed' ? 'Selesai' : '+' . $challenge->template->xp_reward . ' XP' }}
                                </span>
                            </div>
                            <div class="w-full h-1.5 rounded-full bg-[var(--pm-surface)] overflow-hidden">
                                <div class="h-full {{ $challenge->status === 'completed' ? 'bg-[var(--pm-success)]' : 'bg-[var(--pm-orange)]' }}" style="width: {{ $pct }}%"></div>
                            </div>
                            <p class="text-xs text-[var(--pm-muted)] pm-tabular">Progres: {{ $challenge->current_count }} / {{ $challenge->target_count }}</p>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <!-- Koleksi Badge -->
        <section class="lg:col-span-6 p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-4">
            <h2 class="text-lg font-bold">Koleksi Badge ({{ $ownedBadgeIds->count() }} / {{ $allBadges->count() }})</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                @foreach ($allBadges as $badge)
                    @php $unlocked = $ownedBadgeIds->has($badge->id); @endphp
                    <div class="p-4 rounded-xl border {{ $unlocked ? 'border-[var(--pm-orange)] bg-[var(--pm-orange-soft)]/30' : 'border-[var(--pm-border)] bg-[var(--pm-surface-alt)] opacity-70' }}">
                        <div class="flex items-center justify-between gap-2">
                            <p class="font-bold text-sm">{{ $badge->name }}</p>
                            <span class="text-xs font-semibold {{ $unlocked ? 'text-[var(--pm-success)]' : 'text-[var(--pm-muted)]' }}">
                                {{ $unlocked ? 'Diperoleh' : 'Terkunci' }}
                            </span>
                        </div>
                        <p class="text-xs text-[var(--pm-muted)] mt-1">{{ $badge->description }}</p>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    <!-- Riwayat XP -->
    <section class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-4">
        <h2 class="text-lg font-bold">Riwayat Perolehan XP Terbaru</h2>
        @if ($transactions->isEmpty())
            <p class="text-sm text-[var(--pm-muted)]">Belum ada riwayat XP. Selesaikan materi, kuis, atau tugas untuk mulai mengumpulkan XP.</p>
        @else
            <ul class="divide-y divide-[var(--pm-border)] text-sm pm-tabular">
                @foreach ($transactions as $tx)
                    <li class="py-3 flex items-center justify-between gap-4">
                        <div>
                            <p class="font-medium">{{ $tx->description }}</p>
                            <p class="text-xs text-[var(--pm-muted)]">{{ $tx->created_at->format('d M Y, H:i') }}</p>
                        </div>
                        <span class="font-bold text-[var(--pm-orange)]">+{{ $tx->amount }} XP</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
</div>
@endsection
