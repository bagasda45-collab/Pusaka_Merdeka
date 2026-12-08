@extends('layouts.app')

@section('title', 'Dashboard Guru - Pusaka Merdeka')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Dashboard Guru</h1>
            <p class="text-sm text-[var(--pm-muted)] mt-1">Masuk sebagai {{ auth()->user()->name }}</p>
        </div>
        <span class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-[var(--pm-sky)] text-white self-start sm:self-auto">Role: Guru</span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-8 p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)]">
            <h2 class="text-lg font-bold">Kelas yang Diampu ({{ $classes->count() }})</h2>
            @if ($classes->isEmpty())
                <p class="text-sm text-[var(--pm-muted)] mt-3">Belum ada kelas yang ditugaskan ke akun Anda. Hubungi Administrator untuk penugasan kelas.</p>
            @else
                <ul class="mt-4 divide-y divide-[var(--pm-border)]">
                    @foreach ($classes as $class)
                        <li class="py-3.5 flex items-center justify-between gap-4">
                            <div>
                                <p class="font-semibold text-sm">Kelas {{ $class->name }} (Tingkat {{ $class->grade_level }})</p>
                                <p class="text-xs text-[var(--pm-muted)]">Tahun Ajaran {{ $class->academic_year }}</p>
                            </div>
                            <span class="text-xs font-semibold px-2.5 py-1 rounded bg-[var(--pm-surface-alt)] border border-[var(--pm-border)] pm-tabular">
                                {{ $class->students_count }} Murid
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <aside class="lg:col-span-4 p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-4">
            <div>
                <h2 class="text-base font-bold">Ringkasan Mengajar</h2>
                <p class="text-3xl font-bold pm-tabular mt-2">{{ $totalStudents }} <span class="text-sm font-normal text-[var(--pm-muted)]">Murid</span></p>
                <p class="text-sm font-semibold pm-tabular mt-1 text-[var(--pm-sky)]">{{ $myMaterialsCount }} Materi Dibuat</p>
            </div>
            <div class="pt-3 border-t border-[var(--pm-border)] flex flex-wrap gap-2">
                <a href="{{ route('guru.classes.index') }}" class="pm-focus min-h-[40px] px-3.5 rounded-lg border border-[var(--pm-border)] text-xs font-semibold inline-flex items-center">Lihat Kelas</a>
                <a href="{{ route('guru.materials.index') }}" class="pm-focus min-h-[40px] px-3.5 rounded-lg bg-[var(--pm-maroon)] text-white text-xs font-semibold inline-flex items-center">Kelola Materi</a>
            </div>
        </aside>
    </div>
</div>
@endsection
