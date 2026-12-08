<?php

namespace App\Services;

use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class QuizService
{
    public function addQuestionWithOptions(Quiz $quiz, User $author, array $data): Question
    {
        return DB::transaction(function () use ($quiz, $author, $data) {
            $question = $quiz->questions()->create([
                'chapter_id' => $quiz->chapter_id,
                'created_by' => $author->id,
                'category' => $data['category'] ?? 'Pendidikan Pancasila',
                'difficulty' => $data['difficulty'] ?? 'sedang',
                'question_text' => $data['question_text'],
                'explanation' => $data['explanation'] ?? null,
                'sort_order' => ($quiz->questions()->max('sort_order') ?? 0) + 1,
            ]);

            $correctIndex = (int) $data['correct_option'];
            foreach ($data['options'] as $index => $optionText) {
                $question->options()->create([
                    'option_text' => $optionText,
                    'is_correct' => $index === $correctIndex,
                    'sort_order' => $index + 1,
                ]);
            }

            return $question;
        });
    }

    public function gradeAttempt(Quiz $quiz, User $student, array $selectedOptionIds): QuizAttempt
    {
        $quiz->load('questions.options');

        return DB::transaction(function () use ($quiz, $student, $selectedOptionIds) {
            $totalQuestions = $quiz->questions->count();
            $correctCount = 0;

            $attempt = QuizAttempt::create([
                'quiz_id' => $quiz->id,
                'user_id' => $student->id,
                'total_questions' => $totalQuestions,
                'started_at' => now(),
                'submitted_at' => now(),
            ]);

            foreach ($quiz->questions as $question) {
                $chosenId = isset($selectedOptionIds[$question->id]) ? (int) $selectedOptionIds[$question->id] : null;
                $chosenOption = $chosenId ? $question->options->firstWhere('id', $chosenId) : null;
                $isCorrect = $chosenOption?->is_correct ?? false;

                if ($isCorrect) {
                    $correctCount++;
                }

                $attempt->answers()->create([
                    'question_id' => $question->id,
                    'question_option_id' => $chosenOption?->id,
                    'is_correct' => $isCorrect,
                ]);
            }

            $score = $totalQuestions > 0 ? (int) round(($correctCount / $totalQuestions) * 100) : 0;

            $attempt->update([
                'correct_count' => $correctCount,
                'score' => $score,
            ]);

            return $attempt;
        });
    }
}
