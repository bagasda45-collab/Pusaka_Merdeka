<?php

namespace Database\Seeders;

use App\Models\QuestMission;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PancasilaQuestSeeder extends Seeder
{
    public function run(): void
    {
        $areasData = [
            [
                'slug' => 'desa-dasar-negara',
                'name' => 'Desa Dasar Negara',
                'subtitle' => 'Wilayah Awal dan Pengenalan Nilai',
                'area_order' => 1,
                'biome' => 'village',
                'description' => 'Desa asri tempat warga menjaga tradisi gotong royong dan mempelajari simbol dasar negara.',
                'required_relics' => 0,
                'spawn_x' => 5,
                'spawn_y' => 8,
                'bounds' => ['x1' => 1, 'y1' => 1, 'x2' => 23, 'y2' => 15],
            ],
            [
                'slug' => 'taman-bhinneka',
                'name' => 'Taman Bhinneka',
                'subtitle' => 'Wilayah Keberagaman dan Persatuan',
                'area_order' => 2,
                'biome' => 'park',
                'description' => 'Taman tropis dengan sungai jernih dan jembatan kayu tempat warga dari beragam latar belakang berdialog.',
                'required_relics' => 0,
                'spawn_x' => 27,
                'spawn_y' => 8,
                'bounds' => ['x1' => 24, 'y1' => 1, 'x2' => 46, 'y2' => 15],
            ],
            [
                'slug' => 'balai-hak-kewajiban',
                'name' => 'Balai Hak & Kewajiban',
                'subtitle' => 'Wilayah Tanggung Jawab Warga',
                'area_order' => 3,
                'biome' => 'hall',
                'description' => 'Alun-alun balai warga dengan papan informasi yang membahas keseimbangan hak dan kewajiban.',
                'required_relics' => 0,
                'spawn_x' => 12,
                'spawn_y' => 19,
                'bounds' => ['x1' => 1, 'y1' => 16, 'x2' => 23, 'y2' => 30],
            ],
            [
                'slug' => 'benteng-nkri',
                'name' => 'Benteng NKRI',
                'subtitle' => 'Arena Akhir Penjaga Persatuan',
                'area_order' => 4,
                'biome' => 'fortress',
                'description' => 'Benteng megah yang hanya terbuka setelah ketiga Relik Nusantara terkumpul untuk menghadapi Penjaga Perpecahan.',
                'required_relics' => 3,
                'spawn_x' => 27,
                'spawn_y' => 23,
                'bounds' => ['x1' => 24, 'y1' => 16, 'x2' => 46, 'y2' => 30],
            ],
        ];

        $now = now();
        $areas = [];
        foreach ($areasData as $areaData) {
            DB::table('quest_areas')->updateOrInsert(
                ['slug' => $areaData['slug']],
                [
                    ...$areaData,
                    'bounds' => json_encode($areaData['bounds']),
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
            $areas[$areaData['slug']] = DB::table('quest_areas')->where('slug', $areaData['slug'])->first();
        }

        $itemsData = [
            [
                'slug' => 'relik-dasar-negara',
                'name' => 'Relik Dasar Negara',
                'item_type' => 'relic',
                'icon_key' => 'relic_star',
                'description' => 'Relik pertama yang melambangkan pemahaman utuh terhadap lima lambang Pancasila.',
                'area_id' => $areas['desa-dasar-negara']->id,
                'sort_order' => 1,
            ],
            [
                'slug' => 'relik-bhinneka',
                'name' => 'Relik Bhinneka',
                'item_type' => 'relic',
                'icon_key' => 'relic_tree',
                'description' => 'Relik kedua yang lahir dari semangat musyawarah dan persatuan di tengah keberagaman.',
                'area_id' => $areas['taman-bhinneka']->id,
                'sort_order' => 2,
            ],
            [
                'slug' => 'relik-keadilan',
                'name' => 'Relik Keadilan Sosial',
                'item_type' => 'relic',
                'icon_key' => 'relic_scale',
                'description' => 'Relik ketiga bukti keseimbangan antara pemenuhan hak dan pelaksanaan kewajiban.',
                'area_id' => $areas['balai-hak-kewajiban']->id,
                'sort_order' => 3,
            ],
            [
                'slug' => 'gulungan-petunjuk',
                'name' => 'Gulungan Petunjuk Nusantara',
                'item_type' => 'clue',
                'icon_key' => 'scroll',
                'description' => 'Catatan singkat tentang penerapan lima sila Pancasila dalam kehidupan sehari-hari.',
                'area_id' => $areas['desa-dasar-negara']->id,
                'sort_order' => 4,
            ],
            [
                'slug' => 'lencana-toleransi',
                'name' => 'Lencana Toleransi',
                'item_type' => 'quest_item',
                'icon_key' => 'badge_gold',
                'description' => 'Tanda kehormatan dari penjaga Taman Bhinneka atas sikap saling menghormati.',
                'area_id' => $areas['taman-bhinneka']->id,
                'sort_order' => 5,
            ],
            [
                'slug' => 'kunci-gerbang-benteng',
                'name' => 'Kunci Gerbang Benteng',
                'item_type' => 'key',
                'icon_key' => 'key_gold',
                'description' => 'Kunci kehormatan yang beresonansi dengan tiga Relik Nusantara untuk membuka Benteng NKRI.',
                'area_id' => $areas['balai-hak-kewajiban']->id,
                'sort_order' => 6,
            ],
            [
                'slug' => 'piala-nusantara',
                'name' => 'Piala Persatuan Nusantara',
                'item_type' => 'quest_item',
                'icon_key' => 'trophy',
                'description' => 'Penghargaan tertinggi bagi petualang yang berhasil mengalahkan Penjaga Perpecahan.',
                'area_id' => $areas['benteng-nkri']->id,
                'sort_order' => 7,
            ],
        ];

        foreach ($itemsData as $itemData) {
            DB::table('quest_items')->updateOrInsert(
                ['slug' => $itemData['slug']],
                $itemData + ['created_at' => $now, 'updated_at' => $now]
            );
        }

        $npcsData = [
            [
                'slug' => 'pak-darma',
                'area_id' => $areas['desa-dasar-negara']->id,
                'name' => 'Pak Darma',
                'role_title' => 'Kepala Desa Dasar Negara',
                'sprite_key' => 'elder',
                'tile_x' => 9,
                'tile_y' => 6,
                'facing' => 'down',
                'dialogues' => [
                    'initial' => [
                        'Selamat datang di Desa Dasar Negara, Petualang Muda! Gunakan tombol WASD atau panah untuk menjelajah, dan tombol E untuk berinteraksi.',
                        'Nusantara sedang diuji oleh Penjaga Perpecahan di Benteng NKRI. Untuk membuka gerbang benteng, kamu harus mengumpulkan tiga Relik Nusantara.',
                        'Relik pertama tersimpan di desa ini. Susun kembali lima lambang Pancasila agar Relik Dasar Negara dapat kamu bawa.',
                    ],
                    'completed' => [
                        'Kerja bagus! Relik Dasar Negara sudah berada di tanganmu.',
                        'Lanjutkan perjalanan ke timur menuju Taman Bhinneka atau ke selatan menuju Balai Hak & Kewajiban. Jangan lupa temui Sari di perpustakaan desa juga.',
                    ],
                    'choices' => [
                        ['label' => 'Siap, saya mulai tantangan lambang!', 'action' => 'start_puzzle', 'puzzle_slug' => 'puzzle-susun-lambang'],
                        ['label' => 'Saya jelajahi desa dulu.', 'action' => 'close'],
                    ],
                ],
            ],
            [
                'slug' => 'sari-pustakawan',
                'area_id' => $areas['desa-dasar-negara']->id,
                'name' => 'Sari',
                'role_title' => 'Pustakawan Desa',
                'sprite_key' => 'teacher',
                'tile_x' => 16,
                'tile_y' => 11,
                'facing' => 'left',
                'dialogues' => [
                    'initial' => [
                        'Halo! Aku Sari, penjaga arsip bacaan desa. Beberapa catatan nilai Pancasila tertukar kemarin malam.',
                        'Maukah kamu membantuku mencocokkan nilai Pancasila dengan contoh sikap yang tepat? Aku punya Gulungan Petunjuk untukmu.',
                    ],
                    'completed' => [
                        'Terima kasih banyak! Arsip desa kembali rapi. Simpan Gulungan Petunjuk itu sebagai bekal menuju Benteng NKRI.',
                    ],
                    'choices' => [
                        ['label' => 'Bantu cocokkan nilai Pancasila', 'action' => 'start_puzzle', 'puzzle_slug' => 'puzzle-cocokkan-nilai'],
                        ['label' => 'Nanti saya kembali lagi.', 'action' => 'close'],
                    ],
                ],
            ],
            [
                'slug' => 'raka-pengrajin',
                'area_id' => $areas['taman-bhinneka']->id,
                'name' => 'Raka',
                'role_title' => 'Penjaga Taman Bhinneka',
                'sprite_key' => 'artisan',
                'tile_x' => 29,
                'tile_y' => 6,
                'facing' => 'down',
                'dialogues' => [
                    'initial' => [
                        'Selamat datang di Taman Bhinneka! Di sisi timur sungai ada Bu Lestari yang menjaga Relik Bhinneka.',
                        'Sebelum menyeberangi jembatan, bantu aku menyelesaikan persoalan sikap antarwarga di taman ini.',
                    ],
                    'completed' => [
                        'Tindakanmu sangat bijak! Seberangi jembatan kayu di timur untuk menemui Bu Lestari.',
                    ],
                    'choices' => [
                        ['label' => 'Pilih tindakan yang tepat', 'action' => 'start_puzzle', 'puzzle_slug' => 'puzzle-pilih-tindakan'],
                        ['label' => 'Saya lihat-lihat taman dulu.', 'action' => 'close'],
                    ],
                ],
            ],
            [
                'slug' => 'bu-lestari',
                'area_id' => $areas['taman-bhinneka']->id,
                'name' => 'Bu Lestari',
                'role_title' => 'Pemandu Musyawarah',
                'sprite_key' => 'student',
                'tile_x' => 40,
                'tile_y' => 10,
                'facing' => 'left',
                'dialogues' => [
                    'initial' => [
                        'Halo Petualang! Warga Taman Bhinneka sedang bermusyawarah menentukan jadwal festival budaya lintas daerah.',
                        'Tunjukkan pemahamanmu tentang prinsip musyawarah mufakat agar Relik Bhinneka dapat kamu bawa.',
                    ],
                    'completed' => [
                        'Luar biasa! Semangat musyawarahmu menyalakan Relik Bhinneka. Kini pastikan kamu juga mengunjungi Balai Hak & Kewajiban di barat daya.',
                    ],
                    'choices' => [
                        ['label' => 'Ikuti simulasi musyawarah', 'action' => 'start_puzzle', 'puzzle_slug' => 'puzzle-musyawarah'],
                        ['label' => 'Sebentar, saya siapkan diri dulu.', 'action' => 'close'],
                    ],
                ],
            ],
            [
                'slug' => 'pak-hendra',
                'area_id' => $areas['balai-hak-kewajiban']->id,
                'name' => 'Pak Hendra',
                'role_title' => 'Ketua Balai Warga',
                'sprite_key' => 'guardian',
                'tile_x' => 12,
                'tile_y' => 23,
                'facing' => 'up',
                'dialogues' => [
                    'initial' => [
                        'Selamat datang di Balai Hak & Kewajiban. Di sini setiap warga belajar menyeimbangkan hak yang diterima dan kewajiban yang harus dijalankan.',
                        'Kelompokkan pernyataan warga ke kolom Hak atau Kewajiban dengan tepat untuk memperoleh Relik Keadilan Sosial dan Kunci Gerbang Benteng.',
                    ],
                    'completed' => [
                        'Hebat! Relik Keadilan Sosial dan Kunci Gerbang Benteng kini milikmu. Jika ketiga relik sudah lengkap, pergilah ke timur menuju Gerbang Benteng NKRI!',
                    ],
                    'choices' => [
                        ['label' => 'Mulai tantangan Hak & Kewajiban', 'action' => 'start_puzzle', 'puzzle_slug' => 'puzzle-hak-kewajiban'],
                        ['label' => 'Saya baca papan informasi dulu.', 'action' => 'close'],
                    ],
                ],
            ],
            [
                'slug' => 'penjaga-perpecahan',
                'area_id' => $areas['benteng-nkri']->id,
                'name' => 'Penjaga Perpecahan',
                'role_title' => 'Boss Arena Benteng NKRI',
                'sprite_key' => 'boss',
                'tile_x' => 38,
                'tile_y' => 23,
                'facing' => 'left',
                'dialogues' => [
                    'initial' => [
                        'Jadi kamu berhasil mengumpulkan tiga Relik Nusantara dan membuka gerbang benteng ini?',
                        'Mari kita uji apakah pemahaman Pancasilamu cukup kuat untuk mengalahkan keraguan dan perpecahan dalam tiga babak tantangan nyata!',
                    ],
                    'completed' => [
                        'Kamu telah membuktikan bahwa persatuan, keadilan, dan musyawarah selalu lebih kuat dari perpecahan. Benteng NKRI aman di tangan generasi penerus!',
                    ],
                    'choices' => [
                        ['label' => 'Hadapi Boss Battle Sekarang!', 'action' => 'start_boss'],
                        ['label' => 'Atur strategi sebentar.', 'action' => 'close'],
                    ],
                ],
            ],
        ];

        $npcs = [];
        foreach ($npcsData as $npcData) {
            DB::table('quest_npcs')->updateOrInsert(
                ['slug' => $npcData['slug']],
                [
                    ...$npcData,
                    'dialogues' => json_encode($npcData['dialogues']),
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
            $npcs[$npcData['slug']] = DB::table('quest_npcs')->where('slug', $npcData['slug'])->first();
        }

        $missionsData = [
            [
                'slug' => 'misi-desa-lambang',
                'area_id' => $areas['desa-dasar-negara']->id,
                'npc_id' => $npcs['pak-darma']->id,
                'title' => 'Relik Pertama: Lambang Dasar Negara',
                'quest_type' => 'main',
                'objective_text' => 'Bicara dengan Pak Darma dan susun 5 lambang Pancasila.',
                'description' => 'Temui Kepala Desa Darma di Balai Desa Dasar Negara dan selesaikan puzzle Susun Lambang Pancasila untuk memperoleh Relik Dasar Negara.',
                'sort_order' => 1,
                'xp_reward' => 45,
                'coin_reward' => 25,
                'score_reward' => 150,
                'reward_item_slug' => 'relik-dasar-negara',
            ],
            [
                'slug' => 'misi-sampingan-nilai',
                'area_id' => $areas['desa-dasar-negara']->id,
                'npc_id' => $npcs['sari-pustakawan']->id,
                'title' => 'Arsip Nilai Pustakawan Desa',
                'quest_type' => 'side',
                'objective_text' => 'Bantu Sari mencocokkan nilai Pancasila dengan sikap sehari-hari.',
                'description' => 'Temui Sari di sisi tenggara Desa Dasar Negara dan cocokkan pasangan sila Pancasila untuk mendapatkan Gulungan Petunjuk.',
                'sort_order' => 2,
                'xp_reward' => 30,
                'coin_reward' => 15,
                'score_reward' => 100,
                'reward_item_slug' => 'gulungan-petunjuk',
            ],
            [
                'slug' => 'misi-taman-tindakan',
                'area_id' => $areas['taman-bhinneka']->id,
                'npc_id' => $npcs['raka-pengrajin']->id,
                'title' => 'Tindakan Bijak di Taman Bhinneka',
                'quest_type' => 'side',
                'objective_text' => 'Bantu Raka memilih tindakan sesuai nilai persatuan.',
                'description' => 'Temui Raka sebelum jembatan kayu di Taman Bhinneka dan selesaikan tantangan Pilih Tindakan.',
                'sort_order' => 3,
                'xp_reward' => 35,
                'coin_reward' => 20,
                'score_reward' => 110,
                'reward_item_slug' => 'lencana-toleransi',
            ],
            [
                'slug' => 'misi-bhinneka-musyawarah',
                'area_id' => $areas['taman-bhinneka']->id,
                'npc_id' => $npcs['bu-lestari']->id,
                'title' => 'Relik Kedua: Musyawarah Taman Bhinneka',
                'quest_type' => 'main',
                'objective_text' => 'Seberangi jembatan kayu dan selesaikan simulasi Musyawarah bersama Bu Lestari.',
                'description' => 'Bantu Bu Lestari memimpin musyawarah festival budaya di seberang sungai Taman Bhinneka untuk memperoleh Relik Bhinneka.',
                'sort_order' => 4,
                'xp_reward' => 50,
                'coin_reward' => 30,
                'score_reward' => 160,
                'reward_item_slug' => 'relik-bhinneka',
            ],
            [
                'slug' => 'misi-balai-hak-kewajiban',
                'area_id' => $areas['balai-hak-kewajiban']->id,
                'npc_id' => $npcs['pak-hendra']->id,
                'title' => 'Relik Ketiga: Keseimbangan Hak & Kewajiban',
                'quest_type' => 'main',
                'objective_text' => 'Temui Pak Hendra di Balai Warga dan pilah Hak serta Kewajiban.',
                'description' => 'Kunjungi Balai Hak & Kewajiban di selatan desa dan selesaikan klasifikasi Hak dan Kewajiban untuk meraih Relik Keadilan Sosial.',
                'sort_order' => 5,
                'xp_reward' => 50,
                'coin_reward' => 30,
                'score_reward' => 160,
                'reward_item_slug' => 'relik-keadilan',
            ],
            [
                'slug' => 'misi-boss-nkri',
                'area_id' => $areas['benteng-nkri']->id,
                'npc_id' => $npcs['penjaga-perpecahan']->id,
                'title' => 'Pertarungan Akhir: Penjaga Perpecahan',
                'quest_type' => 'boss',
                'objective_text' => 'Buka Gerbang Benteng NKRI dengan 3 Relik dan kalahkan Penjaga Perpecahan.',
                'description' => 'Masuki Benteng NKRI di tenggara peta dan selesaikan 3 babak ujian nilai Pancasila untuk meraih Piala Persatuan Nusantara.',
                'sort_order' => 6,
                'xp_reward' => 100,
                'coin_reward' => 60,
                'score_reward' => 300,
                'reward_item_slug' => 'piala-nusantara',
            ],
        ];

        $missions = [];
        foreach ($missionsData as $missionData) {
            $missions[$missionData['slug']] = QuestMission::updateOrCreate(
                ['slug' => $missionData['slug']],
                $missionData + ['is_active' => true]
            );
        }

        $puzzlesData = [
            [
                'slug' => 'puzzle-susun-lambang',
                'mission_id' => $missions['misi-desa-lambang']->id,
                'area_id' => $areas['desa-dasar-negara']->id,
                'title' => 'Susun Lambang Pancasila',
                'puzzle_type' => 'arrange_symbol',
                'prompt' => 'Pasangkan setiap sila Pancasila (Sila 1 sampai Sila 5) dengan lambang resminya pada perisai Garuda.',
                'payload' => [
                    'slots' => [
                        ['id' => 'sila_1', 'label' => 'Sila 1: Ketuhanan Yang Maha Esa'],
                        ['id' => 'sila_2', 'label' => 'Sila 2: Kemanusiaan yang Adil dan Beradab'],
                        ['id' => 'sila_3', 'label' => 'Sila 3: Persatuan Indonesia'],
                        ['id' => 'sila_4', 'label' => 'Sila 4: Kerakyatan yang Dipimpin oleh Hikmat Kebijaksanaan'],
                        ['id' => 'sila_5', 'label' => 'Sila 5: Keadilan Sosial bagi Seluruh Rakyat Indonesia'],
                    ],
                    'symbols' => [
                        ['id' => 'pohon_beringin', 'label' => 'Pohon Beringin', 'image' => '/images/sila/sila-3.png'],
                        ['id' => 'bintang', 'label' => 'Bintang Emas', 'image' => '/images/sila/sila-1.png'],
                        ['id' => 'padi_kapas', 'label' => 'Padi dan Kapas', 'image' => '/images/sila/sila-5.png'],
                        ['id' => 'rantai_emas', 'label' => 'Rantai Emas', 'image' => '/images/sila/sila-2.png'],
                        ['id' => 'kepala_banteng', 'label' => 'Kepala Banteng', 'image' => '/images/sila/sila-4.png'],
                    ],
                ],
                'answer_key' => [
                    'sila_1' => 'bintang',
                    'sila_2' => 'rantai_emas',
                    'sila_3' => 'pohon_beringin',
                    'sila_4' => 'kepala_banteng',
                    'sila_5' => 'padi_kapas',
                ],
                'explanation' => 'Kelima lambang Pancasila berurutan: Bintang Emas (Sila 1), Rantai Emas (Sila 2), Pohon Beringin (Sila 3), Kepala Banteng (Sila 4), dan Padi dan Kapas (Sila 5).',
                'xp_reward' => 45,
                'score_reward' => 150,
            ],
            [
                'slug' => 'puzzle-cocokkan-nilai',
                'mission_id' => $missions['misi-sampingan-nilai']->id,
                'area_id' => $areas['desa-dasar-negara']->id,
                'title' => 'Cocokkan Nilai Pancasila',
                'puzzle_type' => 'match_value',
                'prompt' => 'Hubungkan setiap contoh perilaku warga desa dengan nilai sila Pancasila yang paling tepat.',
                'payload' => [
                    'left_items' => [
                        ['id' => 'p1', 'text' => 'Menghormati teman yang sedang beribadah sesuai agamanya'],
                        ['id' => 'p2', 'text' => 'Menjenguk tetangga yang sakit tanpa memandang status'],
                        ['id' => 'p3', 'text' => 'Menggunakan produk lokal dan menjaga kerukunan antar suku'],
                        ['id' => 'p4', 'text' => 'Membagi hasil panen kerja bakti secara merata dan adil'],
                    ],
                    'right_options' => [
                        ['id' => 'sila_1', 'label' => 'Sila 1 (Ketuhanan)'],
                        ['id' => 'sila_2', 'label' => 'Sila 2 (Kemanusiaan)'],
                        ['id' => 'sila_3', 'label' => 'Sila 3 (Persatuan)'],
                        ['id' => 'sila_5', 'label' => 'Sila 5 (Keadilan Sosial)'],
                    ],
                ],
                'answer_key' => [
                    'p1' => 'sila_1',
                    'p2' => 'sila_2',
                    'p3' => 'sila_3',
                    'p4' => 'sila_5',
                ],
                'explanation' => 'Toleransi beribadah mencerminkan Sila 1, kepedulian terhadap sesama Sila 2, cinta tanah air dan persatuan Sila 3, serta pemerataan hasil bersama Sila 5.',
                'xp_reward' => 30,
                'score_reward' => 100,
            ],
            [
                'slug' => 'puzzle-pilih-tindakan',
                'mission_id' => $missions['misi-taman-tindakan']->id,
                'area_id' => $areas['taman-bhinneka']->id,
                'title' => 'Pilih Tindakan Warga',
                'puzzle_type' => 'choose_action',
                'prompt' => 'Tentukan tindakan yang paling mencerminkan nilai Bhinneka Tunggal Ika pada tiga situasi berikut.',
                'payload' => [
                    'scenarios' => [
                        [
                            'id' => 'sc1',
                            'situation' => 'Dua kelompok pelajar berdebat keras karena perbedaan logat dan kebiasaan daerah saat kerja kelompok di taman.',
                            'options' => [
                                ['id' => 'a', 'text' => 'Menengahi keduanya dan mengajak saling menghargai perbedaan sebagai kekayaan bersama.'],
                                ['id' => 'b', 'text' => 'Memilih satu kelompok saja agar tugas cepat selesai tanpa diskusi.'],
                                ['id' => 'c', 'text' => 'Meninggalkan kelompok dan membiarkan perdebatan berlanjut.'],
                            ],
                        ],
                        [
                            'id' => 'sc2',
                            'situation' => 'Kamu menemukan sampah plastik berserakan di tepi sungai Taman Bhinneka padahal bukan kamu yang membuangnya.',
                            'options' => [
                                ['id' => 'a', 'text' => 'Membiarkannya karena bukan sampah milikmu.'],
                                ['id' => 'b', 'text' => 'Memungutnya ke tempat sampah dan mengajak teman menjaga kebersihan bersama.'],
                                ['id' => 'c', 'text' => 'Memotret lalu menyalahkan pengunjung lain di media sosial.'],
                            ],
                        ],
                        [
                            'id' => 'sc3',
                            'situation' => 'Seorang siswa baru dari luar pulau tampak canggung bergabung saat istirahat.',
                            'options' => [
                                ['id' => 'a', 'text' => 'Menunggu dia menyapa terlebih dahulu.'],
                                ['id' => 'b', 'text' => 'Menertawakan logat bicaranya bersama teman lama.'],
                                ['id' => 'c', 'text' => 'Menyapa hangat, mengenalkan lingkungan, dan mengajaknya bergabung.'],
                            ],
                        ],
                    ],
                ],
                'answer_key' => [
                    'sc1' => 'a',
                    'sc2' => 'b',
                    'sc3' => 'c',
                ],
                'explanation' => 'Tindakan menengahi konflik, peduli lingkungan bersama, dan merangkul teman baru mewujudkan Sila 2 dan Sila 3 Pancasila.',
                'xp_reward' => 35,
                'score_reward' => 110,
            ],
            [
                'slug' => 'puzzle-musyawarah',
                'mission_id' => $missions['misi-bhinneka-musyawarah']->id,
                'area_id' => $areas['taman-bhinneka']->id,
                'title' => 'Simulasi Musyawarah Mufakat',
                'puzzle_type' => 'musyawarah',
                'prompt' => 'Pimpin rapat warga Taman Bhinneka untuk menetapkan jadwal Festival Budaya secara demokratis sesuai Sila ke-4.',
                'payload' => [
                    'steps' => [
                        [
                            'id' => 'm1',
                            'question' => 'Langkah pertama saat warga mengusulkan dua jadwal festival yang berbeda adalah:',
                            'options' => [
                                ['id' => 'a', 'text' => 'Memberi kesempatan semua perwakilan menyampaikan alasan usulannya secara tertib.'],
                                ['id' => 'b', 'text' => 'Langsung menetapkan jadwal pilihan ketua panitia tanpa diskusi.'],
                                ['id' => 'c', 'text' => 'Membatalkan festival karena warga tidak langsung sepakat.'],
                            ],
                        ],
                        [
                            'id' => 'm2',
                            'question' => 'Saat seorang warga memotong pembicaraan peserta lain dengan nada tinggi, sikap pemimpin musyawarah yang tepat adalah:',
                            'options' => [
                                ['id' => 'a', 'text' => 'Membalas dengan suara lebih keras agar rapat diam.'],
                                ['id' => 'b', 'text' => 'Mengingatkan dengan santun agar bergantian berbicara dan saling menghormati.'],
                                ['id' => 'c', 'text' => 'Mengusir warga tersebut keluar dari taman.'],
                            ],
                        ],
                        [
                            'id' => 'm3',
                            'question' => 'Setelah keputusan bersama disepakati melalui mufakat, meski bukan usulan awalmu, apa yang harus kamu lakukan?',
                            'options' => [
                                ['id' => 'a', 'text' => 'Menghormati dan ikut melaksanakan keputusan bersama dengan penuh tanggung jawab.'],
                                ['id' => 'b', 'text' => 'Menolak membantu kegiatan karena usulanmu tidak dipilih.'],
                                ['id' => 'c', 'text' => 'Mengajak sebagian warga membuat acara tandingan.'],
                            ],
                        ],
                    ],
                ],
                'answer_key' => [
                    'm1' => 'a',
                    'm2' => 'b',
                    'm3' => 'a',
                ],
                'explanation' => 'Sila ke-4 menekankan musyawarah untuk mufakat, saling menghargai pendapat, tidak memaksakan kehendak, dan melaksanakan keputusan bersama dengan ikhlas.',
                'xp_reward' => 50,
                'score_reward' => 160,
            ],
            [
                'slug' => 'puzzle-hak-kewajiban',
                'mission_id' => $missions['misi-balai-hak-kewajiban']->id,
                'area_id' => $areas['balai-hak-kewajiban']->id,
                'title' => 'Pilah Hak dan Kewajiban Warga',
                'puzzle_type' => 'rights_obligations',
                'prompt' => 'Kelompokkan setiap pernyataan warga berikut ke kategori Hak atau Kewajiban secara tepat.',
                'payload' => [
                    'cards' => [
                        ['id' => 'c1', 'text' => 'Memperoleh pendidikan dan pengajaran yang layak'],
                        ['id' => 'c2', 'text' => 'Mematuhi peraturan lalu lintas dan tata tertib sekolah'],
                        ['id' => 'c3', 'text' => 'Menyampaikan pendapat secara santun dalam musyawarah'],
                        ['id' => 'c4', 'text' => 'Menjaga kebersihan fasilitas umum di lingkungan tempat tinggal'],
                        ['id' => 'c5', 'text' => 'Mendapatkan perlindungan hukum yang sama di hadapan negara'],
                        ['id' => 'c6', 'text' => 'Membayar pajak dan ikut menjaga keutuhan NKRI'],
                    ],
                    'categories' => [
                        ['id' => 'hak', 'label' => 'Hak Warga'],
                        ['id' => 'kewajiban', 'label' => 'Kewajiban Warga'],
                    ],
                ],
                'answer_key' => [
                    'c1' => 'hak',
                    'c2' => 'kewajiban',
                    'c3' => 'hak',
                    'c4' => 'kewajiban',
                    'c5' => 'hak',
                    'c6' => 'kewajiban',
                ],
                'explanation' => 'Hak adalah sesuatu yang layak diterima warga negara (pendidikan, berpendapat, perlindungan hukum), sedangkan kewajiban adalah tanggung jawab yang harus dilaksanakan (taat aturan, menjaga fasilitas umum, taat pajak).',
                'xp_reward' => 50,
                'score_reward' => 160,
            ],
        ];

        foreach ($puzzlesData as $puzzleData) {
            DB::table('quest_puzzles')->updateOrInsert(
                ['slug' => $puzzleData['slug']],
                [
                    ...$puzzleData,
                    'payload' => json_encode($puzzleData['payload']),
                    'answer_key' => json_encode($puzzleData['answer_key']),
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }

        $achievementsData = [
            [
                'slug' => 'first-adventure',
                'name' => 'First Adventure',
                'description' => 'Menyelesaikan misi pertama dan meraih Relik Dasar Negara.',
                'icon_key' => 'compass',
                'xp_reward' => 25,
                'sort_order' => 1,
            ],
            [
                'slug' => 'relic-hunter',
                'name' => 'Relic Hunter',
                'description' => 'Mengumpulkan seluruh 3 Relik Nusantara dari tiga wilayah.',
                'icon_key' => 'relic',
                'xp_reward' => 50,
                'sort_order' => 2,
            ],
            [
                'slug' => 'puzzle-master',
                'name' => 'Puzzle Master',
                'description' => 'Menuntaskan kelima jenis puzzle edukatif Pancasila.',
                'icon_key' => 'puzzle',
                'xp_reward' => 60,
                'sort_order' => 3,
            ],
            [
                'slug' => 'helpful-explorer',
                'name' => 'Helpful Explorer',
                'description' => 'Menyelesaikan seluruh misi sampingan warga Nusantara.',
                'icon_key' => 'handshake',
                'xp_reward' => 45,
                'sort_order' => 4,
            ],
            [
                'slug' => 'guardian-of-nkri',
                'name' => 'Guardian of NKRI',
                'description' => 'Membuka Gerbang Benteng NKRI dan mengalahkan Penjaga Perpecahan.',
                'icon_key' => 'shield',
                'xp_reward' => 80,
                'sort_order' => 5,
            ],
            [
                'slug' => 'nusantara-champion',
                'name' => 'Nusantara Champion',
                'description' => 'Menyelesaikan semua misi utama, misi sampingan, 5 puzzle, dan Boss Battle.',
                'icon_key' => 'crown',
                'xp_reward' => 100,
                'sort_order' => 6,
            ],
        ];

        foreach ($achievementsData as $achData) {
            DB::table('quest_achievements')->updateOrInsert(
                ['slug' => $achData['slug']],
                $achData + ['created_at' => $now, 'updated_at' => $now]
            );
        }
    }
}
