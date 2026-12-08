@extends('layouts.app')

@section('title', 'Notifikasi & Pengumuman - Pusaka Merdeka')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 py-8 space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Notifikasi & Pengumuman</h1>
            <p class="text-sm text-[var(--pm-muted)] mt-1">Pantau pengumuman terbaru dan pembaruan aktivitas pembelajaran Anda.</p>
        </div>
        <form method="POST" action="{{ route('notifications.read-all') }}">
            @csrf
            <button type="submit" class="pm-focus min-h-[40px] px-4 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-surface)] hover:bg-[var(--pm-surface-alt)] text-xs font-semibold">
                Tandai Semua Dibaca
            </button>
        </form>
    </div>

    @if (session('success'))
        <div role="status" class="p-4 rounded-xl border border-[var(--pm-success)] bg-[var(--pm-success-soft)] text-sm font-medium text-[var(--pm-success)]">{{ session('success') }}</div>
    @endif

    <div class="grid lg:grid-cols-3 gap-6">
        <section class="lg:col-span-2 space-y-3">
            <h2 class="text-base font-bold">Notifikasi Pribadi</h2>
            @forelse ($notifications as $notif)
                <div class="p-4 rounded-xl border {{ $notif->read_at ? 'border-[var(--pm-border)] bg-[var(--pm-surface)]' : 'border-[var(--pm-maroon)]/40 bg-[var(--pm-surface-alt)]' }} flex items-start justify-between gap-3">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2 text-xs">
                            <span class="px-2 py-0.5 rounded bg-[var(--pm-bg)] border border-[var(--pm-border)] font-semibold uppercase">{{ $notif->type }}</span>
                            @if (! $notif->read_at)
                                <span class="px-2 py-0.5 rounded bg-[var(--pm-maroon)] text-white font-semibold">Baru</span>
                            @endif
                            <span class="text-[var(--pm-muted)]">{{ $notif->created_at?->diffForHumans() }}</span>
                        </div>
                        <p class="text-sm font-bold">{{ $notif->title }}</p>
                        <p class="text-xs text-[var(--pm-muted)]">{{ $notif->message }}</p>
                    </div>
                    @if (! $notif->read_at)
                        <form method="POST" action="{{ route('notifications.read', $notif) }}" class="shrink-0">
                            @csrf
                            <button type="submit" class="pm-focus px-3 py-1.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-surface)] text-xs font-semibold">Tandai Dibaca</button>
                        </form>
                    @endif
                </div>
            @empty
                <div class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] text-sm text-[var(--pm-muted)]">Belum ada notifikasi.</div>
            @endforelse
            {{ $notifications->links() }}
        </section>

        <section class="space-y-3">
            <h2 class="text-base font-bold">Pengumuman Terbaru</h2>
            @forelse ($announcements as $ann)
                <article class="p-4 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-1.5">
                    <div class="flex items-center justify-between gap-2 text-[11px] text-[var(--pm-muted)]">
                        <span class="font-semibold text-[var(--pm-maroon)]">{{ $ann->schoolClass ? 'Kelas '.$ann->schoolClass->name : 'Pengumuman Umum' }}</span>
                        <span>{{ $ann->published_at?->format('d M Y') }}</span>
                    </div>
                    <h3 class="text-sm font-bold">{{ $ann->title }}</h3>
                    <p class="text-xs text-[var(--pm-muted)] leading-relaxed">{{ $ann->body }}</p>
                </article>
            @empty
                <div class="p-5 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] text-xs text-[var(--pm-muted)]">Belum ada pengumuman.</div>
            @endforelse
        </section>
    </div>
</div>
@endsection
