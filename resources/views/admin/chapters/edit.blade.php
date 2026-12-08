@extends('layouts.app')

@section('title', 'Edit Bab - Pusaka Merdeka')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div class="flex items-center justify-between gap-4">
        <h1 class="text-2xl font-bold tracking-tight">Edit Bab: {{ $chapter->title }}</h1>
        <a href="{{ route('admin.chapters.index') }}" class="pm-focus min-h-[44px] px-4 rounded-lg border border-[var(--pm-border)] text-sm font-semibold inline-flex items-center">Kembali</a>
    </div>

    @if ($errors->any())
        <div role="alert" class="p-4 rounded-xl border border-[var(--pm-red)] bg-red-50 dark:bg-red-950/30 text-sm text-[var(--pm-red)] space-y-1">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('admin.chapters.update', $chapter) }}" class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label for="subject_id" class="block text-sm font-semibold mb-1.5">Mata Pelajaran</label>
            <select id="subject_id" name="subject_id" required class="pm-focus w-full min-h-[44px] px-3.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm">
                @foreach ($subjects as $subject)
                    <option value="{{ $subject->id }}" @selected((int) old('subject_id', $chapter->subject_id) === $subject->id)>{{ $subject->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
            <div class="sm:col-span-3">
                <label for="title" class="block text-sm font-semibold mb-1.5">Judul Bab</label>
                <input id="title" name="title" type="text" value="{{ old('title', $chapter->title) }}" required class="pm-focus w-full min-h-[44px] px-3.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm" />
            </div>
            <div>
                <label for="sort_order" class="block text-sm font-semibold mb-1.5">Urutan</label>
                <input id="sort_order" name="sort_order" type="number" min="1" value="{{ old('sort_order', $chapter->sort_order) }}" required class="pm-focus w-full min-h-[44px] px-3.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm pm-tabular" />
            </div>
        </div>

        <div>
            <label for="description" class="block text-sm font-semibold mb-1.5">Deskripsi Singkat</label>
            <textarea id="description" name="description" rows="3" class="pm-focus w-full p-3.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm">{{ old('description', $chapter->description) }}</textarea>
        </div>

        <div class="flex items-center gap-2">
            <input id="is_published" name="is_published" type="checkbox" value="1" @checked(old('is_published', $chapter->is_published)) class="pm-focus w-4 h-4 rounded border-[var(--pm-border)] accent-[var(--pm-maroon)]" />
            <label for="is_published" class="text-sm font-medium">Publikasikan bab ini ke murid</label>
        </div>

        <button type="submit" class="pm-focus min-h-[44px] px-5 rounded-lg bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white text-sm font-semibold">Simpan Perubahan</button>
    </form>
</div>
@endsection
