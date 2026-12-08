@extends('layouts.app')

@section('title', 'Pengaturan Gamifikasi - Pusaka Merdeka')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-8">
    <div>
        <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Pengaturan Gamifikasi</h1>
        <p class="text-sm text-[var(--pm-muted)] mt-1">Atur batas XP tiap level, kelola status badge, dan konfigurasikan tantangan harian maupun mingguan.</p>
    </div>

    @if (session('success'))
        <div role="status" class="p-4 rounded-xl border border-[var(--pm-success)] bg-[var(--pm-success-soft)] text-sm font-medium text-[var(--pm-success)]">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div role="alert" class="p-4 rounded-xl border border-[var(--pm-red)] bg-red-50 dark:bg-red-950/30 text-sm text-[var(--pm-red)]">{{ $errors->first() }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Konfigurasi Level -->
        <section class="lg:col-span-6 p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-4">
            <h2 class="text-lg font-bold">Sistem Level</h2>
            <div class="space-y-3">
                @foreach ($levels as $level)
                    <form method="POST" action="{{ route('admin.gamification.levels.update', $level) }}" class="grid grid-cols-12 gap-2 items-center">
                        @csrf
                        @method('PATCH')
                        <span class="col-span-2 text-xs font-bold text-[var(--pm-muted)] pm-tabular">Lv. {{ $level->level_number }}</span>
                        <input name="name" type="text" value="{{ $level->name }}" required aria-label="Nama level {{ $level->level_number }}" class="pm-focus col-span-5 min-h-[40px] px-3 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm" />
                        <input name="min_xp" type="number" min="0" value="{{ $level->min_xp }}" required aria-label="Minimal XP level {{ $level->level_number }}" class="pm-focus col-span-3 min-h-[40px] px-3 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm pm-tabular" />
                        <button type="submit" class="pm-focus col-span-2 min-h-[40px] rounded-lg border border-[var(--pm-border)] hover:bg-[var(--pm-surface-alt)] text-xs font-semibold">Simpan</button>
                    </form>
                @endforeach
            </div>
        </section>

        <!-- Daftar Badge -->
        <section class="lg:col-span-6 p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-4">
            <h2 class="text-lg font-bold">Badge &amp; Achievement</h2>
            <ul class="divide-y divide-[var(--pm-border)]">
                @foreach ($badges as $badge)
                    <li class="py-3 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="font-semibold text-sm">{{ $badge->name }}</p>
                            <p class="text-xs text-[var(--pm-muted)]">{{ $badge->description }}</p>
                        </div>
                        <form method="POST" action="{{ route('admin.gamification.badges.toggle', $badge) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="pm-focus min-h-[36px] px-3 rounded-lg border border-[var(--pm-border)] text-xs font-semibold {{ $badge->is_active ? 'text-[var(--pm-success)]' : 'text-[var(--pm-muted)]' }}">
                                {{ $badge->is_active ? 'Aktif' : 'Nonaktif' }}
                            </button>
                        </form>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>

    <!-- Daily & Weekly Challenge Templates -->
    <section class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-6">
        <h2 class="text-lg font-bold">Template Tantangan Harian &amp; Mingguan</h2>

        <form method="POST" action="{{ route('admin.gamification.challenges.store') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end pb-6 border-b border-[var(--pm-border)]">
            @csrf
            <div class="sm:col-span-4">
                <label for="title" class="block text-xs font-semibold mb-1">Judul Tantangan</label>
                <input id="title" name="title" type="text" required placeholder="Contoh: Selesaikan 2 Materi" class="pm-focus w-full min-h-[40px] px-3 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm" />
            </div>
            <div class="sm:col-span-2">
                <label for="period_type" class="block text-xs font-semibold mb-1">Periode</label>
                <select id="period_type" name="period_type" class="pm-focus w-full min-h-[40px] px-2.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm">
                    <option value="daily">Harian</option>
                    <option value="weekly">Mingguan</option>
                </select>
            </div>
            <div class="sm:col-span-2">
                <label for="action_type" class="block text-xs font-semibold mb-1">Aksi Target</label>
                <select id="action_type" name="action_type" class="pm-focus w-full min-h-[40px] px-2.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm">
                    <option value="material_complete">Selesai Materi</option>
                    <option value="quiz_complete">Selesai Kuis</option>
                    <option value="quiz_high_score">Kuis Nilai >= 80</option>
                    <option value="assignment_submit">Kumpul Tugas</option>
                    <option value="game_win">Menang Game</option>
                </select>
            </div>
            <div class="sm:col-span-1">
                <label for="target_count" class="block text-xs font-semibold mb-1">Target</label>
                <input id="target_count" name="target_count" type="number" min="1" value="1" required class="pm-focus w-full min-h-[40px] px-2.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm pm-tabular" />
            </div>
            <div class="sm:col-span-1">
                <label for="xp_reward" class="block text-xs font-semibold mb-1">XP</label>
                <input id="xp_reward" name="xp_reward" type="number" min="10" value="100" required class="pm-focus w-full min-h-[40px] px-2.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm pm-tabular" />
            </div>
            <div class="sm:col-span-1">
                <label for="coin_reward" class="block text-xs font-semibold mb-1">Koin</label>
                <input id="coin_reward" name="coin_reward" type="number" min="0" value="20" required class="pm-focus w-full min-h-[40px] px-2.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm pm-tabular" />
            </div>
            <div class="sm:col-span-1">
                <button type="submit" class="pm-focus w-full min-h-[40px] rounded-lg bg-[var(--pm-maroon)] text-white text-xs font-semibold">Tambah</button>
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-[var(--pm-border)] bg-[var(--pm-surface-alt)] text-xs uppercase text-[var(--pm-muted)]">
                    <tr>
                        <th class="px-4 py-3">Tantangan</th>
                        <th class="px-4 py-3">Periode</th>
                        <th class="px-4 py-3 text-center">Target</th>
                        <th class="px-4 py-3 text-right">Reward</th>
                        <th class="px-4 py-3 text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[var(--pm-border)] pm-tabular">
                    @foreach ($challenges as $challenge)
                        <tr>
                            <td class="px-4 py-3 font-semibold">{{ $challenge->title }}</td>
                            <td class="px-4 py-3 text-xs uppercase text-[var(--pm-muted)]">{{ $challenge->period_type === 'daily' ? 'Harian' : 'Mingguan' }}</td>
                            <td class="px-4 py-3 text-center">{{ $challenge->target_count }}</td>
                            <td class="px-4 py-3 text-right font-semibold text-[var(--pm-orange)]">+{{ $challenge->xp_reward }} XP / +{{ $challenge->coin_reward }} Koin</td>
                            <td class="px-4 py-3 text-right">
                                <form method="POST" action="{{ route('admin.gamification.challenges.toggle', $challenge) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="pm-focus min-h-[32px] px-3 rounded-lg border border-[var(--pm-border)] text-xs font-semibold">
                                        {{ $challenge->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
