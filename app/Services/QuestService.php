<?php

namespace App\Services;

use App\Models\Game;
use App\Models\GameSession;
use App\Models\QuestMission;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class QuestService
{
    public const RELIC_SLUGS = [
        'relik-dasar-negara',
        'relik-bhinneka',
        'relik-keadilan',
    ];

    public function __construct(private readonly GamificationService $gamification) {}

    public function getBossRounds(): array
    {
        return [
            0 => [
                'stage' => 0,
                'title' => 'Babak 1: Hoaks & Adu Domba Warga',
                'scenario' => 'Penjaga Perpecahan menyebarkan kabar bohong yang menjelekkan budaya salah satu daerah di grup warga sehingga warga mulai saling curiga.',
                'steps' => [
                    'problem' => [
                        'label' => '1. Identifikasi Masalah Utama',
                        'options' => [
                            ['id' => 'a', 'text' => 'Penyebaran informasi palsu yang memicu perpecahan antarwarga berbeda budaya.'],
                            ['id' => 'b', 'text' => 'Kurangnya acara hiburan akhir pekan di balai desa.'],
                            ['id' => 'c', 'text' => 'Perbedaan bahasa daerah yang tidak seharusnya dipertahankan.'],
                        ],
                    ],
                    'value' => [
                        'label' => '2. Nilai Pancasila yang Dilanggar',
                        'options' => [
                            ['id' => 'a', 'text' => 'Sila 3: Persatuan Indonesia (menjaga kerukunan dalam keberagaman).'],
                            ['id' => 'b', 'text' => 'Persaingan bebas tanpa aturan bersama.'],
                            ['id' => 'c', 'text' => 'Kepentingan kelompok sendiri di atas kepentingan bangsa.'],
                        ],
                    ],
                    'action' => [
                        'label' => '3. Tindakan Warga yang Tepat',
                        'options' => [
                            ['id' => 'a', 'text' => 'Ikut meneruskan pesan tersebut agar semua orang cepat tahu.'],
                            ['id' => 'b', 'text' => 'Memeriksa kebenaran informasi, meluruskan fakta dengan santun, dan mengajak warga tetap rukun.'],
                            ['id' => 'c', 'text' => 'Memblokir semua warga dari daerah lain.'],
                        ],
                    ],
                ],
                'answer_key' => ['problem' => 'a', 'value' => 'a', 'action' => 'b'],
                'explanation' => 'Hoaks mengancam Persatuan Indonesia (Sila 3). Warga negara yang bijak selalu verifikasi fakta dan menjaga kerukunan.',
            ],
            1 => [
                'stage' => 1,
                'title' => 'Babak 2: Keputusan Sepihak di Rapat Umum',
                'scenario' => 'Penjaga Perpecahan menghasut sekelompok orang agar memaksakan aturan penggunaan lapangan umum tanpa mendengarkan warga lain.',
                'steps' => [
                    'problem' => [
                        'label' => '1. Identifikasi Masalah Utama',
                        'options' => [
                            ['id' => 'a', 'text' => 'Lapangan umum terlalu luas untuk dirawat bersama.'],
                            ['id' => 'b', 'text' => 'Pemaksaan kehendak sepihak yang mengabaikan aspirasi warga lain.'],
                            ['id' => 'c', 'text' => 'Terlalu banyak warga yang hadir dalam rapat.'],
                        ],
                    ],
                    'value' => [
                        'label' => '2. Nilai Pancasila yang Menjadi Solusi',
                        'options' => [
                            ['id' => 'a', 'text' => 'Sila 4: Kerakyatan yang Dipimpin oleh Hikmat Kebijaksanaan dalam Permusyawaratan/Perwakilan.'],
                            ['id' => 'b', 'text' => 'Keputusan ditentukan oleh pihak yang paling keras suaranya.'],
                            ['id' => 'c', 'text' => 'Menghindari pertemuan warga selamanya.'],
                        ],
                    ],
                    'action' => [
                        'label' => '3. Tindakan Warga yang Tepat',
                        'options' => [
                            ['id' => 'a', 'text' => 'Mengadakan musyawarah terbuka agar jadwal lapangan disepakati secara adil untuk semua warga.'],
                            ['id' => 'b', 'text' => 'Mengunci gerbang lapangan agar tidak ada yang bisa memakainya.'],
                            ['id' => 'c', 'text' => 'Membuat kelompok tandingan untuk membalas.'],
                        ],
                    ],
                ],
                'answer_key' => ['problem' => 'b', 'value' => 'a', 'action' => 'a'],
                'explanation' => 'Sila 4 mengajarkan bahwa kepentingan bersama harus diputuskan melalui musyawarah mufakat, bukan pemaksaan kehendak.',
            ],
            2 => [
                'stage' => 2,
                'title' => 'Babak 3: Bantuan Sosial yang Tidak Merata',
                'scenario' => 'Penjaga Perpecahan memicu kecemburuan saat penyaluran bantuan warga karena hanya kelompok tertentu yang didahulukan.',
                'steps' => [
                    'problem' => [
                        'label' => '1. Identifikasi Masalah Utama',
                        'options' => [
                            ['id' => 'a', 'text' => 'Ketidakadilan distribusi bantuan dan perlakuan diskriminatif terhadap warga yang membutuhkan.'],
                            ['id' => 'b', 'text' => 'Warga terlalu cepat datang ke balai desa.'],
                            ['id' => 'c', 'text' => 'Jumlah relawan yang membantu terlalu banyak.'],
                        ],
                    ],
                    'value' => [
                        'label' => '2. Nilai Pancasila yang Menjadi Landasan',
                        'options' => [
                            ['id' => 'a', 'text' => 'Sila 5: Keadilan Sosial bagi Seluruh Rakyat Indonesia dan Sila 2: Kemanusiaan yang Adil dan Beradab.'],
                            ['id' => 'b', 'text' => 'Mengutamakan kenalan dekat dalam setiap urusan publik.'],
                            ['id' => 'c', 'text' => 'Menyerahkan urusan sosial hanya kepada satu orang tanpa transparansi.'],
                        ],
                    ],
                    'action' => [
                        'label' => '3. Tindakan Warga yang Tepat',
                        'options' => [
                            ['id' => 'a', 'text' => 'Diam saja selama keluarga sendiri sudah menerima bantuan.'],
                            ['id' => 'b', 'text' => 'Mendorong pendataan transparan berdasarkan kebutuhan nyata agar bantuan adil bagi semua warga.'],
                            ['id' => 'c', 'text' => 'Membatalkan seluruh program bantuan sosial.'],
                        ],
                    ],
                ],
                'answer_key' => ['problem' => 'a', 'value' => 'a', 'action' => 'b'],
                'explanation' => 'Keadilan sosial (Sila 5) dan kemanusiaan (Sila 2) menuntut penyaluran hak secara adil, transparan, dan tanpa diskriminasi.',
            ],
        ];
    }

    public function getOrCreateProgress(User $user): object
    {
        $existing = DB::table('quest_player_progress')->where('user_id', $user->id)->first();
        if ($existing) {
            return $existing;
        }

        $now = now();
        DB::table('quest_player_progress')->insert([
            'user_id' => $user->id,
            'current_area_slug' => 'desa-dasar-negara',
            'player_x' => 5 * 32,
            'player_y' => 8 * 32,
            'facing' => 'down',
            'hearts' => 3,
            'max_hearts' => 3,
            'quest_score' => 0,
            'quest_xp' => 0,
            'gate_unlocked' => false,
            'boss_defeated' => false,
            'boss_hp' => 3,
            'boss_stage' => 0,
            'completed_missions' => json_encode([]),
            'completed_puzzles' => json_encode([]),
            'talked_npcs' => json_encode([]),
            'dialogue_history' => json_encode([]),
            'discovered_areas' => json_encode(['desa-dasar-negara']),
            'play_seconds' => 0,
            'last_saved_at' => $now,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return DB::table('quest_player_progress')->where('user_id', $user->id)->first();
    }

    public function buildClientPayload(User $user): array
    {
        $progress = $this->getOrCreateProgress($user);
        $areas = DB::table('quest_areas')->where('is_active', true)->orderBy('area_order')->get();
        $areasById = $areas->keyBy('id');

        $npcs = DB::table('quest_npcs')->where('is_active', true)->get();
        $npcsById = $npcs->keyBy('id');

        $puzzles = DB::table('quest_puzzles')->where('is_active', true)->get();
        $puzzleByMission = $puzzles->keyBy('mission_id');

        $missions = QuestMission::where('is_active', true)->orderBy('sort_order')->get();

        $inventoryRows = DB::table('quest_player_inventory')
            ->join('quest_items', 'quest_items.id', '=', 'quest_player_inventory.item_id')
            ->where('quest_player_inventory.user_id', $user->id)
            ->orderBy('quest_player_inventory.acquired_at')
            ->select(
                'quest_items.slug',
                'quest_items.name',
                'quest_items.item_type',
                'quest_items.icon_key',
                'quest_items.description',
                'quest_player_inventory.quantity',
                'quest_player_inventory.acquired_at'
            )
            ->get();

        $ownedItemSlugs = $inventoryRows->pluck('slug')->filter()->values()->all();
        $relicsCollected = count(array_intersect(self::RELIC_SLUGS, $ownedItemSlugs));

        $allAchievements = DB::table('quest_achievements')->orderBy('sort_order')->get();
        $earnedAchievementIds = DB::table('quest_player_achievements')
            ->where('user_id', $user->id)
            ->pluck('achievement_id')
            ->all();

        $completedMissions = $this->decodeJson($progress->completed_missions);
        $completedPuzzles = $this->decodeJson($progress->completed_puzzles);
        $studentSummary = $this->gamification->getStudentSummary($user);

        $clientBossRounds = collect($this->getBossRounds())->map(fn (array $round) => [
            'stage' => $round['stage'],
            'title' => $round['title'],
            'scenario' => $round['scenario'],
            'steps' => $round['steps'],
        ])->values()->all();

        return [
            'player' => [
                'name' => $user->name,
                'level_name' => $studentSummary['level']->name ?? 'Beginner',
                'total_xp' => $studentSummary['total_xp'] ?? 0,
                'next_level_xp' => $studentSummary['next_level']?->min_xp ?? (($studentSummary['total_xp'] ?? 0) + 100),
                'coins' => $studentSummary['coins'] ?? 0,
                'current_area_slug' => $progress->current_area_slug,
                'x' => (float) $progress->player_x,
                'y' => (float) $progress->player_y,
                'facing' => $progress->facing,
                'hearts' => (int) $progress->hearts,
                'max_hearts' => (int) $progress->max_hearts,
                'quest_score' => (int) $progress->quest_score,
                'quest_xp' => (int) $progress->quest_xp,
                'gate_unlocked' => (bool) $progress->gate_unlocked,
                'boss_defeated' => (bool) $progress->boss_defeated,
                'boss_hp' => (int) $progress->boss_hp,
                'boss_stage' => (int) $progress->boss_stage,
                'relics_collected' => $relicsCollected,
                'completed_missions' => $completedMissions,
                'completed_puzzles' => $completedPuzzles,
                'talked_npcs' => $this->decodeJson($progress->talked_npcs),
                'dialogue_history' => $this->decodeJson($progress->dialogue_history),
                'discovered_areas' => $this->decodeJson($progress->discovered_areas) ?: ['desa-dasar-negara'],
                'play_seconds' => (int) $progress->play_seconds,
            ],
            'areas' => $areas->map(fn ($a) => [
                'id' => (int) $a->id,
                'slug' => $a->slug,
                'name' => $a->name,
                'subtitle' => $a->subtitle,
                'area_order' => (int) $a->area_order,
                'biome' => $a->biome,
                'description' => $a->description,
                'required_relics' => (int) $a->required_relics,
                'spawn_x' => (int) $a->spawn_x,
                'spawn_y' => (int) $a->spawn_y,
                'bounds' => $this->decodeJson($a->bounds),
            ])->values()->all(),
            'npcs' => $npcs->map(fn ($n) => [
                'id' => (int) $n->id,
                'slug' => $n->slug,
                'area_slug' => $areasById->get($n->area_id)?->slug,
                'name' => $n->name,
                'role_title' => $n->role_title,
                'sprite_key' => $n->sprite_key,
                'tile_x' => (int) $n->tile_x,
                'tile_y' => (int) $n->tile_y,
                'facing' => $n->facing,
                'dialogues' => $this->decodeJson($n->dialogues),
            ])->values()->all(),
            'missions' => $missions->map(fn (QuestMission $m) => [
                'id' => $m->id,
                'slug' => $m->slug,
                'area_slug' => $areasById->get($m->area_id)?->slug,
                'area_name' => $areasById->get($m->area_id)?->name,
                'npc_slug' => $npcsById->get($m->npc_id)?->slug,
                'puzzle_slug' => $puzzleByMission->get($m->id)?->slug,
                'title' => $m->title,
                'quest_type' => $m->quest_type,
                'objective_text' => $m->objective_text,
                'description' => $m->description,
                'xp_reward' => $m->xp_reward,
                'coin_reward' => $m->coin_reward,
                'score_reward' => $m->score_reward,
                'reward_item_slug' => $m->reward_item_slug,
                'is_completed' => in_array($m->slug, $completedMissions, true),
            ])->values()->all(),
            'puzzles' => $puzzles->map(fn ($p) => [
                'id' => (int) $p->id,
                'slug' => $p->slug,
                'title' => $p->title,
                'puzzle_type' => $p->puzzle_type,
                'prompt' => $p->prompt,
                'payload' => $this->decodeJson($p->payload),
                'xp_reward' => (int) $p->xp_reward,
                'score_reward' => (int) $p->score_reward,
                'is_completed' => in_array($p->slug, $completedPuzzles, true),
            ])->values()->all(),
            'inventory' => $inventoryRows->map(fn ($row) => [
                'slug' => $row->slug,
                'name' => $row->name,
                'item_type' => $row->item_type,
                'icon_key' => $row->icon_key,
                'description' => $row->description,
                'quantity' => (int) $row->quantity,
                'acquired_at' => $row->acquired_at,
            ])->values()->all(),
            'achievements' => $allAchievements->map(fn ($ach) => [
                'slug' => $ach->slug,
                'name' => $ach->name,
                'description' => $ach->description,
                'icon_key' => $ach->icon_key,
                'xp_reward' => (int) $ach->xp_reward,
                'unlocked' => in_array((int) $ach->id, array_map('intval', $earnedAchievementIds), true),
            ])->values()->all(),
            'boss_rounds' => $clientBossRounds,
        ];
    }

    public function savePosition(User $user, array $data): object
    {
        $progress = $this->getOrCreateProgress($user);

        $areaSlug = $data['current_area_slug'];
        $x = max(32, min(46 * 32, (float) $data['x']));
        $y = max(32, min(30 * 32, (float) $data['y']));

        if ($areaSlug === 'benteng-nkri' && ! $progress->gate_unlocked) {
            $areaSlug = 'balai-hak-kewajiban';
            $x = min($x, 22 * 32);
        }

        $discovered = $this->decodeJson($progress->discovered_areas) ?: ['desa-dasar-negara'];
        if (! in_array($areaSlug, $discovered, true)) {
            $discovered[] = $areaSlug;
        }

        $now = now();
        DB::table('quest_player_progress')->where('user_id', $user->id)->update([
            'current_area_slug' => $areaSlug,
            'player_x' => $x,
            'player_y' => $y,
            'facing' => $data['facing'] ?? $progress->facing,
            'discovered_areas' => json_encode(array_values($discovered)),
            'play_seconds' => max((int) $progress->play_seconds, (int) ($data['play_seconds'] ?? $progress->play_seconds)),
            'last_saved_at' => $now,
            'updated_at' => $now,
        ]);

        return DB::table('quest_player_progress')->where('user_id', $user->id)->first();
    }

    public function recordNpcTalk(User $user, string $npcSlug, ?string $line = null): array
    {
        $npc = DB::table('quest_npcs')->where('slug', $npcSlug)->first();
        abort_unless($npc, 404);

        $progress = $this->getOrCreateProgress($user);
        $talked = $this->decodeJson($progress->talked_npcs);
        if (! in_array($npc->slug, $talked, true)) {
            $talked[] = $npc->slug;
        }

        $history = $this->decodeJson($progress->dialogue_history);
        if ($line) {
            $history[] = [
                'npc' => $npc->name,
                'role' => $npc->role_title,
                'line' => mb_substr($line, 0, 240),
                'at' => now()->format('H:i'),
            ];
            $history = array_slice($history, -25);
        }

        $now = now();
        DB::table('quest_player_progress')->where('user_id', $user->id)->update([
            'talked_npcs' => json_encode(array_values($talked)),
            'dialogue_history' => json_encode($history),
            'last_saved_at' => $now,
            'updated_at' => $now,
        ]);

        return ['talked_npcs' => $talked, 'dialogue_history' => $history];
    }

    public function submitPuzzle(User $user, string $puzzleSlug, array $answers): array
    {
        $puzzle = DB::table('quest_puzzles')->where('slug', $puzzleSlug)->first();
        abort_unless($puzzle, 404);

        return DB::transaction(function () use ($user, $puzzle, $answers) {
            $progress = $this->getOrCreateProgress($user);
            $expected = $this->decodeJson($puzzle->answer_key);

            $correctCount = 0;
            $total = count($expected);
            foreach ($expected as $key => $expectedVal) {
                if (isset($answers[$key]) && (string) $answers[$key] === (string) $expectedVal) {
                    $correctCount++;
                }
            }

            $isCorrect = $total > 0 && $correctCount === $total;

            if (! $isCorrect) {
                $newHearts = max(0, (int) $progress->hearts - 1);
                $now = now();
                DB::table('quest_player_progress')->where('user_id', $user->id)->update([
                    'hearts' => $newHearts,
                    'last_saved_at' => $now,
                    'updated_at' => $now,
                ]);

                if ($newHearts === 0) {
                    $this->logQuestSession($user, $this->getOrCreateProgress($user), 'gameover');
                }

                return [
                    'correct' => false,
                    'correct_count' => $correctCount,
                    'total' => $total,
                    'hearts' => $newHearts,
                    'gameover' => $newHearts === 0,
                    'message' => "Masih ada jawaban yang kurang tepat ({$correctCount}/{$total} benar). Periksa kembali nilai Pancasila dan coba lagi.",
                    'state' => $this->buildClientPayload($user),
                ];
            }

            $completedPuzzles = $this->decodeJson($progress->completed_puzzles);
            $completedMissions = $this->decodeJson($progress->completed_missions);
            $alreadySolved = in_array($puzzle->slug, $completedPuzzles, true);

            $xpAwarded = 0;
            $coinAwarded = 0;
            $scoreAwarded = 0;
            $itemsGranted = [];
            $gateJustUnlocked = false;

            if (! $alreadySolved) {
                $completedPuzzles[] = $puzzle->slug;
                $mission = QuestMission::find($puzzle->mission_id);

                if ($mission && ! in_array($mission->slug, $completedMissions, true)) {
                    $completedMissions[] = $mission->slug;
                    $xpAwarded = $mission->xp_reward;
                    $coinAwarded = $mission->coin_reward;
                    $scoreAwarded = $mission->score_reward;

                    if ($mission->reward_item_slug) {
                        $granted = $this->grantItemBySlug($user, $mission->reward_item_slug);
                        if ($granted) {
                            $itemsGranted[] = $granted->name;
                        }
                    }

                    if ($mission->slug === 'misi-balai-hak-kewajiban') {
                        $keyItem = $this->grantItemBySlug($user, 'kunci-gerbang-benteng');
                        if ($keyItem) {
                            $itemsGranted[] = $keyItem->name;
                        }
                    }

                    $this->gamification->recordActivity($user, 'quest_mission', $mission->id, [
                        'label' => 'Pancasila Quest: '.$mission->title,
                        'xp' => $xpAwarded,
                        'coins' => $coinAwarded,
                    ]);
                } else {
                    $xpAwarded = (int) $puzzle->xp_reward;
                    $scoreAwarded = (int) $puzzle->score_reward;
                }

                $ownedSlugs = $this->ownedItemSlugs($user->id);
                $relicCount = count(array_intersect(self::RELIC_SLUGS, $ownedSlugs));
                $shouldUnlockGate = $relicCount >= 3;
                $gateJustUnlocked = $shouldUnlockGate && ! $progress->gate_unlocked;

                $now = now();
                DB::table('quest_player_progress')->where('user_id', $user->id)->update([
                    'completed_puzzles' => json_encode(array_values(array_unique($completedPuzzles))),
                    'completed_missions' => json_encode(array_values(array_unique($completedMissions))),
                    'quest_score' => (int) $progress->quest_score + $scoreAwarded,
                    'quest_xp' => (int) $progress->quest_xp + $xpAwarded,
                    'gate_unlocked' => (bool) $progress->gate_unlocked || $shouldUnlockGate,
                    'last_saved_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            $newAchievements = $this->evaluateAchievements($user, $this->getOrCreateProgress($user));

            return [
                'correct' => true,
                'already_solved' => $alreadySolved,
                'explanation' => $puzzle->explanation,
                'xp_awarded' => $xpAwarded,
                'coin_awarded' => $coinAwarded,
                'score_awarded' => $scoreAwarded,
                'items_granted' => $itemsGranted,
                'gate_just_unlocked' => $gateJustUnlocked,
                'new_achievements' => $newAchievements,
                'state' => $this->buildClientPayload($user),
            ];
        });
    }

    public function submitBossRound(User $user, int $stage, array $answers): array
    {
        return DB::transaction(function () use ($user, $stage, $answers) {
            $progress = $this->getOrCreateProgress($user);

            if (! $progress->gate_unlocked) {
                return [
                    'allowed' => false,
                    'message' => 'Gerbang Benteng NKRI masih terkunci. Kumpulkan 3 Relik Nusantara terlebih dahulu.',
                ];
            }

            $rounds = $this->getBossRounds();
            if (! isset($rounds[$stage])) {
                return [
                    'allowed' => false,
                    'message' => 'Babak Boss Battle tidak ditemukan.',
                ];
            }

            $round = $rounds[$stage];
            $expected = $round['answer_key'];
            $correctCount = 0;
            foreach ($expected as $key => $val) {
                if (isset($answers[$key]) && (string) $answers[$key] === (string) $val) {
                    $correctCount++;
                }
            }

            $isCorrect = $correctCount === count($expected);

            if (! $isCorrect) {
                $newHearts = max(0, (int) $progress->hearts - 1);
                $now = now();
                DB::table('quest_player_progress')->where('user_id', $user->id)->update([
                    'hearts' => $newHearts,
                    'last_saved_at' => $now,
                    'updated_at' => $now,
                ]);

                if ($newHearts === 0) {
                    $this->logQuestSession($user, $this->getOrCreateProgress($user), 'gameover');
                }

                return [
                    'allowed' => true,
                    'correct' => false,
                    'correct_count' => $correctCount,
                    'total' => count($expected),
                    'hearts' => $newHearts,
                    'gameover' => $newHearts === 0,
                    'message' => "Serangan Penjaga Perpecahan mengenai kamu ({$correctCount}/3 langkah benar). Perkuat analisa nilai Pancasilamu!",
                    'state' => $this->buildClientPayload($user),
                ];
            }

            $newBossHp = max(0, (int) $progress->boss_hp - 1);
            $nextStage = min(count($rounds), $stage + 1);
            $victory = $newBossHp === 0 || $nextStage >= count($rounds);

            $xpAwarded = 0;
            $coinAwarded = 0;
            $scoreAwarded = 100;
            $itemsGranted = [];
            $completedMissions = $this->decodeJson($progress->completed_missions);

            if ($victory && ! $progress->boss_defeated) {
                $bossMission = QuestMission::where('slug', 'misi-boss-nkri')->first();
                if ($bossMission) {
                    $completedMissions[] = $bossMission->slug;
                    $xpAwarded = $bossMission->xp_reward;
                    $coinAwarded = $bossMission->coin_reward;
                    $scoreAwarded = $bossMission->score_reward;
                } else {
                    $xpAwarded = 100;
                    $coinAwarded = 60;
                    $scoreAwarded = 300;
                }

                $trophy = $this->grantItemBySlug($user, 'piala-nusantara');
                if ($trophy) {
                    $itemsGranted[] = $trophy->name;
                }

                $this->gamification->recordActivity($user, 'quest_boss_victory', (int) $progress->id, [
                    'label' => 'Pancasila Quest: Penjaga Perpecahan Dikalahkan',
                    'xp' => $xpAwarded,
                    'coins' => $coinAwarded,
                ]);

                $game = Game::where('slug', 'pancasila-quest')->first();
                if ($game) {
                    GameSession::create([
                        'game_id' => $game->id,
                        'user_id' => $user->id,
                        'mode' => 'nusantara_adventure',
                        'score' => (int) $progress->quest_score + $scoreAwarded,
                        'max_score' => 1000,
                        'is_won' => true,
                        'duration_seconds' => (int) $progress->play_seconds,
                        'played_at' => now(),
                    ]);
                }
            }

            $now = now();
            DB::table('quest_player_progress')->where('user_id', $user->id)->update([
                'boss_hp' => $victory ? 0 : $newBossHp,
                'boss_stage' => $nextStage,
                'boss_defeated' => (bool) $progress->boss_defeated || $victory,
                'completed_missions' => json_encode(array_values(array_unique($completedMissions))),
                'quest_score' => (int) $progress->quest_score + ($victory && ! $progress->boss_defeated ? $scoreAwarded : 50),
                'quest_xp' => (int) $progress->quest_xp + $xpAwarded,
                'last_saved_at' => $now,
                'updated_at' => $now,
            ]);

            $fresh = $this->getOrCreateProgress($user);
            if ($victory) {
                $this->logQuestSession($user, $fresh, 'victory');
            }

            $newAchievements = $this->evaluateAchievements($user, $fresh);

            return [
                'allowed' => true,
                'correct' => true,
                'victory' => $victory,
                'boss_hp' => $victory ? 0 : $newBossHp,
                'next_stage' => $nextStage,
                'explanation' => $round['explanation'],
                'xp_awarded' => $xpAwarded,
                'coin_awarded' => $coinAwarded,
                'score_awarded' => $scoreAwarded,
                'items_granted' => $itemsGranted,
                'new_achievements' => $newAchievements,
                'state' => $this->buildClientPayload($user),
            ];
        });
    }

    public function restoreHearts(User $user): array
    {
        $progress = $this->getOrCreateProgress($user);
        $now = now();
        DB::table('quest_player_progress')->where('user_id', $user->id)->update([
            'hearts' => $progress->max_hearts,
            'boss_hp' => $progress->boss_defeated ? 0 : 3,
            'boss_stage' => $progress->boss_defeated ? 3 : 0,
            'last_saved_at' => $now,
            'updated_at' => $now,
        ]);

        return $this->buildClientPayload($user);
    }

    private function grantItemBySlug(User $user, string $slug): ?object
    {
        $item = DB::table('quest_items')->where('slug', $slug)->first();
        if (! $item) {
            return null;
        }

        $exists = DB::table('quest_player_inventory')
            ->where('user_id', $user->id)
            ->where('item_id', $item->id)
            ->exists();

        if (! $exists) {
            $now = now();
            DB::table('quest_player_inventory')->insert([
                'user_id' => $user->id,
                'item_id' => $item->id,
                'quantity' => 1,
                'acquired_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        return $item;
    }

    private function ownedItemSlugs(int $userId): array
    {
        return DB::table('quest_player_inventory')
            ->join('quest_items', 'quest_items.id', '=', 'quest_player_inventory.item_id')
            ->where('quest_player_inventory.user_id', $userId)
            ->pluck('quest_items.slug')
            ->all();
    }

    private function evaluateAchievements(User $user, object $progress): array
    {
        $completedMissions = $this->decodeJson($progress->completed_missions);
        $completedPuzzles = $this->decodeJson($progress->completed_puzzles);
        $relicCount = count(array_intersect(self::RELIC_SLUGS, $this->ownedItemSlugs($user->id)));

        $checks = [
            'first-adventure' => count($completedMissions) >= 1,
            'relic-hunter' => $relicCount >= 3,
            'puzzle-master' => count($completedPuzzles) >= 5,
            'helpful-explorer' => in_array('misi-sampingan-nilai', $completedMissions, true)
                && in_array('misi-taman-tindakan', $completedMissions, true),
            'guardian-of-nkri' => (bool) $progress->boss_defeated,
            'nusantara-champion' => (bool) $progress->boss_defeated
                && $relicCount >= 3
                && count($completedPuzzles) >= 5,
        ];

        $existingIds = DB::table('quest_player_achievements')
            ->where('user_id', $user->id)
            ->pluck('achievement_id')
            ->map(fn ($id) => (int) $id)
            ->all();

        $unlocked = [];
        $now = now();

        foreach ($checks as $slug => $met) {
            if (! $met) {
                continue;
            }
            $ach = DB::table('quest_achievements')->where('slug', $slug)->first();
            if (! $ach || in_array((int) $ach->id, $existingIds, true)) {
                continue;
            }

            DB::table('quest_player_achievements')->insert([
                'user_id' => $user->id,
                'achievement_id' => $ach->id,
                'awarded_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $this->gamification->recordActivity($user, 'quest_achievement', (int) $ach->id, [
                'label' => 'Pencapaian Quest: '.$ach->name,
                'xp' => (int) $ach->xp_reward,
                'coins' => 10,
            ]);

            $unlocked[] = [
                'slug' => $ach->slug,
                'name' => $ach->name,
                'description' => $ach->description,
                'xp_reward' => (int) $ach->xp_reward,
            ];
        }

        return $unlocked;
    }

    private function logQuestSession(User $user, object $progress, string $status): void
    {
        $now = now();
        DB::table('quest_game_sessions')->insert([
            'user_id' => $user->id,
            'score' => (int) $progress->quest_score,
            'xp_earned' => (int) $progress->quest_xp,
            'relics_collected' => count(array_intersect(self::RELIC_SLUGS, $this->ownedItemSlugs($user->id))),
            'puzzles_solved' => count($this->decodeJson($progress->completed_puzzles)),
            'boss_defeated' => (bool) $progress->boss_defeated,
            'duration_seconds' => (int) $progress->play_seconds,
            'status' => $status,
            'started_at' => $now->copy()->subSeconds(max(1, (int) $progress->play_seconds)),
            'completed_at' => $now,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    private function decodeJson(mixed $raw): array
    {
        if (is_array($raw)) {
            return $raw;
        }

        return json_decode((string) $raw, true) ?: [];
    }
}
