@extends('layouts.app')

@section('title', 'Leaderboard - Pusaka Merdeka')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Leaderboard</h1>
            <p class="text-sm text-[var(--pm-muted)] mt-1">Peringkat keaktifan belajar berdasarkan perolehan XP. Peringkat ini bersifat motivasional dan terpisah dari nilai rapor akademik.</p>
        </div>
        <div class="flex items-center gap-1.5" role="tablist" aria-label="Kategori leaderboard">
            <a href="{{ route('murid.leaderboard', ['scope' => 'global']) }}" class="pm-focus min-h-[40px] px-3.5 rounded-lg text-xs font-semibold inline-flex items-center {{ $scope === 'global' ? 'bg-[var(--pm-maroon)] text-white' : 'border border-[var(--pm-border)] bg-[var(--pm-surface)]' }}">Global</a>
            <a href="{{ route('murid.leaderboard', ['scope' => 'class']) }}" class="pm-focus min-h-[40px] px-3.5 rounded-lg text-xs font-semibold inline-flex items-center {{ $scope === 'class' ? 'bg-[var(--pm-maroon)] text-white' : 'border border-[var(--pm-border)] bg-[var(--pm-surface)]' }}">Kelas Saya</a>
            <a href="{{ route('murid.leaderboard', ['scope' => 'weekly']) }}" class="pm-focus min-h-[40px] px-3.5 rounded-lg text-xs font-semibold inline-flex items-center {{ $scope === 'weekly' ? 'bg-[var(--pm-maroon)] text-white' : 'border border-[var(--pm-border)] bg-[var(--pm-surface)]' }}">Mingguan</a>
        </div>
    </div>

    <div class="rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] overflow-hidden">
        @if ($scope === 'class' && ! $hasClass)
            <div class="p-8 text-center">
                <h2 class="text-base font-bold">Anda belum tergabung di kelas mana pun</h2>
                <p class="text-sm text-[var(--pm-muted)] mt-1">Lihat peringkat Global sambil menunggu Administrator menambahkan Anda ke kelas.</p>
            </div>
        @elseif ($entries->isEmpty())
            <div class="p-8 text-center">
                <h2 class="text-base font-bold">Belum ada perolehan XP pada periode ini</h2>
                <p class="text-sm text-[var(--pm-muted)] mt-1">Selesaikan materi, kuis, atau tugas untuk mulai masuk ke papan peringkat.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-[var(--pm-border)] bg-[var(--pm-surface-alt)] text-xs uppercase text-[var(--pm-muted)]">
                        <tr>
                            <th class="px-5 py-3.5">Peringkat</th>
                            <th class="px-5 py-3.5">Nama Murid</th>
                            <th class="px-5 py-3.5">Level</th>
                            <th class="px-5 py-3.5 text-right">{{ $scope === 'weekly' ? 'XP Minggu Ini' : 'Total XP' }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--pm-border)] pm-tabular">
                        @foreach ($entries as $index => $entry)
                            @php $isMe = $entry['user_id'] === auth()->id(); @endphp
                            <tr class="{{ $isMe ? 'bg-[var(--pm-orange-soft)]/50' : '' }}">
                                <td class="px-5 py-3.5 font-bold">{{ $index + 1 }}</td>
                                <td class="px-5 py-3.5 font-semibold">
                                    {{ $entry['name'] }}
                                    @if ($isMe)
                                        <span class="text-xs font-semibold text-[var(--pm-orange)] ml-1">(Anda)</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-[var(--pm-muted)]">{{ $entry['level'] }}</td>
                                <td class="px-5 py-3.5 text-right font-bold text-[var(--pm-orange)]">{{ $entry['xp'] }} XP</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
