<?php

namespace App\Http\Controllers;

use App\Models\DetectiveCase;
use App\Models\Role;
use App\Models\User;
use App\Services\DetectiveService;
use App\Services\GamificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DetectiveController extends Controller
{
    public function index(Request $request, GamificationService $gamification): View
    {
        $user = $request->user();

        if ($user->hasRole(Role::ADMIN)) {
            $evidenceCounts = DB::table('detective_evidence')->select('case_id', DB::raw('COUNT(*) as cnt'))->groupBy('case_id')->pluck('cnt', 'case_id');
            $witnessCounts = DB::table('detective_witnesses')->select('case_id', DB::raw('COUNT(*) as cnt'))->groupBy('case_id')->pluck('cnt', 'case_id');
            $completedCounts = DB::table('detective_progress')->where('is_completed', true)->select('case_id', DB::raw('COUNT(*) as cnt'))->groupBy('case_id')->pluck('cnt', 'case_id');

            $cases = DetectiveCase::orderBy('level_number')->get()->map(function (DetectiveCase $c) use ($evidenceCounts, $witnessCounts, $completedCounts) {
                $c->evidence_count = (int) $evidenceCounts->get($c->id, 0);
                $c->witnesses_count = (int) $witnessCounts->get($c->id, 0);
                $c->completed_players_count = (int) $completedCounts->get($c->id, 0);

                return $c;
            });

            $rawLeaderboard = DB::table('detective_progress')
                ->select('user_id', DB::raw('SUM(best_score) as total_score'), DB::raw('SUM(best_stars) as total_stars'), DB::raw('COUNT(*) as cases_done'))
                ->where('is_completed', true)->groupBy('user_id')->orderByDesc('total_score')->limit(10)->get();

            $users = User::whereIn('id', $rawLeaderboard->pluck('user_id'))->get()->keyBy('id');
            $leaderboard = $rawLeaderboard->map(function ($row) use ($users) {
                $row->user = $users->get($row->user_id);

                return $row;
            });

            return view('admin.detective.index', compact('cases', 'leaderboard'));
        }

        if ($user->hasRole(Role::GURU)) {
            $classes = $user->teachingClasses()->with('students')->orderBy('name')->get();
            $selectedClassId = $request->integer('class_id') ?: $classes->first()?->id;
            $selectedClass = $classes->firstWhere('id', $selectedClassId);
            $students = $selectedClass ? $selectedClass->students : collect();
            $studentIds = $students->pluck('id')->all();

            $progressByStudent = $studentIds !== []
                ? DB::table('detective_progress')->whereIn('user_id', $studentIds)->where('is_completed', true)->get()->groupBy('user_id')
                : collect();

            $achievementCounts = $studentIds !== []
                ? DB::table('detective_player_achievements')->whereIn('user_id', $studentIds)->select('user_id', DB::raw('COUNT(*) as cnt'))->groupBy('user_id')->pluck('cnt', 'user_id')
                : collect();

            $cases = DetectiveCase::orderBy('level_number')->get();
            $sessionsByCase = $studentIds !== []
                ? DB::table('detective_sessions')
                    ->leftJoin('detective_verdicts', 'detective_verdicts.id', '=', 'detective_sessions.selected_verdict_id')
                    ->whereIn('detective_sessions.user_id', $studentIds)
                    ->whereNotNull('detective_sessions.completed_at')
                    ->select('detective_sessions.*', 'detective_verdicts.is_correct as verdict_correct')
                    ->get()->groupBy('case_id')
                : collect();

            $caseInsights = $cases->map(function (DetectiveCase $case) use ($sessionsByCase) {
                $sessions = $sessionsByCase->get($case->id, collect());
                $total = $sessions->count();

                return [
                    'case' => $case,
                    'attempts' => $total,
                    'failed' => $sessions->filter(fn ($s) => ! (bool) ($s->verdict_correct ?? false))->count(),
                    'avg_score' => $total > 0 ? (int) round($sessions->avg('score')) : 0,
                ];
            });

            return view('guru.detective.index', compact('classes', 'selectedClass', 'students', 'progressByStudent', 'achievementCounts', 'caseInsights'));
        }

        $cases = DetectiveCase::where('is_active', true)->orderBy('level_number')->get();
        $progressByCase = DB::table('detective_progress')->where('user_id', $user->id)->get()->keyBy('case_id');

        $prevCompleted = true;
        $caseCards = $cases->map(function (DetectiveCase $c) use ($progressByCase, &$prevCompleted) {
            $prog = $progressByCase->get($c->id);
            $unlocked = $c->level_number === 1 || $prevCompleted;
            $completed = (bool) ($prog?->is_completed ?? false);
            $prevCompleted = $completed;

            return [
                'case' => $c,
                'unlocked' => $unlocked,
                'completed' => $completed,
                'best_score' => (int) ($prog?->best_score ?? 0),
                'best_stars' => (int) ($prog?->best_stars ?? 0),
                'best_trust' => (int) ($prog?->best_trust ?? 0),
            ];
        });

        $completedCount = $caseCards->where('completed', true)->count();
        $allAchievements = DB::table('detective_achievements')->orderBy('id')->get();
        $ownedAchievementIds = DB::table('detective_player_achievements')->where('user_id', $user->id)->pluck('achievement_id')->flip();
        $summary = $gamification->getStudentSummary($user);

        return view('murid.detective.index', compact('caseCards', 'completedCount', 'allAchievements', 'ownedAchievementIds', 'summary'));
    }

    public function updateCase(Request $request, string $caseKey): RedirectResponse
    {
        $detectiveCase = $this->findCase($caseKey);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'difficulty' => ['required', 'in:Mudah,Normal,Sulit,Sangat Sulit'],
            'xp_reward' => ['required', 'integer', 'min:10', 'max:500'],
            'coin_reward' => ['required', 'integer', 'min:0', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $detectiveCase->update([
            'title' => $validated['title'],
            'difficulty' => $validated['difficulty'],
            'xp_reward' => $validated['xp_reward'],
            'coin_reward' => $validated['coin_reward'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', "Kasus {$detectiveCase->level_number} ({$detectiveCase->title}) berhasil diperbarui.");
    }

    public function storeEvidence(Request $request, string $caseKey): RedirectResponse
    {
        $detectiveCase = $this->findCase($caseKey);

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:40', 'alpha_dash'],
            'name' => ['required', 'string', 'max:120'],
            'object_type' => ['required', 'in:notebook,board,recorder,ledger,folder,box,locker'],
            'description' => ['required', 'string', 'max:255'],
            'detail_clue' => ['required', 'string'],
        ]);

        $maxOrder = DB::table('detective_evidence')->where('case_id', $detectiveCase->id)->max('sort_order') ?? 0;
        DB::table('detective_evidence')->insert([
            'case_id' => $detectiveCase->id,
            ...$validated,
            'pos_x' => 240,
            'pos_y' => 200,
            'is_relevant' => true,
            'sort_order' => $maxOrder + 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', "Bukti {$validated['name']} ditambahkan ke Kasus {$detectiveCase->level_number}.");
    }

    public function play(Request $request, string $caseKey, DetectiveService $detective): View
    {
        $detectiveCase = $this->findCase($caseKey);
        abort_unless($detectiveCase->is_active, 404);
        abort_unless($detective->isCaseUnlocked($request->user(), $detectiveCase), 403, 'Selesaikan kasus sebelumnya terlebih dahulu untuk membuka kasus ini.');

        $evidence = DB::table('detective_evidence')->where('case_id', $detectiveCase->id)->orderBy('sort_order')->get();
        $witnesses = DB::table('detective_witnesses')->where('case_id', $detectiveCase->id)->orderBy('sort_order')->get();
        $questionsByWitness = DB::table('detective_questions')->whereIn('witness_id', $witnesses->pluck('id')->all() ?: [0])->orderBy('sort_order')->get()->groupBy('witness_id');
        $witnessNames = $witnesses->pluck('name', 'id');
        $analyses = DB::table('detective_analyses')->where('case_id', $detectiveCase->id)->orderBy('sort_order')->get();
        $verdicts = DB::table('detective_verdicts')->where('case_id', $detectiveCase->id)->orderBy('sort_order')->get();

        $session = $detective->startSession($request->user(), $detectiveCase);
        $detectiveCase->setRelation('evidence', $evidence);

        $casePayload = [
            'session_id' => $session->id,
            'level_number' => $detectiveCase->level_number,
            'title' => $detectiveCase->title,
            'pancasila_value' => $detectiveCase->pancasila_value,
            'difficulty' => $detectiveCase->difficulty,
            'opening_story' => $detectiveCase->opening_story,
            'problem_description' => $detectiveCase->problem_description,
            'location_name' => $detectiveCase->location_name,
            'location_theme' => $detectiveCase->location_theme,
            'evidence' => $evidence->map(fn ($e) => [
                'id' => (int) $e->id,
                'code' => $e->code,
                'name' => $e->name,
                'object_type' => $e->object_type,
                'pos_x' => (int) $e->pos_x,
                'pos_y' => (int) $e->pos_y,
                'inspect_url' => route('murid.detective.inspect', [$session->id, $e->id]),
            ])->values()->all(),
            'witnesses' => $witnesses->map(fn ($w) => [
                'id' => (int) $w->id,
                'name' => $w->name,
                'role_title' => $w->role_title,
                'bio' => $w->bio,
                'avatar_color' => $w->avatar_color,
                'opening_dialogue' => $w->opening_dialogue,
                'questions' => $questionsByWitness->get($w->id, collect())->map(fn ($q) => [
                    'id' => (int) $q->id,
                    'question_text' => $q->question_text,
                    'required_evidence_code' => $q->required_evidence_code,
                    'ask_url' => route('murid.detective.ask', [$session->id, $q->id]),
                ])->values()->all(),
            ])->values()->all(),
            'analyses' => $analyses->map(fn ($a) => [
                'id' => (int) $a->id,
                'witness_name' => $witnessNames->get($a->witness_id, 'Saksi'),
                'statement_text' => $a->statement_text,
                'relation_type' => $a->relation_type,
                'submit_url' => route('murid.detective.analyze', [$session->id, $a->id]),
            ])->values()->all(),
            'verdicts' => $verdicts->map(fn ($v) => [
                'id' => (int) $v->id,
                'conclusion_text' => $v->conclusion_text,
                'action_text' => $v->action_text,
                'submit_url' => route('murid.detective.verdict', [$session->id, $v->id]),
            ])->values()->all(),
        ];

        return view('murid.detective.play', compact('detectiveCase', 'session', 'casePayload'));
    }

    public function inspect(Request $request, int $session, int $evidence, DetectiveService $detective): JsonResponse
    {
        return response()->json($detective->inspectEvidence($detective->findSessionForUser($session, $request->user()), $evidence));
    }

    public function ask(Request $request, int $session, int $question, DetectiveService $detective): JsonResponse
    {
        return response()->json($detective->askQuestion($detective->findSessionForUser($session, $request->user()), $question));
    }

    public function analyze(Request $request, int $session, int $analysis, DetectiveService $detective): JsonResponse
    {
        $validated = $request->validate(['evidence_id' => ['required', 'integer', 'exists:detective_evidence,id']]);

        return response()->json($detective->submitAnalysis($detective->findSessionForUser($session, $request->user()), $analysis, (int) $validated['evidence_id']));
    }

    public function verdict(Request $request, int $session, int $verdict, DetectiveService $detective, GamificationService $gamification): JsonResponse
    {
        return response()->json($detective->submitVerdict($detective->findSessionForUser($session, $request->user()), $verdict, $gamification));
    }

    private function findCase(string $caseKey): DetectiveCase
    {
        return is_numeric($caseKey)
            ? DetectiveCase::findOrFail((int) $caseKey)
            : DetectiveCase::where('slug', $caseKey)->firstOrFail();
    }
}
