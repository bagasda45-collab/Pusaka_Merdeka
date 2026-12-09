<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Chapter;
use App\Models\Role;
use App\Services\GamificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AssignmentController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user->hasRole(Role::MURID)) {
            $classIds = $user->classes()->pluck('classes.id');
            $assignments = Assignment::with('chapter')
                ->where('is_published', true)
                ->where(fn ($q) => $q->whereNull('class_id')->orWhereIn('class_id', $classIds))
                ->latest()->get();

            $submissions = AssignmentSubmission::where('user_id', $user->id)->get()->keyBy('assignment_id');

            return view('murid.assignments.index', compact('assignments', 'submissions'));
        }

        $assignments = Assignment::with(['chapter', 'schoolClass'])
            ->withCount('submissions')
            ->where('created_by', $user->id)
            ->latest()->paginate(15);

        return view('guru.assignments.index', compact('assignments'));
    }

    public function create(Request $request): View
    {
        return view('guru.assignments.create', [
            'chapters' => Chapter::orderBy('sort_order')->get(),
            'classes' => $request->user()->teachingClasses()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string'],
            'chapter_id' => ['nullable', 'exists:chapters,id'],
            'class_id' => ['nullable', 'exists:classes,id'],
            'due_at' => ['nullable', 'date'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:10240'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $attachmentPath = null;
        $attachmentName = null;
        if ($file = $request->file('attachment')) {
            $attachmentPath = $file->store('assignments', 'public');
            $attachmentName = $file->getClientOriginalName();
        }

        Assignment::create([
            'chapter_id' => $validated['chapter_id'] ?? null,
            'class_id' => $validated['class_id'] ?? null,
            'created_by' => $request->user()->id,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'due_at' => $validated['due_at'] ?? null,
            'attachment_path' => $attachmentPath,
            'attachment_name' => $attachmentName,
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()->route('guru.assignments.index')->with('success', 'Tugas berhasil dibuat.');
    }

    public function show(Request $request, int $id): View
    {
        $assignment = Assignment::findOrFail($id);

        if ($request->user()->hasRole(Role::MURID)) {
            $this->authorizeStudentAccess($request, $assignment);
            $assignment->load(['chapter', 'author']);
            $submission = AssignmentSubmission::where('assignment_id', $assignment->id)
                ->where('user_id', $request->user()->id)->first();

            return view('murid.assignments.show', compact('assignment', 'submission'));
        }

        $this->authorizeOwnership($request, $assignment);
        $assignment->load(['chapter', 'schoolClass', 'submissions.student']);

        return view('guru.assignments.show', compact('assignment'));
    }

    public function edit(Request $request, int $id): View
    {
        $assignment = Assignment::findOrFail($id);
        $this->authorizeOwnership($request, $assignment);

        return view('guru.assignments.edit', [
            'assignment' => $assignment,
            'chapters' => Chapter::orderBy('sort_order')->get(),
            'classes' => $request->user()->teachingClasses()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $assignment = Assignment::findOrFail($id);
        $this->authorizeOwnership($request, $assignment);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string'],
            'chapter_id' => ['nullable', 'exists:chapters,id'],
            'class_id' => ['nullable', 'exists:classes,id'],
            'due_at' => ['nullable', 'date'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:10240'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $attachmentPath = $assignment->attachment_path;
        $attachmentName = $assignment->attachment_name;
        if ($file = $request->file('attachment')) {
            if ($attachmentPath) {
                Storage::disk('public')->delete($attachmentPath);
            }
            $attachmentPath = $file->store('assignments', 'public');
            $attachmentName = $file->getClientOriginalName();
        }

        $assignment->update([
            'chapter_id' => $validated['chapter_id'] ?? null,
            'class_id' => $validated['class_id'] ?? null,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'due_at' => $validated['due_at'] ?? null,
            'attachment_path' => $attachmentPath,
            'attachment_name' => $attachmentName,
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()->route('guru.assignments.show', $assignment)->with('success', 'Tugas berhasil diperbarui.');
    }

    public function destroy(Request $request, int $id): RedirectResponse
    {
        $assignment = Assignment::findOrFail($id);
        $this->authorizeOwnership($request, $assignment);
        if ($assignment->attachment_path) {
            Storage::disk('public')->delete($assignment->attachment_path);
        }
        $title = $assignment->title;
        $assignment->delete();

        return redirect()->route('guru.assignments.index')->with('success', "Tugas {$title} berhasil dihapus.");
    }

    public function submit(Request $request, int $id, GamificationService $gamification): RedirectResponse
    {
        $assignment = Assignment::findOrFail($id);
        $this->authorizeStudentAccess($request, $assignment);

        $validated = $request->validate([
            'submission_text' => ['nullable', 'string', 'max:5000'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:10240'],
        ]);

        $existing = AssignmentSubmission::where('assignment_id', $assignment->id)
            ->where('user_id', $request->user()->id)->first();

        if (! $request->filled('submission_text') && ! $request->hasFile('file') && ! $existing?->file_path) {
            return back()->withErrors(['submission_text' => 'Tuliskan jawaban atau unggah file tugas Anda.']);
        }

        $filePath = $existing?->file_path;
        $fileName = $existing?->file_name;
        if ($file = $request->file('file')) {
            if ($filePath) {
                Storage::disk('public')->delete($filePath);
            }
            $filePath = $file->store("submissions/{$assignment->id}", 'public');
            $fileName = $file->getClientOriginalName();
        }

        AssignmentSubmission::updateOrCreate(
            ['assignment_id' => $assignment->id, 'user_id' => $request->user()->id],
            [
                'submission_text' => $validated['submission_text'] ?? null,
                'file_path' => $filePath,
                'file_name' => $fileName,
                'status' => 'submitted',
                'submitted_at' => now(),
            ]
        );

        $gamification->recordActivity($request->user(), 'assignment_submit', $assignment->id);

        return back()->with('success', 'Tugas berhasil dikumpulkan.');
    }

    public function grade(Request $request, int $assignmentId, int $submissionId): RedirectResponse
    {
        $assignment = Assignment::findOrFail($assignmentId);
        $submission = AssignmentSubmission::findOrFail($submissionId);
        $this->authorizeOwnership($request, $assignment);
        abort_unless($submission->assignment_id === $assignment->id, 404);

        $validated = $request->validate([
            'score' => ['required', 'integer', 'min:0', 'max:100'],
            'feedback' => ['nullable', 'string', 'max:2000'],
        ]);

        $submission->update([
            'score' => $validated['score'],
            'feedback' => $validated['feedback'] ?? null,
            'status' => 'graded',
            'graded_at' => now(),
            'graded_by' => $request->user()->id,
        ]);

        return back()->with('success', "Nilai untuk {$submission->student->name} berhasil disimpan.");
    }

    private function authorizeOwnership(Request $request, Assignment $assignment): void
    {
        abort_unless($assignment->created_by === $request->user()->id, 403, 'Anda hanya dapat mengelola tugas yang Anda buat sendiri.');
    }

    private function authorizeStudentAccess(Request $request, Assignment $assignment): void
    {
        abort_unless($assignment->is_published, 404);
        if ($assignment->class_id !== null) {
            $inClass = $request->user()->classes()->where('classes.id', $assignment->class_id)->exists();
            abort_unless($inClass, 403, 'Tugas ini tidak ditujukan untuk kelas Anda.');
        }
    }
}
