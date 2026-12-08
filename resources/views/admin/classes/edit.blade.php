@extends('layouts.app')

@section('title', 'Edit Kelas - Pusaka Merdeka')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div class="flex items-center justify-between gap-4">
        <h1 class="text-2xl font-bold tracking-tight">Edit Kelas: {{ $schoolClass->name }}</h1>
        <a href="{{ route('admin.classes.show', $schoolClass) }}" class="pm-focus min-h-[44px] px-4 rounded-lg border border-[var(--pm-border)] text-sm font-semibold inline-flex items-center">Kembali</a>
    </div>

    @if ($errors->any())
        <div role="alert" class="p-4 rounded-xl border border-[var(--pm-red)] bg-red-50 dark:bg-red-950/30 text-sm text-[var(--pm-red)] space-y-1">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('admin.classes.update', $schoolClass) }}" class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label for="name" class="block text-sm font-semibold mb-1.5">Nama Kelas</label>
            <input id="name" name="name" type="text" value="{{ old('name', $schoolClass->name) }}" required class="pm-focus w-full min-h-[44px] px-3.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm" />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="grade_level" class="block text-sm font-semibold mb-1.5">Tingkat</label>
                <input id="grade_level" name="grade_level" type="text" value="{{ old('grade_level', $schoolClass->grade_level) }}" required class="pm-focus w-full min-h-[44px] px-3.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm" />
            </div>
            <div>
                <label for="academic_year" class="block text-sm font-semibold mb-1.5">Tahun Ajaran</label>
                <input id="academic_year" name="academic_year" type="text" value="{{ old('academic_year', $schoolClass->academic_year) }}" required class="pm-focus w-full min-h-[44px] px-3.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm" />
            </div>
        </div>

        <div class="flex items-center gap-2">
            <input id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $schoolClass->is_active)) class="pm-focus w-4 h-4 rounded border-[var(--pm-border)] accent-[var(--pm-maroon)]" />
            <label for="is_active" class="text-sm font-medium">Kelas aktif</label>
        </div>

        <button type="submit" class="pm-focus min-h-[44px] px-5 rounded-lg bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white text-sm font-semibold">Simpan Perubahan</button>
    </form>
</div>
@endsection
