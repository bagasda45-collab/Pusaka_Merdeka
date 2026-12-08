<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <label for="chapter_id" class="block text-sm font-semibold mb-1.5">Bab Terkait (Opsional)</label>
        <select id="chapter_id" name="chapter_id" class="pm-focus w-full min-h-[44px] px-3.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm">
            <option value="">Umum / Tidak terikat bab</option>
            @foreach ($chapters as $chapter)
                <option value="{{ $chapter->id }}" @selected((int) old('chapter_id', $quiz->chapter_id ?? 0) === $chapter->id)>{{ $chapter->sort_order }}. {{ $chapter->title }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="class_id" class="block text-sm font-semibold mb-1.5">Target Kelas (Opsional)</label>
        <select id="class_id" name="class_id" class="pm-focus w-full min-h-[44px] px-3.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm">
            <option value="">Semua Kelas</option>
            @foreach ($classes as $class)
                <option value="{{ $class->id }}" @selected((int) old('class_id', $quiz->class_id ?? 0) === $class->id)>Kelas {{ $class->name }}</option>
            @endforeach
        </select>
    </div>
</div>

<div>
    <label for="title" class="block text-sm font-semibold mb-1.5">Judul Kuis</label>
    <input id="title" name="title" type="text" value="{{ old('title', $quiz->title ?? '') }}" required placeholder="Contoh: Kuis Bab 1: Pancasila sebagai Dasar Negara" class="pm-focus w-full min-h-[44px] px-3.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm" />
</div>

<div>
    <label for="description" class="block text-sm font-semibold mb-1.5">Instruksi Kuis</label>
    <textarea id="description" name="description" rows="3" placeholder="Petunjuk pengerjaan kuis untuk murid..." class="pm-focus w-full p-3.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm">{{ old('description', $quiz->description ?? '') }}</textarea>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <label for="duration_minutes" class="block text-sm font-semibold mb-1.5">Durasi (Menit)</label>
        <input id="duration_minutes" name="duration_minutes" type="number" min="1" max="180" value="{{ old('duration_minutes', $quiz->duration_minutes ?? 15) }}" required class="pm-focus w-full min-h-[44px] px-3.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm pm-tabular" />
    </div>
    <div>
        <label for="passing_score" class="block text-sm font-semibold mb-1.5">Batas Nilai Lulus (KKM)</label>
        <input id="passing_score" name="passing_score" type="number" min="0" max="100" value="{{ old('passing_score', $quiz->passing_score ?? 70) }}" required class="pm-focus w-full min-h-[44px] px-3.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm pm-tabular" />
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <label for="starts_at" class="block text-sm font-semibold mb-1.5">Jadwal Mulai (Opsional)</label>
        <input id="starts_at" name="starts_at" type="datetime-local" value="{{ old('starts_at', isset($quiz) && $quiz->starts_at ? $quiz->starts_at->format('Y-m-d\TH:i') : '') }}" class="pm-focus w-full min-h-[44px] px-3.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm" />
    </div>
    <div>
        <label for="ends_at" class="block text-sm font-semibold mb-1.5">Jadwal Selesai (Opsional)</label>
        <input id="ends_at" name="ends_at" type="datetime-local" value="{{ old('ends_at', isset($quiz) && $quiz->ends_at ? $quiz->ends_at->format('Y-m-d\TH:i') : '') }}" class="pm-focus w-full min-h-[44px] px-3.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm" />
    </div>
</div>

<div class="flex items-center gap-2">
    <input id="is_published" name="is_published" type="checkbox" value="1" @checked(old('is_published', $quiz->is_published ?? false)) class="pm-focus w-4 h-4 rounded border-[var(--pm-border)] accent-[var(--pm-maroon)]" />
    <label for="is_published" class="text-sm font-medium">Publikasikan kuis ini agar dapat dikerjakan murid</label>
</div>
