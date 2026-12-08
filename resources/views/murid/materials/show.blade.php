@extends('layouts.app')

@section('title', $material->title . ' - Pusaka Merdeka')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('murid.materials.index') }}" class="pm-focus min-h-[44px] px-4 rounded-lg border border-[var(--pm-border)] text-sm font-semibold inline-flex items-center">Kembali ke Daftar Materi</a>
        @if ($isCompleted)
            <span class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-[var(--pm-success-soft)] text-[var(--pm-success)]">Materi Sudah Selesai</span>
        @endif
    </div>

    @if (session('success'))
        <div role="status" class="p-4 rounded-xl border border-[var(--pm-success)] bg-[var(--pm-success-soft)] text-sm font-medium text-[var(--pm-success)]">
            {{ session('success') }}
        </div>
    @endif

    <article class="p-6 sm:p-8 rounded-2xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-6">
        <header class="space-y-2 pb-5 border-b border-[var(--pm-border)]">
            <span class="text-xs font-semibold px-2.5 py-1 rounded bg-[var(--pm-sky-soft)] text-[var(--pm-sky)]">Bab {{ $material->chapter->sort_order }}: {{ $material->chapter->title }}</span>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight pt-1">{{ $material->title }}</h1>
            @if ($material->summary)
                <p class="text-sm sm:text-base text-[var(--pm-muted)]">{{ $material->summary }}</p>
            @endif
            <p class="text-xs text-[var(--pm-muted)]">Disusun oleh {{ $material->author?->name ?? 'Tim Pengajar' }}</p>
        </header>

        <div class="text-sm sm:text-base leading-relaxed space-y-4">
            {!! nl2br(e($material->content)) !!}
        </div>

        @if ($material->attachments->isNotEmpty())
            <section class="pt-6 border-t border-[var(--pm-border)] space-y-4">
                <h2 class="text-base font-bold">Lampiran Pendukung</h2>
                <div class="space-y-4">
                    @foreach ($material->attachments as $attachment)
                        @if ($attachment->file_type === 'image')
                            <figure class="rounded-xl overflow-hidden border border-[var(--pm-border)]">
                                <img src="{{ route('media.attachments.show', $attachment) }}" alt="{{ $attachment->file_name }}" class="w-full max-h-96 object-contain bg-[var(--pm-surface-alt)]" />
                                <figcaption class="px-4 py-2 text-xs text-[var(--pm-muted)]">{{ $attachment->file_name }}</figcaption>
                            </figure>
                        @elseif ($attachment->file_type === 'video')
                            <div class="rounded-xl overflow-hidden border border-[var(--pm-border)] p-3 bg-[var(--pm-surface-alt)]">
                                <video controls class="w-full max-h-96 rounded-lg">
                                    <source src="{{ route('media.attachments.show', $attachment) }}" type="{{ $attachment->mime_type }}">
                                </video>
                                <p class="text-xs text-[var(--pm-muted)] mt-2">{{ $attachment->file_name }}</p>
                            </div>
                        @else
                            <div class="p-4 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface-alt)] flex items-center justify-between gap-3">
                                <span class="text-sm font-medium truncate">{{ $attachment->file_name }}</span>
                                <a href="{{ route('media.attachments.show', $attachment) }}" target="_blank" class="pm-focus min-h-[36px] px-3.5 rounded-lg bg-[var(--pm-sky)] text-white text-xs font-semibold inline-flex items-center shrink-0">Buka Dokumen</a>
                            </div>
                        @endif
                    @endforeach
                </div>
            </section>
        @endif

        <footer class="pt-6 border-t border-[var(--pm-border)] flex flex-wrap items-center justify-between gap-4">
            @if ($isCompleted)
                <p class="text-sm text-[var(--pm-success)] font-semibold">Anda telah menyelesaikan materi ini.</p>
            @else
                <p class="text-sm text-[var(--pm-muted)]">Sudah memahami materi ini?</p>
                <form method="POST" action="{{ route('murid.materials.complete', $material) }}">
                    @csrf
                    <button type="submit" class="pm-focus min-h-[44px] px-5 rounded-lg bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white text-sm font-semibold">
                        Tandai Materi Selesai
                    </button>
                </form>
            @endif
        </footer>
    </article>
</div>
@endsection
