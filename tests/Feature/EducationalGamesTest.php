<?php

namespace Tests\Feature;

use App\Models\Badge;
use App\Models\Game;
use App\Models\SchoolClass;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class EducationalGamesTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $guru;
    private User $murid;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        $this->admin = User::where('email', 'admin@pusakamerdeka.id')->firstOrFail();
        $this->guru = User::where('email', 'guru@pusakamerdeka.id')->firstOrFail();
        $this->murid = User::where('email', 'murid@pusakamerdeka.id')->firstOrFail();
    }

    public function test_murid_can_open_game_hub_and_all_four_games(): void
    {
        $this->actingAs($this->murid)->get(route('murid.games.index'))->assertOk()->assertSee('Pancasila Puzzle');

        foreach (['pancasila-puzzle', 'pancasila-challenge'] as $slug) {
            $this->actingAs($this->murid)
                ->get(route('murid.games.play', $slug))
                ->assertOk();
        }

        $this->actingAs($this->murid)
            ->get(route('murid.games.play', 'pancasila-detective'))
            ->assertOk()
            ->assertSee('Segera Hadir');

        $this->actingAs($this->murid)
            ->get(route('murid.games.play', 'pancasila-quest'))
            ->assertOk()
            ->assertSee('Segera Hadir');
    }

    public function test_winning_games_saves_sessions_awards_xp_and_unlocks_game_master_badge(): void
    {
        $puzzle = Game::where('slug', 'pancasila-puzzle')->firstOrFail();

        for ($i = 1; $i <= 3; $i++) {
            $this->actingAs($this->murid)
                ->postJson(route('murid.games.sessions.store', $puzzle), [
                    'mode' => 'Susun Sila',
                    'score' => 100,
                    'max_score' => 100,
                    'is_won' => true,
                    'duration_seconds' => 25,
                ])
                ->assertOk()
                ->assertJson([
                    'saved' => true,
                    'xp_awarded' => 50,
                    'coin_awarded' => 20,
                ]);
        }

        $this->assertDatabaseCount('game_sessions', 3);
        $this->assertSame(150, (int) DB::table('student_xp')->where('user_id', $this->murid->id)->value('total_xp'));
        $this->assertSame(60, (int) DB::table('student_coins')->where('user_id', $this->murid->id)->value('balance'));

        $gameMaster = Badge::where('code', 'game_master')->firstOrFail();
        $this->assertDatabaseHas('student_badges', [
            'user_id' => $this->murid->id,
            'badge_id' => $gameMaster->id,
        ]);
    }

    public function test_admin_can_configure_global_game_and_guru_can_configure_class_game(): void
    {
        $detective = Game::where('slug', 'pancasila-detective')->firstOrFail();
        $classA = SchoolClass::where('name', 'VIII-A')->firstOrFail();

        $this->actingAs($this->admin)
            ->patch(route('admin.games.update', $detective), [
                'difficulty' => 'sulit',
                'xp_reward' => 75,
                'coin_reward' => 30,
                'is_active' => '1',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('games', ['id' => $detective->id, 'difficulty' => 'sulit', 'xp_reward' => 75]);

        $this->actingAs($this->guru)
            ->post(route('guru.games.class-settings.update', [$classA, $detective]), [
                'is_required' => '1',
                'is_active' => '1',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('class_games', [
            'class_id' => $classA->id,
            'game_id' => $detective->id,
            'is_required' => true,
        ]);
    }
}
