@extends('layouts.app')

@section('title', 'Dashboard Admin - Pusaka Merdeka')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Dashboard Administrator</h1>
            <p class="text-sm text-[var(--pm-muted)] mt-1">Masuk sebagai {{ auth()->user()->name }}</p>
        </div>
        <span class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-[var(--pm-maroon)] text-white self-start sm:self-auto">Role: Admin</span>
    </div>

    <!-- Data nyata dari database -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="p-5 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)]">
            <p class="text-xs font-medium text-[var(--pm-muted)]">Total Pengguna</p>
            <p class="text-3xl font-bold mt-2 pm-tabular">{{ $totalUsers }}</p>
        </div>
        <div class="p-5 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)]">
            <p class="text-xs font-medium text-[var(--pm-muted)]">Total Guru</p>
            <p class="text-3xl font-bold mt-2 pm-tabular text-[var(--pm-sky)]">{{ $totalTeachers }}</p>
        </div>
        <div class="p-5 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)]">
            <p class="text-xs font-medium text-[var(--pm-muted)]">Total Murid</p>
            <p class="text-3xl font-bold mt-2 pm-tabular text-[var(--pm-orange)]">{{ $totalStudents }}</p>
        </div>
        <div class="p-5 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)]">
            <p class="text-xs font-medium text-[var(--pm-muted)]">Total Kelas</p>
            <p class="text-3xl font-bold mt-2 pm-tabular">{{ $totalClasses }}</p>
        </div>
        <div class="p-5 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)]">
            <p class="text-xs font-medium text-[var(--pm-muted)]">Total Materi</p>
            <p class="text-3xl font-bold mt-2 pm-tabular text-[var(--pm-maroon)]">{{ $totalMaterials }}</p>
        </div>
    </div>

    <div class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold">Pengelolaan Utama</h2>
            <p class="text-sm text-[var(--pm-muted)] mt-1">
                Kelola akun pengguna (Admin, Guru, Murid) serta pembagian kelas dan anggotanya.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-3 shrink-0">
            <a href="{{ route('admin.users.index') }}" class="pm-focus min-h-[44px] px-4 rounded-lg bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white text-sm font-semibold inline-flex items-center">Kelola Pengguna</a>
            <a href="{{ route('admin.classes.index') }}" class="pm-focus min-h-[44px] px-4 rounded-lg border border-[var(--pm-border)] hover:bg-[var(--pm-surface-alt)] text-sm font-semibold inline-flex items-center">Kelola Kelas</a>
            <a href="{{ route('admin.chapters.index') }}" class="pm-focus min-h-[44px] px-4 rounded-lg border border-[var(--pm-border)] hover:bg-[var(--pm-surface-alt)] text-sm font-semibold inline-flex items-center">Kelola Bab</a>
            <a href="{{ route('admin.materials.index') }}" class="pm-focus min-h-[44px] px-4 rounded-lg border border-[var(--pm-border)] hover:bg-[var(--pm-surface-alt)] text-sm font-semibold inline-flex items-center">Kelola Materi</a>
        </div>
    </div>
</div>
@endsection
