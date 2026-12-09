<?php

namespace App\Http\Controllers;

use App\Models\QuestMission;
use App\Models\Role;
use App\Models\User;
use App\Services\QuestService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class QuestController extends Controller
{
    public function index(Request $request, QuestService $questService): View
    {
        $user = $request->user();

        if ($user->hasRole(Role::ADMIN)) {
            $npcCounts = DB::table('quest_npcs')->select('area_id', DB::raw('COUNT(*) as cnt'))->groupBy('area_id')->pluck('cnt', 'area_id');
            $missionCounts = DB::table('quest_missions')->select('area_id', DB::raw('COUNT(*) as cnt'))->groupBy('area_id')->pluck('cnt', 'area_id');
            $puzzleCounts = DB::table('quest_puzzles')->select('area_id', DB::raw('COUNT(*) as cnt'))->groupBy('area_id')->pluck('cnt', 'area_id');

            $areas = DB::table('quest_areas')->orderBy('area_order')->get()->map(function ($a) use ($npcCounts, $missionCounts, $puzzleCounts) {
                $a->npcs_count = (int) $npcCounts->get($a->id, 0);
                $a->missions_count = (int) $missionCounts->get($a->id, 0);
                $a->puzzles_count = (int) $puzzleCounts->get($a->id, 0);

                return $a;
            });

            $missions = QuestMission::orderBy('sort_order')->get();
            $puzzles = DB::table('quest_puzzles')->orderBy('id')->get();
            $achCounts = DB::table('quest_player_achievements')->select('achievement_id', DB::raw('COUNT(*) as cnt'))->groupBy('achievement_id')->pluck('cnt', 'achievement_id');
            $achievements = DB::table('quest_achievements')->orderBy('sort_order')->get()->map(function ($ach) use ($achCounts) {
                $ach->users_count = (int) $achCounts->get($ach->id, 0);

                return $ach;
            });

            $rawLeaderboard = DB::table('quest_player_progress')->orderByDesc('quest_score')->orderByDesc('boss_defeated')->limit(15)->get();
            $users = User::whereIn('id', $rawLeaderboard->pluck('user_id'))->get()->keyBy('id');
            $leaderboard = $rawLeaderboard->map(function ($row) use ($users) {
                $row->user = $users->get($row->user_id);
                $row->completed_missions = json_decode((string) $row->completed_missions, true) ?: [];

                return $row;
            });

            $stats = [
                'total_players' => DB::table('quest_player_progress')->count(),
                'boss_victories' => DB::table('quest_player_progress')->where('boss_defeated', true)->count(),
                'gates_unlocked' => DB::table('quest_player_progress')->where('gate_unlocked', true)->count(),
                'avg_score' => (int) round((float) (DB::table('quest_player_progress')->avg('quest_score') ?? 0)),
            ];

            return view('admin.quest.index', compact('areas', 'missions', 'puzzles', 'achievements', 'leaderboard', 'stats'));
        }

        if ($user->hasRole(Role::GURU)) {
            $classes = $user->teachingClasses()->with('students')->orderBy('name')->get();
            $studentIds = $classes->flatMap(fn ($c) => $c->students->pluck('id'))->unique()->values()->all();

            $relicCounts = $studentIds !== []
                ? DB::table('quest_player_inventory')
                    ->join('quest_items', 'quest_items.id', '=', 'quest_player_inventory.item_id')
                    ->whereIn('quest_player_inventory.user_id', $studentIds)
                    ->select('quest_player_inventory.user_id', 'quest_items.slug')
                    ->get()->groupBy('user_id')
                    ->map(fn ($rows) => count(array_intersect(QuestService::RELIC_SLUGS, $rows->pluck('slug')->all())))
                : collect();

            $achievementCounts = $studentIds !== []
                ? DB::table('quest_player_achievements')->whereIn('user_id', $studentIds)->select('user_id', DB::raw('COUNT(*) as cnt'))->groupBy('user_id')->pluck('cnt', 'user_id')
                : collect();

            $progressRows = ($studentIds !== []
                ? DB::table('quest_player_progress')->whereIn('user_id', $studentIds)->orderByDesc('quest_score')->get()
                : collect())
                ->map(function ($row) {
                    $row->completed_puzzles = json_decode((string) $row->completed_puzzles, true) ?: [];

                    return $row;
                })->keyBy('user_id');

            $summary = [
                'total_students' => count($studentIds),
                'active_players' => $progressRows->count(),
                'boss_defeated' => $progressRows->where('boss_defeated', true)->count(),
                'avg_score' => (int) round((float) ($progressRows->avg('quest_score') ?? 0)),
            ];

            return view('guru.quest.index', compact('classes', 'progressRows', 'relicCounts', 'achievementCounts', 'summary'));
        }

        return view('murid.quest.play', [
            'initialState' => $questService->buildClientPayload($user),
        ]);
    }

    public function updateMission(Request $request, int $id): RedirectResponse
    {
        $questMission = QuestMission::findOrFail($id);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'objective_text' => ['required', 'string', 'max:255'],
            'xp_reward' => ['required', 'integer', 'min:5', 'max:500'],
            'coin_reward' => ['required', 'integer', 'min:0', 'max:500'],
            'score_reward' => ['required', 'integer', 'min:10', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $questMission->update([
            ...$validated,
            'is_active' => (bool) ($validated['is_active'] ?? false),
        ]);

        return back()->with('success', 'Misi Pancasila Quest berhasil diperbarui.');
    }

    public function updatePuzzle(Request $request, int $questPuzzle): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'prompt' => ['required', 'string', 'max:600'],
            'explanation' => ['required', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        DB::table('quest_puzzles')->where('id', $questPuzzle)->update([
            'title' => $validated['title'],
            'prompt' => $validated['prompt'],
            'explanation' => $validated['explanation'],
            'is_active' => (bool) ($validated['is_active'] ?? false),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Konten puzzle Pancasila Quest berhasil diperbarui.');
    }

    public function state(Request $request, QuestService $questService): JsonResponse
    {
        return response()->json($questService->buildClientPayload($request->user()));
    }

    public function savePosition(Request $request, QuestService $questService): JsonResponse
    {
        $validated = $request->validate([
            'current_area_slug' => ['required', 'string', 'max:60'],
            'x' => ['required', 'numeric', 'min:0', 'max:2000'],
            'y' => ['required', 'numeric', 'min:0', 'max:2000'],
            'facing' => ['nullable', 'in:up,down,left,right'],
            'play_seconds' => ['nullable', 'integer', 'min:0', 'max:86400'],
        ]);

        $progress = $questService->savePosition($request->user(), $validated);

        return response()->json([
            'saved' => true,
            'current_area_slug' => $progress->current_area_slug,
            'x' => (float) $progress->player_x,
            'y' => (float) $progress->player_y,
            'discovered_areas' => json_decode((string) $progress->discovered_areas, true) ?: [],
        ]);
    }

    public function talkNpc(Request $request, string $questNpc, QuestService $questService): JsonResponse
    {
        $validated = $request->validate(['line' => ['nullable', 'string', 'max:255']]);

        return response()->json(['ok' => true] + $questService->recordNpcTalk($request->user(), $questNpc, $validated['line'] ?? null));
    }

    public function submitPuzzle(Request $request, string $questPuzzle, QuestService $questService): JsonResponse
    {
        $validated = $request->validate(['answers' => ['required', 'array']]);

        return response()->json($questService->submitPuzzle($request->user(), $questPuzzle, $validated['answers']));
    }

    public function submitBoss(Request $request, QuestService $questService): JsonResponse
    {
        $validated = $request->validate([
            'stage' => ['required', 'integer', 'min:0', 'max:5'],
            'answers' => ['required', 'array'],
        ]);

        $result = $questService->submitBossRound($request->user(), (int) $validated['stage'], $validated['answers']);

        return response()->json($result, ($result['allowed'] ?? true) ? 200 : 422);
    }

    public function restoreHearts(Request $request, QuestService $questService): JsonResponse
    {
        return response()->json([
            'restored' => true,
            'state' => $questService->restoreHearts($request->user()),
        ]);
    }
}
