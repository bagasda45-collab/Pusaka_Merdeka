@extends('layouts.app')

@section('title', 'Anggota Kelas ' . $schoolClass->name . ' - Pusaka Merdeka')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Kelas {{ $schoolClass->name }}</h1>
            <p class="text-sm text-[var(--pm-muted)] mt-1">Tingkat {{ $schoolClass->grade_level }}, Tahun Ajaran {{ $schoolClass->academic_year }}</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.classes.edit', $schoolClass) }}" class="pm-focus min-h-[44px] px-4 rounded-lg border border-[var(--pm-border)] text-sm font-semibold inline-flex items-center">Edit Info Kelas</a>
            <a href="{{ route('admin.classes.index') }}" class="pm-focus min-h-[44px] px-4 rounded-lg border border-[var(--pm-border)] text-sm font-semibold inline-flex items-center">Semua Kelas</a>
        </div>
    </div>

    @if (session('success'))
        <div role="status" class="p-4 rounded-xl border border-[var(--pm-success)] bg-[var(--pm-success-soft)] text-sm font-medium text-[var(--pm-success)]">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div role="alert" class="p-4 rounded-xl border border-[var(--pm-red)] bg-red-50 dark:bg-red-950/30 text-sm font-medium text-[var(--pm-red)]">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Guru Pengajar -->
        <section class="lg:col-span-5 p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-4">
            <h2 class="text-lg font-bold">Guru Pengajar ({{ $schoolClass->teachers->count() }})</h2>

            @if ($availableTeachers->isNotEmpty())
                <form method="POST" action="{{ route('admin.classes.teachers.assign', $schoolClass) }}" class="flex gap-2">
                    @csrf
                    <select name="user_id" required aria-label="Pilih guru untuk ditambahkan" class="pm-focus flex-1 min-h-[44px] px-3 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm">
                        <option value="">Pilih guru...</option>
                        @foreach ($availableTeachers as $teacher)
                            <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="pm-focus min-h-[44px] px-4 rounded-lg bg-[var(--pm-sky)] text-white text-sm font-semibold shrink-0">Tambah</button>
                </form>
            @else
                <p class="text-xs text-[var(--pm-muted)]">Semua guru aktif sudah ditugaskan ke kelas ini.</p>
            @endif

            @if ($schoolClass->teachers->isEmpty())
                <p class="text-sm text-[var(--pm-muted)] pt-2">Belum ada guru pengajar di kelas ini.</p>
            @else
                <ul class="divide-y divide-[var(--pm-border)]">
                    @foreach ($schoolClass->teachers as $teacher)
                        <li class="py-3 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-sm font-semibold truncate">{{ $teacher->name }}</p>
                                <p class="text-xs text-[var(--pm-muted)] truncate">{{ $teacher->email }}</p>
                            </div>
                            <form method="POST" action="{{ route('admin.classes.teachers.remove', [$schoolClass, $teacher]) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="pm-focus min-h-[36px] px-3 rounded-lg border border-[var(--pm-red)] text-[var(--pm-red)] text-xs font-semibold">Keluarkan</button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <!-- Daftar Murid + Pindah Kelas -->
        <section class="lg:col-span-7 p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-4">
            <h2 class="text-lg font-bold">Daftar Murid ({{ $schoolClass->students->count() }})</h2>

            @if ($availableStudents->isNotEmpty())
                <form method="POST" action="{{ route('admin.classes.students.assign', $schoolClass) }}" class="flex gap-2">
                    @csrf
                    <select name="user_id" required aria-label="Pilih murid untuk ditambahkan" class="pm-focus flex-1 min-h-[44px] px-3 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm">
                        <option value="">Pilih murid...</option>
                        @foreach ($availableStudents as $student)
                            <option value="{{ $student->id }}">{{ $student->name }} ({{ $student->email }})</option>
                        @endforeach
                    </select>
                    <button type="submit" class="pm-focus min-h-[44px] px-4 rounded-lg bg-[var(--pm-maroon)] text-white text-sm font-semibold shrink-0">Masukkan</button>
                </form>
            @else
                <p class="text-xs text-[var(--pm-muted)]">Semua murid aktif sudah tergabung di kelas ini.</p>
            @endif

            @if ($schoolClass->students->isEmpty())
                <p class="text-sm text-[var(--pm-muted)] pt-2">Belum ada murid di kelas ini.</p>
            @else
                <ul class="divide-y divide-[var(--pm-border)]">
                    @foreach ($schoolClass->students as $student)
                        <li class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-sm font-semibold truncate">{{ $student->name }}</p>
                                <p class="text-xs text-[var(--pm-muted)] truncate">{{ $student->email }}</p>
                            </div>
                            <div class="flex flex-wrap items-center gap-2 shrink-0">
                                @if ($otherClasses->isNotEmpty())
                                    <form method="POST" action="{{ route('admin.classes.students.move', [$schoolClass, $student]) }}" class="flex items-center gap-1.5">
                                        @csrf
                                        <select name="target_class_id" required aria-label="Pindahkan {{ $student->name }} ke kelas lain" class="pm-focus min-h-[36px] px-2.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-xs">
                                            <option value="">Pindah ke...</option>
                                            @foreach ($otherClasses as $target)
                                                <option value="{{ $target->id }}">{{ $target->name }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="pm-focus min-h-[36px] px-2.5 rounded-lg border border-[var(--pm-border)] hover:bg-[var(--pm-surface-alt)] text-xs font-semibold">Pindah</button>
                                    </form>
                                @endif

                                <form method="POST" action="{{ route('admin.classes.students.remove', [$schoolClass, $student]) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="pm-focus min-h-[36px] px-3 rounded-lg border border-[var(--pm-red)] text-[var(--pm-red)] text-xs font-semibold">Keluarkan</button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
</div>
@endsection
