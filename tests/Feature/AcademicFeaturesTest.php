<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Quiz;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AcademicFeaturesTest extends TestCase
{
    use RefreshDatabase;

    private User $guru;
    private User $murid;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        $this->guru = User::where('email', 'guru@pusakamerdeka.id')->firstOrFail();
        $this->murid = User::where('email', 'murid@pusakamerdeka.id')->firstOrFail();
    }

    public function test_murid_can_take_quiz_and_receive_auto_graded_score(): void
    {
        $quiz = Quiz::with('questions.options')->firstOrFail();

        $answers = [];
        foreach ($quiz->questions as $question) {
            $correctOption = $question->options->firstWhere('is_correct', true);
            $answers[$question->id] = $correctOption->id;
        }

        $response = $this->actingAs($this->murid)
            ->post(route('murid.quizzes.submit', $quiz), ['answers' => $answers]);

        $response->assertRedirect();

        $this->assertDatabaseHas('quiz_attempts', [
            'quiz_id' => $quiz->id,
            'user_id' => $this->murid->id,
            'score' => 100,
            'correct_count' => $quiz->questions->count(),
        ]);
    }

    public function test_other_guru_cannot_edit_another_gurus_quiz_or_assignment(): void
    {
        $guruRole = Role::where('name', Role::GURU)->firstOrFail();
        $otherGuru = User::create([
            'name' => 'Guru Lain',
            'email' => 'gurulain2@pusakamerdeka.id',
            'password' => 'password',
            'role_id' => $guruRole->id,
            'is_active' => true,
        ]);

        $quiz = Quiz::where('created_by', $this->guru->id)->firstOrFail();
        $assignment = Assignment::where('created_by', $this->guru->id)->firstOrFail();

        $this->actingAs($otherGuru)->get(route('guru.quizzes.edit', $quiz))->assertForbidden();
        $this->actingAs($otherGuru)->get(route('guru.assignments.edit', $assignment))->assertForbidden();
    }

    public function test_murid_can_submit_assignment_and_guru_can_grade_with_feedback(): void
    {
        $assignment = Assignment::firstOrFail();

        $this->actingAs($this->murid)
            ->post(route('murid.assignments.submit', $assignment), [
                'submission_text' => 'Saya membantu teman yang berbeda latar belakang saat kerja bakti kelas.',
            ])
            ->assertRedirect();

        $submission = AssignmentSubmission::where('assignment_id', $assignment->id)
            ->where('user_id', $this->murid->id)
            ->firstOrFail();

        $this->assertSame('submitted', $submission->status);

        $this->actingAs($this->guru)
            ->post(route('guru.assignments.grade', [$assignment, $submission]), [
                'score' => 92,
                'feedback' => 'Contoh sangat relevan dengan sila Persatuan Indonesia.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('assignment_submissions', [
            'id' => $submission->id,
            'score' => 92,
            'status' => 'graded',
        ]);

        $this->actingAs($this->murid)
            ->get(route('murid.assignments.show', $assignment))
            ->assertOk()
            ->assertSee('92')
            ->assertSee('Contoh sangat relevan dengan sila Persatuan Indonesia.');
    }
}
