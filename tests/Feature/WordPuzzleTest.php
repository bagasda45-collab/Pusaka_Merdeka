<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class WordPuzzleTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $murid;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->admin = User::where('email', 'admin@pusakamerdeka.id')->firstOrFail();
        $this->murid = User::where('email', 'murid@pusakamerdeka.id')->firstOrFail();
    }

    public function test_seeder_populates_10_levels_and_50_words(): void
    {
        $this->assertDatabaseCount('word_levels', 10);
        $this->assertDatabaseCount('word_questions', 50);
    }

    public function test_level_2_is_locked_until_level_1_is_completed(): void
    {
        $level1 = DB::table('word_levels')->where('level_number', 1)->first();
        $level2 = DB::table('word_levels')->where('level_number', 2)->first();
        $level1Questions = DB::table('word_questions')->where('level_id', $level1->id)->get();

        $this->actingAs($this->murid)
            ->postJson(route('murid.word-puzzle.complete', $level2->id), [
                'score' => 90,
                'stars' => 3,
            ])
            ->assertForbidden();

        $attempts = $level1Questions->map(fn ($q) => [
            'question_id' => $q->id,
            'submitted_answer' => $q->word,
            'is_correct' => true,
            'time_spent_seconds' => 4,
        ])->all();

        $this->actingAs($this->murid)
            ->postJson(route('murid.word-puzzle.complete', $level1->id), [
                'score' => 95,
                'stars' => 3,
                'duration_seconds' => 20,
                'attempts' => $attempts,
            ])
            ->assertOk()
            ->assertJson([
                'saved' => true,
                'best_score' => 95,
                'stars' => 3,
                'next_level_number' => 2,
            ]);

        $this->assertDatabaseHas('word_level_progress', [
            'user_id' => $this->murid->id,
            'level_id' => $level1->id,
            'is_completed' => true,
            'best_score' => 95,
            'stars' => 3,
        ]);

        $this->actingAs($this->murid)
            ->postJson(route('murid.word-puzzle.complete', $level2->id), [
                'score' => 80,
                'stars' => 2,
            ])
            ->assertOk()
            ->assertJson(['next_level_number' => 3]);
    }

    public function test_admin_can_add_and_delete_word_question(): void
    {
        $level1 = DB::table('word_levels')->where('level_number', 1)->first();

        $this->actingAs($this->admin)
            ->post(route('admin.word-puzzle.questions.store', $level1->id), [
                'word' => 'JUJUR',
                'clue' => 'Berkata dan bertindak sesuai kebenaran.',
                'explanation' => 'Kejujuran adalah pondasi karakter pelajar Pancasila.',
            ])
            ->assertRedirect();

        $created = DB::table('word_questions')->where('word', 'JUJUR')->first();
        $this->assertNotNull($created);

        $this->actingAs($this->admin)
            ->delete(route('admin.word-puzzle.questions.destroy', $created->id))
            ->assertRedirect();

        $this->assertDatabaseMissing('word_questions', ['id' => $created->id]);
    }
}
