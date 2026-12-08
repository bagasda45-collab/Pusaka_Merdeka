<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Badge;
use App\Models\Level;
use App\Models\Material;
use App\Models\Quiz;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class GamificationTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $murid;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        $this->admin = User::where('email', 'admin@pusakamerdeka.id')->firstOrFail();
        $this->murid = User::where('email', 'murid@pusakamerdeka.id')->firstOrFail();
    }

    public function test_completing_material_awards_xp_coins_badge_and_prevents_duplicates(): void
    {
        $material = Material::where('is_published', true)->firstOrFail();

        $this->actingAs($this->murid)
            ->post(route('murid.materials.complete', $material))
            ->assertRedirect();

        $xpProfile = DB::table('student_xp')->where('user_id', $this->murid->id)->first();
        $coinWallet = DB::table('student_coins')->where('user_id', $this->murid->id)->first();

        $this->assertSame(110, (int) $xpProfile->total_xp);
        $this->assertSame(25, (int) $coinWallet->balance);
        $this->assertSame('Learner', Level::find($xpProfile->current_level_id)->name);

        $firstStep = Badge::where('code', 'first_step')->firstOrFail();
        $this->assertDatabaseHas('student_badges', [
            'user_id' => $this->murid->id,
            'badge_id' => $firstStep->id,
        ]);

        $this->actingAs($this->murid)
            ->post(route('murid.materials.complete', $material))
            ->assertRedirect();

        $this->assertSame(110, (int) DB::table('student_xp')->where('user_id', $this->murid->id)->value('total_xp'));
    }

    public function test_quiz_high_score_awards_bonus_xp_and_quiz_master_badge(): void
    {
        $quiz = Quiz::with('questions.options')->firstOrFail();
        $answers = [];
        foreach ($quiz->questions as $question) {
            $answers[$question->id] = $question->options->firstWhere('is_correct', true)->id;
        }

        $this->actingAs($this->murid)
            ->post(route('murid.quizzes.submit', $quiz), ['answers' => $answers])
            ->assertRedirect();

        $this->assertSame(145, (int) DB::table('student_xp')->where('user_id', $this->murid->id)->value('total_xp'));

        $quizMaster = Badge::where('code', 'quiz_master')->firstOrFail();
        $this->assertDatabaseHas('student_badges', [
            'user_id' => $this->murid->id,
            'badge_id' => $quizMaster->id,
        ]);
    }

    public function test_leaderboard_and_achievements_pages_render_for_murid(): void
    {
        $assignment = Assignment::firstOrFail();
        $this->actingAs($this->murid)
            ->post(route('murid.assignments.submit', $assignment), [
                'submission_text' => 'Contoh penerapan toleransi.',
            ]);

        $this->actingAs($this->murid)->get(route('murid.achievements'))->assertOk()->assertSee('150 XP');
        $this->actingAs($this->murid)->get(route('murid.leaderboard', ['scope' => 'global']))->assertOk()->assertSee($this->murid->name);
        $this->actingAs($this->murid)->get(route('murid.leaderboard', ['scope' => 'class']))->assertOk()->assertSee($this->murid->name);
        $this->actingAs($this->murid)->get(route('murid.leaderboard', ['scope' => 'weekly']))->assertOk()->assertSee($this->murid->name);
    }

    public function test_admin_can_manage_levels_and_challenge_templates(): void
    {
        $level = Level::where('level_number', 2)->firstOrFail();

        $this->actingAs($this->admin)
            ->patch(route('admin.gamification.levels.update', $level), [
                'name' => 'Pembelajar Aktif',
                'min_xp' => 120,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('levels', ['id' => $level->id, 'name' => 'Pembelajar Aktif', 'min_xp' => 120]);

        $this->actingAs($this->admin)
            ->post(route('admin.gamification.challenges.store'), [
                'title' => 'Menangkan 1 Game Edukatif',
                'period_type' => 'daily',
                'action_type' => 'game_win',
                'target_count' => 1,
                'xp_reward' => 80,
                'coin_reward' => 15,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('challenge_templates', ['title' => 'Menangkan 1 Game Edukatif']);
    }
}
