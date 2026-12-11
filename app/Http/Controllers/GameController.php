<?php

namespace App\Http\Controllers;

use App\Models\Chapter;
use App\Models\Game;
use App\Models\GameSession;
use App\Models\Role;
use App\Models\SchoolClass;
use App\Services\GamificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class GameController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user->hasRole(Role::ADMIN)) {
            $games = Game::withCount('sessions')
                ->withCount(['sessions as wins_count' => fn ($q) => $q->where('is_won', true)])
                ->orderBy('id')->get();
            $recentSessions = GameSession::with(['game', 'user'])->latest('played_at')->limit(15)->get();

            return view('admin.games.index', compact('games', 'recentSessions'));
        }

        if ($user->hasRole(Role::GURU)) {
            $classes = $user->teachingClasses()->orderBy('name')->get();
            $selectedClassId = $request->integer('class_id') ?: $classes->first()?->id;
            $selectedClass = $classes->firstWhere('id', $selectedClassId);

            $games = Game::where('is_active', true)->orderBy('id')->get();
            $chapters = Chapter::orderBy('sort_order')->get();
            $classSettings = $selectedClass
                ? DB::table('class_games')->where('class_id', $selectedClass->id)->get()->keyBy('game_id')
                : collect();

            $studentIds = $selectedClass ? $selectedClass->students()->pluck('users.id') : collect();
            $recentSessions = $studentIds->isNotEmpty()
                ? GameSession::with(['game', 'user'])->whereIn('user_id', $studentIds)->latest('played_at')->limit(15)->get()
                : collect();

            return view('guru.games.index', compact('classes', 'selectedClass', 'games', 'chapters', 'classSettings', 'recentSessions'));
        }

        $games = Game::where('is_active', true)->orderBy('id')->get();
        $userSessions = GameSession::with('game')->where('user_id', $user->id)->latest('played_at')->get();
        $statsByGame = $userSessions->groupBy('game_id')->map(fn ($items) => [
            'plays' => $items->count(),
            'wins' => $items->where('is_won', true)->count(),
            'best_score' => $items->max('score') ?? 0,
        ]);

        return view('murid.games.index', [
            'games' => $games,
            'statsByGame' => $statsByGame,
            'recentSessions' => $userSessions->take(10),
        ]);
    }

    public function update(Request $request, string $gameKey): RedirectResponse
    {
        $game = $this->findGame($gameKey);

        $validated = $request->validate([
            'difficulty' => ['required', 'in:mudah,sedang,sulit'],
            'xp_reward' => ['required', 'integer', 'min:0', 'max:500'],
            'coin_reward' => ['required', 'integer', 'min:0', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $game->update([
            'difficulty' => $validated['difficulty'],
            'xp_reward' => $validated['xp_reward'],
            'coin_reward' => $validated['coin_reward'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', "Konfigurasi {$game->name} berhasil diperbarui.");
    }

    public function updateClassSetting(Request $request, int $classId, string $gameKey): RedirectResponse
    {
        $schoolClass = SchoolClass::findOrFail($classId);
        $game = $this->findGame($gameKey);

        $isAssigned = $request->user()->teachingClasses()->where('classes.id', $schoolClass->id)->exists();
        abort_unless($isAssigned, 403, 'Anda tidak ditugaskan pada kelas ini.');

        $validated = $request->validate([
            'chapter_id' => ['nullable', 'exists:chapters,id'],
            'is_required' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        DB::table('class_games')->updateOrInsert(
            ['class_id' => $schoolClass->id, 'game_id' => $game->id],
            [
                'chapter_id' => $validated['chapter_id'] ?? null,
                'is_required' => $request->boolean('is_required'),
                'is_active' => $request->boolean('is_active'),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        return back()->with('success', "Pengaturan {$game->name} untuk kelas {$schoolClass->name} disimpan.");
    }

    public function play(Request $request, string $gameKey, GamificationService $gamification): View|RedirectResponse
    {
        $game = $this->findGame($gameKey);
        abort_unless($game->is_active, 404);

        if (in_array($game->slug, ['pancasila-detective', 'pancasila-quest'], true)) {
            return view('murid.games.coming-soon', compact('game'));
        }

        $viewName = match ($game->slug) {
            'pancasila-puzzle' => 'murid.games.puzzle',
            'pancasila-challenge' => 'murid.games.challenge',
            default => abort(404),
        };

        $data = [
            'game' => $game,
            'recentSessions' => GameSession::where('game_id', $game->id)
                ->where('user_id', $request->user()->id)
                ->latest('played_at')->limit(5)->get(),
        ];

        if ($game->slug === 'pancasila-challenge') {
            $data['summary'] = $gamification->getStudentSummary($request->user());
        }

        if ($game->slug === 'pancasila-puzzle') {
            $progressByLevel = DB::table('word_level_progress')->where('user_id', $request->user()->id)->get()->keyBy('level_id');
            $questionsByLevel = DB::table('word_questions')->where('is_active', true)->orderBy('sort_order')->get()->groupBy('level_id');
            $levels = DB::table('word_levels')->where('is_active', true)->orderBy('level_number')->get();

            $prevCompleted = true;
            $data['wordLevels'] = $levels->map(function ($lvl) use ($progressByLevel, $questionsByLevel, &$prevCompleted) {
                $prog = $progressByLevel->get($lvl->id);
                $unlocked = $lvl->level_number === 1 || $prevCompleted;
                $isCompleted = (bool) ($prog?->is_completed ?? false);
                $prevCompleted = $isCompleted;

                return [
                    'id' => $lvl->id,
                    'level_number' => $lvl->level_number,
                    'name' => $lvl->name,
                    'difficulty' => $lvl->difficulty,
                    'duration_seconds' => $lvl->duration_seconds,
                    'unlocked' => $unlocked,
                    'is_completed' => $isCompleted,
                    'best_score' => (int) ($prog?->best_score ?? 0),
                    'stars' => (int) ($prog?->stars ?? 0),
                    'complete_url' => route('murid.word-puzzle.complete', $lvl->id),
                    'questions' => $questionsByLevel->get($lvl->id, collect())->take(5)->map(fn ($q) => [
                        'id' => $q->id,
                        'word' => strtoupper($q->word),
                        'clue' => $q->clue,
                        'explanation' => $q->explanation,
                    ])->values()->all(),
                ];
            })->values()->all();
        }

        return view($viewName, $data);
    }

    public function storeSession(Request $request, string $gameKey, GamificationService $gamification): JsonResponse|RedirectResponse
    {
        $game = $this->findGame($gameKey);
        abort_unless($game->is_active, 404);
        abort_if(in_array($game->slug, ['pancasila-detective', 'pancasila-quest'], true), 404);

        $validated = $request->validate([
            'mode' => ['nullable', 'string', 'max:60'],
            'score' => ['required', 'integer', 'min:0', 'max:1000'],
            'max_score' => ['nullable', 'integer', 'min:1', 'max:1000'],
            'is_won' => ['required', 'boolean'],
            'duration_seconds' => ['nullable', 'integer', 'min:0', 'max:7200'],
        ]);

        $session = GameSession::create([
            'game_id' => $game->id,
            'user_id' => $request->user()->id,
            'mode' => $validated['mode'] ?? 'standard',
            'score' => $validated['score'],
            'max_score' => $validated['max_score'] ?? 100,
            'is_won' => (bool) $validated['is_won'],
            'duration_seconds' => $validated['duration_seconds'] ?? 0,
            'played_at' => now(),
        ]);

        $xpAwarded = 0;
        $coinAwarded = 0;
        if ($session->is_won) {
            $gamification->recordActivity($request->user(), 'game_win', $session->id, [
                'label' => $game->name,
                'xp' => $game->xp_reward,
                'coins' => $game->coin_reward,
            ]);
            $xpAwarded = $game->xp_reward;
            $coinAwarded = $game->coin_reward;
        }

        if ($request->expectsJson()) {
            return response()->json([
                'saved' => true,
                'session_id' => $session->id,
                'xp_awarded' => $xpAwarded,
                'coin_awarded' => $coinAwarded,
            ]);
        }

        return back()->with('success', $session->is_won
            ? "Selamat! Hasil permainan disimpan (+{$xpAwarded} XP, +{$coinAwarded} Koin)."
            : 'Hasil permainan telah disimpan.');
    }

    public function wordPuzzleIndex(): View
    {
        $questionsByLevel = DB::table('word_questions')->orderBy('sort_order')->get()->groupBy('level_id');
        $levels = DB::table('word_levels')->orderBy('level_number')->get()->map(function ($lvl) use ($questionsByLevel) {
            $lvl->questions = $questionsByLevel->get($lvl->id, collect());

            return $lvl;
        });

        return view('admin.word-puzzle.index', compact('levels'));
    }

    public function storeWordQuestion(Request $request, int $wordLevel): RedirectResponse
    {
        $level = DB::table('word_levels')->where('id', $wordLevel)->first();
        abort_unless($level, 404);

        $validated = $request->validate([
            'word' => ['required', 'string', 'max:40', 'regex:/^[A-Za-z]+$/'],
            'clue' => ['required', 'string', 'max:255'],
            'explanation' => ['nullable', 'string', 'max:500'],
        ]);

        $maxOrder = DB::table('word_questions')->where('level_id', $level->id)->max('sort_order') ?? 0;
        DB::table('word_questions')->insert([
            'level_id' => $level->id,
            'word' => strtoupper($validated['word']),
            'clue' => $validated['clue'],
            'explanation' => $validated['explanation'] ?? null,
            'difficulty' => strtolower($level->difficulty),
            'sort_order' => $maxOrder + 1,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', "Kata {$validated['word']} ditambahkan ke Level {$level->level_number}.");
    }

    public function destroyWordQuestion(int $wordQuestion): RedirectResponse
    {
        $question = DB::table('word_questions')->where('id', $wordQuestion)->first();
        abort_unless($question, 404);
        DB::table('word_questions')->where('id', $wordQuestion)->delete();

        return back()->with('success', "Kata {$question->word} berhasil dihapus.");
    }

    public function completeWordLevel(Request $request, int $wordLevel, GamificationService $gamification): JsonResponse
    {
        $level = DB::table('word_levels')->where('id', $wordLevel)->first();
        abort_unless($level, 404);

        $user = $request->user();
        if ($level->level_number > 1) {
            $prevLevelId = DB::table('word_levels')->where('level_number', $level->level_number - 1)->value('id');
            $prevDone = $prevLevelId && DB::table('word_level_progress')
                ->where('user_id', $user->id)->where('level_id', $prevLevelId)->where('is_completed', true)->exists();
            if (! $prevDone) {
                return response()->json(['message' => 'Selesaikan level sebelumnya terlebih dahulu.'], 403);
            }
        }

        $validated = $request->validate([
            'score' => ['required', 'integer', 'min:0', 'max:1000'],
            'stars' => ['required', 'integer', 'min:1', 'max:3'],
            'duration_seconds' => ['nullable', 'integer', 'min:0', 'max:3600'],
            'attempts' => ['nullable', 'array'],
            'attempts.*.question_id' => ['required', 'exists:word_questions,id'],
            'attempts.*.submitted_answer' => ['required', 'string', 'max:60'],
            'attempts.*.is_correct' => ['required', 'boolean'],
            'attempts.*.time_spent_seconds' => ['nullable', 'integer', 'min:0'],
        ]);

        $xpAwarded = 0;
        $coinAwarded = 0;

        $result = DB::transaction(function () use ($user, $level, $validated, $gamification, &$xpAwarded, &$coinAwarded) {
            $now = now();
            foreach ($validated['attempts'] ?? [] as $row) {
                DB::table('word_attempts')->insert([
                    'user_id' => $user->id,
                    'level_id' => $level->id,
                    'question_id' => $row['question_id'],
                    'submitted_answer' => strtoupper($row['submitted_answer']),
                    'is_correct' => (bool) $row['is_correct'],
                    'time_spent_seconds' => $row['time_spent_seconds'] ?? 0,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            $existing = DB::table('word_level_progress')->where('user_id', $user->id)->where('level_id', $level->id)->first();
            $bestScore = max((int) ($existing->best_score ?? 0), $validated['score']);
            $stars = max((int) ($existing->stars ?? 0), $validated['stars']);

            DB::table('word_level_progress')->updateOrInsert(
                ['user_id' => $user->id, 'level_id' => $level->id],
                [
                    'is_completed' => true,
                    'best_score' => $bestScore,
                    'stars' => $stars,
                    'completed_at' => $existing->completed_at ?? $now,
                    'created_at' => $existing->created_at ?? $now,
                    'updated_at' => $now,
                ]
            );

            $puzzleGame = Game::where('slug', 'pancasila-puzzle')->first();
            if ($puzzleGame) {
                $session = GameSession::create([
                    'game_id' => $puzzleGame->id,
                    'user_id' => $user->id,
                    'mode' => "Susun Kata Level {$level->level_number}",
                    'score' => min(100, $validated['score']),
                    'max_score' => 100,
                    'is_won' => true,
                    'duration_seconds' => $validated['duration_seconds'] ?? 0,
                    'played_at' => $now,
                ]);
                $gamification->recordActivity($user, 'game_win', $session->id, [
                    'label' => "Susun Kata Level {$level->level_number} ({$level->name})",
                    'xp' => $puzzleGame->xp_reward,
                    'coins' => $puzzleGame->coin_reward,
                ]);
                $xpAwarded = $puzzleGame->xp_reward;
                $coinAwarded = $puzzleGame->coin_reward;
            }

            return ['best_score' => $bestScore, 'stars' => $stars];
        });

        return response()->json([
            'saved' => true,
            'best_score' => $result['best_score'],
            'stars' => $result['stars'],
            'next_level_number' => $level->level_number < 10 ? $level->level_number + 1 : null,
            'xp_awarded' => $xpAwarded,
            'coin_awarded' => $coinAwarded,
        ]);
    }

    private function findGame(string $gameKey): Game
    {
        return is_numeric($gameKey)
            ? Game::findOrFail((int) $gameKey)
            : Game::where('slug', $gameKey)->firstOrFail();
    }
}
