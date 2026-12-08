<?php

namespace Tests\Feature;

use App\Models\QuestMission;
use App\Models\User;
use Database\Seeders\PancasilaQuestSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PancasilaQuestTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $guru;
    private User $murid;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        $this->seed(PancasilaQuestSeeder::class);

        $this->admin = User::where('email', 'admin@pusakamerdeka.id')->firstOrFail();
        $this->guru = User::where('email', 'guru@pusakamerdeka.id')->firstOrFail();
        $this->murid = User::where('email', 'murid@pusakamerdeka.id')->firstOrFail();
    }

    public function test_seeder_populates_areas_npcs_missions_five_puzzles_and_six_achievements(): void
    {
        $this->assertDatabaseCount('quest_areas', 4);
        $this->assertDatabaseCount('quest_npcs', 6);
        $this->assertDatabaseCount('quest_missions', 6);
        $this->assertDatabaseCount('quest_puzzles', 5);
        $this->assertDatabaseCount('quest_achievements', 6);
    }

    public function test_murid_can_load_quest_and_state_does_not_expose_answer_keys(): void
    {
        $this->actingAs($this->murid)
            ->get(route('murid.quest.index'))
            ->assertOk()
            ->assertSee('Pancasila Quest: Nusantara Adventure');

        $response = $this->actingAs($this->murid)
            ->getJson(route('murid.quest.state'))
            ->assertOk()
            ->assertJsonPath('player.current_area_slug', 'desa-dasar-negara')
            ->assertJsonPath('player.hearts', 3)
            ->assertJsonPath('player.gate_unlocked', false);

        foreach ($response->json('puzzles') as $puzzle) {
            $this->assertArrayNotHasKey('answer_key', $puzzle);
        }
        foreach ($response->json('boss_rounds') as $round) {
            $this->assertArrayNotHasKey('answer_key', $round);
        }
    }

    public function test_boss_battle_is_blocked_until_three_relics_unlock_fortress_gate(): void
    {
        $this->actingAs($this->murid)
            ->postJson(route('murid.quest.boss.submit'), [
                'stage' => 0,
                'answers' => ['problem' => 'a', 'value' => 'a', 'action' => 'b'],
            ])
            ->assertStatus(422)
            ->assertJson(['allowed' => false]);
    }

    public function test_full_adventure_puzzles_relics_gate_unlock_boss_victory_and_achievements(): void
    {
        $this->actingAs($this->murid)
            ->postJson(route('murid.quest.puzzles.submit', 'puzzle-susun-lambang'), [
                'answers' => ['sila_1' => 'pohon_beringin'],
            ])
            ->assertOk()
            ->assertJson([
                'correct' => false,
                'hearts' => 2,
            ]);

        $puzzles = DB::table('quest_puzzles')->get();
        foreach ($puzzles as $puzzle) {
            $this->actingAs($this->murid)
                ->postJson(route('murid.quest.puzzles.submit', $puzzle->slug), [
                    'answers' => json_decode((string) $puzzle->answer_key, true),
                ])
                ->assertOk()
                ->assertJson(['correct' => true]);
        }

        $progress = DB::table('quest_player_progress')->where('user_id', $this->murid->id)->first();
        $this->assertTrue((bool) $progress->gate_unlocked);
        $this->assertCount(5, json_decode((string) $progress->completed_puzzles, true));

        $this->actingAs($this->murid)
            ->postJson(route('murid.quest.position'), [
                'current_area_slug' => 'benteng-nkri',
                'x' => 1120,
                'y' => 736,
                'facing' => 'right',
                'play_seconds' => 180,
            ])
            ->assertOk()
            ->assertJson(['current_area_slug' => 'benteng-nkri']);

        $bossAnswers = [
            0 => ['problem' => 'a', 'value' => 'a', 'action' => 'b'],
            1 => ['problem' => 'b', 'value' => 'a', 'action' => 'a'],
            2 => ['problem' => 'a', 'value' => 'a', 'action' => 'b'],
        ];

        foreach ($bossAnswers as $stage => $ans) {
            $res = $this->actingAs($this->murid)
                ->postJson(route('murid.quest.boss.submit'), [
                    'stage' => $stage,
                    'answers' => $ans,
                ])
                ->assertOk()
                ->assertJson(['correct' => true]);

            if ($stage === 2) {
                $res->assertJson(['victory' => true, 'boss_hp' => 0]);
            }
        }

        $progress = DB::table('quest_player_progress')->where('user_id', $this->murid->id)->first();
        $this->assertTrue((bool) $progress->boss_defeated);
        $this->assertGreaterThan(0, (int) $progress->quest_score);
        $this->assertSame(6, DB::table('quest_player_achievements')->where('user_id', $this->murid->id)->count());
        $this->assertDatabaseHas('quest_game_sessions', [
            'user_id' => $this->murid->id,
            'status' => 'victory',
            'boss_defeated' => true,
        ]);
    }

    public function test_admin_and_guru_quest_panels_enforce_rbac_and_allow_management(): void
    {
        $this->actingAs($this->murid)->get(route('admin.quest.index'))->assertForbidden();
        $this->actingAs($this->murid)->get(route('guru.quest.index'))->assertForbidden();

        $this->actingAs($this->admin)->get(route('admin.quest.index'))->assertOk()->assertSee('Manajemen Pancasila Quest');
        $this->actingAs($this->guru)->get(route('guru.quest.index'))->assertOk()->assertSee('Monitoring Pancasila Quest');

        $mission = QuestMission::where('slug', 'misi-desa-lambang')->firstOrFail();
        $this->actingAs($this->admin)
            ->patch(route('admin.quest.missions.update', $mission), [
                'title' => 'Relik Pertama: Lambang Garuda',
                'objective_text' => $mission->objective_text,
                'xp_reward' => 60,
                'coin_reward' => 30,
                'score_reward' => 180,
                'is_active' => '1',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('quest_missions', [
            'id' => $mission->id,
            'title' => 'Relik Pertama: Lambang Garuda',
            'xp_reward' => 60,
        ]);
    }
}
