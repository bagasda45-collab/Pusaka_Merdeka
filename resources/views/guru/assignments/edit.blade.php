@extends('layouts.app')

@section('title', 'Edit Tugas - Pusaka Merdeka')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div class="flex items-center justify-between gap-4">
        <h1 class="text-2xl font-bold tracking-tight">Edit Tugas: {{ $assignment->title }}</h1>
        <a href="{{ route('guru.assignments.show', $assignment) }}" class="pm-focus min-h-[44px] px-4 rounded-lg border border-[var(--pm-border)] text-sm font-semibold inline-flex items-center">Kembali</a>
    </div>

    @if ($errors->any())
        <div role="alert" class="p-4 rounded-xl border border-[var(--pm-red)] bg-red-50 dark:bg-red-950/30 text-sm text-[var(--pm-red)]">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('guru.assignments.update', $assignment) }}" enctype="multipart/form-data" class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-5">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="chapter_id" class="block text-sm font-semibold mb-1.5">Bab Terkait (Opsional)</label>
                <select id="chapter_id" name="chapter_id" class="pm-focus w-full min-h-[44px] px-3.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm">
                    <option value="">Umum</option>
                    @foreach ($chapters as $chapter)
                        <option value="{{ $chapter->id }}" @selected((int) old('chapter_id', $assignment->chapter_id) === $chapter->id)>{{ $chapter->sort_order }}. {{ $chapter->title }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="class_id" class="block text-sm font-semibold mb-1.5">Target Kelas (Opsional)</label>
                <select id="class_id" name="class_id" class="pm-focus w-full min-h-[44px] px-3.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm">
                    <option value="">Semua Kelas</option>
                    @foreach ($classes as $class)
                        <option value="{{ $class->id }}" @selected((int) old('class_id', $assignment->class_id) === $class->id)>Kelas {{ $class->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label for="title" class="block text-sm font-semibold mb-1.5">Judul Tugas</label>
            <input id="title" name="title" type="text" value="{{ old('title', $assignment->title) }}" required class="pm-focus w-full min-h-[44px] px-3.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm" />
        </div>

        <div>
            <label for="description" class="block text-sm font-semibold mb-1.5">Instruksi Tugas</label>
            <textarea id="description" name="description" rows="6" required class="pm-focus w-full p-3.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm">{{ old('description', $assignment->description) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="due_at" class="block text-sm font-semibold mb-1.5">Tenggat Pengumpulan (Opsional)</label>
                <input id="due_at" name="due_at" type="datetime-local" value="{{ old('due_at', $assignment->due_at?->format('Y-m-d\TH:i')) }}" class="pm-focus w-full min-h-[44px] px-3.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm" />
            </div>
            <div>
                <label for="attachment" class="block text-sm font-semibold mb-1.5">Ganti Lampiran (Opsional)</label>
                <input id="attachment" name="attachment" type="file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" class="pm-focus block w-full text-sm text-[var(--pm-muted)] file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border file:border-[var(--pm-border)] file:text-xs file:font-semibold" />
            </div>
        </div>

        <div class="flex items-center gap-2">
            <input id="is_published" name="is_published" type="checkbox" value="1" @checked(old('is_published', $assignment->is_published)) class="pm-focus w-4 h-4 rounded border-[var(--pm-border)] accent-[var(--pm-maroon)]" />
            <label for="is_published" class="text-sm font-medium">Publikasikan tugas ini ke murid</label>
        </div>

        <button type="submit" class="pm-focus min-h-[44px] px-5 rounded-lg bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white text-sm font-semibold">Simpan Perubahan</button>
    </form>
</div>
@endsection
