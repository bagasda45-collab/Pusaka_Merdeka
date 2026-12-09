<?php

namespace App\Http\Controllers;

use App\Models\Badge;
use App\Models\ChallengeTemplate;
use App\Models\Level;
use App\Models\Role;
use App\Models\User;
use App\Services\GamificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class GamificationController extends Controller
{
    public function index(): View
    {
        return view('admin.gamification.index', [
            'levels' => Level::orderBy('level_number')->get(),
            'badges' => Badge::orderBy('id')->get(),
            'challenges' => ChallengeTemplate::orderBy('period_type')->orderBy('id')->get(),
        ]);
    }

    public function updateLevel(Request $request, int $id): RedirectResponse
    {
        $level = Level::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'min_xp' => ['required', 'integer', 'min:0'],
        ]);

        $level->update($validated);

        return back()->with('success', "Level {$level->level_number} ({$level->name}) berhasil diperbarui.");
    }

    public function toggleBadge(int $id): RedirectResponse
    {
        $badge = Badge::findOrFail($id);
        $badge->update(['is_active' => ! $badge->is_active]);

        return back()->with('success', "Status badge {$badge->name} berhasil diubah.");
    }

    public function storeChallenge(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:255'],
            'period_type' => ['required', 'in:daily,weekly'],
            'action_type' => ['required', 'in:material_complete,quiz_complete,quiz_high_score,assignment_submit,game_win'],
            'target_count' => ['required', 'integer', 'min:1', 'max:50'],
            'xp_reward' => ['required', 'integer', 'min:10', 'max:1000'],
            'coin_reward' => ['required', 'integer', 'min:0', 'max:500'],
        ]);

        ChallengeTemplate::create([...$validated, 'is_active' => true]);

        return back()->with('success', 'Template tantangan baru berhasil ditambahkan.');
    }

    public function toggleChallenge(int $id): RedirectResponse
    {
        $challenge = ChallengeTemplate::findOrFail($id);
        $challenge->update(['is_active' => ! $challenge->is_active]);

        return back()->with('success', "Status tantangan {$challenge->title} berhasil diubah.");
    }

    public function leaderboard(Request $request): View
    {
        $scope = $request->string('scope', 'global')->toString();
        if (! in_array($scope, ['global', 'class', 'weekly'], true)) {
            $scope = 'global';
        }

        $user = $request->user();
        $classIds = $user->classes()->pluck('classes.id');
        $muridRoleId = Role::where('name', Role::MURID)->value('id');

        if ($scope === 'weekly') {
            $entries = DB::table('xp_transactions')
                ->join('users', 'users.id', '=', 'xp_transactions.user_id')
                ->leftJoin('student_xp', 'student_xp.user_id', '=', 'users.id')
                ->leftJoin('levels', 'levels.id', '=', 'student_xp.current_level_id')
                ->where('xp_transactions.created_at', '>=', now()->startOfWeek())
                ->where('users.role_id', $muridRoleId)
                ->groupBy('xp_transactions.user_id', 'users.name', 'levels.name')
                ->select('xp_transactions.user_id', 'users.name', 'levels.name as level_name', DB::raw('SUM(xp_transactions.amount) as period_xp'))
                ->orderByDesc('period_xp')->limit(25)->get()
                ->map(fn ($row) => [
                    'user_id' => (int) $row->user_id,
                    'name' => $row->name ?? 'Murid',
                    'level' => $row->level_name ?? 'Beginner',
                    'xp' => (int) $row->period_xp,
                ]);
        } else {
            $query = DB::table('student_xp')
                ->join('users', 'users.id', '=', 'student_xp.user_id')
                ->leftJoin('levels', 'levels.id', '=', 'student_xp.current_level_id')
                ->where('users.role_id', $muridRoleId)
                ->select('student_xp.user_id', 'users.name', 'levels.name as level_name', 'student_xp.total_xp')
                ->orderByDesc('student_xp.total_xp');

            if ($scope === 'class') {
                $classStudentIds = User::whereHas('classes', fn ($q) => $q->whereIn('classes.id', $classIds))->pluck('id')->all();
                $query->whereIn('student_xp.user_id', $classStudentIds ?: [0]);
            }

            $entries = $query->limit(25)->get()->map(fn ($row) => [
                'user_id' => (int) $row->user_id,
                'name' => $row->name ?? 'Murid',
                'level' => $row->level_name ?? 'Beginner',
                'xp' => (int) $row->total_xp,
            ]);
        }

        return view('murid.gamification.leaderboard', [
            'scope' => $scope,
            'entries' => $entries,
            'hasClass' => $classIds->isNotEmpty(),
        ]);
    }

    public function achievements(Request $request, GamificationService $gamification): View
    {
        $user = $request->user();
        $summary = $gamification->getStudentSummary($user);
        $allBadges = Badge::where('is_active', true)->orderBy('id')->get();
        $ownedBadgeIds = $user->badges()->pluck('badges.id')->flip();
        $transactions = DB::table('xp_transactions')
            ->where('user_id', $user->id)
            ->orderByDesc('created_at')->limit(15)->get()
            ->map(function ($tx) {
                $tx->created_at = $tx->created_at ? Carbon::parse($tx->created_at) : null;

                return $tx;
            });

        return view('murid.gamification.achievements', compact('summary', 'allBadges', 'ownedBadgeIds', 'transactions'));
    }
}
