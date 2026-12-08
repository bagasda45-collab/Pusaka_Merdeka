@extends('layouts.app')

@section('title', 'Kelola Pancasila Detective (10 Kasus) - Pusaka Merdeka')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-8">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Kelola Pancasila Detective (10 Kasus)</h1>
            <p class="text-sm text-[var(--pm-muted)] mt-1">Atur kesulitan, reward XP/Koin, status aktif setiap kasus, dan pantau leaderboard detektif.</p>
        </div>
        <a href="{{ route('admin.games.index') }}" class="pm-focus min-h-[44px] px-4 rounded-lg border border-[var(--pm-border)] text-sm font-semibold inline-flex items-center">Kembali ke Game</a>
    </div>

    @if (session('success'))
        <div role="status" class="p-4 rounded-xl border border-[var(--pm-success)] bg-[var(--pm-success-soft)] text-sm font-medium text-[var(--pm-success)]">{{ session('success') }}</div>
    @endif

    <div class="space-y-4">
        @foreach ($cases as $case)
            <form method="POST" action="{{ route('admin.detective.cases.update', $case) }}" class="p-5 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] grid grid-cols-1 lg:grid-cols-12 gap-3 items-end">
                @csrf
                @method('PATCH')
                <div class="lg:col-span-4">
                    <label class="block text-xs font-semibold text-[var(--pm-muted)] mb-1">Level {{ $case->level_number }} ({{ $case->pancasila_value }})</label>
                    <input name="title" type="text" value="{{ $case->title }}" required class="pm-focus w-full min-h-[40px] px-3 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm font-semibold" />
                </div>
                <div class="lg:col-span-2">
                    <label class="block text-xs font-semibold text-[var(--pm-muted)] mb-1">Kesulitan</label>
                    <select name="difficulty" class="pm-focus w-full min-h-[40px] px-2.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm">
                        @foreach (['Mudah', 'Normal', 'Sulit', 'Sangat Sulit'] as $diff)
                            <option value="{{ $diff }}" @selected($case->difficulty === $diff)>{{ $diff }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="lg:col-span-1">
                    <label class="block text-xs font-semibold text-[var(--pm-muted)] mb-1">XP</label>
                    <input name="xp_reward" type="number" min="10" value="{{ $case->xp_reward }}" required class="pm-focus w-full min-h-[40px] px-2.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm pm-tabular" />
                </div>
                <div class="lg:col-span-1">
                    <label class="block text-xs font-semibold text-[var(--pm-muted)] mb-1">Koin</label>
                    <input name="coin_reward" type="number" min="0" value="{{ $case->coin_reward }}" required class="pm-focus w-full min-h-[40px] px-2.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm pm-tabular" />
                </div>
                <div class="lg:col-span-2 text-xs text-[var(--pm-muted)] pm-tabular pb-2">
                    {{ $case->evidence_count }} Bukti | {{ $case->witnesses_count }} Saksi | {{ $case->completed_players_count }} Lulus
                </div>
                <div class="lg:col-span-2 flex items-center justify-end gap-2">
                    <label class="inline-flex items-center gap-1.5 text-xs font-semibold">
                        <input type="checkbox" name="is_active" value="1" @checked($case->is_active) class="pm-focus w-4 h-4 accent-[var(--pm-maroon)]" />
                        <span>Aktif</span>
                    </label>
                    <button type="submit" class="pm-focus min-h-[40px] px-3.5 rounded-lg bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white text-xs font-semibold">Simpan</button>
                </div>
            </form>
        @endforeach
    </div>

    <!-- Leaderboard Detective -->
    <section class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-4">
        <h2 class="text-lg font-bold">Leaderboard Pancasila Detective</h2>
        @if ($leaderboard->isEmpty())
            <p class="text-sm text-[var(--pm-muted)]">Belum ada murid yang menyelesaikan kasus investigasi.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-[var(--pm-border)] bg-[var(--pm-surface-alt)] text-xs uppercase text-[var(--pm-muted)]">
                        <tr>
                            <th class="px-4 py-3">Peringkat</th>
                            <th class="px-4 py-3">Murid</th>
                            <th class="px-4 py-3 text-center">Kasus Selesai</th>
                            <th class="px-4 py-3 text-center">Bintang</th>
                            <th class="px-4 py-3 text-right">Total Skor</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--pm-border)] pm-tabular">
                        @foreach ($leaderboard as $idx => $row)
                            <tr>
                                <td class="px-4 py-3 font-bold">{{ $idx + 1 }}</td>
                                <td class="px-4 py-3 font-semibold">{{ $row->user?->name }}</td>
                                <td class="px-4 py-3 text-center">{{ $row->cases_done }} / 10</td>
                                <td class="px-4 py-3 text-center text-[var(--pm-gold)] font-bold">{{ $row->total_stars }}</td>
                                <td class="px-4 py-3 text-right font-bold">{{ $row->total_score }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</div>
@endsection
