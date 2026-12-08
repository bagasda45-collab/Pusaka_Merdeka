@extends('layouts.app')

@section('title', 'Laporan Perkembangan Kelas - Pusaka Merdeka')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Laporan Perkembangan Murid</h1>
            <p class="text-sm text-[var(--pm-muted)] mt-1">Pemisahan jelas antara capaian akademik (materi, kuis, tugas) dan gamifikasi (XP, game).</p>
        </div>

        @if ($selectedClass)
            <div class="flex flex-wrap items-center gap-2">
                <form method="GET" action="{{ route('guru.reports.index') }}" class="flex items-center gap-2">
                    <select name="class_id" onchange="this.form.submit()" class="pm-focus min-h-[42px] px-3 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-surface)] text-sm">
                        @foreach ($classes as $c)
                            <option value="{{ $c->id }}" @selected($selectedClass->id === $c->id)>Kelas {{ $c->name }}</option>
                        @endforeach
                    </select>
                </form>
                <a href="{{ route('guru.reports.export', ['class_id' => $selectedClass->id]) }}" class="pm-focus min-h-[42px] px-4 rounded-lg bg-[var(--pm-maroon)] text-white text-xs font-semibold inline-flex items-center">
                    Ekspor CSV Kelas
                </a>
            </div>
        @endif
    </div>

    @if (! $selectedClass)
        <div class="p-8 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] text-center text-sm text-[var(--pm-muted)]">
            Anda belum memiliki kelas yang diampu.
        </div>
    @else
        <div class="rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-[var(--pm-border)] bg-[var(--pm-surface-alt)] text-xs uppercase text-[var(--pm-muted)]">
                        <tr>
                            <th class="px-4 py-3">Nama Murid</th>
                            <th class="px-4 py-3 text-right">Materi Selesai</th>
                            <th class="px-4 py-3 text-right">Rata-rata Kuis</th>
                            <th class="px-4 py-3 text-right">Rata-rata Tugas</th>
                            <th class="px-4 py-3 text-right">Game Menang</th>
                            <th class="px-4 py-3 text-right">Total XP</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--pm-border)] pm-tabular">
                        @forelse ($rows as $row)
                            <tr>
                                <td class="px-4 py-3 font-semibold">
                                    {{ $row['student']->name }}
                                    <span class="block text-xs font-normal text-[var(--pm-muted)]">{{ $row['student']->email }}</span>
                                </td>
                                <td class="px-4 py-3 text-right">{{ $row['materials_done'] }}</td>
                                <td class="px-4 py-3 text-right font-bold">{{ $row['quiz_avg'] }}</td>
                                <td class="px-4 py-3 text-right font-bold">{{ $row['assignment_avg'] }}</td>
                                <td class="px-4 py-3 text-right">{{ $row['games_won'] }}</td>
                                <td class="px-4 py-3 text-right font-bold text-[var(--pm-maroon)]">{{ $row['xp'] }} XP</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-[var(--pm-muted)]">Belum ada murid di kelas ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
