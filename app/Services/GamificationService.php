<?php

namespace App\Services;

use App\Models\AssignmentSubmission;
use App\Models\Badge;
use App\Models\ChallengeTemplate;
use App\Models\Level;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class GamificationService
{
    public function awardXp(
        User $user,
        int $amount,
        string $sourceType,
        ?int $sourceId,
        string $description,
        ?string $idempotencyKey = null
    ): bool {
        if ($amount <= 0) {
            return false;
        }

        return DB::transaction(function () use ($user, $amount, $sourceType, $sourceId, $description, $idempotencyKey) {
            if ($idempotencyKey && DB::table('xp_transactions')->where('idempotency_key', $idempotencyKey)->exists()) {
                return false;
            }

            $now = now();
            DB::table('xp_transactions')->insert([
                'user_id' => $user->id,
                'amount' => $amount,
                'source_type' => $sourceType,
                'source_id' => $sourceId,
                'idempotency_key' => $idempotencyKey,
                'description' => $description,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $existing = DB::table('student_xp')->where('user_id', $user->id)->first();
            $newTotal = (int) ($existing->total_xp ?? 0) + $amount;
            $level = Level::where('min_xp', '<=', $newTotal)->orderByDesc('min_xp')->first();

            DB::table('student_xp')->updateOrInsert(
                ['user_id' => $user->id],
                [
                    'total_xp' => $newTotal,
                    'current_level_id' => $level?->id,
                    'created_at' => $existing->created_at ?? $now,
                    'updated_at' => $now,
                ]
            );

            return true;
        });
    }

    public function awardCoins(
        User $user,
        int $amount,
        string $sourceType,
        ?int $sourceId,
        string $description,
        ?string $idempotencyKey = null
    ): bool {
        if ($amount <= 0) {
            return false;
        }

        return DB::transaction(function () use ($user, $amount, $sourceType, $sourceId, $description, $idempotencyKey) {
            if ($idempotencyKey && DB::table('coin_transactions')->where('idempotency_key', $idempotencyKey)->exists()) {
                return false;
            }

            $now = now();
            DB::table('coin_transactions')->insert([
                'user_id' => $user->id,
                'amount' => $amount,
                'source_type' => $sourceType,
                'source_id' => $sourceId,
                'idempotency_key' => $idempotencyKey,
                'description' => $description,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $existing = DB::table('student_coins')->where('user_id', $user->id)->first();
            DB::table('student_coins')->updateOrInsert(
                ['user_id' => $user->id],
                [
                    'balance' => (int) ($existing->balance ?? 0) + $amount,
                    'created_at' => $existing->created_at ?? $now,
                    'updated_at' => $now,
                ]
            );

            return true;
        });
    }

    public function recordActivity(User $user, string $actionType, ?int $sourceId = null, array $meta = []): void
    {
        $awarded = match ($actionType) {
            'material_complete' => $this->handleMaterialComplete($user, $sourceId),
            'quiz_complete' => $this->handleQuizComplete($user, $sourceId, (int) ($meta['score'] ?? 0)),
            'assignment_submit' => $this->handleAssignmentSubmit($user, $sourceId),
            'game_win', 'quest_mission', 'quest_boss_victory', 'quest_achievement' => $this->handleGameWin(
                $user,
                $sourceId,
                (string) ($meta['label'] ?? 'Game Edukatif'),
                (int) ($meta['xp'] ?? 50),
                (int) ($meta['coins'] ?? 20),
                $actionType
            ),
            default => false,
        };

        if ($awarded) {
            $this->advanceChallenges($user, $actionType);
        }

        if ($actionType === 'quiz_complete' && (int) ($meta['score'] ?? 0) >= 80) {
            $this->advanceChallenges($user, 'quiz_high_score');
        }

        $this->evaluateBadges($user);
    }

    public function getStudentSummary(User $user): array
    {
        $now = now();
        $xpRow = DB::table('student_xp')->where('user_id', $user->id)->first();
        if (! $xpRow) {
            $firstLevelId = Level::orderBy('min_xp')->value('id');
            DB::table('student_xp')->insert([
                'user_id' => $user->id,
                'total_xp' => 0,
                'current_level_id' => $firstLevelId,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $xpRow = DB::table('student_xp')->where('user_id', $user->id)->first();
        }

        $coinRow = DB::table('student_coins')->where('user_id', $user->id)->first();
        if (! $coinRow) {
            DB::table('student_coins')->insert([
                'user_id' => $user->id,
                'balance' => 0,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $coinRow = DB::table('student_coins')->where('user_id', $user->id)->first();
        }

        $totalXp = (int) ($xpRow->total_xp ?? 0);
        $currentLevel = ($xpRow->current_level_id ? Level::find($xpRow->current_level_id) : null)
            ?? Level::orderBy('min_xp')->first();
        $nextLevel = $currentLevel
            ? Level::where('min_xp', '>', $currentLevel->min_xp)->orderBy('min_xp')->first()
            : null;

        $progressPercent = 100;
        if ($currentLevel && $nextLevel) {
            $span = max(1, $nextLevel->min_xp - $currentLevel->min_xp);
            $gained = max(0, $totalXp - $currentLevel->min_xp);
            $progressPercent = min(100, (int) round(($gained / $span) * 100));
        }

        return [
            'total_xp' => $totalXp,
            'coins' => (int) ($coinRow->balance ?? 0),
            'current_level' => $currentLevel,
            'level' => $currentLevel,
            'next_level' => $nextLevel,
            'xp_to_next' => $nextLevel ? max(0, $nextLevel->min_xp - $totalXp) : 0,
            'progress_percent' => $progressPercent,
            'active_challenges' => $this->getActiveChallengesForUser($user),
        ];
    }

    public function getActiveChallengesForUser(User $user): Collection
    {
        $templates = ChallengeTemplate::where('is_active', true)->orderBy('period_type')->get();
        $now = now();

        return $templates->map(function (ChallengeTemplate $template) use ($user, $now) {
            $periodKey = $this->periodKey($template->period_type);

            $row = DB::table('student_challenges')
                ->where('user_id', $user->id)
                ->where('challenge_template_id', $template->id)
                ->where('period_key', $periodKey)
                ->first();

            if (! $row) {
                $id = DB::table('student_challenges')->insertGetId([
                    'user_id' => $user->id,
                    'challenge_template_id' => $template->id,
                    'period_key' => $periodKey,
                    'current_count' => 0,
                    'target_count' => $template->target_count,
                    'status' => 'in_progress',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
                $row = DB::table('student_challenges')->where('id', $id)->first();
            }

            $row->template = $template;

            return $row;
        });
    }

    private function handleMaterialComplete(User $user, ?int $materialId): bool
    {
        $key = $materialId ? "material_complete:{$user->id}:{$materialId}" : null;
        $awarded = $this->awardXp($user, 10, 'material_complete', $materialId, 'Menyelesaikan materi pembelajaran', $key);
        if ($awarded) {
            $this->awardCoins($user, 5, 'material_complete', $materialId, 'Bonus koin menyelesaikan materi', $key);
        }

        return $awarded;
    }

    private function handleQuizComplete(User $user, ?int $quizId, int $score): bool
    {
        $key = $quizId ? "quiz_complete:{$user->id}:{$quizId}" : null;
        $awarded = $this->awardXp($user, 25, 'quiz_complete', $quizId, 'Menyelesaikan kuis', $key);
        if ($awarded) {
            $this->awardCoins($user, 10, 'quiz_complete', $quizId, 'Bonus koin menyelesaikan kuis', $key);
        }

        if ($score > 80) {
            $highKey = $quizId ? "quiz_high_score:{$user->id}:{$quizId}" : null;
            $this->awardXp($user, 20, 'quiz_high_score', $quizId, 'Bonus nilai kuis di atas 80', $highKey);
        }

        return $awarded;
    }

    private function handleAssignmentSubmit(User $user, ?int $assignmentId): bool
    {
        $key = $assignmentId ? "assignment_submit:{$user->id}:{$assignmentId}" : null;
        $awarded = $this->awardXp($user, 30, 'assignment_submit', $assignmentId, 'Mengumpulkan tugas pembelajaran', $key);
        if ($awarded) {
            $this->awardCoins($user, 15, 'assignment_submit', $assignmentId, 'Bonus koin pengumpulan tugas', $key);
        }

        return $awarded;
    }

    private function handleGameWin(User $user, ?int $sourceId, string $label, int $xp = 50, int $coins = 20, string $sourceType = 'game_win'): bool
    {
        $key = $sourceId ? "{$sourceType}:{$user->id}:{$sourceId}" : null;
        $awarded = $this->awardXp($user, $xp, $sourceType, $sourceId, "Memenangkan {$label}", $key);
        if ($awarded) {
            $this->awardCoins($user, $coins, $sourceType, $sourceId, "Bonus koin {$label}", $key);
        }

        return $awarded;
    }

    private function advanceChallenges(User $user, string $actionType): void
    {
        $templates = ChallengeTemplate::where('is_active', true)
            ->where('action_type', $actionType)
            ->get();

        $now = now();
        foreach ($templates as $template) {
            $periodKey = $this->periodKey($template->period_type);

            $challenge = DB::table('student_challenges')
                ->where('user_id', $user->id)
                ->where('challenge_template_id', $template->id)
                ->where('period_key', $periodKey)
                ->first();

            if (! $challenge) {
                $id = DB::table('student_challenges')->insertGetId([
                    'user_id' => $user->id,
                    'challenge_template_id' => $template->id,
                    'period_key' => $periodKey,
                    'current_count' => 0,
                    'target_count' => $template->target_count,
                    'status' => 'in_progress',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
                $challenge = DB::table('student_challenges')->where('id', $id)->first();
            }

            if ($challenge->status === 'completed') {
                continue;
            }

            $nextCount = min((int) $challenge->target_count, (int) $challenge->current_count + 1);
            $completed = $nextCount >= (int) $challenge->target_count;

            DB::table('student_challenges')->where('id', $challenge->id)->update([
                'current_count' => $nextCount,
                'status' => $completed ? 'completed' : 'in_progress',
                'completed_at' => $completed ? $now : null,
                'updated_at' => $now,
            ]);

            if ($completed) {
                $rewardKey = "challenge:{$user->id}:{$template->id}:{$periodKey}";
                $this->awardXp($user, $template->xp_reward, 'challenge', $template->id, "Menyelesaikan tantangan: {$template->title}", $rewardKey);
                $this->awardCoins($user, $template->coin_reward, 'challenge', $template->id, "Bonus koin tantangan: {$template->title}", $rewardKey);
            }
        }
    }

    private function evaluateBadges(User $user): void
    {
        $badges = Badge::where('is_active', true)->get();
        $ownedIds = $user->badges()->pluck('badges.id')->flip();

        $materialsDone = DB::table('material_progress')->where('user_id', $user->id)->count();
        $highScoreQuizzes = QuizAttempt::where('user_id', $user->id)->where('score', '>=', 80)->count();
        $assignmentsDone = AssignmentSubmission::where('user_id', $user->id)->count();
        $gamesWon = DB::table('xp_transactions')->where('user_id', $user->id)->where('source_type', 'game_win')->count();
        $totalXp = (int) (DB::table('student_xp')->where('user_id', $user->id)->value('total_xp') ?? 0);

        foreach ($badges as $badge) {
            if ($ownedIds->has($badge->id)) {
                continue;
            }

            $metric = match ($badge->rule_type) {
                'materials_completed' => $materialsDone,
                'quiz_high_score' => $highScoreQuizzes,
                'assignments_submitted' => $assignmentsDone,
                'games_won' => $gamesWon,
                'total_xp' => $totalXp,
                default => 0,
            };

            if ($metric >= $badge->rule_threshold) {
                $user->badges()->syncWithoutDetaching([
                    $badge->id => ['awarded_at' => now()],
                ]);
            }
        }
    }

    private function periodKey(string $periodType): string
    {
        return $periodType === 'weekly' ? now()->format('o-\WW') : now()->format('Y-m-d');
    }
}
