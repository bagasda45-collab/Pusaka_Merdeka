@extends('layouts.app')

@section('title', 'Game Edukatif - Pusaka Merdeka')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-8">
    <div>
        <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Game Edukatif Pancasila</h1>
        <p class="text-sm text-[var(--pm-muted)] mt-1">Asah pemahaman nilai-nilai Pancasila melalui empat permainan interaktif dan kumpulkan XP serta koin virtual.</p>
    </div>

    @if ($games->isEmpty())
        <div class="p-8 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] text-center">
            <h2 class="text-base font-bold">Belum ada permainan yang aktif</h2>
            <p class="text-sm text-[var(--pm-muted)] mt-1">Administrator sedang menonaktifkan permainan untuk sementara waktu.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @foreach ($games as $game)
                @php
                    $isComingSoon = in_array($game->slug, ['pancasila-detective', 'pancasila-quest'], true);
                    $stat = $statsByGame->get($game->id, ['plays' => 0, 'wins' => 0, 'best_score' => 0]);
                @endphp
                <article class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] flex flex-col justify-between gap-5 {{ $isComingSoon ? 'opacity-85' : '' }}">
                    <div class="space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-semibold px-2.5 py-1 rounded bg-[var(--pm-sky-soft)] text-[var(--pm-sky)]">{{ $game->category }}</span>
                            @if ($isComingSoon)
                                <span class="text-xs font-bold px-2.5 py-1 rounded bg-[var(--pm-orange-soft)] text-[var(--pm-orange)]">Coming Soon</span>
                            @else
                                <span class="text-xs font-bold text-[var(--pm-orange)] pm-tabular">+{{ $game->xp_reward }} XP / +{{ $game->coin_reward }} Koin</span>
                            @endif
                        </div>
                        <h2 class="text-xl font-bold pt-1">{{ $game->name }}</h2>
                        <p class="text-sm text-[var(--pm-muted)] leading-relaxed">{{ $game->description }}</p>
                    </div>

                    <div class="pt-4 border-t border-[var(--pm-border)] flex flex-wrap items-center justify-between gap-3">
                        @if ($isComingSoon)
                            <div class="text-xs text-[var(--pm-muted)]">
                                Sedang dalam tahap pengembangan
                            </div>
                            <span class="min-h-[42px] px-4 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-surface-alt)] text-[var(--pm-muted)] text-xs font-semibold inline-flex items-center cursor-not-allowed select-none">
                                Segera Hadir
                            </span>
                        @else
                            <div class="text-xs text-[var(--pm-muted)] pm-tabular">
                                Dimainkan: <strong class="text-[var(--pm-text)]">{{ $stat['plays'] }}x</strong>
                                | Menang: <strong class="text-[var(--pm-success)]">{{ $stat['wins'] }}x</strong>
                                | Skor Terbaik: <strong class="text-[var(--pm-text)]">{{ $stat['best_score'] }}</strong>
                            </div>
                            <a href="{{ route('murid.games.play', $game) }}" class="pm-focus min-h-[42px] px-4 rounded-lg bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white text-xs font-semibold inline-flex items-center">
                                Mainkan
                            </a>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    @endif

    <!-- Riwayat Permainan Terbaru -->
    <section class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-4">
        <h2 class="text-lg font-bold">Riwayat Permainan Terbaru</h2>
        @if ($recentSessions->isEmpty())
            <p class="text-sm text-[var(--pm-muted)]">Anda belum memainkan game apa pun. Pilih salah satu permainan di atas untuk memulai.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-[var(--pm-border)] bg-[var(--pm-surface-alt)] text-xs uppercase text-[var(--pm-muted)]">
                        <tr>
                            <th class="px-4 py-3">Permainan</th>
                            <th class="px-4 py-3">Mode</th>
                            <th class="px-4 py-3 text-right">Skor</th>
                            <th class="px-4 py-3">Hasil</th>
                            <th class="px-4 py-3 text-right">Waktu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--pm-border)] pm-tabular">
                        @foreach ($recentSessions as $session)
                            <tr>
                                <td class="px-4 py-3 font-semibold">{{ $session->game?->name }}</td>
                                <td class="px-4 py-3 text-[var(--pm-muted)]">{{ $session->mode ?? 'Standar' }}</td>
                                <td class="px-4 py-3 text-right font-bold">{{ $session->score }} / {{ $session->max_score }}</td>
                                <td class="px-4 py-3">
                                    <span class="text-xs font-semibold {{ $session->is_won ? 'text-[var(--pm-success)]' : 'text-[var(--pm-muted)]' }}">
                                        {{ $session->is_won ? 'Menang' : 'Selesai' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right text-xs text-[var(--pm-muted)]">{{ $session->played_at?->format('d M Y, H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</div>
@endsection
