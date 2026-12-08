@extends('layouts.app')

@section('title', 'Pengaturan Game Kelas - Pusaka Merdeka')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Game Edukatif Kelas</h1>
            <p class="text-sm text-[var(--pm-muted)] mt-1">Hubungkan permainan ke bab pembelajaran, tentukan status wajib/opsional, dan pantau hasil bermain murid.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if ($classes->isNotEmpty())
                <form method="GET" action="{{ route('guru.games.index') }}" class="flex items-center gap-2">
                    <label for="class_id" class="text-xs font-semibold text-[var(--pm-muted)]">Pilih Kelas:</label>
                    <select id="class_id" name="class_id" onchange="this.form.submit()" class="pm-focus min-h-[40px] px-3 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-surface)] text-sm">
                        @foreach ($classes as $c)
                            <option value="{{ $c->id }}" @selected($selectedClass?->id === $c->id)>Kelas {{ $c->name }}</option>
                        @endforeach
                    </select>
                </form>
            @endif
            <a href="{{ route('guru.detective.index') }}" class="pm-focus min-h-[40px] px-4 rounded-lg bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white text-xs font-semibold inline-flex items-center">Pantau Detective</a>
            <a href="{{ route('guru.quest.index') }}" class="pm-focus min-h-[40px] px-4 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-surface)] hover:bg-[var(--pm-surface-alt)] text-xs font-semibold inline-flex items-center">Pantau Quest</a>
        </div>
    </div>

    @if (session('success'))
        <div role="status" class="p-4 rounded-xl border border-[var(--pm-success)] bg-[var(--pm-success-soft)] text-sm font-medium text-[var(--pm-success)]">{{ session('success') }}</div>
    @endif

    @if (! $selectedClass)
        <div class="p-8 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] text-center">
            <h2 class="text-base font-bold">Anda belum memiliki kelas yang diampu</h2>
            <p class="text-sm text-[var(--pm-muted)] mt-1">Hubungi Administrator untuk penugasan kelas.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @foreach ($games as $game)
                @php $setting = $classSettings->get($game->id); @endphp
                <form method="POST" action="{{ route('guru.games.class-settings.update', [$selectedClass, $game]) }}" class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-4">
                    @csrf
                    <h2 class="text-lg font-bold">{{ $game->name }}</h2>

                    <div>
                        <label class="block text-xs font-semibold mb-1">Hubungkan ke Bab (Opsional)</label>
                        <select name="chapter_id" class="pm-focus w-full min-h-[40px] px-3 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm">
                            <option value="">Tidak terikat bab</option>
                            @foreach ($chapters as $chapter)
                                <option value="{{ $chapter->id }}" @selected($setting?->chapter_id === $chapter->id)>{{ $chapter->sort_order }}. {{ $chapter->title }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex flex-wrap items-center gap-5 text-sm">
                        <label class="inline-flex items-center gap-2">
                            <input type="checkbox" name="is_active" value="1" @checked($setting ? $setting->is_active : true) class="pm-focus w-4 h-4 accent-[var(--pm-maroon)]" />
                            <span>Aktif di kelas ini</span>
                        </label>
                        <label class="inline-flex items-center gap-2">
                            <input type="checkbox" name="is_required" value="1" @checked($setting?->is_required ?? false) class="pm-focus w-4 h-4 accent-[var(--pm-maroon)]" />
                            <span>Wajib dimainkan</span>
                        </label>
                    </div>

                    <button type="submit" class="pm-focus min-h-[40px] px-4 rounded-lg bg-[var(--pm-maroon)] text-white text-xs font-semibold">Simpan untuk Kelas {{ $selectedClass->name }}</button>
                </form>
            @endforeach
        </div>

        <section class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-4">
            <h2 class="text-lg font-bold">Hasil Permainan Murid Kelas {{ $selectedClass->name }}</h2>
            @if ($recentSessions->isEmpty())
                <p class="text-sm text-[var(--pm-muted)]">Belum ada murid di kelas ini yang memainkan game edukatif.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-[var(--pm-border)] bg-[var(--pm-surface-alt)] text-xs uppercase text-[var(--pm-muted)]">
                            <tr>
                                <th class="px-4 py-3">Murid</th>
                                <th class="px-4 py-3">Permainan</th>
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
    @endif
</div>
@endsection
