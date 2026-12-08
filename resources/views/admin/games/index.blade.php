@extends('layouts.app')

@section('title', 'Kelola Game Edukatif - Pusaka Merdeka')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Kelola Game Edukatif</h1>
            <p class="text-sm text-[var(--pm-muted)] mt-1">Atur status aktif global, tingkat kesulitan, reward XP/Koin, dan pantau statistik permainan seluruh murid.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <a href="{{ route('admin.word-puzzle.index') }}" class="pm-focus min-h-[42px] px-4 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-surface)] hover:bg-[var(--pm-surface-alt)] text-xs font-semibold inline-flex items-center">
                Bank Kata (10 Level)
            </a>
            <a href="{{ route('admin.detective.index') }}" class="pm-focus min-h-[42px] px-4 rounded-lg bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white text-xs font-semibold inline-flex items-center">
                Kelola 10 Kasus Detective
            </a>
            <a href="{{ route('admin.quest.index') }}" class="pm-focus min-h-[42px] px-4 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-surface)] hover:bg-[var(--pm-surface-alt)] text-xs font-semibold inline-flex items-center">
                Kelola Pancasila Quest
            </a>
        </div>
    </div>

    @if (session('success'))
        <div role="status" class="p-4 rounded-xl border border-[var(--pm-success)] bg-[var(--pm-success-soft)] text-sm font-medium text-[var(--pm-success)]">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @foreach ($games as $game)
            <form method="POST" action="{{ route('admin.games.update', $game) }}" class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-4">
                @csrf
                @method('PATCH')
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-bold">{{ $game->name }}</h2>
                        <p class="text-xs text-[var(--pm-muted)] pm-tabular mt-0.5">{{ $game->sessions_count }} sesi dimainkan | {{ $game->wins_count }} kemenangan</p>
                    </div>
                    <label class="inline-flex items-center gap-2 text-xs font-semibold">
                        <input type="checkbox" name="is_active" value="1" @checked($game->is_active) class="pm-focus w-4 h-4 accent-[var(--pm-maroon)]" />
                        <span>Aktif</span>
                    </label>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-semibold mb-1">Kesulitan</label>
                        <select name="difficulty" class="pm-focus w-full min-h-[40px] px-2.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm">
                            <option value="mudah" @selected($game->difficulty === 'mudah')>Mudah</option>
                            <option value="sedang" @selected($game->difficulty === 'sedang')>Sedang</option>
                            <option value="sulit" @selected($game->difficulty === 'sulit')>Sulit</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Reward XP</label>
                        <input name="xp_reward" type="number" min="0" value="{{ $game->xp_reward }}" required class="pm-focus w-full min-h-[40px] px-3 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm pm-tabular" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Reward Koin</label>
                        <input name="coin_reward" type="number" min="0" value="{{ $game->coin_reward }}" required class="pm-focus w-full min-h-[40px] px-3 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm pm-tabular" />
                    </div>
                </div>

                <button type="submit" class="pm-focus min-h-[40px] px-4 rounded-lg bg-[var(--pm-maroon)] text-white text-xs font-semibold">Simpan Konfigurasi</button>
            </form>
        @endforeach
    </div>

    <section class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-4">
        <h2 class="text-lg font-bold">Sesi Permainan Terbaru Seluruh Murid</h2>
        @if ($recentSessions->isEmpty())
            <p class="text-sm text-[var(--pm-muted)]">Belum ada aktivitas permainan yang tercatat.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-[var(--pm-border)] bg-[var(--pm-surface-alt)] text-xs uppercase text-[var(--pm-muted)]">
                        <tr>
                            <th class="px-4 py-3">Murid</th>
                            <th class="px-4 py-3">Game</th>
                            <th class="px-4 py-3">Mode</th>
                            <th class="px-4 py-3 text-right">Skor</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--pm-border)] pm-tabular">
                        @foreach ($recentSessions as $session)
                            <tr>
                                <td class="px-4 py-3 font-semibold">{{ $session->user?->name }}</td>
                                <td class="px-4 py-3">{{ $session->game?->name }}</td>
                                <td class="px-4 py-3 text-[var(--pm-muted)]">{{ $session->mode }}</td>
                                <td class="px-4 py-3 text-right font-bold">{{ $session->score }}/{{ $session->max_score }}</td>
                                <td class="px-4 py-3 text-xs font-semibold {{ $session->is_won ? 'text-[var(--pm-success)]' : 'text-[var(--pm-muted)]' }}">{{ $session->is_won ? 'Menang' : 'Selesai' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</div>
@endsection
