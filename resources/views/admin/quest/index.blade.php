@extends('layouts.app')

@section('title', 'Kelola Pancasila Quest - Pusaka Merdeka')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('admin.games.index') }}" class="pm-focus text-xs font-semibold text-[var(--pm-maroon)] hover:underline">&larr; Kembali ke Manajemen Game</a>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight mt-1">Manajemen Pancasila Quest: Nusantara Adventure</h1>
            <p class="text-sm text-[var(--pm-muted)] mt-1">Kelola wilayah, misi, puzzle edukatif, pencapaian, dan papan skor petualangan 2D.</p>
        </div>
    </div>

    @if (session('success'))
        <div role="status" class="p-4 rounded-xl border border-[var(--pm-success)] bg-[var(--pm-success-soft)] text-sm font-medium text-[var(--pm-success)]">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="p-5 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)]">
            <p class="text-xs font-semibold text-[var(--pm-muted)]">Total Petualang</p>
            <p class="text-2xl font-extrabold mt-1 pm-tabular">{{ $stats['total_players'] }}</p>
        </div>
        <div class="p-5 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)]">
            <p class="text-xs font-semibold text-[var(--pm-muted)]">Gerbang NKRI Terbuka</p>
            <p class="text-2xl font-extrabold text-[var(--pm-maroon)] mt-1 pm-tabular">{{ $stats['gates_unlocked'] }}</p>
        </div>
        <div class="p-5 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)]">
            <p class="text-xs font-semibold text-[var(--pm-muted)]">Boss Dikalahkan</p>
            <p class="text-2xl font-extrabold text-[var(--pm-success)] mt-1 pm-tabular">{{ $stats['boss_victories'] }}</p>
        </div>
        <div class="p-5 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)]">
            <p class="text-xs font-semibold text-[var(--pm-muted)]">Rata-rata Skor Quest</p>
            <p class="text-2xl font-extrabold mt-1 pm-tabular">{{ $stats['avg_score'] }}</p>
        </div>
    </div>

    <section class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-4">
        <h2 class="text-lg font-bold">4 Wilayah Nusantara</h2>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3">
            @foreach ($areas as $area)
                <div class="p-4 rounded-xl bg-[var(--pm-surface-alt)] border border-[var(--pm-border)]">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-bold text-[var(--pm-maroon)]">Area {{ $area->area_order }}</span>
                        <span class="text-[11px] font-semibold px-2 py-0.5 rounded bg-[var(--pm-surface)] border border-[var(--pm-border)] text-[var(--pm-muted)]">{{ $area->biome }}</span>
                    </div>
                    <h3 class="text-sm font-bold mt-1.5">{{ $area->name }}</h3>
                    <p class="text-xs text-[var(--pm-muted)] mt-1 pm-tabular">{{ $area->npcs_count }} NPC | {{ $area->missions_count }} Misi | {{ $area->puzzles_count }} Puzzle</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-4">
        <h2 class="text-lg font-bold">Kelola Misi & Hadiah</h2>
        <div class="space-y-3">
            @foreach ($missions as $mission)
                <form method="POST" action="{{ route('admin.quest.missions.update', $mission) }}" class="p-4 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface-alt)]/60 grid md:grid-cols-12 gap-3 items-end">
                    @csrf
                    @method('PATCH')
                    <div class="md:col-span-3">
                        <label class="block text-xs font-semibold text-[var(--pm-muted)] mb-1">Judul Misi ({{ strtoupper($mission->quest_type) }})</label>
                        <input type="text" name="title" value="{{ $mission->title }}" required class="pm-focus w-full min-h-[40px] rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] px-3 text-sm">
                    </div>
                    <div class="md:col-span-4">
                        <label class="block text-xs font-semibold text-[var(--pm-muted)] mb-1">Objektif</label>
                        <input type="text" name="objective_text" value="{{ $mission->objective_text }}" required class="pm-focus w-full min-h-[40px] rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] px-3 text-sm">
                    </div>
                    <div class="md:col-span-1">
                        <label class="block text-xs font-semibold text-[var(--pm-muted)] mb-1">XP</label>
                        <input type="number" name="xp_reward" value="{{ $mission->xp_reward }}" min="5" max="500" class="pm-focus w-full min-h-[40px] rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] px-2 text-sm pm-tabular">
                    </div>
                    <div class="md:col-span-1">
                        <label class="block text-xs font-semibold text-[var(--pm-muted)] mb-1">Koin</label>
                        <input type="number" name="coin_reward" value="{{ $mission->coin_reward }}" min="0" max="500" class="pm-focus w-full min-h-[40px] rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] px-2 text-sm pm-tabular">
                    </div>
                    <div class="md:col-span-1">
                        <label class="block text-xs font-semibold text-[var(--pm-muted)] mb-1">Skor</label>
                        <input type="number" name="score_reward" value="{{ $mission->score_reward }}" min="10" max="1000" class="pm-focus w-full min-h-[40px] rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] px-2 text-sm pm-tabular">
                    </div>
                    <div class="md:col-span-2 flex items-center justify-between gap-2">
                        <label class="inline-flex items-center gap-1.5 text-xs font-semibold">
                            <input type="checkbox" name="is_active" value="1" @checked($mission->is_active) class="pm-focus w-4 h-4 accent-[var(--pm-maroon)]">
                            Aktif
                        </label>
                        <button type="submit" class="pm-focus min-h-[40px] px-3 rounded-lg bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white text-xs font-semibold">Simpan</button>
                    </div>
                </form>
            @endforeach
        </div>
    </section>

    <div class="grid lg:grid-cols-2 gap-6">
        <section class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-4">
            <h2 class="text-lg font-bold">5 Jenis Puzzle Edukatif</h2>
            <div class="space-y-3">
                @foreach ($puzzles as $puzzle)
                    <form method="POST" action="{{ route('admin.quest.puzzles.update', $puzzle->id) }}" class="p-4 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface-alt)]/50 space-y-2.5">
                        @csrf
                        @method('PATCH')
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-bold uppercase text-[var(--pm-maroon)]">{{ $puzzle->puzzle_type }}</span>
                            <label class="inline-flex items-center gap-1.5 text-xs font-semibold">
                                <input type="checkbox" name="is_active" value="1" @checked($puzzle->is_active) class="pm-focus w-4 h-4 accent-[var(--pm-maroon)]">
                                Aktif
                            </label>
                        </div>
                        <input type="text" name="title" value="{{ $puzzle->title }}" required class="pm-focus w-full min-h-[40px] rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] px-3 text-sm font-semibold">
                        <textarea name="prompt" rows="2" required class="pm-focus w-full rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] p-2.5 text-xs">{{ $puzzle->prompt }}</textarea>
                        <textarea name="explanation" rows="2" required class="pm-focus w-full rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] p-2.5 text-xs">{{ $puzzle->explanation }}</textarea>
                        <div class="flex justify-end">
                            <button type="submit" class="pm-focus min-h-[38px] px-4 rounded-lg bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white text-xs font-semibold">Perbarui Puzzle</button>
                        </div>
                    </form>
                @endforeach
            </div>
        </section>

        <div class="space-y-6">
            <section class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-4">
                <h2 class="text-lg font-bold">Papan Skor Petualang</h2>
                @if ($leaderboard->isEmpty())
                    <p class="text-sm text-[var(--pm-muted)]">Belum ada murid yang memulai Pancasila Quest.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="border-b border-[var(--pm-border)] bg-[var(--pm-surface-alt)] text-xs uppercase text-[var(--pm-muted)]">
                                <tr>
                                    <th class="px-3 py-2.5">Murid</th>
                                    <th class="px-3 py-2.5 text-right">Skor</th>
                                    <th class="px-3 py-2.5 text-right">Misi</th>
                                    <th class="px-3 py-2.5">Boss</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[var(--pm-border)] pm-tabular">
                                @foreach ($leaderboard as $row)
                                    <tr>
                                        <td class="px-3 py-2.5 font-semibold">{{ $row->user?->name ?? '-' }}</td>
                                        <td class="px-3 py-2.5 text-right font-bold text-[var(--pm-maroon)]">{{ $row->quest_score }}</td>
                                        <td class="px-3 py-2.5 text-right">{{ count($row->completed_missions ?? []) }}/6</td>
                                        <td class="px-3 py-2.5">
                                            <span class="px-2 py-0.5 rounded text-xs font-semibold {{ $row->boss_defeated ? 'bg-[var(--pm-success-soft)] text-[var(--pm-success)]' : 'bg-[var(--pm-surface-alt)] text-[var(--pm-muted)]' }}">
                                                {{ $row->boss_defeated ? 'Menang' : 'Proses' }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>

            <section class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-3">
                <h2 class="text-lg font-bold">Statistik Pencapaian</h2>
                <div class="space-y-2">
                    @foreach ($achievements as $ach)
                        <div class="flex items-center justify-between gap-3 p-3 rounded-lg bg-[var(--pm-surface-alt)]/60 border border-[var(--pm-border)]">
                            <div>
                                <p class="text-sm font-bold">{{ $ach->name }}</p>
                                <p class="text-xs text-[var(--pm-muted)]">{{ $ach->description }}</p>
                            </div>
                            <span class="shrink-0 text-xs font-semibold px-2.5 py-1 rounded-lg bg-[var(--pm-surface)] text-[var(--pm-maroon)] border border-[var(--pm-border)] pm-tabular">{{ $ach->users_count }} murid</span>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>
    </div>
</div>
@endsection
