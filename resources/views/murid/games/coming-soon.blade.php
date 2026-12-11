@extends('layouts.app')

@section('title', $game->name . ' - Segera Hadir - Pusaka Merdeka')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 py-12">
    <div class="p-8 sm:p-10 rounded-2xl border border-[var(--pm-border)] bg-[var(--pm-surface)] text-center space-y-5">
        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-[var(--pm-orange-soft)] text-[var(--pm-orange)]">
            Coming Soon
        </span>
        <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">{{ $game->name }} Segera Hadir</h1>
        <p class="max-w-lg mx-auto text-sm sm:text-base text-[var(--pm-muted)] leading-relaxed">
            {{ $game->description }} Permainan ini sedang dalam tahap pengembangan dan akan segera dapat dimainkan pada pembaruan berikutnya.
        </p>
        <div class="pt-2 flex flex-wrap items-center justify-center gap-3">
            <a href="{{ route('murid.games.index') }}" class="pm-focus min-h-[46px] px-6 py-3 rounded-lg bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white text-sm font-semibold inline-flex items-center justify-center transition-colors">
                Kembali ke Daftar Game
            </a>
            <a href="{{ route('murid.games.play', 'pancasila-puzzle') }}" class="pm-focus min-h-[46px] px-6 py-3 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] hover:bg-[var(--pm-surface-alt)] text-sm font-semibold inline-flex items-center justify-center transition-colors">
                Mainkan Pancasila Puzzle
            </a>
        </div>
    </div>
</div>
@endsection
