@extends('layouts.app')

@section('title', 'Pancasila Detective: 10 Kasus Investigasi - Pusaka Merdeka')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-8">
    <!-- Header & Ringkasan Progres Detektif -->
    <section class="p-6 sm:p-8 rounded-2xl border border-[var(--pm-border)] bg-[var(--pm-surface)] shadow-sm space-y-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="space-y-1.5">
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold uppercase tracking-wider px-2.5 py-1 rounded-md bg-[var(--pm-maroon)] text-white">Pancasila Detective</span>
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-md bg-[var(--pm-sky-soft)] text-[var(--pm-sky)]">Hybrid Investigation</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight pt-1">Papan Kasus Investigasi Sekolah</h1>
                <p class="text-sm text-[var(--pm-muted)] max-w-2xl">
                    Periksa TKP, kumpulkan barang bukti, interogasi saksi, analisis kontradiksi pada Evidence Board, dan ambil keputusan objektif berdasarkan nilai-nilai Pancasila.
                </p>
            </div>
            <a href="{{ route('murid.games.index') }}" class="pm-focus min-h-[44px] px-4 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] hover:bg-[var(--pm-surface-alt)] text-sm font-semibold inline-flex items-center self-start lg:self-auto shrink-0">
                Kembali ke Hub Game
            </a>
        </div>

        <!-- Statistik Pemain -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 pt-2 border-t border-[var(--pm-border)] pm-tabular">
            <div class="p-4 rounded-xl bg-[var(--pm-surface-alt)] border border-[var(--pm-border)]">
                <p class="text-xs text-[var(--pm-muted)] font-medium">Progres Kasus</p>
                <p class="text-2xl font-bold mt-1">{{ $completedCount }} / {{ $caseCards->count() }}</p>
                <div class="w-full h-1.5 rounded-full bg-[var(--pm-border)] overflow-hidden mt-2">
                    @php $pct = $caseCards->count() > 0 ? (int) round(($completedCount / $caseCards->count()) * 100) : 0; @endphp
                    <div class="h-full bg-[var(--pm-gold)]" style="width: {{ $pct }}%"></div>
                </div>
            </div>
            <div class="p-4 rounded-xl bg-[var(--pm-surface-alt)] border border-[var(--pm-border)]">
                <p class="text-xs text-[var(--pm-muted)] font-medium">Total XP</p>
                <p class="text-2xl font-bold text-[var(--pm-orange)] mt-1">{{ $summary['total_xp'] }} XP</p>
                <p class="text-xs text-[var(--pm-muted)] mt-1">Level {{ $summary['current_level']?->level_number ?? 1 }}: {{ $summary['current_level']?->name ?? 'Beginner' }}</p>
            </div>
            <div class="p-4 rounded-xl bg-[var(--pm-surface-alt)] border border-[var(--pm-border)]">
                <p class="text-xs text-[var(--pm-muted)] font-medium">Achievement Detektif</p>
                <p class="text-2xl font-bold text-[var(--pm-gold)] mt-1">{{ $ownedAchievementIds->count() }} / {{ $allAchievements->count() }}</p>
                <p class="text-xs text-[var(--pm-muted)] mt-1">Lencana Investigasi</p>
            </div>
            <div class="p-4 rounded-xl bg-[var(--pm-surface-alt)] border border-[var(--pm-border)]">
                <p class="text-xs text-[var(--pm-muted)] font-medium">Total Bintang</p>
                <p class="text-2xl font-bold text-[var(--pm-success)] mt-1">{{ $caseCards->sum('best_stars') }} / {{ $caseCards->count() * 3 }}</p>
                <p class="text-xs text-[var(--pm-muted)] mt-1">Performa Investigasi</p>
            </div>
        </div>
    </section>

    <!-- Daftar 10 Kartu Kasus -->
    <section class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold">Pilih Kasus Investigasi (10 Level)</h2>
            <span class="text-xs text-[var(--pm-muted)]">Selesaikan kasus sebelumnya untuk membuka level berikutnya</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @foreach ($caseCards as $item)
                @php $c = $item['case']; @endphp
                <article class="p-6 rounded-2xl border transition-all flex flex-col justify-between gap-4 {{ $item['unlocked'] ? 'border-[var(--pm-border)] bg-[var(--pm-surface)] shadow-sm hover:border-[var(--pm-gold)]' : 'border-[var(--pm-border)] bg-[var(--pm-surface-alt)] opacity-65' }}">
                    <div class="space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <span class="w-8 h-8 rounded-lg text-xs font-bold flex items-center justify-center pm-tabular {{ $item['completed'] ? 'bg-[var(--pm-success)] text-white' : ($item['unlocked'] ? 'bg-[var(--pm-maroon)] text-white' : 'bg-[var(--pm-border)] text-[var(--pm-muted)]') }}">
                                    {{ $c->level_number }}
                                </span>
                                <span class="text-xs font-semibold px-2.5 py-0.5 rounded bg-[var(--pm-sky-soft)] text-[var(--pm-sky)]">{{ $c->pancasila_value }}</span>
                                <span class="text-xs font-medium text-[var(--pm-muted)]">{{ $c->difficulty }}</span>
                            </div>

                            @if ($item['completed'])
                                <span class="text-xs font-bold text-[var(--pm-success)]">Selesai</span>
                            @elseif ($item['unlocked'])
                                <span class="text-xs font-bold text-[var(--pm-gold)]">Terbuka</span>
                            @else
                                <span class="text-xs font-semibold text-[var(--pm-muted)]">Terkunci</span>
                            @endif
                        </div>

                        <div>
                            <h3 class="text-lg font-bold">Kasus {{ $c->level_number }}: {{ $c->title }}</h3>
                            <p class="text-sm text-[var(--pm-muted)] mt-1 leading-relaxed line-clamp-2">{{ $c->opening_story }}</p>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-[var(--pm-border)] flex flex-wrap items-center justify-between gap-3">
                        <div class="text-xs pm-tabular space-x-2">
                            @if ($item['completed'])
                                <span class="font-bold text-[var(--pm-gold)]">{{ $item['best_stars'] }} / 3 Bintang</span>
                                <span class="text-[var(--pm-muted)]">| Best: <strong class="text-[var(--pm-text)]">{{ $item['best_score'] }}</strong></span>
                            @else
                                <span class="text-[var(--pm-muted)]">Lokasi: {{ $c->location_name }}</span>
                            @endif
                        </div>

                        @if ($item['unlocked'])
                            <a href="{{ route('murid.detective.play', $c) }}" class="pm-focus min-h-[42px] px-4 rounded-xl bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white text-xs font-semibold inline-flex items-center">
                                {{ $item['completed'] ? 'Mainkan Ulang' : 'Mulai Investigasi' }}
                            </a>
                        @else
                            <span class="min-h-[42px] px-4 rounded-xl border border-[var(--pm-border)] text-xs font-semibold text-[var(--pm-muted)] inline-flex items-center">
                                Selesaikan Level {{ $c->level_number - 1 }}
                            </span>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <!-- Lencana Achievement Detektif -->
    <section class="p-6 rounded-2xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-4">
        <h2 class="text-lg font-bold">Achievement Detektif</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            @foreach ($allAchievements as $ach)
                @php $earned = $ownedAchievementIds->has($ach->id); @endphp
                <div class="p-4 rounded-xl border {{ $earned ? 'border-[var(--pm-gold)] bg-[var(--pm-gold-soft)]/40' : 'border-[var(--pm-border)] bg-[var(--pm-surface-alt)] opacity-65' }}">
                    <div class="flex items-center justify-between gap-2">
                        <p class="font-bold text-xs">{{ $ach->name }}</p>
                        <span class="text-[11px] font-bold {{ $earned ? 'text-[var(--pm-success)]' : 'text-[var(--pm-muted)]' }}">{{ $earned ? 'Diraih' : 'Terkunci' }}</span>
                    </div>
                    <p class="text-[11px] text-[var(--pm-muted)] mt-1.5 leading-relaxed">{{ $ach->description }}</p>
                </div>
            @endforeach
        </div>
    </section>
</div>
@endsection
