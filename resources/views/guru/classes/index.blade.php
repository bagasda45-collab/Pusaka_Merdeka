@extends('layouts.app')

@section('title', 'Kelas Saya - Pusaka Merdeka')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div>
        <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Kelas yang Diampu</h1>
        <p class="text-sm text-[var(--pm-muted)] mt-1">Lihat daftar kelas dan murid yang menjadi tanggung jawab Anda.</p>
    </div>

    @if ($classes->isEmpty())
        <div class="p-8 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] text-center">
            <h2 class="text-base font-bold">Belum ada kelas yang ditugaskan</h2>
            <p class="text-sm text-[var(--pm-muted)] mt-1">Hubungi Administrator untuk menugaskan Anda ke kelas tertentu.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach ($classes as $class)
                <article class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] flex flex-col justify-between gap-4">
                    <div>
                        <span class="text-xs font-semibold text-[var(--pm-sky)]">Tingkat {{ $class->grade_level }}</span>
                        <h2 class="text-xl font-bold mt-1">Kelas {{ $class->name }}</h2>
                        <p class="text-xs text-[var(--pm-muted)] mt-1">Tahun Ajaran {{ $class->academic_year }}</p>
                    </div>
                    <div class="pt-4 border-t border-[var(--pm-border)] flex items-center justify-between">
                        <span class="text-sm font-semibold pm-tabular">{{ $class->students_count }} Murid</span>
                        <a href="{{ route('guru.classes.show', $class) }}" class="pm-focus min-h-[36px] px-3.5 rounded-lg bg-[var(--pm-maroon)] text-white text-xs font-semibold inline-flex items-center">Lihat Murid</a>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</div>
@endsection
