@extends('layouts.app')

@section('title', 'Materi Belajar - Pusaka Merdeka')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 py-8 space-y-8">
    <div>
        <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Materi Belajar Pendidikan Pancasila</h1>
        <p class="text-sm text-[var(--pm-muted)] mt-1">Pelajari materi sesuai urutan bab dan tandai selesai setelah Anda membacanya.</p>
    </div>

    @if ($chapters->isEmpty())
        <div class="p-8 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] text-center">
            <h2 class="text-base font-bold">Belum ada materi yang dipublikasikan</h2>
            <p class="text-sm text-[var(--pm-muted)] mt-1">Guru atau Administrator belum mempublikasikan bab pembelajaran. Silakan periksa kembali nanti.</p>
        </div>
    @else
        <div class="space-y-6">
            @foreach ($chapters as $chapter)
                @php
                    $total = $chapter->materials->count();
                    $done = $chapter->materials->filter(fn ($m) => $completedMaterialIds->has($m->id))->count();
                    $pct = $total > 0 ? (int) round(($done / $total) * 100) : 0;
                @endphp

                <section class="rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] overflow-hidden">
                    <div class="p-6 border-b border-[var(--pm-border)] space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="text-xs font-semibold px-2.5 py-1 rounded bg-[var(--pm-sky-soft)] text-[var(--pm-sky)]">Bab {{ $chapter->sort_order }}</span>
                            <span class="text-xs text-[var(--pm-muted)] pm-tabular">{{ $done }}/{{ $total }} materi selesai ({{ $pct }}%)</span>
                        </div>
                        <h2 class="text-xl font-bold">{{ $chapter->title }}</h2>
                        @if ($chapter->description)
                            <p class="text-sm text-[var(--pm-muted)]">{{ $chapter->description }}</p>
                        @endif
                        <div class="w-full h-2 rounded-full bg-[var(--pm-surface-alt)] overflow-hidden" role="progressbar" aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100">
                            <div class="h-full bg-[var(--pm-sky)]" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>

                    @if ($chapter->materials->isEmpty())
                        <p class="p-6 text-sm text-[var(--pm-muted)]">Belum ada materi terbit pada bab ini.</p>
                    @else
                        <ul class="divide-y divide-[var(--pm-border)]">
                            @foreach ($chapter->materials as $material)
                                @php $isDone = $completedMaterialIds->has($material->id); @endphp
                                <li class="px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <div class="min-w-0">
                                        <p class="font-semibold text-sm">{{ $material->sort_order }}. {{ $material->title }}</p>
                                        @if ($material->summary)
                                            <p class="text-xs text-[var(--pm-muted)] mt-0.5 line-clamp-2">{{ $material->summary }}</p>
                                        @endif
                                    </div>
                                    <div class="flex items-center gap-3 shrink-0">
                                        @if ($isDone)
                                            <span class="text-xs font-semibold text-[var(--pm-success)]">Selesai</span>
                                        @else
                                            <span class="text-xs font-semibold text-[var(--pm-muted)]">Belum Selesai</span>
                                        @endif
                                        <a href="{{ route('murid.materials.show', $material) }}" class="pm-focus min-h-[40px] px-4 rounded-lg bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white text-xs font-semibold inline-flex items-center">
                                            {{ $isDone ? 'Baca Ulang' : 'Baca Materi' }}
                                        </a>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>
            @endforeach
        </div>
    @endif
</div>
@endsection
