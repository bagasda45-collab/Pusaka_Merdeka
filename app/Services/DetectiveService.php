<?php

namespace App\Services;

use App\Models\DetectiveCase;
use App\Models\Game;
use App\Models\GameSession;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DetectiveService
{
    public function isCaseUnlocked(User $user, DetectiveCase $case): bool
    {
        if ($case->level_number <= 1) {
            return true;
        }

        $prevCaseId = DetectiveCase::where('level_number', $case->level_number - 1)->value('id');
        if (! $prevCaseId) {
            return true;
        }

        return DB::table('detective_progress')
            ->where('user_id', $user->id)
            ->where('case_id', $prevCaseId)
            ->where('is_completed', true)
            ->exists();
    }

    public function startSession(User $user, DetectiveCase $case): object
    {
        $now = now();
        $id = DB::table('detective_sessions')->insertGetId([
            'user_id' => $user->id,
            'case_id' => $case->id,
            'current_stage' => 'scene',
            'found_evidence_ids' => json_encode([]),
            'asked_question_ids' => json_encode([]),
            'solved_analysis_ids' => json_encode([]),
            'analysis_correct_count' => 0,
            'analysis_total_attempts' => 0,
            'trust' => 50,
            'score' => 0,
            'stars' => 0,
            'started_at' => $now,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return DB::table('detective_sessions')->where('id', $id)->first();
    }

    public function findSessionForUser(int $sessionId, User $user): object
    {
        $session = DB::table('detective_sessions')->where('id', $sessionId)->first();
        abort_unless($session, 404);
        abort_unless((int) $session->user_id === $user->id, 403);

        return $session;
    }

    public function inspectEvidence(object $session, int $evidenceId): array
    {
        $evidence = DB::table('detective_evidence')->where('id', $evidenceId)->first();
        abort_unless($evidence && (int) $evidence->case_id === (int) $session->case_id, 404);

        $found = $this->decodeIds($session->found_evidence_ids);
        $isNew = ! in_array((int) $evidence->id, $found, true);
        $score = (int) $session->score;
        $trust = (int) $session->trust;

        if ($isNew) {
            $found[] = (int) $evidence->id;
            $score += 100;
            $trust = min(100, $trust + 10);
            DB::table('detective_sessions')->where('id', $session->id)->update([
                'found_evidence_ids' => json_encode($found),
                'score' => $score,
                'trust' => $trust,
                'updated_at' => now(),
            ]);
        }

        return [
            'is_new' => $isNew,
            'evidence' => [
                'id' => (int) $evidence->id,
                'code' => $evidence->code,
                'name' => $evidence->name,
                'description' => $evidence->description,
                'detail_clue' => $evidence->detail_clue,
            ],
            'found_evidence_ids' => $found,
            'score' => $score,
            'trust' => $trust,
        ];
    }

    public function askQuestion(object $session, int $questionId): array
    {
        $question = DB::table('detective_questions')->where('id', $questionId)->first();
        abort_unless($question, 404);
        $witness = DB::table('detective_witnesses')->where('id', $question->witness_id)->first();
        abort_unless($witness && (int) $witness->case_id === (int) $session->case_id, 404);

        if ($question->required_evidence_code) {
            $requiredEvidenceId = DB::table('detective_evidence')
                ->where('case_id', $session->case_id)
                ->where('code', $question->required_evidence_code)
                ->value('id');

            $found = $this->decodeIds($session->found_evidence_ids);
            if ($requiredEvidenceId && ! in_array((int) $requiredEvidenceId, $found, true)) {
                abort(422, 'Temukan barang bukti terkait di TKP terlebih dahulu untuk mengajukan pertanyaan ini.');
            }
        }

        $asked = $this->decodeIds($session->asked_question_ids);
        $isNew = ! in_array((int) $question->id, $asked, true);
        $score = (int) $session->score;
        $trust = (int) $session->trust;

        if ($isNew) {
            $asked[] = (int) $question->id;
            $score += $question->is_relevant ? 50 : 0;
            $trust = min(100, $trust + ($question->is_relevant ? 5 : 0));
            DB::table('detective_sessions')->where('id', $session->id)->update([
                'current_stage' => 'interrogation',
                'asked_question_ids' => json_encode($asked),
                'score' => $score,
                'trust' => $trust,
                'updated_at' => now(),
            ]);
        }

        return [
            'is_new' => $isNew,
            'question_id' => (int) $question->id,
            'witness_name' => $witness->name,
            'question_text' => $question->question_text,
            'answer_text' => $question->answer_text,
            'asked_question_ids' => $asked,
            'score' => $score,
            'trust' => $trust,
        ];
    }

    public function submitAnalysis(object $session, int $analysisId, int $evidenceId): array
    {
        $analysis = DB::table('detective_analyses')->where('id', $analysisId)->first();
        abort_unless($analysis && (int) $analysis->case_id === (int) $session->case_id, 404);

        $found = $this->decodeIds($session->found_evidence_ids);
        if (! in_array($evidenceId, $found, true)) {
            abort(422, 'Bukti tersebut belum Anda temukan di TKP.');
        }

        $solved = $this->decodeIds($session->solved_analysis_ids);
        $alreadySolved = in_array((int) $analysis->id, $solved, true);
        $isCorrect = $evidenceId === (int) $analysis->expected_evidence_id;

        $totalAttempts = (int) $session->analysis_total_attempts + 1;
        $correctCount = (int) $session->analysis_correct_count;
        $score = (int) $session->score;
        $trust = (int) $session->trust;

        if ($isCorrect && ! $alreadySolved) {
            $solved[] = (int) $analysis->id;
            $correctCount += 1;
            $score += 150;
            $trust = min(100, $trust + 15);
        } elseif (! $isCorrect) {
            $trust = max(0, $trust - 10);
        }

        DB::table('detective_sessions')->where('id', $session->id)->update([
            'current_stage' => 'analysis',
            'solved_analysis_ids' => json_encode($solved),
            'analysis_total_attempts' => $totalAttempts,
            'analysis_correct_count' => $correctCount,
            'score' => $score,
            'trust' => $trust,
            'updated_at' => now(),
        ]);

        return [
            'correct' => $isCorrect,
            'already_solved' => $alreadySolved,
            'feedback' => $isCorrect ? $analysis->feedback_correct : $analysis->feedback_wrong,
            'solved_analysis_ids' => $solved,
            'score' => $score,
            'trust' => $trust,
        ];
    }

    public function submitVerdict(
        object $session,
        int $verdictId,
        GamificationService $gamification
    ): array {
        $verdict = DB::table('detective_verdicts')->where('id', $verdictId)->first();
        abort_unless($verdict && (int) $verdict->case_id === (int) $session->case_id, 404);

        if ($session->completed_at !== null) {
            abort(422, 'Sesi investigasi ini sudah diselesaikan.');
        }

        $case = DetectiveCase::findOrFail($session->case_id);
        $evidenceCount = DB::table('detective_evidence')->where('case_id', $case->id)->count();
        $analysesCount = DB::table('detective_analyses')->where('case_id', $case->id)->count();
        $foundCount = count($this->decodeIds($session->found_evidence_ids));
        $solvedAnalysisCount = count($this->decodeIds($session->solved_analysis_ids));
        $askedCount = count($this->decodeIds($session->asked_question_ids));

        return DB::transaction(function () use ($session, $verdict, $case, $evidenceCount, $analysesCount, $foundCount, $solvedAnalysisCount, $askedCount, $gamification) {
            $trust = (int) $session->trust;
            $score = (int) $session->score;

            if ($foundCount < 2) {
                $trust = max(0, $trust - 15);
            }

            $verdictCorrect = (bool) $verdict->is_correct;
            if ($verdictCorrect) {
                $score += 400;
            }

            $stars = 1;
            if ($verdictCorrect && $foundCount >= $evidenceCount && $solvedAnalysisCount >= $analysesCount) {
                $stars = 3;
            } elseif ($verdictCorrect && $foundCount >= 2 && $solvedAnalysisCount >= 1) {
                $stars = 2;
            }

            $now = now();
            DB::table('detective_sessions')->where('id', $session->id)->update([
                'current_stage' => 'completed',
                'selected_verdict_id' => $verdict->id,
                'trust' => $trust,
                'score' => $score,
                'stars' => $stars,
                'completed_at' => $now,
                'updated_at' => $now,
            ]);

            $duration = max(1, (int) Carbon::parse($session->started_at)->diffInSeconds($now));
            $totalAttempts = (int) $session->analysis_total_attempts;
            $correctCount = (int) $session->analysis_correct_count;
            $accuracy = $totalAttempts > 0 ? (int) round(($correctCount / $totalAttempts) * 100) : 0;

            $xpAwarded = 0;
            $coinAwarded = 0;
            $nextCaseSlug = null;
            $user = User::findOrFail($session->user_id);

            if ($verdictCorrect) {
                $existing = DB::table('detective_progress')
                    ->where('user_id', $user->id)
                    ->where('case_id', $case->id)
                    ->first();

                DB::table('detective_progress')->updateOrInsert(
                    ['user_id' => $user->id, 'case_id' => $case->id],
                    [
                        'is_completed' => true,
                        'best_score' => max((int) ($existing->best_score ?? 0), $score),
                        'best_stars' => max((int) ($existing->best_stars ?? 0), $stars),
                        'best_trust' => max((int) ($existing->best_trust ?? 0), $trust),
                        'completed_at' => $existing->completed_at ?? $now,
                        'created_at' => $existing->created_at ?? $now,
                        'updated_at' => $now,
                    ]
                );

                $nextCaseSlug = DetectiveCase::where('level_number', $case->level_number + 1)->value('slug');

                $detectiveGame = Game::where('slug', 'pancasila-detective')->first();
                if ($detectiveGame) {
                    $gameSession = GameSession::create([
                        'game_id' => $detectiveGame->id,
                        'user_id' => $user->id,
                        'mode' => "Kasus {$case->level_number}: {$case->title}",
                        'score' => min(1000, $score),
                        'max_score' => 1000,
                        'is_won' => true,
                        'duration_seconds' => $duration,
                        'played_at' => $now,
                    ]);

                    $gamification->recordActivity($user, 'game_win', $gameSession->id, [
                        'label' => "Pancasila Detective: {$case->title}",
                        'xp' => $case->xp_reward,
                        'coins' => $case->coin_reward,
                    ]);

                    $xpAwarded = $case->xp_reward;
                    $coinAwarded = $case->coin_reward;
                }
            }

            $newAchievements = $this->evaluateAchievements(
                $user,
                $evidenceCount,
                $analysesCount,
                $foundCount,
                $solvedAnalysisCount,
                $totalAttempts,
                $correctCount,
                $stars,
                $verdictCorrect
            );

            return [
                'is_correct' => $verdictCorrect,
                'explanation' => $verdict->explanation,
                'pancasila_value' => $case->pancasila_value,
                'score' => $score,
                'trust' => $trust,
                'stars' => $stars,
                'found_evidence_count' => $foundCount,
                'total_evidence_count' => $evidenceCount,
                'asked_questions_count' => $askedCount,
                'analysis_accuracy' => $accuracy,
                'duration_seconds' => $duration,
                'xp_awarded' => $xpAwarded,
                'coin_awarded' => $coinAwarded,
                'next_case_slug' => $nextCaseSlug,
                'new_achievements' => $newAchievements,
            ];
        });
    }

    private function evaluateAchievements(
        User $user,
        int $evidenceCount,
        int $analysesCount,
        int $foundCount,
        int $solvedAnalysisCount,
        int $totalAttempts,
        int $correctCount,
        int $stars,
        bool $verdictCorrect
    ): array {
        $ownedCodes = DB::table('detective_player_achievements')
            ->join('detective_achievements', 'detective_achievements.id', '=', 'detective_player_achievements.achievement_id')
            ->where('detective_player_achievements.user_id', $user->id)
            ->pluck('detective_achievements.code')
            ->all();

        $unlockedNow = [];
        $now = now();

        $grant = function (string $code) use ($user, &$ownedCodes, &$unlockedNow, $now) {
            if (in_array($code, $ownedCodes, true)) {
                return;
            }
            $ach = DB::table('detective_achievements')->where('code', $code)->first();
            if ($ach) {
                DB::table('detective_player_achievements')->updateOrInsert(
                    ['user_id' => $user->id, 'achievement_id' => $ach->id],
                    ['awarded_at' => $now, 'created_at' => $now, 'updated_at' => $now]
                );
                $ownedCodes[] = $code;
                $unlockedNow[] = ['code' => $ach->code, 'name' => $ach->name, 'description' => $ach->description];
            }
        };

        if ($verdictCorrect) {
            $grant('first_investigation');
        }
        if ($foundCount >= $evidenceCount && $evidenceCount > 0) {
            $grant('evidence_hunter');
        }
        if ($solvedAnalysisCount >= $analysesCount && $totalAttempts === $correctCount && $analysesCount > 0) {
            $grant('sharp_detective');
        }
        if ($stars === 3) {
            $grant('perfect_investigation');
        }
        $completedTotal = DB::table('detective_progress')->where('user_id', $user->id)->where('is_completed', true)->count();
        if ($completedTotal >= 10) {
            $grant('master_detective');
        }

        return $unlockedNow;
    }

    private function decodeIds(mixed $raw): array
    {
        if (is_array($raw)) {
            return array_map('intval', $raw);
        }

        return array_map('intval', json_decode((string) $raw, true) ?: []);
    }
}
