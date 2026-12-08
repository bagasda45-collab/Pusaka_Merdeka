<div>
    <label for="chapter_id" class="block text-sm font-semibold mb-1.5">Bab Pembelajaran</label>
    <select id="chapter_id" name="chapter_id" required class="pm-focus w-full min-h-[44px] px-3.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm">
        <option value="">Pilih bab...</option>
        @foreach ($chapters as $chapter)
            <option value="{{ $chapter->id }}" @selected((int) old('chapter_id', $material->chapter_id ?? 0) === $chapter->id)>
                {{ $chapter->sort_order }}. {{ $chapter->title }}
            </option>
        @endforeach
    </select>
</div>

<div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
    <div class="sm:col-span-3">
        <label for="title" class="block text-sm font-semibold mb-1.5">Judul Materi</label>
        <input id="title" name="title" type="text" value="{{ old('title', $material->title ?? '') }}" required placeholder="Contoh: Makna Bhinneka Tunggal Ika" class="pm-focus w-full min-h-[44px] px-3.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm" />
    </div>
    <div>
        <label for="sort_order" class="block text-sm font-semibold mb-1.5">Urutan</label>
        <input id="sort_order" name="sort_order" type="number" min="1" value="{{ old('sort_order', $material->sort_order ?? 1) }}" required class="pm-focus w-full min-h-[44px] px-3.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm pm-tabular" />
    </div>
</div>

<div>
    <label for="summary" class="block text-sm font-semibold mb-1.5">Ringkasan Materi</label>
    <input id="summary" name="summary" type="text" value="{{ old('summary', $material->summary ?? '') }}" placeholder="Ringkasan singkat isi materi (opsional)" class="pm-focus w-full min-h-[44px] px-3.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm" />
</div>

<div>
    <label for="content" class="block text-sm font-semibold mb-1.5">Isi Materi Pembelajaran</label>
    <textarea id="content" name="content" rows="8" required placeholder="Tuliskan penjelasan materi secara lengkap..." class="pm-focus w-full p-3.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm leading-relaxed">{{ old('content', $material->content ?? '') }}</textarea>
</div>

<div>
    <label for="attachments" class="block text-sm font-semibold mb-1.5">Unggah Lampiran (Opsional)</label>
    <input id="attachments" name="attachments[]" type="file" multiple accept=".jpg,.jpeg,.png,.webp,.pdf,.mp4" class="pm-focus block w-full text-sm text-[var(--pm-muted)] file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border file:border-[var(--pm-border)] file:text-xs file:font-semibold file:bg-[var(--pm-surface-alt)] file:text-[var(--pm-text)]" />
    <p class="text-xs text-[var(--pm-muted)] mt-1">Mendukung JPG, PNG, WEBP, PDF, atau MP4 (maksimal 10 MB per file).</p>
</div>

<div class="flex items-center gap-2">
    <input id="is_published" name="is_published" type="checkbox" value="1" @checked(old('is_published', $material->is_published ?? true)) class="pm-focus w-4 h-4 rounded border-[var(--pm-border)] accent-[var(--pm-maroon)]" />
    <label for="is_published" class="text-sm font-medium">Publikasikan materi ke murid (hapus centang untuk simpan sebagai draft)</label>
</div>
