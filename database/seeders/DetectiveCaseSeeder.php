<?php

namespace Database\Seeders;

use App\Models\DetectiveCase;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DetectiveCaseSeeder extends Seeder
{
    public function run(): void
    {
        $achievements = [
            ['code' => 'first_investigation', 'name' => 'First Investigation', 'description' => 'Menyelesaikan kasus investigasi pertama di Pancasila Detective.'],
            ['code' => 'evidence_hunter', 'name' => 'Evidence Hunter', 'description' => 'Menemukan seluruh barang bukti di TKP pada satu kasus tanpa terlewat.'],
            ['code' => 'sharp_detective', 'name' => 'Sharp Detective', 'description' => 'Menyelesaikan seluruh analisis Evidence Board tanpa satu pun kesalahan.'],
            ['code' => 'perfect_investigation', 'name' => 'Perfect Investigation', 'description' => 'Meraih 3 bintang sempurna pada satu kasus investigasi.'],
            ['code' => 'master_detective', 'name' => 'Master Detective', 'description' => 'Menyelesaikan seluruh 10 kasus investigasi Pancasila Detective.'],
        ];

        $now = now();
        foreach ($achievements as $ach) {
            DB::table('detective_achievements')->updateOrInsert(
                ['code' => $ach['code']],
                $ach + ['created_at' => $now, 'updated_at' => $now]
            );
        }

        $cases = $this->casesData();

        foreach ($cases as $c) {
            $case = DetectiveCase::updateOrCreate(
                ['level_number' => $c['level_number']],
                [
                    'slug' => $c['slug'],
                    'title' => $c['title'],
                    'pancasila_value' => $c['pancasila_value'],
                    'difficulty' => $c['difficulty'],
                    'opening_story' => $c['opening_story'],
                    'problem_description' => $c['problem_description'],
                    'location_name' => $c['location_name'],
                    'location_theme' => $c['location_theme'],
                    'xp_reward' => $c['xp_reward'],
                    'coin_reward' => $c['coin_reward'],
                    'is_active' => true,
                ]
            );

            $evidenceMap = [];
            foreach ($c['evidence'] as $idx => $ev) {
                DB::table('detective_evidence')->updateOrInsert(
                    ['case_id' => $case->id, 'code' => $ev['code']],
                    [
                        'name' => $ev['name'],
                        'object_type' => $ev['object_type'],
                        'description' => $ev['description'],
                        'detail_clue' => $ev['detail_clue'],
                        'pos_x' => $ev['pos_x'],
                        'pos_y' => $ev['pos_y'],
                        'is_relevant' => true,
                        'sort_order' => $idx + 1,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]
                );
                $evidenceMap[$ev['code']] = DB::table('detective_evidence')
                    ->where('case_id', $case->id)
                    ->where('code', $ev['code'])
                    ->value('id');
            }

            $witnessMap = [];
            foreach ($c['witnesses'] as $idx => $w) {
                DB::table('detective_witnesses')->updateOrInsert(
                    ['case_id' => $case->id, 'sort_order' => $idx + 1],
                    [
                        'name' => $w['name'],
                        'role_title' => $w['role_title'],
                        'bio' => $w['bio'],
                        'avatar_color' => $w['avatar_color'],
                        'opening_dialogue' => $w['opening_dialogue'],
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]
                );
                $witnessId = DB::table('detective_witnesses')
                    ->where('case_id', $case->id)
                    ->where('sort_order', $idx + 1)
                    ->value('id');
                $witnessMap[$idx] = $witnessId;

                foreach ($w['questions'] as $qIdx => $q) {
                    DB::table('detective_questions')->updateOrInsert(
                        ['witness_id' => $witnessId, 'sort_order' => $qIdx + 1],
                        [
                            'question_text' => $q['question_text'],
                            'answer_text' => $q['answer_text'],
                            'required_evidence_code' => $q['required_evidence_code'] ?? null,
                            'is_relevant' => $q['is_relevant'] ?? true,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]
                    );
                }
            }

            foreach ($c['analyses'] as $idx => $a) {
                DB::table('detective_analyses')->updateOrInsert(
                    ['case_id' => $case->id, 'sort_order' => $idx + 1],
                    [
                        'witness_id' => $witnessMap[$a['witness_index']] ?? null,
                        'statement_text' => $a['statement_text'],
                        'expected_evidence_id' => $evidenceMap[$a['evidence_code']],
                        'relation_type' => $a['relation_type'],
                        'feedback_correct' => $a['feedback_correct'],
                        'feedback_wrong' => $a['feedback_wrong'],
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]
                );
            }

            foreach ($c['verdicts'] as $idx => $v) {
                DB::table('detective_verdicts')->updateOrInsert(
                    ['case_id' => $case->id, 'sort_order' => $idx + 1],
                    [
                        'conclusion_text' => $v['conclusion_text'],
                        'action_text' => $v['action_text'],
                        'is_correct' => $v['is_correct'],
                        'explanation' => $v['explanation'],
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]
                );
            }
        }
    }

    private function casesData(): array
    {
        return [
            [
                'level_number' => 1, 'slug' => 'rapat-osis', 'title' => 'Rapat OSIS',
                'pancasila_value' => 'Musyawarah (Sila ke-4)', 'difficulty' => 'Mudah',
                'location_name' => 'Ruang Rapat OSIS', 'location_theme' => 'meeting_room',
                'xp_reward' => 60, 'coin_reward' => 25,
                'opening_story' => 'Pengumuman tema Pentas Seni sekolah tiba-tiba ditempel pagi ini. Padahal beberapa seksi bidang mengaku rapat kemarin belum menghasilkan kesepakatan akhir.',
                'problem_description' => 'Selidiki apakah keputusan tema Pentas Seni diambil melalui musyawarah mufakat atau perlu diklarifikasi bersama seluruh pengurus OSIS.',
                'evidence' => [
                    ['code' => 'notulen', 'name' => 'Notulen Rapat', 'object_type' => 'notebook', 'pos_x' => 195, 'pos_y' => 170, 'description' => 'Buku catatan resmi rapat OSIS di atas meja.', 'detail_clue' => 'Tertulis: "Masih terdapat dua usulan tema (Nusantara Lestari dan Generasi Digital) yang belum mencapai kesepakatan."'],
                    ['code' => 'tatib', 'name' => 'Tata Tertib OSIS', 'object_type' => 'board', 'pos_x' => 455, 'pos_y' => 88, 'description' => 'Papan aturan organisasi di dinding ruang rapat.', 'detail_clue' => 'Pasal 4: "Keputusan kegiatan besar sekolah wajib diputuskan lewat musyawarah mufakat."'],
                    ['code' => 'rekaman', 'name' => 'Rekaman Suara', 'object_type' => 'recorder', 'pos_x' => 355, 'pos_y' => 210, 'description' => 'Alat perekam rapat di sudut meja sekretaris.', 'detail_clue' => 'Audio menunjukkan rapat ditutup tergesa karena bel pulang sebelum sesi voting atau musyawarah selesai.'],
                ],
                'witnesses' => [
                    [
                        'name' => 'Dimas Pratama', 'role_title' => 'Ketua OSIS', 'avatar_color' => '#7F1D1D',
                        'bio' => 'Memimpin jalannya rapat persiapan Pentas Seni.',
                        'opening_dialogue' => 'Saya memasang pengumuman tema pagi ini karena waktu persiapan tinggal tiga minggu. Menurut saya rapat kemarin sudah cukup jelas.',
                        'questions' => [
                            ['question_text' => 'Apakah semua seksi bidang sudah sepakat dengan satu tema?', 'answer_text' => 'Semua anggota telah menyetujui keputusan tema Pentas Seni sebelum kami bubar.', 'is_relevant' => true],
                            ['question_text' => 'Mengapa notulen mencatat masih ada dua usulan belum sepakat?', 'answer_text' => 'Oh, mungkin saat bel pulang berbunyi saya mengira usulan kedua sudah ditarik. Saya belum mengecek ulang notulen.', 'required_evidence_code' => 'notulen', 'is_relevant' => true],
                        ],
                    ],
                    [
                        'name' => 'Nadia Putri', 'role_title' => 'Sekretaris Rapat', 'avatar_color' => '#0284C7',
                        'bio' => 'Bertugas mencatat notulen dan merekam jalannya rapat.',
                        'opening_dialogue' => 'Saya mencatat semua usulan di buku notulen. Memang kemarin waktu rapat sangat singkat.',
                        'questions' => [
                            ['question_text' => 'Apa yang terjadi menjelang rapat ditutup?', 'answer_text' => 'Bel pulang berbunyi saat dua usulan masih dibahas. Belum ada keputusan final yang diketok.', 'is_relevant' => true],
                            ['question_text' => 'Apakah rekaman rapat sudah dibagikan ke Ketua OSIS?', 'answer_text' => 'Belum sempat saya kirim, alat perekamnya masih tertinggal di meja rapat.', 'required_evidence_code' => 'rekaman', 'is_relevant' => true],
                        ],
                    ],
                ],
                'analyses' => [
                    [
                        'witness_index' => 0,
                        'statement_text' => 'Semua anggota telah menyetujui keputusan tema Pentas Seni.',
                        'evidence_code' => 'notulen',
                        'relation_type' => 'contradicts',
                        'feedback_correct' => 'Tepat! Notulen menunjukkan masih ada dua usulan tema belum sepakat, sehingga kesaksian ini perlu diklarifikasi.',
                        'feedback_wrong' => 'Coba periksa kembali catatan tertulis mengenai status kesepakatan tema rapat.',
                    ],
                    [
                        'witness_index' => 1,
                        'statement_text' => 'Rapat berakhir tergesa-gesa sebelum kesepakatan final ditetapkan.',
                        'evidence_code' => 'rekaman',
                        'relation_type' => 'confirms',
                        'feedback_correct' => 'Benar! Rekaman suara mengonfirmasi rapat terhenti oleh bel pulang sebelum mufakat tercapai.',
                        'feedback_wrong' => 'Cari bukti yang merekam suasana penutupan rapat secara langsung.',
                    ],
                ],
                'verdicts' => [
                    [
                        'conclusion_text' => 'Kesepakatan tema belum final karena miskomunikasi saat rapat berakhir tergesa.',
                        'action_text' => 'Mengadakan rapat lanjutan singkat secara musyawarah mufakat bersama seluruh pengurus OSIS.',
                        'is_correct' => true,
                        'explanation' => 'Berdasarkan notulen dan rekaman, tidak ada niat buruk namun prosedur musyawarah Sila ke-4 belum tuntas. Rapat lanjutan adalah solusi objektif dan demokratis.',
                    ],
                    [
                        'conclusion_text' => 'Ketua OSIS sengaja melanggar aturan sehingga harus langsung diberhentikan.',
                        'action_text' => 'Menuntut pencopotan Ketua OSIS tanpa klarifikasi terlebih dahulu.',
                        'is_correct' => false,
                        'explanation' => 'Menuduh kesengajaan tanpa dasar kuat tidak sesuai sikap objektif. Bukti menunjukkan adanya miskomunikasi saat rapat ditutup.',
                    ],
                    [
                        'conclusion_text' => 'Tema yang sudah ditempel dibiarkan saja agar cepat selesai.',
                        'action_text' => 'Melanjutkan persiapan tanpa mendengarkan usulan anggota lain.',
                        'is_correct' => false,
                        'explanation' => 'Mengabaikan suara anggota lain bertentangan dengan semangat musyawarah mufakat (Sila ke-4).',
                    ],
                ],
            ],
            [
                'level_number' => 2, 'slug' => 'piket-kelas', 'title' => 'Piket Kelas',
                'pancasila_value' => 'Tanggung Jawab (Sila ke-5)', 'difficulty' => 'Mudah',
                'location_name' => 'Ruang Kelas VIII-A', 'location_theme' => 'classroom',
                'xp_reward' => 60, 'coin_reward' => 25,
                'opening_story' => 'Pagi ini ruang kelas masih kotor dan papan tulis penuh coretan, padahal jadwal piket Rabu seharusnya sudah bertugas kemarin sore.',
                'problem_description' => 'Temukan fakta di balik terbengkalainya piket kelas agar pembagian tanggung jawab berjalan adil.',
                'evidence' => [
                    ['code' => 'jadwal', 'name' => 'Papan Jadwal Piket', 'object_type' => 'board', 'pos_x' => 115, 'pos_y' => 92, 'description' => 'Jadwal piket yang tertempel di dinding depan kelas.', 'detail_clue' => 'Nama dua siswa regu Rabu dicoret dan diganti tanpa tanda tangan ketua kelas.'],
                    ['code' => 'absen', 'name' => 'Buku Catatan Piket', 'object_type' => 'notebook', 'pos_x' => 260, 'pos_y' => 185, 'description' => 'Buku paraf petugas piket di meja guru.', 'detail_clue' => 'Hanya 1 dari 5 anggota regu Rabu yang menandatangani kehadiran piket kemarin.'],
                    ['code' => 'lemari', 'name' => 'Lemari Alat Kebersihan', 'object_type' => 'locker', 'pos_x' => 480, 'pos_y' => 165, 'description' => 'Lemari penyimpanan sapu dan pengki di sudut belakang.', 'detail_clue' => 'Kunci lemari masih tergantung di ruang olahraga sehingga sapu tidak bisa diambil sore kemarin.'],
                ],
                'witnesses' => [
                    [
                        'name' => 'Raka Wijaya', 'role_title' => 'Koordinator Regu Rabu', 'avatar_color' => '#0284C7',
                        'bio' => 'Bertanggung jawab mengatur jadwal piket hari Rabu.',
                        'opening_dialogue' => 'Saya sudah datang ke kelas sore kemarin, tapi teman-teman yang lain langsung pulang duluan.',
                        'questions' => [
                            ['question_text' => 'Apakah semua alat kebersihan tersedia saat itu?', 'answer_text' => 'Sebenarnya lemari alat kebersihan terkunci, jadi saya tidak bisa menyapu lantai sendirian.', 'required_evidence_code' => 'lemari', 'is_relevant' => true],
                            ['question_text' => 'Apakah semua anggota regu Rabu hadir kemarin?', 'answer_text' => 'Sebagian besar anggota regu Rabu hadir dan ikut membersihkan kelas.', 'is_relevant' => true],
                        ],
                    ],
                    [
                        'name' => 'Siti Aisyah', 'role_title' => 'Ketua Kelas', 'avatar_color' => '#7F1D1D',
                        'bio' => 'Mengawasi kedisiplinan dan kesepakatan kelas.',
                        'opening_dialogue' => 'Saya kaget melihat kelas belum bersih pagi ini. Kemarin saya ada latihan ekstrakurikuler.',
                        'questions' => [
                            ['question_text' => 'Apakah Anda menyetujui perubahan nama di papan jadwal piket?', 'answer_text' => 'Tidak pernah! Saya belum pernah menandatangani perubahan regu Rabu.', 'required_evidence_code' => 'jadwal', 'is_relevant' => true],
                        ],
                    ],
                ],
                'analyses' => [
                    [
                        'witness_index' => 0,
                        'statement_text' => 'Sebagian besar anggota regu Rabu hadir dan ikut membersihkan kelas.',
                        'evidence_code' => 'absen',
                        'relation_type' => 'contradicts',
                        'feedback_correct' => 'Tepat! Buku catatan piket menunjukkan hanya 1 dari 5 anggota yang hadir.',
                        'feedback_wrong' => 'Periksa bukti yang mencatat kehadiran petugas piket secara tertulis.',
                    ],
                    [
                        'witness_index' => 0,
                        'statement_text' => 'Alat kebersihan tidak dapat digunakan karena lemari terkunci.',
                        'evidence_code' => 'lemari',
                        'relation_type' => 'confirms',
                        'feedback_correct' => 'Benar! Kunci lemari memang terbawa ke ruang olahraga sehingga menyulitkan piket.',
                        'feedback_wrong' => 'Cocokkan pernyataan ini dengan bukti terkait lemari alat kebersihan.',
                    ],
                ],
                'verdicts' => [
                    [
                        'conclusion_text' => 'Piket terbengkalai karena kurangnya koordinasi regu Rabu dan kunci lemari yang tidak pada tempatnya.',
                        'action_text' => 'Mengembalikan jadwal resmi bersama ketua kelas, menaruh kunci di tempat tetap, dan membagi piket secara adil.',
                        'is_correct' => true,
                        'explanation' => 'Solusi ini menyelesaikan akar masalah secara adil dan menumbuhkan tanggung jawab bersama (Sila ke-5).',
                    ],
                    [
                        'conclusion_text' => 'Menghukum satu siswa yang hadir sendirian karena kelas tetap kotor.',
                        'action_text' => 'Menyuruh Raka membersihkan kelas selama satu minggu penuh.',
                        'is_correct' => false,
                        'explanation' => 'Menghukum siswa yang justru sudah hadir bertentangan dengan keadilan sosial.',
                    ],
                    [
                        'conclusion_text' => 'Menghapus kewajiban piket kelas agar tidak memicu konflik.',
                        'action_text' => 'Membiarkan kelas dibersihkan petugas sekolah saja.',
                        'is_correct' => false,
                        'explanation' => 'Menghilangkan piket mengurangi latihan tanggung jawab bersama siswa.',
                    ],
                ],
            ],
            [
                'level_number' => 3, 'slug' => 'dana-kegiatan', 'title' => 'Dana Kegiatan',
                'pancasila_value' => 'Kejujuran (Sila ke-1 & 5)', 'difficulty' => 'Mudah',
                'location_name' => 'Ruang Bendahara Kelas', 'location_theme' => 'meeting_room',
                'xp_reward' => 65, 'coin_reward' => 25,
                'opening_story' => 'Saldo kas kelas untuk kegiatan lomba 17 Agustus selisih Rp50.000 dari perkiraan. Beberapa siswa mulai saling curiga.',
                'problem_description' => 'Periksa catatan keuangan dan kuitansi secara objektif sebelum menarik kesimpulan apa pun.',
                'evidence' => [
                    ['code' => 'kas', 'name' => 'Buku Kas Kelas', 'object_type' => 'ledger', 'pos_x' => 210, 'pos_y' => 175, 'description' => 'Buku catatan pemasukan dan pengeluaran kas.', 'detail_clue' => 'Pengeluaran pembelian spanduk sebesar Rp50.000 belum dimasukkan ke kolom pengeluaran.'],
                    ['code' => 'kuitansi', 'name' => 'Kuitansi Percetakan', 'object_type' => 'folder', 'pos_x' => 375, 'pos_y' => 195, 'description' => 'Map berisi nota belanja perlengkapan lomba.', 'detail_clue' => 'Terdapat kuitansi resmi Rp50.000 untuk spanduk kelas tertanggal kemarin sore.'],
                    ['code' => 'kotak', 'name' => 'Kotak Kas Terkunci', 'object_type' => 'box', 'pos_x' => 480, 'pos_y' => 155, 'description' => 'Kotak penyimpanan uang kas kelas.', 'detail_clue' => 'Uang fisik di dalam kotak cocok persis jika dikurangi nota spanduk Rp50.000.'],
                ],
                'witnesses' => [
                    [
                        'name' => 'Larasati Dewi', 'role_title' => 'Bendahara Kelas', 'avatar_color' => '#7F1D1D',
                        'bio' => 'Mengelola pencatatan uang kas kelas.',
                        'opening_dialogue' => 'Saya selalu menyimpan kuitansi setiap kali ada pembelian perlengkapan kelas.',
                        'questions' => [
                            ['question_text' => 'Apakah semua pengeluaran sudah dicatat di buku kas?', 'answer_text' => 'Saya rasa semua pengeluaran sudah saya catat lengkap di buku kas.', 'is_relevant' => true],
                            ['question_text' => 'Bagaimana dengan kuitansi spanduk Rp50.000 di map?', 'answer_text' => 'Astaga, saya lupa memindahkan nota spanduk kemarin sore ke buku kas karena langsung rapat!', 'required_evidence_code' => 'kuitansi', 'is_relevant' => true],
                        ],
                    ],
                    [
                        'name' => 'Bima Sakti', 'role_title' => 'Seksi Perlengkapan', 'avatar_color' => '#0284C7',
                        'bio' => 'Bertugas membeli spanduk dan dekorasi lomba.',
                        'opening_dialogue' => 'Kemarin sore saya memang mengambil Rp50.000 untuk membayar cetak spanduk di percetakan.',
                        'questions' => [
                            ['question_text' => 'Apakah kuitansi percetakan sudah diserahkan ke bendahara?', 'answer_text' => 'Sudah saya selipkan di map kuitansi bersama uang kembaliannya.', 'is_relevant' => true],
                        ],
                    ],
                ],
                'analyses' => [
                    [
                        'witness_index' => 0,
                        'statement_text' => 'Semua pengeluaran sudah tercatat lengkap di buku kas kelas.',
                        'evidence_code' => 'kas',
                        'relation_type' => 'contradicts',
                        'feedback_correct' => 'Tepat! Buku kas belum mencatat pengeluaran spanduk Rp50.000.',
                        'feedback_wrong' => 'Periksa bukti pencatatan keuangan untuk menguji pernyataan ini.',
                    ],
                    [
                        'witness_index' => 1,
                        'statement_text' => 'Dana Rp50.000 digunakan untuk membayar cetak spanduk resmi.',
                        'evidence_code' => 'kuitansi',
                        'relation_type' => 'confirms',
                        'feedback_correct' => 'Benar! Kuitansi percetakan membuktikan pengeluaran tersebut sah dan transparan.',
                        'feedback_wrong' => 'Cari bukti transaksi dari toko percetakan.',
                    ],
                ],
                'verdicts' => [
                    [
                        'conclusion_text' => 'Tidak ada uang yang hilang; selisih terjadi karena nota spanduk belum dicatat di buku kas.',
                        'action_text' => 'Memperbarui buku kas bersama kuitansi resmi dan mempublikasikan laporan kas secara terbuka di kelas.',
                        'is_correct' => true,
                        'explanation' => 'Kejujuran dan transparansi terbukti melalui kuitansi resmi, serta mencegah fitnah antar teman.',
                    ],
                    [
                        'conclusion_text' => 'Bendahara kelas terbukti menggelapkan uang kas.',
                        'action_text' => 'Menuduh bendahara di depan seluruh kelas.',
                        'is_correct' => false,
                        'explanation' => 'Bukti kuitansi menunjukkan uang digunakan secara sah untuk spanduk kelas.',
                    ],
                    [
                        'conclusion_text' => 'Menutup selisih kas dengan meminta iuran tambahan ke murid.',
                        'action_text' => 'Menarik iuran baru tanpa memeriksa kuitansi.',
                        'is_correct' => false,
                        'explanation' => 'Tidak adil membebani murid ketika dana sebenarnya tidak hilang.',
                    ],
                ],
            ],
            [
                'level_number' => 4, 'slug' => 'perselisihan-teman', 'title' => 'Perselisihan Teman',
                'pancasila_value' => 'Kemanusiaan (Sila ke-2)', 'difficulty' => 'Normal',
                'location_name' => 'Koridor & Perpustakaan Sekolah', 'location_theme' => 'library',
                'xp_reward' => 70, 'coin_reward' => 30,
                'opening_story' => 'Fajar dan Bagus bertengkar hebat karena rumor bahwa Fajar mengejek logat bicara Bagus di grup pesan kelas.',
                'problem_description' => 'Verifikasi pesan asli dan saksi sebelum memihak agar rasa kemanusiaan dan persahabatan tetap terjaga.',
                'evidence' => [
                    ['code' => 'chat', 'name' => 'Arsip Pesan Grup', 'object_type' => 'notebook', 'pos_x' => 205, 'pos_y' => 178, 'description' => 'Cetakan tangkapan layar percakapan kelas.', 'detail_clue' => 'Pesan Fajar sebenarnya memuji presentasi Bagus, tetapi dipotong konteksnya saat diteruskan.'],
                    ['code' => 'catatan', 'name' => 'Catatan Kerja Kelompok', 'object_type' => 'folder', 'pos_x' => 360, 'pos_y' => 190, 'description' => 'Lembar pembagian tugas kelompok di meja.', 'detail_clue' => 'Fajar menuliskan nama Bagus sebagai penyaji utama karena dianggap paling percaya diri.'],
                    ['code' => 'poster', 'name' => 'Poster Anti-Perundungan', 'object_type' => 'board', 'pos_x' => 465, 'pos_y' => 90, 'description' => 'Poster etika komunikasi sekolah di dinding.', 'detail_clue' => 'Aturan sekolah: "Klarifikasi langsung sebelum menyebarkan atau mempercayai rumor."'],
                ],
                'witnesses' => [
                    [
                        'name' => 'Bagus Santoso', 'role_title' => 'Siswa Pindahan', 'avatar_color' => '#0284C7',
                        'bio' => 'Baru pindah dari luar daerah bulan lalu.',
                        'opening_dialogue' => 'Saya tersinggung karena mendengar kabar Fajar mengejek cara bicara saya di grup.',
                        'questions' => [
                            ['question_text' => 'Apakah Anda sudah membaca pesan asli Fajar secara utuh?', 'answer_text' => 'Belum, saya hanya melihat potongan singkat yang dikirim teman lain.', 'is_relevant' => true],
                            ['question_text' => 'Bagaimana perasaan Anda setelah melihat arsip pesan utuh ini?', 'answer_text' => 'Ternyata Fajar justru memuji saya! Saya keliru langsung marah tanpa mengecek.', 'required_evidence_code' => 'chat', 'is_relevant' => true],
                        ],
                    ],
                    [
                        'name' => 'Fajar Nugroho', 'role_title' => 'Ketua Kelompok', 'avatar_color' => '#7F1D1D',
                        'bio' => 'Rekan satu kelompok Bagus.',
                        'opening_dialogue' => 'Saya tidak pernah mengejek Bagus. Justru saya memilih dia menjadi pembicara utama kelompok kami.',
                        'questions' => [
                            ['question_text' => 'Apakah pembagian peran kelompok dicatat?', 'answer_text' => 'Ya, ada di lembar catatan kerja kelompok di meja perpustakaan.', 'is_relevant' => true],
                        ],
                    ],
                ],
                'analyses' => [
                    [
                        'witness_index' => 0,
                        'statement_text' => 'Fajar mengejek logat bicara saya di grup pesan kelas.',
                        'evidence_code' => 'chat',
                        'relation_type' => 'contradicts',
                        'feedback_correct' => 'Tepat! Arsip pesan utuh menunjukkan Fajar memuji presentasi Bagus, bukan mengejek.',
                        'feedback_wrong' => 'Cek bukti percakapan asli untuk memverifikasi tuduhan rumor.',
                    ],
                    [
                        'witness_index' => 1,
                        'statement_text' => 'Saya mempercayakan peran penyaji utama kepada Bagus.',
                        'evidence_code' => 'catatan',
                        'relation_type' => 'confirms',
                        'feedback_correct' => 'Benar! Lembar kerja kelompok mengonfirmasi kepercayaan Fajar kepada Bagus.',
                        'feedback_wrong' => 'Cari bukti yang memuat pembagian tugas kelompok.',
                    ],
                ],
                'verdicts' => [
                    [
                        'conclusion_text' => 'Perselisihan dipicu oleh potongan pesan yang disalahpahami tanpa klarifikasi.',
                        'action_text' => 'Mempertemukan keduanya untuk saling meminta maaf dan bersepakat selalu tabayyun sebelum menyebarkan kabar.',
                        'is_correct' => true,
                        'explanation' => 'Menjunjung kemanusiaan yang adil dan beradab (Sila ke-2) berarti menghargai martabat teman dan menghindari prasangka.',
                    ],
                    [
                        'conclusion_text' => 'Memisahkan keduanya ke kelas berbeda tanpa penjelasan.',
                        'action_text' => 'Melarang mereka bekerja sama lagi selamanya.',
                        'is_correct' => false,
                        'explanation' => 'Memisahkan tanpa meluruskan kesalahpahaman tidak menyelesaikan konflik secara beradab.',
                    ],
                    [
                        'conclusion_text' => 'Menyalahkan Bagus sepenuhnya karena mudah tersinggung.',
                        'action_text' => 'Meminta Bagus diam saja.',
                        'is_correct' => false,
                        'explanation' => 'Empati diperlukan untuk memahami kekhawatiran siswa pindahan sambil meluruskan fakta.',
                    ],
                ],
            ],
            [
                'level_number' => 5, 'slug' => 'pemilihan-ketua-kelas', 'title' => 'Pemilihan Ketua Kelas',
                'pancasila_value' => 'Demokrasi (Sila ke-4)', 'difficulty' => 'Normal',
                'location_name' => 'Ruang Pemungutan Suara Kelas', 'location_theme' => 'classroom',
                'xp_reward' => 70, 'coin_reward' => 30,
                'opening_story' => 'Hasil pemilihan ketua kelas diprotes karena jumlah surat suara di kotak melebihi jumlah siswa yang hadir hari ini.',
                'problem_description' => 'Selidiki kejanggalan penghitungan suara untuk menjaga integritas demokrasi kelas.',
                'evidence' => [
                    ['code' => 'kotak_suara', 'name' => 'Kotak Suara Kelas', 'object_type' => 'box', 'pos_x' => 270, 'pos_y' => 170, 'description' => 'Kotak kardus tempat kertas suara.', 'detail_clue' => 'Terdapat 32 kertas suara, padahal 3 di antaranya tidak memiliki stempel panitia pemilihan.'],
                    ['code' => 'daftar_hadir', 'name' => 'Daftar Hadir Pemilih', 'object_type' => 'ledger', 'pos_x' => 130, 'pos_y' => 195, 'description' => 'Daftar tanda tangan siswa yang mencoblos.', 'detail_clue' => 'Hanya 29 siswa yang hadir dan menandatangani daftar pemilih hari ini.'],
                    ['code' => 'papan_hitung', 'name' => 'Papan Rekap Suara', 'object_type' => 'board', 'pos_x' => 450, 'pos_y' => 92, 'description' => 'Papan tulis penghitungan suara calon.', 'detail_clue' => 'Panitia menghitung seluruh 32 kertas tanpa memisahkan surat suara yang tidak berstempel.'],
                ],
                'witnesses' => [
                    [
                        'name' => 'Tegar Mahendra', 'role_title' => 'Ketua Panitia Pemilihan', 'avatar_color' => '#7F1D1D',
                        'bio' => 'Memimpin jalannya pemungutan dan penghitungan suara.',
                        'opening_dialogue' => 'Kami sudah menghitung suara secara terbuka di depan papan tulis.',
                        'questions' => [
                            ['question_text' => 'Apakah semua kertas suara yang dihitung telah diperiksa keabsahannya?', 'answer_text' => 'Semua 32 surat suara yang kami hitung sudah sah dan sesuai daftar hadir.', 'is_relevant' => true],
                            ['question_text' => 'Mengapa daftar hadir hanya mencatat 29 pemilih?', 'answer_text' => 'Kami lupa mencocokkan jumlah total kertas dengan daftar hadir sebelum menghitung.', 'required_evidence_code' => 'daftar_hadir', 'is_relevant' => true],
                        ],
                    ],
                    [
                        'name' => 'Salsa Kirana', 'role_title' => 'Saksi Calon B', 'avatar_color' => '#0284C7',
                        'bio' => 'Mengawasi proses penghitungan suara di kelas.',
                        'opening_dialogue' => 'Saya melihat ada beberapa kertas yang lebih tipis dan tidak ada stempel panitia.',
                        'questions' => [
                            ['question_text' => 'Apa langkah yang Anda harapkan dari panitia?', 'answer_text' => 'Cukup verifikasi ulang kertas yang berstempel resmi atau ulangi pemilihan secara jujur.', 'is_relevant' => true],
                        ],
                    ],
                ],
                'analyses' => [
                    [
                        'witness_index' => 0,
                        'statement_text' => 'Semua 32 surat suara yang dihitung sesuai dengan jumlah pemilih hadir.',
                        'evidence_code' => 'daftar_hadir',
                        'relation_type' => 'contradicts',
                        'feedback_correct' => 'Tepat! Daftar hadir hanya mencatat 29 siswa, bukan 32.',
                        'feedback_wrong' => 'Bandingkan pernyataan ini dengan jumlah siswa yang menandatangani daftar hadir.',
                    ],
                    [
                        'witness_index' => 1,
                        'statement_text' => 'Ada kertas suara di dalam kotak yang tidak memiliki stempel resmi panitia.',
                        'evidence_code' => 'kotak_suara',
                        'relation_type' => 'confirms',
                        'feedback_correct' => 'Benar! Pemeriksaan kotak suara menemukan 3 surat suara tanpa stempel panitia.',
                        'feedback_wrong' => 'Cari bukti fisik dari dalam kotak suara.',
                    ],
                ],
                'verdicts' => [
                    [
                        'conclusion_text' => 'Penghitungan suara belum sah karena terdapat 3 kertas tanpa stempel yang belum diverifikasi.',
                        'action_text' => 'Melakukan verifikasi ulang hanya pada surat suara berstempel resmi atau pemungutan ulang yang diawasi wali kelas.',
                        'is_correct' => true,
                        'explanation' => 'Demokrasi (Sila ke-4) menuntut proses pemilihan yang jujur, transparan, dan dapat dipertanggungjawabkan.',
                    ],
                    [
                        'conclusion_text' => 'Mengesahkan hasil sekarang agar kelas tidak perlu repot menghitung ulang.',
                        'action_text' => 'Menutup protes saksi dan langsung melantik pemenang.',
                        'is_correct' => false,
                        'explanation' => 'Mengabaikan kejanggalan suara merusak kepercayaan terhadap demokrasi.',
                    ],
                    [
                        'conclusion_text' => 'Menunjuk ketua kelas tanpa pemilihan murid.',
                        'action_text' => 'Menghapus sistem pemilihan demokratis di kelas.',
                        'is_correct' => false,
                        'explanation' => 'Solusi demokratis adalah memperbaiki prosedur pemilihan, bukan menghapus hak pilih.',
                    ],
                ],
            ],
            [
                'level_number' => 6, 'slug' => 'kerja-bakti', 'title' => 'Kerja Bakti',
                'pancasila_value' => 'Persatuan (Sila ke-3)', 'difficulty' => 'Normal',
                'location_name' => 'Taman & Lapangan Sekolah', 'location_theme' => 'courtyard',
                'xp_reward' => 75, 'coin_reward' => 30,
                'opening_story' => 'Saat kerja bakti lingkungan sekolah, area taman kelas VIII-B selesai sangat cepat sementara area selokan di dekat kelas VIII-A terbengkalai dan memicu saling menyalahkan.',
                'problem_description' => 'Cari tahu mengapa pembagian kerja bakti tidak seimbang dan bagaimana memulihkan persatuan antar kelas.',
                'evidence' => [
                    ['code' => 'peta_area', 'name' => 'Peta Pembagian Area', 'object_type' => 'board', 'pos_x' => 120, 'pos_y' => 92, 'description' => 'Denah pembagian zona kerja bakti di papan pengumuman.', 'detail_clue' => 'Zona selokan memang jauh lebih luas dan berat, namun hanya ditugaskan ke 1 kelompok kecil.'],
                    ['code' => 'peralatan', 'name' => 'Daftar Pinjam Alat', 'object_type' => 'ledger', 'pos_x' => 280, 'pos_y' => 185, 'description' => 'Catatan peminjaman cangkul dan gerobak di gudang.', 'detail_clue' => 'Seluruh gerobak sampah dipakai di taman sehingga kelompok selokan harus mengangkut sampah manual.'],
                    ['code' => 'pengumuman', 'name' => 'Catatan Koordinasi OSIS', 'object_type' => 'notebook', 'pos_x' => 450, 'pos_y' => 170, 'description' => 'Agenda kerja bakti bersama seluruh kelas.', 'detail_clue' => 'Tertulis: "Setelah zona sendiri selesai, regu dapat membantu zona lain yang lebih berat."'],
                ],
                'witnesses' => [
                    [
                        'name' => 'Gilang Ramadhan', 'role_title' => 'Perwakilan Kelas VIII-B', 'avatar_color' => '#0284C7',
                        'bio' => 'Selesai membersihkan taman lebih awal.',
                        'opening_dialogue' => 'Kami kira setiap kelas hanya boleh mengerjakan zonanya sendiri-sendiri.',
                        'questions' => [
                            ['question_text' => 'Apakah kalian tahu beban kerja di zona selokan lebih berat?', 'answer_text' => 'Kami pikir semua zona bebannya sama rata.', 'is_relevant' => true],
                            ['question_text' => 'Apakah kalian bersedia membantu jika tahu aturan saling bantu?', 'answer_text' => 'Tentu! Apalagi kami masih memegang dua gerobak sampah yang bisa dipakai bersama.', 'required_evidence_code' => 'pengumuman', 'is_relevant' => true],
                        ],
                    ],
                    [
                        'name' => 'Hana Pertiwi', 'role_title' => 'Perwakilan Kelas VIII-A', 'avatar_color' => '#7F1D1D',
                        'bio' => 'Bertugas di area selokan sekolah.',
                        'opening_dialogue' => 'Kami sudah bekerja keras sejak pagi, tapi tanpa gerobak sampah pekerjaan jadi sangat lambat.',
                        'questions' => [
                            ['question_text' => 'Apakah kalian sudah meminta pinjaman alat ke gudang?', 'answer_text' => 'Sudah, tapi semua gerobak sudah diambil kelompok taman lebih dulu.', 'is_relevant' => true],
                        ],
                    ],
                ],
                'analyses' => [
                    [
                        'witness_index' => 0,
                        'statement_text' => 'Semua zona kerja bakti memiliki tingkat kesulitan dan beban yang sama.',
                        'evidence_code' => 'peta_area',
                        'relation_type' => 'contradicts',
                        'feedback_correct' => 'Tepat! Peta area menunjukkan zona selokan jauh lebih berat dan luas.',
                        'feedback_wrong' => 'Periksa denah pembagian area kerja bakti.',
                    ],
                    [
                        'witness_index' => 1,
                        'statement_text' => 'Pekerjaan melambat karena seluruh gerobak sampah dipakai di area taman.',
                        'evidence_code' => 'peralatan',
                        'relation_type' => 'confirms',
                        'feedback_correct' => 'Benar! Daftar pinjam alat mengonfirmasi gerobak sampah menumpuk di satu area.',
                        'feedback_wrong' => 'Cocokkan pernyataan ini dengan catatan peminjaman peralatan.',
                    ],
                ],
                'verdicts' => [
                    [
                        'conclusion_text' => 'Ketimpangan terjadi karena distribusi alat dan beban zona belum merata, bukan karena kemalasan.',
                        'action_text' => 'Mengajak kelas yang sudah selesai berbagi gerobak dan bergotong royong menuntaskan area selokan bersama.',
                        'is_correct' => true,
                        'explanation' => 'Gotong royong lintas kelas memperkuat Persatuan Indonesia (Sila ke-3).',
                    ],
                    [
                        'conclusion_text' => 'Membiarkan kelas VIII-A menyelesaikan selokan sendirian sampai sore.',
                        'action_text' => 'Menolak kerja sama lintas kelas.',
                        'is_correct' => false,
                        'explanation' => 'Sikap mementingkan kelompok sendiri melemahkan semangat persatuan.',
                    ],
                    [
                        'conclusion_text' => 'Menyalahkan kelas VIII-B sebagai pemicu konflik.',
                        'action_text' => 'Memberi sanksi kepada kelas VIII-B.',
                        'is_correct' => false,
                        'explanation' => 'Bukti menunjukkan mereka sekadar belum mengetahui kebutuhan alat di zona lain.',
                    ],
                ],
            ],
            [
                'level_number' => 7, 'slug' => 'perbedaan-pendapat', 'title' => 'Perbedaan Pendapat',
                'pancasila_value' => 'Toleransi (Sila ke-1 & 3)', 'difficulty' => 'Sulit',
                'location_name' => 'Aula Diskusi Sekolah', 'location_theme' => 'meeting_room',
                'xp_reward' => 80, 'coin_reward' => 35,
                'opening_story' => 'Jadwal latihan paduan suara sekolah bentrok dengan waktu ibadah sebagian anggota di hari Jumat siang, memicu perdebatan tajam.',
                'problem_description' => 'Temukan fakta jadwal dan aspirasi anggota untuk merumuskan solusi yang menghormati toleransi beragama.',
                'evidence' => [
                    ['code' => 'jadwal_aula', 'name' => 'Jadwal Pemakaian Aula', 'object_type' => 'board', 'pos_x' => 125, 'pos_y' => 92, 'description' => 'Kalender pemakaian aula sekolah.', 'detail_clue' => 'Aula sebenarnya kosong pada hari Kamis sore dan Sabtu pagi.'],
                    ['code' => 'angket', 'name' => 'Formulir Kesediaan Anggota', 'object_type' => 'folder', 'pos_x' => 275, 'pos_y' => 185, 'description' => 'Rekap survei jadwal seluruh anggota paduan suara.', 'detail_clue' => '85% anggota menuliskan bersedia latihan di hari Sabtu pagi agar tidak mengganggu ibadah.'],
                    ['code' => 'surat_pembina', 'name' => 'Memo Pembina Ekskul', 'object_type' => 'notebook', 'pos_x' => 440, 'pos_y' => 170, 'description' => 'Catatan pembina paduan suara.', 'detail_clue' => 'Pembina menegaskan kegiatan ekstrakurikuler tidak boleh menghalangi kewajiban ibadah siswa.'],
                ],
                'witnesses' => [
                    [
                        'name' => 'Kevin Saputra', 'role_title' => 'Ketua Paduan Suara', 'avatar_color' => '#7F1D1D',
                        'bio' => 'Mengatur jadwal latihan menjelang lomba.',
                        'opening_dialogue' => 'Saya memilih Jumat siang karena mengira aula penuh di hari lainnya.',
                        'questions' => [
                            ['question_text' => 'Apakah aula benar-benar penuh sepanjang minggu?', 'answer_text' => 'Setahu saya aula tidak pernah kosong selain Jumat siang.', 'is_relevant' => true],
                            ['question_text' => 'Bagaimana jika latihan dipindahkan ke Sabtu pagi sesuai angket?', 'answer_text' => 'Jika aula kosong Sabtu pagi dan mayoritas setuju, tentu itu jauh lebih baik untuk semua!', 'required_evidence_code' => 'jadwal_aula', 'is_relevant' => true],
                        ],
                    ],
                    [
                        'name' => 'Farhan Hakim', 'role_title' => 'Anggota Paduan Suara', 'avatar_color' => '#0284C7',
                        'bio' => 'Ingin tetap aktif latihan tanpa meninggalkan ibadah.',
                        'opening_dialogue' => 'Kami sangat ingin ikut lomba, tapi waktu Jumat siang bertepatan dengan ibadah.',
                        'questions' => [
                            ['question_text' => 'Apakah anggota sudah mengisi formulir kesediaan jadwal?', 'answer_text' => 'Sudah, mayoritas memilih Sabtu pagi supaya semua bisa hadir penuh.', 'is_relevant' => true],
                        ],
                    ],
                ],
                'analyses' => [
                    [
                        'witness_index' => 0,
                        'statement_text' => 'Aula sekolah tidak memiliki jadwal kosong selain Jumat siang.',
                        'evidence_code' => 'jadwal_aula',
                        'relation_type' => 'contradicts',
                        'feedback_correct' => 'Tepat! Kalender aula menunjukkan Kamis sore dan Sabtu pagi tersedia.',
                        'feedback_wrong' => 'Periksa kalender pemakaian aula sekolah.',
                    ],
                    [
                        'witness_index' => 1,
                        'statement_text' => 'Mayoritas anggota sepakat berlatih pada Sabtu pagi.',
                        'evidence_code' => 'angket',
                        'relation_type' => 'confirms',
                        'feedback_correct' => 'Benar! 85% anggota pada formulir kesediaan memilih Sabtu pagi.',
                        'feedback_wrong' => 'Cocokkan pernyataan ini dengan hasil survei anggota.',
                    ],
                ],
                'verdicts' => [
                    [
                        'conclusion_text' => 'Konflik jadwal dapat diatasi karena aula tersedia di waktu alternatif yang menghormati ibadah.',
                        'action_text' => 'Memindahkan latihan ke Sabtu pagi berdasarkan hasil angket dan kalender aula.',
                        'is_correct' => true,
                        'explanation' => 'Menghormati waktu ibadah sesama adalah pengamalan nyata Sila ke-1 dan menjaga persatuan (Sila ke-3).',
                    ],
                    [
                        'conclusion_text' => 'Meminta anggota yang beribadah keluar dari paduan suara.',
                        'action_text' => 'Tetap berlatih Jumat siang tanpa kompromi.',
                        'is_correct' => false,
                        'explanation' => 'Tindakan ini diskriminatif dan melanggar nilai toleransi beragama.',
                    ],
                    [
                        'conclusion_text' => 'Membubarkan tim paduan suara karena perbedaan jadwal.',
                        'action_text' => 'Membatalkan keikutsertaan lomba.',
                        'is_correct' => false,
                        'explanation' => 'Ada solusi win-win yang sudah didukung bukti jadwal dan angket.',
                    ],
                ],
            ],
            [
                'level_number' => 8, 'slug' => 'pembagian-bantuan', 'title' => 'Pembagian Bantuan',
                'pancasila_value' => 'Keadilan Sosial (Sila ke-5)', 'difficulty' => 'Sulit',
                'location_name' => 'Posko Bakti Sosial Sekolah', 'location_theme' => 'courtyard',
                'xp_reward' => 85, 'coin_reward' => 35,
                'opening_story' => 'Paket alat tulis hasil donasi sekolah habis sebelum semua siswa penerima manfaat mendapatkannya. Muncul dugaan pembagian tidak merata.',
                'problem_description' => 'Audit catatan distribusi donasi agar bantuan tepat sasaran sesuai asas keadilan sosial.',
                'evidence' => [
                    ['code' => 'rekap_bantuan', 'name' => 'Daftar Penerima Bantuan', 'object_type' => 'ledger', 'pos_x' => 190, 'pos_y' => 178, 'description' => 'Daftar nama penerima paket alat tulis.', 'detail_clue' => 'Tercatat 5 penerima mengambil 2 paket sekaligus karena belum ada sistem centang nama.'],
                    ['code' => 'stok_gudang', 'name' => 'Kardus Cadangan Posko', 'object_type' => 'box', 'pos_x' => 465, 'pos_y' => 165, 'description' => 'Kardus berlabel cadangan di sudut posko.', 'detail_clue' => 'Masih tersimpan 10 paket cadangan yang belum dibuka oleh panitia distribusi.'],
                    ['code' => 'pedoman', 'name' => 'Panduan Distribusi', 'object_type' => 'board', 'pos_x' => 360, 'pos_y' => 90, 'description' => 'Papan aturan pembagian donasi.', 'detail_clue' => 'Setiap penerima berhak atas 1 paket alat tulis dengan verifikasi daftar nama.'],
                ],
                'witnesses' => [
                    [
                        'name' => 'Reza Firmansyah', 'role_title' => 'Koordinator Posko', 'avatar_color' => '#7F1D1D',
                        'bio' => 'Mengawasi meja pembagian paket alat tulis.',
                        'opening_dialogue' => 'Antrean tadi sangat ramai sehingga kami langsung membagikan paket di meja depan.',
                        'questions' => [
                            ['question_text' => 'Apakah seluruh stok paket di posko sudah benar-benar habis?', 'answer_text' => 'Semua paket sudah habis dibagikan, tidak ada sisa lagi di posko.', 'is_relevant' => true],
                            ['question_text' => 'Bagaimana dengan kardus cadangan berisi 10 paket di sudut?', 'answer_text' => 'Oh! Itu kardus cadangan yang baru diturunkan pagi tadi, saya belum sempat memeriksanya.', 'required_evidence_code' => 'stok_gudang', 'is_relevant' => true],
                        ],
                    ],
                    [
                        'name' => 'Tari Wulandari', 'role_title' => 'Relawan Pencatat', 'avatar_color' => '#0284C7',
                        'bio' => 'Bertugas mendata penerima bantuan.',
                        'opening_dialogue' => 'Karena antrean berdesakan, beberapa penerima sempat terlewat dicentang di daftar.',
                        'questions' => [
                            ['question_text' => 'Apakah ada penerima yang mengambil lebih dari satu paket?', 'answer_text' => 'Ya, ada 5 nama yang tercatat ganda sebelum kami merapikan antrean.', 'is_relevant' => true],
                        ],
                    ],
                ],
                'analyses' => [
                    [
                        'witness_index' => 0,
                        'statement_text' => 'Seluruh stok paket alat tulis di posko sudah habis tanpa sisa.',
                        'evidence_code' => 'stok_gudang',
                        'relation_type' => 'contradicts',
                        'feedback_correct' => 'Tepat! Masih ada 10 paket cadangan yang belum dibuka di sudut posko.',
                        'feedback_wrong' => 'Periksa bukti fisik stok barang di area posko.',
                    ],
                    [
                        'witness_index' => 1,
                        'statement_text' => 'Beberapa nama menerima paket ganda karena pencatatan belum tertib.',
                        'evidence_code' => 'rekap_bantuan',
                        'relation_type' => 'confirms',
                        'feedback_correct' => 'Benar! Daftar penerima menunjukkan 5 pencatatan ganda.',
                        'feedback_wrong' => 'Cocokkan pernyataan ini dengan buku daftar penerima bantuan.',
                    ],
                ],
                'verdicts' => [
                    [
                        'conclusion_text' => 'Kekurangan paket disebabkan pencatatan ganda dan stok cadangan yang belum terdistribusi.',
                        'action_text' => 'Menyalurkan 10 paket cadangan kepada penerima yang belum mendapat bagian dengan sistem verifikasi daftar nama.',
                        'is_correct' => true,
                        'explanation' => 'Keadilan sosial (Sila ke-5) diwujudkan lewat distribusi yang merata, tertib, dan tepat sasaran.',
                    ],
                    [
                        'conclusion_text' => 'Menghentikan pembagian bantuan dan memulangkan siswa yang belum kebagian.',
                        'action_text' => 'Menutup posko tanpa membuka stok cadangan.',
                        'is_correct' => false,
                        'explanation' => 'Tidak adil membiarkan penerima manfaat pulang tanpa bantuan saat stok cadangan tersedia.',
                    ],
                    [
                        'conclusion_text' => 'Menuduh relawan sengaja menyembunyikan paket.',
                        'action_text' => 'Memecat seluruh relawan tanpa evaluasi prosedur.',
                        'is_correct' => false,
                        'explanation' => 'Bukti menunjukkan kurangnya koordinasi stok dan sistem centang, bukan niat buruk.',
                    ],
                ],
            ],
            [
                'level_number' => 9, 'slug' => 'pelanggaran-kesepakatan', 'title' => 'Pelanggaran Kesepakatan',
                'pancasila_value' => 'Tanggung Jawab (Sila ke-2 & 4)', 'difficulty' => 'Sangat Sulit',
                'location_name' => 'Laboratorium Komputer Sekolah', 'location_theme' => 'library',
                'xp_reward' => 90, 'coin_reward' => 40,
                'opening_story' => 'Setelah jam praktik selesai, beberapa komputer dibiarkan menyala dan ruang lab berantakan, melanggar kesepakatan tata tertib bersama.',
                'problem_description' => 'Telusuri log penggunaan lab dan keterangan siswa agar evaluasi kedisiplinan berjalan objektif.',
                'evidence' => [
                    ['code' => 'log_lab', 'name' => 'Buku Log Laboratorium', 'object_type' => 'ledger', 'pos_x' => 205, 'pos_y' => 178, 'description' => 'Catatan jam masuk dan keluar kelas di lab.', 'detail_clue' => 'Sesi terakhir tercatat berakhir mendadak karena listrik sempat padam lalu menyala kembali.'],
                    ['code' => 'kesepakatan', 'name' => 'Piagam Kesepakatan Lab', 'object_type' => 'board', 'pos_x' => 455, 'pos_y' => 90, 'description' => 'Kesepakatan yang ditandatangani siswa di dinding.', 'detail_clue' => 'Poin 3: "Ketua sesi wajib memeriksa semua komputer mati sebelum mengunci lab."'],
                    ['code' => 'catatan_teknisi', 'name' => 'Laporan Teknisi Listrik', 'object_type' => 'folder', 'pos_x' => 355, 'pos_y' => 200, 'description' => 'Kertas laporan perbaikan panel listrik di meja.', 'detail_clue' => 'Teknisi menyalakan ulang panel utama 10 menit setelah siswa keluar, membuat 4 PC auto-boot.'],
                ],
                'witnesses' => [
                    [
                        'name' => 'Andi Prasetyo', 'role_title' => 'Ketua Sesi Praktik', 'avatar_color' => '#0284C7',
                        'bio' => 'Bertanggung jawab atas penutupan sesi praktik.',
                        'opening_dialogue' => 'Saat kami keluar ruangan, listrik memang mati sehingga saya tidak mengecek tombol tiap monitor.',
                        'questions' => [
                            ['question_text' => 'Apakah Anda memeriksa kursi dan kabel sebelum keluar?', 'answer_text' => 'Jujur saja kami terburu-buru keluar karena ruangan gelap, jadi kursi belum dirapikan.', 'is_relevant' => true],
                            ['question_text' => 'Apakah Anda mengetahui ada perbaikan panel listrik setelah sesi?', 'answer_text' => 'Tidak, saya baru tahu dari laporan teknisi bahwa PC menyala otomatis saat listrik kembali.', 'required_evidence_code' => 'catatan_teknisi', 'is_relevant' => true],
                        ],
                    ],
                    [
                        'name' => 'Pak Hendra', 'role_title' => 'Pengelola Laboratorium', 'avatar_color' => '#7F1D1D',
                        'bio' => 'Menemukan lab dalam kondisi menyala dan kurang rapi.',
                        'opening_dialogue' => 'Saya mengira siswa sengaja meninggalkan semua komputer menyala tanpa peduli aturan.',
                        'questions' => [
                            ['question_text' => 'Apakah semua kerusakan akibat kelalaian siswa?', 'answer_text' => 'Semua komputer yang menyala pasti karena siswa tidak mematikannya.', 'is_relevant' => true],
                        ],
                    ],
                ],
                'analyses' => [
                    [
                        'witness_index' => 1,
                        'statement_text' => 'Komputer menyala sepenuhnya karena siswa sengaja tidak mematikannya.',
                        'evidence_code' => 'catatan_teknisi',
                        'relation_type' => 'contradicts',
                        'feedback_correct' => 'Tepat! Laporan teknisi membuktikan 4 PC menyala otomatis (auto-boot) saat listrik dihidupkan kembali.',
                        'feedback_wrong' => 'Periksa laporan teknis terkait panel listrik laboratorium.',
                    ],
                    [
                        'witness_index' => 0,
                        'statement_text' => 'Sesi praktik terhenti karena pemadaman listrik mendadak.',
                        'evidence_code' => 'log_lab',
                        'relation_type' => 'confirms',
                        'feedback_correct' => 'Benar! Buku log lab mengonfirmasi adanya pemadaman mendadak saat sesi berakhir.',
                        'feedback_wrong' => 'Cari bukti yang mencatat kronologi jam keluar lab.',
                    ],
                ],
                'verdicts' => [
                    [
                        'conclusion_text' => 'PC menyala karena auto-boot pasca perbaikan listrik, namun siswa tetap lalai merapikan kursi dan mengecek sakelar.',
                        'action_text' => 'Siswa bertanggung jawab merapikan lab serta menambahkan prosedur cek sakelar saat listrik padam bersama pengelola lab.',
                        'is_correct' => true,
                        'explanation' => 'Analisis objektif memisahkan faktor teknis dari kelalaian manusia, sekaligus menegakkan tanggung jawab secara adil.',
                    ],
                    [
                        'conclusion_text' => 'Melarang seluruh kelas menggunakan laboratorium selama satu semester.',
                        'action_text' => 'Menjatuhkan hukuman kolektif tanpa mempertimbangkan laporan teknisi.',
                        'is_correct' => false,
                        'explanation' => 'Hukuman berlebihan tanpa melihat bukti teknis tidak mencerminkan keadilan.',
                    ],
                    [
                        'conclusion_text' => 'Siswa tidak memiliki tanggung jawab sama sekali karena listrik mati.',
                        'action_text' => 'Mengabaikan kerapian ruang lab.',
                        'is_correct' => false,
                        'explanation' => 'Meski listrik padam, merapikan kursi dan melaporkan kondisi ruang tetap merupakan tanggung jawab bersama.',
                    ],
                ],
            ],
            [
                'level_number' => 10, 'slug' => 'misteri-keputusan-sekolah', 'title' => 'Misteri Keputusan Sekolah',
                'pancasila_value' => 'Gabungan Nilai Pancasila (Sila 1–5)', 'difficulty' => 'Sangat Sulit',
                'location_name' => 'Ruang Dewan Perwakilan Siswa', 'location_theme' => 'meeting_room',
                'xp_reward' => 100, 'coin_reward' => 50,
                'opening_story' => 'Rancangan program "Hari Budaya Nusantara" hampir dibatalkan karena konflik jadwal ibadah, anggaran kurang transparan, dan ketidaksetaraan perwakilan kelas.',
                'problem_description' => 'Selesaikan kasus puncak dengan memadukan seluruh nilai Pancasila: Ketuhanan, Kemanusiaan, Persatuan, Musyawarah, dan Keadilan Sosial.',
                'evidence' => [
                    ['code' => 'proposal', 'name' => 'Proposal Hari Budaya', 'object_type' => 'folder', 'pos_x' => 185, 'pos_y' => 175, 'description' => 'Dokumen rencana acara sekolah.', 'detail_clue' => 'Hanya 3 kelas yang dilibatkan tampil di panggung, sementara 6 kelas lain tidak diberi slot.'],
                    ['code' => 'anggaran', 'name' => 'Rincian Anggaran Acara', 'object_type' => 'ledger', 'pos_x' => 330, 'pos_y' => 205, 'description' => 'Tabel penggunaan dana kegiatan.', 'detail_clue' => 'Dana sekolah sebenarnya cukup untuk memfasilitasi pameran budaya seluruh 9 kelas secara adil.'],
                    ['code' => 'rundown', 'name' => 'Jadwal Acara Utama', 'object_type' => 'board', 'pos_x' => 465, 'pos_y' => 92, 'description' => 'Susunan waktu acara di papan.', 'detail_clue' => 'Acara dimulai pukul 07.30 hingga 14.00 dengan jeda istirahat dan ibadah yang dapat diatur ulang di pukul 11.30–13.00.'],
                ],
                'witnesses' => [
                    [
                        'name' => 'Rafi Alamsyah', 'role_title' => 'Ketua Pelaksana Acara', 'avatar_color' => '#7F1D1D',
                        'bio' => 'Menyusun proposal awal Hari Budaya Nusantara.',
                        'opening_dialogue' => 'Kami membatasi penampil menjadi 3 kelas karena mengira anggaran tidak akan cukup untuk semua kelas.',
                        'questions' => [
                            ['question_text' => 'Apakah anggaran sudah diperiksa bersama bendahara sekolah?', 'answer_text' => 'Menurut perkiraan saya dana tidak mungkin cukup untuk 9 kelas.', 'is_relevant' => true],
                            ['question_text' => 'Bagaimana jika melihat tabel anggaran yang cukup untuk semua kelas?', 'answer_text' => 'Luar biasa! Jika dana mencukupi, semua kelas harus mendapat kesempatan tampil yang adil.', 'required_evidence_code' => 'anggaran', 'is_relevant' => true],
                        ],
                    ],
                    [
                        'name' => 'Ayu Lestari', 'role_title' => 'Perwakilan Siswa', 'avatar_color' => '#0284C7',
                        'bio' => 'Menyampaikan aspirasi seluruh kelas.',
                        'opening_dialogue' => 'Teman-teman ingin semua kelas dilibatkan dan jadwal memberi jeda ibadah yang layak.',
                        'questions' => [
                            ['question_text' => 'Apakah jadwal acara memungkinkan jeda ibadah bersama?', 'answer_text' => 'Sangat mungkin, rundown bisa diberi jeda pukul 11.30–13.00 agar semua tenang beribadah.', 'is_relevant' => true],
                        ],
                    ],
                ],
                'analyses' => [
                    [
                        'witness_index' => 0,
                        'statement_text' => 'Anggaran acara tidak cukup untuk memfasilitasi seluruh 9 kelas.',
                        'evidence_code' => 'anggaran',
                        'relation_type' => 'contradicts',
                        'feedback_correct' => 'Tepat! Rincian anggaran membuktikan dana mencukupi untuk melibatkan seluruh kelas secara adil.',
                        'feedback_wrong' => 'Periksa tabel rincian anggaran acara untuk menguji pernyataan ini.',
                    ],
                    [
                        'witness_index' => 1,
                        'statement_text' => 'Susunan jadwal dapat diberi jeda ibadah yang menghormati seluruh siswa.',
                        'evidence_code' => 'rundown',
                        'relation_type' => 'confirms',
                        'feedback_correct' => 'Benar! Rundown acara memiliki ruang jeda pukul 11.30–13.00.',
                        'feedback_wrong' => 'Cocokkan pernyataan ini dengan papan jadwal acara utama.',
                    ],
                ],
                'verdicts' => [
                    [
                        'conclusion_text' => 'Program Hari Budaya Nusantara layak dilanjutkan dengan revisi partisipatif yang adil, transparan, dan toleran.',
                        'action_text' => 'Bermusyawarah menyusun ulang proposal agar seluruh 9 kelas tampil setara, anggaran dibuka transparan, dan jeda ibadah dijaga.',
                        'is_correct' => true,
                        'explanation' => 'Keputusan ini memadukan seluruh sila Pancasila: toleransi ibadah (Sila 1), penghargaan sesama (Sila 2), persatuan budaya (Sila 3), musyawarah (Sila 4), dan keadilan sumber daya (Sila 5).',
                    ],
                    [
                        'conclusion_text' => 'Membatalkan Hari Budaya Nusantara secara permanen.',
                        'action_text' => 'Menghapus acara agar tidak perlu berdiskusi ulang.',
                        'is_correct' => false,
                        'explanation' => 'Membatalkan acara ketika seluruh kendala memiliki solusi nyata menghilangkan kesempatan persatuan siswa.',
                    ],
                    [
                        'conclusion_text' => 'Menjalankan proposal lama hanya untuk 3 kelas tanpa jeda ibadah.',
                        'action_text' => 'Mengabaikan aspirasi 6 kelas lainnya.',
                        'is_correct' => false,
                        'explanation' => 'Keputusan sepihak yang tidak adil bertentangan dengan nilai-nilai Pancasila.',
                    ],
                ],
            ],
        ];
    }
}
