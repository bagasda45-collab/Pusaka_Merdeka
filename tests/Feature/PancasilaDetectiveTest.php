<?php

namespace Tests\Feature;

use App\Models\DetectiveCase;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PancasilaDetectiveTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $guru;
    private User $murid;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->admin = User::where('email', 'admin@pusakamerdeka.id')->firstOrFail();
        $this->guru = User::where('email', 'guru@pusakamerdeka.id')->firstOrFail();
        $this->murid = User::where('email', 'murid@pusakamerdeka.id')->firstOrFail();
    }

    public function test_seeder_creates_10_detective_cases_and_5_achievements(): void
    {
        $this->assertDatabaseCount('detective_cases', 10);
        $this->assertDatabaseCount('detective_achievements', 5);
    }

    public function test_case_2_is_locked_until_case_1_is_solved(): void
    {
        $case2 = DetectiveCase::where('level_number', 2)->firstOrFail();

        $this->actingAs($this->murid)
            ->get(route('murid.detective.play', $case2))
            ->assertForbidden();
    }

    public function test_full_4_stage_investigation_prevents_double_score_awards_3_stars_and_unlocks_case_2(): void
    {
        $case1 = DetectiveCase::where('level_number', 1)->firstOrFail();
        $case2 = DetectiveCase::where('level_number', 2)->firstOrFail();

        $evidence = DB::table('detective_evidence')->where('case_id', $case1->id)->orderBy('sort_order')->get();
        $firstWitness = DB::table('detective_witnesses')->where('case_id', $case1->id)->orderBy('sort_order')->first();
        $firstQuestion = DB::table('detective_questions')->where('witness_id', $firstWitness->id)->orderBy('sort_order')->first();
        $analyses = DB::table('detective_analyses')->where('case_id', $case1->id)->orderBy('sort_order')->get();
        $correctVerdict = DB::table('detective_verdicts')->where('case_id', $case1->id)->where('is_correct', true)->first();

        $this->actingAs($this->murid)
            ->get(route('murid.detective.play', $case1))
            ->assertOk()
            ->assertSee($case1->title);

        $session = DB::table('detective_sessions')->where('user_id', $this->murid->id)->orderByDesc('id')->first();

        foreach ($evidence as $ev) {
            $this->actingAs($this->murid)
                ->postJson(route('murid.detective.inspect', [$session->id, $ev->id]))
                ->assertOk()
                ->assertJson(['is_new' => true]);
        }

        $this->actingAs($this->murid)
            ->postJson(route('murid.detective.inspect', [$session->id, $evidence->first()->id]))
            ->assertOk()
            ->assertJson(['is_new' => false, 'score' => 300]);

        $this->actingAs($this->murid)
            ->postJson(route('murid.detective.ask', [$session->id, $firstQuestion->id]))
            ->assertOk()
            ->assertJson(['is_new' => true, 'score' => 350]);

        foreach ($analyses as $analysis) {
            $this->actingAs($this->murid)
                ->postJson(route('murid.detective.analyze', [$session->id, $analysis->id]), [
                    'evidence_id' => $analysis->expected_evidence_id,
                ])
                ->assertOk()
                ->assertJson(['correct' => true]);
        }

        $this->actingAs($this->murid)
            ->postJson(route('murid.detective.verdict', [$session->id, $correctVerdict->id]))
            ->assertOk()
            ->assertJson([
                'is_correct' => true,
                'score' => 1050,
                'stars' => 3,
                'next_case_slug' => $case2->slug,
            ]);

        $this->assertDatabaseHas('detective_progress', [
            'user_id' => $this->murid->id,
            'case_id' => $case1->id,
            'is_completed' => true,
            'best_stars' => 3,
        ]);

        $this->actingAs($this->murid)
            ->get(route('murid.detective.play', $case2))
            ->assertOk();
    }

    public function test_admin_and_guru_detective_panels_work_with_rbac(): void
    {
        $this->actingAs($this->admin)->get(route('admin.detective.index'))->assertOk()->assertSee('Rapat OSIS');
        $this->actingAs($this->guru)->get(route('guru.detective.index'))->assertOk()->assertSee('Pemantauan Pancasila Detective');
        $this->actingAs($this->murid)->get(route('admin.detective.index'))->assertForbidden();
        $this->actingAs($this->murid)->get(route('guru.detective.index'))->assertForbidden();
    }
}
