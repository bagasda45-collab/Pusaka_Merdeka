<?php

namespace App\Http\Controllers;

use App\Models\Chapter;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\Role;
use App\Models\SchoolClass;
use App\Services\GamificationService;
use App\Services\QuizService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuizController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user->hasRole(Role::MURID)) {
            $classIds = $user->classes()->pluck('classes.id');
            $quizzes = Quiz::with('chapter')->withCount('questions')
                ->where('is_published', true)
                ->where(fn ($q) => $q->whereNull('class_id')->orWhereIn('class_id', $classIds))
                ->latest()->get();

            $myAttempts = QuizAttempt::where('user_id', $user->id)->latest('submitted_at')->get()->groupBy('quiz_id');

            return view('murid.quizzes.index', compact('quizzes', 'myAttempts'));
        }

        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'status' => (string) $request->query('status', ''),
            'sort' => (string) $request->query('sort', 'latest'),
        ];

        $isGuru = $user->hasRole(Role::GURU);
        $query = Quiz::with($isGuru ? ['chapter', 'schoolClass'] : ['chapter', 'schoolClass', 'author'])
            ->withCount(['questions', 'attempts']);

        if ($isGuru) {
            $query->where('created_by', $user->id);
        }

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
            'oldest' => $query->oldest(),
            'title_asc' => $query->orderBy('title'),
            'title_desc' => $query->orderByDesc('title'),
            'questions_desc' => $query->orderByDesc('questions_count')->latest(),
            'attempts_desc' => $query->orderByDesc('attempts_count')->latest(),
            default => $query->latest(),
        };

        $quizzes = $query->paginate(15)->withQueryString();

        return view($isGuru ? 'guru.quizzes.index' : 'admin.quizzes.index', compact('quizzes', 'filters'));
    }

    public function show(Request $request, int $id): View
    {
        $quiz = Quiz::findOrFail($id);
        $this->authorizeStudentAccess($request, $quiz);
        $quiz->load(['chapter', 'questions.options']);

        $attempts = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('user_id', $request->user()->id)
            ->latest('submitted_at')->get();

        return view('murid.quizzes.show', compact('quiz', 'attempts'));
    }

    public function submit(Request $request, int $id, QuizService $quizService, GamificationService $gamification): RedirectResponse
    {
        $quiz = Quiz::findOrFail($id);
        $this->authorizeStudentAccess($request, $quiz);
        if (! $quiz->isAvailableNow()) {
            return back()->withErrors(['error' => 'Kuis tidak sedang berada dalam jadwal pengerjaan.']);
        }

        $validated = $request->validate([
            'answers' => ['required', 'array'],
            'answers.*' => ['required', 'integer', 'exists:question_options,id'],
        ]);

        $attempt = $quizService->gradeAttempt($quiz, $request->user(), $validated['answers']);
        $gamification->recordActivity($request->user(), 'quiz_complete', $quiz->id, ['score' => $attempt->score]);

        return redirect()->route('murid.quizzes.result', [$quiz, $attempt])->with('success', 'Kuis berhasil dikumpulkan.');
    }

    public function result(Request $request, int $quizId, int $attemptId): View
    {
        $quiz = Quiz::findOrFail($quizId);
        $attempt = QuizAttempt::findOrFail($attemptId);
        abort_unless($attempt->quiz_id === $quiz->id && $attempt->user_id === $request->user()->id, 403);
        $attempt->load(['answers.question.options', 'answers.option']);

        return view('murid.quizzes.result', compact('quiz', 'attempt'));
    }

    public function create(Request $request): View
    {
        $isGuru = $request->user()->hasRole(Role::GURU);

        return view($isGuru ? 'guru.quizzes.create' : 'admin.quizzes.create', [
            'chapters' => Chapter::orderBy('sort_order')->get(),
            'classes' => $isGuru
                ? $request->user()->teachingClasses()->orderBy('name')->get()
                : SchoolClass::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
            'chapter_id' => ['nullable', 'exists:chapters,id'],
            'class_id' => ['nullable', 'exists:classes,id'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:180'],
            'passing_score' => ['required', 'integer', 'min:0', 'max:100'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $quiz = Quiz::create([
            'chapter_id' => $validated['chapter_id'] ?? null,
            'class_id' => $validated['class_id'] ?? null,
            'created_by' => $request->user()->id,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'duration_minutes' => $validated['duration_minutes'],
            'passing_score' => $validated['passing_score'],
            'starts_at' => $validated['starts_at'] ?? null,
            'ends_at' => $validated['ends_at'] ?? null,
            'is_published' => $request->boolean('is_published'),
        ]);

        $prefix = $request->user()->hasRole(Role::GURU) ? 'guru' : 'admin';

        return redirect()->route("{$prefix}.quizzes.edit", $quiz)->with('success', 'Kuis berhasil dibuat. Tambahkan pertanyaan di bawah.');
    }

    public function edit(Request $request, int $id): View
    {
        $quiz = Quiz::findOrFail($id);
        $this->authorizeIfGuru($request, $quiz);
        $quiz->load(['questions.options', 'attempts.user']);
        $isGuru = $request->user()->hasRole(Role::GURU);

        return view($isGuru ? 'guru.quizzes.edit' : 'admin.quizzes.edit', [
            'quiz' => $quiz,
            'chapters' => Chapter::orderBy('sort_order')->get(),
            'classes' => $isGuru
                ? $request->user()->teachingClasses()->orderBy('name')->get()
                : SchoolClass::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $quiz = Quiz::findOrFail($id);
        $this->authorizeIfGuru($request, $quiz);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
            'chapter_id' => ['nullable', 'exists:chapters,id'],
            'class_id' => ['nullable', 'exists:classes,id'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:180'],
            'passing_score' => ['required', 'integer', 'min:0', 'max:100'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $quiz->update([
            'chapter_id' => $validated['chapter_id'] ?? null,
            'class_id' => $validated['class_id'] ?? null,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'duration_minutes' => $validated['duration_minutes'],
            'passing_score' => $validated['passing_score'],
            'starts_at' => $validated['starts_at'] ?? null,
            'ends_at' => $validated['ends_at'] ?? null,
            'is_published' => $request->boolean('is_published'),
        ]);

        return back()->with('success', 'Pengaturan kuis berhasil diperbarui.');
    }

    public function destroy(Request $request, int $id): RedirectResponse
    {
        $quiz = Quiz::findOrFail($id);
        $this->authorizeIfGuru($request, $quiz);
        $title = $quiz->title;
        $quiz->delete();
        $prefix = $request->user()->hasRole(Role::GURU) ? 'guru' : 'admin';

        return redirect()->route("{$prefix}.quizzes.index")->with('success', "Kuis {$title} berhasil dihapus.");
    }

    public function storeQuestion(Request $request, int $id, QuizService $quizService): RedirectResponse
    {
        $quiz = Quiz::findOrFail($id);
        $this->authorizeIfGuru($request, $quiz);

        $validated = $request->validate([
            'question_text' => ['required', 'string'],
            'category' => ['nullable', 'string', 'max:100'],
            'difficulty' => ['required', 'in:mudah,sedang,sulit'],
            'explanation' => ['nullable', 'string'],
            'options' => ['required', 'array', 'size:4'],
            'options.*' => ['required', 'string'],
            'correct_option' => ['required', 'integer', 'min:0', 'max:3'],
        ]);

        $quizService->addQuestionWithOptions($quiz, $request->user(), $validated);

        return back()->with('success', 'Pertanyaan baru berhasil ditambahkan ke kuis.');
    }

    public function destroyQuestion(Request $request, int $quizId, int $questionId): RedirectResponse
    {
        $quiz = Quiz::findOrFail($quizId);
        $question = Question::findOrFail($questionId);
        $this->authorizeIfGuru($request, $quiz);
        abort_unless($question->quiz_id === $quiz->id, 404);
        $question->delete();

        return back()->with('success', 'Pertanyaan berhasil dihapus.');
    }

    private function authorizeIfGuru(Request $request, Quiz $quiz): void
    {
        if ($request->user()->hasRole(Role::GURU) && $quiz->created_by !== $request->user()->id) {
            abort(403, 'Anda hanya dapat mengelola kuis yang Anda buat sendiri.');
        }
    }

    private function authorizeStudentAccess(Request $request, Quiz $quiz): void
    {
        abort_unless($quiz->is_published, 404);
        if ($quiz->class_id !== null) {
            $inClass = $request->user()->classes()->where('classes.id', $quiz->class_id)->exists();
            abort_unless($inClass, 403, 'Kuis ini tidak ditujukan untuk kelas Anda.');
        }
    }
}
