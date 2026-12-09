<?php

namespace App\Http\Controllers;

use App\Models\Chapter;
use App\Models\Material;
use App\Models\MaterialAttachment;
use App\Models\Role;
use App\Services\GamificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MaterialController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user->hasRole(Role::MURID)) {
            $chapters = Chapter::where('is_published', true)
                ->with(['materials' => fn ($q) => $q->where('is_published', true)->orderBy('sort_order')])
                ->orderBy('sort_order')
                ->get();

            $completedMaterialIds = DB::table('material_progress')
                ->where('user_id', $user->id)
                ->pluck('material_id')
                ->flip();

            return view('murid.materials.index', compact('chapters', 'completedMaterialIds'));
        }

        if ($user->hasRole(Role::GURU)) {
            $materials = Material::with('chapter')
                ->withCount('attachments')
                ->where('created_by', $user->id)
                ->orderBy('chapter_id')
                ->orderBy('sort_order')
                ->paginate(15);

            return view('guru.materials.index', compact('materials'));
        }

        $query = Material::with(['chapter', 'author'])->withCount('attachments')->orderBy('chapter_id')->orderBy('sort_order');
        if ($chapterId = $request->integer('chapter_id')) {
            $query->where('chapter_id', $chapterId);
        }
        $status = $request->string('status')->toString();
        if ($status === 'published') {
            $query->where('is_published', true);
        } elseif ($status === 'draft') {
            $query->where('is_published', false);
        }

        return view('admin.materials.index', [
            'materials' => $query->paginate(15)->withQueryString(),
            'chapters' => Chapter::orderBy('sort_order')->get(),
            'filters' => ['chapter_id' => $chapterId ?: null, 'status' => $status],
        ]);
    }

    public function show(Request $request, int $id): View
    {
        $material = Material::with(['chapter', 'attachments', 'author'])->findOrFail($id);
        abort_unless($material->is_published && $material->chapter?->is_published, 404);

        $isCompleted = DB::table('material_progress')
            ->where('user_id', $request->user()->id)
            ->where('material_id', $material->id)
            ->exists();

        return view('murid.materials.show', compact('material', 'isCompleted'));
    }

    public function complete(Request $request, int $id, GamificationService $gamification): RedirectResponse
    {
        $material = Material::findOrFail($id);
        abort_unless($material->is_published && $material->chapter?->is_published, 404);

        $now = now();
        DB::table('material_progress')->updateOrInsert(
            ['user_id' => $request->user()->id, 'material_id' => $material->id],
            ['completed_at' => $now, 'created_at' => $now, 'updated_at' => $now]
        );

        $gamification->recordActivity($request->user(), 'material_complete', $material->id);

        return back()->with('success', 'Materi ditandai selesai. Progres belajar dan XP Anda telah diperbarui.');
    }

    public function create(Request $request): View
    {
        $prefix = $request->user()->hasRole(Role::GURU) ? 'guru' : 'admin';

        return view("{$prefix}.materials.create", [
            'chapters' => Chapter::orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'chapter_id' => ['required', 'exists:chapters,id'],
            'title' => ['required', 'string', 'max:180'],
            'summary' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'sort_order' => ['required', 'integer', 'min:1'],
            'is_published' => ['nullable', 'boolean'],
            'attachments.*' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf,mp4', 'max:10240'],
        ]);

        $isPublished = $request->boolean('is_published');
        $material = Material::create([
            'chapter_id' => $validated['chapter_id'],
            'created_by' => $request->user()->id,
            'title' => $validated['title'],
            'slug' => $this->uniqueSlug($validated['title']),
            'summary' => $validated['summary'] ?? null,
            'content' => $validated['content'],
            'sort_order' => $validated['sort_order'],
            'is_published' => $isPublished,
            'published_at' => $isPublished ? now() : null,
        ]);

        $this->storeAttachments($request, $material);
        $prefix = $request->user()->hasRole(Role::GURU) ? 'guru' : 'admin';

        return redirect()->route("{$prefix}.materials.index")->with('success', 'Materi pembelajaran berhasil ditambahkan.');
    }

    public function edit(Request $request, int $id): View
    {
        $material = Material::with('attachments')->findOrFail($id);
        $this->authorizeIfGuru($request, $material);
        $prefix = $request->user()->hasRole(Role::GURU) ? 'guru' : 'admin';

        return view("{$prefix}.materials.edit", [
            'material' => $material,
            'chapters' => Chapter::orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $material = Material::findOrFail($id);
        $this->authorizeIfGuru($request, $material);

        $validated = $request->validate([
            'chapter_id' => ['required', 'exists:chapters,id'],
            'title' => ['required', 'string', 'max:180'],
            'summary' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'sort_order' => ['required', 'integer', 'min:1'],
            'is_published' => ['nullable', 'boolean'],
            'attachments.*' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf,mp4', 'max:10240'],
        ]);

        $isPublished = $request->boolean('is_published');
        $material->update([
            'chapter_id' => $validated['chapter_id'],
            'title' => $validated['title'],
            'summary' => $validated['summary'] ?? null,
            'content' => $validated['content'],
            'sort_order' => $validated['sort_order'],
            'is_published' => $isPublished,
            'published_at' => $isPublished ? ($material->published_at ?? now()) : null,
        ]);

        $this->storeAttachments($request, $material);
        $prefix = $request->user()->hasRole(Role::GURU) ? 'guru' : 'admin';

        return redirect()->route("{$prefix}.materials.edit", $material)->with('success', 'Materi pembelajaran berhasil diperbarui.');
    }

    public function destroy(Request $request, int $id): RedirectResponse
    {
        $material = Material::findOrFail($id);
        $this->authorizeIfGuru($request, $material);

        foreach ($material->attachments as $attachment) {
            Storage::disk('public')->delete($attachment->file_path);
        }

        $title = $material->title;
        $material->delete();
        $prefix = $request->user()->hasRole(Role::GURU) ? 'guru' : 'admin';

        return redirect()->route("{$prefix}.materials.index")->with('success', "Materi {$title} berhasil dihapus.");
    }

    public function destroyAttachment(Request $request, int $materialId, int $attachmentId): RedirectResponse
    {
        $material = Material::findOrFail($materialId);
        $attachment = MaterialAttachment::findOrFail($attachmentId);
        $this->authorizeIfGuru($request, $material);
        abort_unless($attachment->material_id === $material->id, 404);

        Storage::disk('public')->delete($attachment->file_path);
        $attachment->delete();

        return back()->with('success', 'Lampiran materi berhasil dihapus.');
    }

    private function authorizeIfGuru(Request $request, Material $material): void
    {
        if ($request->user()->hasRole(Role::GURU) && $material->created_by !== $request->user()->id) {
            abort(403, 'Anda hanya dapat mengelola materi yang Anda buat sendiri.');
        }
    }

    private function storeAttachments(Request $request, Material $material): void
    {
        if (! $request->hasFile('attachments')) {
            return;
        }

        foreach ($request->file('attachments') as $file) {
            if (! $file) {
                continue;
            }
            $path = $file->store("materials/{$material->id}", 'public');
            $mime = $file->getMimeType() ?? 'application/octet-stream';
            $type = str_starts_with($mime, 'image/') ? 'image' : (str_starts_with($mime, 'video/') ? 'video' : 'document');

            $material->attachments()->create([
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'file_type' => $type,
                'mime_type' => $mime,
                'file_size' => $file->getSize(),
            ]);
        }
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $counter = 2;
        while (Material::where('slug', $slug)->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
