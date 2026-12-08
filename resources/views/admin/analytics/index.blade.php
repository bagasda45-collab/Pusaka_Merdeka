@extends('layouts.app')

@section('title', 'Analitik & Laporan - Pusaka Merdeka')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Analitik & Laporan Platform</h1>
            <p class="text-sm text-[var(--pm-muted)] mt-1">Ringkasan perkembangan akademik, distribusi XP/level, dan statistik keempat game edukatif.</p>
        </div>
        <a href="{{ route('admin.analytics.export') }}" class="pm-focus min-h-[42px] px-4 rounded-lg bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white text-xs font-semibold inline-flex items-center justify-center shrink-0">
            Ekspor Laporan CSV
        </a>
    </div>

    {{-- KPI Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="p-5 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)]">
            <p class="text-xs font-semibold text-[var(--pm-muted)]">Murid / Guru Aktif</p>
            <p class="text-2xl font-extrabold mt-1 pm-tabular">{{ $totalStudents }} <span class="text-sm font-semibold text-[var(--pm-muted)]">/ {{ $totalTeachers }}</span></p>
        </div>
        <div class="p-5 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)]">
            <p class="text-xs font-semibold text-[var(--pm-muted)]">Penyelesaian Materi</p>
            <p class="text-2xl font-extrabold mt-1 pm-tabular">{{ $completedMaterialsCount }}</p>
            <p class="text-xs text-[var(--pm-muted)] mt-0.5">dari {{ $publishedMaterials }} materi terbit</p>
        </div>
        <div class="p-5 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)]">
            <p class="text-xs font-semibold text-[var(--pm-muted)]">Rata-rata Nilai Kuis</p>
            <p class="text-2xl font-extrabold mt-1 text-[var(--pm-maroon)] pm-tabular">{{ $avgQuizScore }}</p>
            <p class="text-xs text-[var(--pm-muted)] mt-0.5">{{ $quizAttemptsCount }} percobaan selesai</p>
        </div>
        <div class="p-5 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)]">
            <p class="text-xs font-semibold text-[var(--pm-muted)]">Rata-rata Nilai Tugas</p>
            <p class="text-2xl font-extrabold mt-1 text-[var(--pm-success)] pm-tabular">{{ $avgAssignmentScore }}</p>
            <p class="text-xs text-[var(--pm-muted)] mt-0.5">{{ $totalSubmissions }} pengumpulan</p>
        </div>
    </div>

    <div class="grid lg:grid-cols-2 gap-6">
        {{-- Level Distribution --}}
        <section class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-4">
            <h2 class="text-lg font-bold">Distribusi Level Murid (Gamifikasi)</h2>
            @php $maxLevelCount = max(1, (int) $levelDistribution->max('count')); @endphp
            <div class="space-y-3">
                @foreach ($levelDistribution as $row)
                    @php $pct = (int) round(($row['count'] / $maxLevelCount) * 100); @endphp
                    <div>
                        <div class="flex items-center justify-between text-xs font-semibold mb-1">
                            <span>{{ $row['name'] }} <span class="text-[var(--pm-muted)] font-normal">(min {{ $row['min_xp'] }} XP)</span></span>
                            <span class="pm-tabular">{{ $row['count'] }} murid</span>
                        </div>
                        <div class="h-2.5 rounded-full bg-[var(--pm-surface-alt)] overflow-hidden">
                            <div class="h-full rounded-full bg-[var(--pm-maroon)]" style="width: {{ max(4, $pct) }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Educational Games Activity --}}
        <section class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-4">
            <h2 class="text-lg font-bold">Statistik Aktivitas Game Edukatif</h2>
            <div class="space-y-3">
                @foreach ($gamesBreakdown as $game)
                    <div class="p-3.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-surface-alt)]/50 flex items-center justify-between gap-3">
                        <div>
                            <p class="text-sm font-bold">{{ $game->name }}</p>
                            <p class="text-xs text-[var(--pm-muted)]">Kesulitan: {{ ucfirst($game->difficulty) }} | Reward: +{{ $game->xp_reward }} XP</p>
                        </div>
                        <div class="text-right pm-tabular">
                            <p class="text-sm font-extrabold">{{ $game->sessions_count }} sesi</p>
                            <p class="text-xs font-semibold text-[var(--pm-success)]">{{ $game->wins_count }} menang</p>
                        </div>
                    </div>
                @endforeach
                <div class="grid grid-cols-2 gap-3 pt-1">
                    <div class="p-3 rounded-lg bg-[var(--pm-bg)] border border-[var(--pm-border)] text-xs">
                        <span class="text-[var(--pm-muted)]">Kasus Detective Tuntas</span>
                        <p class="text-lg font-extrabold mt-0.5 pm-tabular">{{ $detectiveSolved }}</p>
                    </div>
                    <div class="p-3 rounded-lg bg-[var(--pm-bg)] border border-[var(--pm-border)] text-xs">
                        <span class="text-[var(--pm-muted)]">Boss NKRI Dikalahkan</span>
                        <p class="text-lg font-extrabold mt-0.5 pm-tabular">{{ $questBossWins }}</p>
                    </div>
                </div>
            </div>
        </section>
    </div>

    {{-- Top Active Students --}}
    <section class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-4">
        <h2 class="text-lg font-bold">10 Murid Paling Aktif (Berdasarkan XP)</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-[var(--pm-border)] bg-[var(--pm-surface-alt)] text-xs uppercase text-[var(--pm-muted)]">
                    <tr>
                        <th class="px-4 py-3">Murid</th>
                        <th class="px-4 py-3">Kelas</th>
                        <th class="px-4 py-3 text-right">Total XP</th>
                        <th class="px-4 py-3 text-right">Koin</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[var(--pm-border)] pm-tabular">
                    @forelse ($topStudents as $student)
                        <tr>
                            <td class="px-4 py-3 font-semibold">{{ $student->name }}</td>
                            <td class="px-4 py-3 text-[var(--pm-muted)]">{{ $student->classes->pluck('name')->implode(', ') ?: '-' }}</td>
                            <td class="px-4 py-3 text-right font-bold text-[var(--pm-maroon)]">{{ $student->total_xp_value }}</td>
                            <td class="px-4 py-3 text-right font-semibold">{{ $student->coin_balance_value }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-center text-[var(--pm-muted)]">Belum ada data murid.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
