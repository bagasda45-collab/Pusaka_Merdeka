<?php

namespace App\Http\Controllers;

use App\Models\Chapter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ChapterController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'status' => (string) $request->query('status', ''),
            'sort' => (string) $request->query('sort', 'order_asc'),
        ];

        $subjects = DB::table('subjects')->get()->keyBy('id');
        $query = Chapter::query()->withCount('materials');

        if ($filters['q'] !== '') {
            $search = $filters['q'];
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($filters['status'] === 'published') {
            $query->where('is_published', true);
        } elseif ($filters['status'] === 'draft') {
            $query->where('is_published', false);
        }

        match ($filters['sort']) {
            'order_desc' => $query->orderByDesc('sort_order')->orderByDesc('id'),
            'title_asc' => $query->orderBy('title'),
            'title_desc' => $query->orderByDesc('title'),
            'materials_desc' => $query->orderByDesc('materials_count')->orderBy('sort_order'),
            'latest' => $query->latest(),
            default => $query->orderBy('sort_order')->orderBy('id'),
        };

        $chapters = $query->paginate(15)->withQueryString();

        $chapters->getCollection()->each(function (Chapter $c) use ($subjects) {
            $c->subject = $subjects->get($c->subject_id);
        });

        return view('admin.chapters.index', compact('chapters', 'filters'));
    }

    public function create(): View
    {
        return view('admin.chapters.create', [
            'subjects' => DB::table('subjects')->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'subject_id' => ['required', 'exists:subjects,id'],
            'title' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['required', 'integer', 'min:1'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        Chapter::create([
            'subject_id' => $validated['subject_id'],
            'title' => $validated['title'],
            'slug' => $this->uniqueSlug($validated['title']),
            'description' => $validated['description'] ?? null,
            'sort_order' => $validated['sort_order'],
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()->route('admin.chapters.index')->with('success', 'Bab pembelajaran berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        $chapter = Chapter::findOrFail($id);

        return view('admin.chapters.edit', [
            'chapter' => $chapter,
            'subjects' => DB::table('subjects')->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $chapter = Chapter::findOrFail($id);

        $validated = $request->validate([
            'subject_id' => ['required', 'exists:subjects,id'],
            'title' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['required', 'integer', 'min:1'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $chapter->update([
            'subject_id' => $validated['subject_id'],
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'sort_order' => $validated['sort_order'],
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()->route('admin.chapters.index')->with('success', 'Bab pembelajaran berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $chapter = Chapter::findOrFail($id);
        $title = $chapter->title;
        $chapter->delete();

        return redirect()->route('admin.chapters.index')->with('success', "Bab {$title} berhasil dihapus.");
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $counter = 2;
        while (Chapter::where('slug', $slug)->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
