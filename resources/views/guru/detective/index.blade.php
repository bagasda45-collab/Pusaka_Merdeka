@extends('layouts.app')

@section('title', 'Pemantauan Pancasila Detective - Pusaka Merdeka')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-8">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Pemantauan Pancasila Detective</h1>
            <p class="text-sm text-[var(--pm-muted)] mt-1">Pantau progres investigasi murid, bintang, achievement, serta pemahaman nilai Pancasila per kasus.</p>
        </div>

        <div class="flex items-center gap-2">
            @if ($classes->isNotEmpty())
                <form method="GET" action="{{ route('guru.detective.index') }}">
                    <select name="class_id" onchange="this.form.submit()" aria-label="Pilih kelas" class="pm-focus min-h-[40px] px-3 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-surface)] text-sm">
                        @foreach ($classes as $c)
                            <option value="{{ $c->id }}" @selected($selectedClass?->id === $c->id)>Kelas {{ $c->name }}</option>
                        @endforeach
                    </select>
                </form>
            @endif
            <a href="{{ route('guru.games.index') }}" class="pm-focus min-h-[40px] px-4 rounded-lg border border-[var(--pm-border)] text-xs font-semibold inline-flex items-center">Kembali ke Game</a>
        </div>
    </div>

    @if (! $selectedClass)
        <div class="p-8 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] text-center">
            <p class="text-sm text-[var(--pm-muted)]">Anda belum memiliki kelas yang diampu.</p>
        </div>
    @else
        <!-- Progres Murid di Kelas -->
        <section class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-4">
            <h2 class="text-lg font-bold">Progres Murid Kelas {{ $selectedClass->name }}</h2>
            @if ($students->isEmpty())
                <p class="text-sm text-[var(--pm-muted)]">Belum ada murid di kelas ini.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-[var(--pm-border)] bg-[var(--pm-surface-alt)] text-xs uppercase text-[var(--pm-muted)]">
                            <tr>
                                <th class="px-4 py-3">Nama Murid</th>
                                <th class="px-4 py-3 text-center">Kasus Selesai</th>
                                <th class="px-4 py-3 text-center">Total Bintang</th>
                                <th class="px-4 py-3 text-center">Achievement</th>
                                <th class="px-4 py-3 text-right">Total Best Score</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[var(--pm-border)] pm-tabular">
                            @foreach ($students as $student)
                                @php $prog = $progressByStudent->get($student->id, collect()); @endphp
                                <tr>
                                    <td class="px-4 py-3 font-semibold">{{ $student->name }}</td>
                                    <td class="px-4 py-3 text-center">{{ $prog->count() }} / 10</td>
                                    <td class="px-4 py-3 text-center font-bold text-[var(--pm-gold)]">{{ $prog->sum('best_stars') }}</td>
                                    <td class="px-4 py-3 text-center">{{ $achievementCounts->get($student->id, 0) }} / 5</td>
                                    <td class="px-4 py-3 text-right font-bold">{{ $prog->sum('best_score') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <!-- Analisis Pemahaman Nilai Pancasila per Kasus -->
        <section class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-4">
            <h2 class="text-lg font-bold">Analisis Kesulitan &amp; Pemahaman Nilai Pancasila per Kasus</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-[var(--pm-border)] bg-[var(--pm-surface-alt)] text-xs uppercase text-[var(--pm-muted)]">
                        <tr>
                            <th class="px-4 py-3">Level &amp; Kasus</th>
                            <th class="px-4 py-3">Nilai Pancasila</th>
                            <th class="px-4 py-3 text-center">Total Percobaan</th>
                            <th class="px-4 py-3 text-center">Kesimpulan Keliru</th>
                            <th class="px-4 py-3 text-right">Rata-rata Skor</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--pm-border)] pm-tabular">
                        @foreach ($caseInsights as $row)
                            <tr>
                                <td class="px-4 py-3 font-semibold">{{ $row['case']->level_number }}. {{ $row['case']->title }}</td>
                                <td class="px-4 py-3 text-[var(--pm-muted)]">{{ $row['case']->pancasila_value }}</td>
                                <td class="px-4 py-3 text-center">{{ $row['attempts'] }}</td>
                                <td class="px-4 py-3 text-center font-semibold {{ $row['failed'] > 0 ? 'text-[var(--pm-danger)]' : 'text-[var(--pm-muted)]' }}">{{ $row['failed'] }}</td>
                                <td class="px-4 py-3 text-right font-bold">{{ $row['avg_score'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif
</div>
@endsection
