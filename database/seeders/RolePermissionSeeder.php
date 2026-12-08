<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\Badge;
use App\Models\ChallengeTemplate;
use App\Models\Chapter;
use App\Models\Game;
use App\Models\Level;
use App\Models\Material;
use App\Models\Quiz;
use App\Models\Role;
use App\Models\SchoolClass;
use App\Models\User;
use App\Services\QuizService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::firstOrCreate(['name' => Role::ADMIN], ['label' => 'Administrator']);
        $guruRole = Role::firstOrCreate(['name' => Role::GURU], ['label' => 'Guru']);
        $muridRole = Role::firstOrCreate(['name' => Role::MURID], ['label' => 'Murid']);

        $permissions = [
            'users.manage' => 'Kelola seluruh pengguna dan role',
            'classes.manage' => 'Kelola seluruh kelas',
            'content.manage' => 'Kelola materi pembelajaran',
            'quizzes.manage' => 'Kelola kuis dan bank soal',
            'assignments.manage' => 'Kelola tugas dan penilaian',
            'games.manage_global' => 'Kelola konfigurasi global game edukatif',
            'games.manage_class' => 'Kelola penggunaan game di kelas',
            'learning.access' => 'Akses materi, kuis, tugas, dan game edukatif',
        ];

        $now = now();
        $permissionIds = [];
        foreach ($permissions as $name => $description) {
            DB::table('permissions')->updateOrInsert(
                ['name' => $name],
                ['description' => $description, 'created_at' => $now, 'updated_at' => $now]
            );
            $permissionIds[$name] = (int) DB::table('permissions')->where('name', $name)->value('id');
        }

        $syncRolePermissions = function (int $roleId, array $permIds) {
            DB::table('role_permissions')->where('role_id', $roleId)->delete();
            foreach ($permIds as $pid) {
                DB::table('role_permissions')->insert(['role_id' => $roleId, 'permission_id' => $pid]);
            }
        };

        $syncRolePermissions($adminRole->id, array_values($permissionIds));
        $syncRolePermissions($guruRole->id, [
            $permissionIds['content.manage'],
            $permissionIds['quizzes.manage'],
            $permissionIds['assignments.manage'],
            $permissionIds['games.manage_class'],
        ]);
        $syncRolePermissions($muridRole->id, [
            $permissionIds['learning.access'],
        ]);

        // Akun awal untuk pengujian RBAC pada lingkungan pengembangan
        $admin = User::firstOrCreate(
            ['email' => 'admin@pusakamerdeka.id'],
            ['name' => 'Admin Pusaka Merdeka', 'password' => 'password', 'role_id' => $adminRole->id, 'is_active' => true]
        );
        $guru = User::firstOrCreate(
            ['email' => 'guru@pusakamerdeka.id'],
            ['name' => 'Guru Pendidikan Pancasila', 'password' => 'password', 'role_id' => $guruRole->id, 'is_active' => true]
        );
        $murid = User::firstOrCreate(
            ['email' => 'murid@pusakamerdeka.id'],
            ['name' => 'Murid Kelas VIII-A', 'password' => 'password', 'role_id' => $muridRole->id, 'is_active' => true]
        );

        $kelas = SchoolClass::firstOrCreate(
            ['name' => 'VIII-A', 'academic_year' => '2026/2027'],
            ['grade_level' => 'VIII', 'is_active' => true]
        );

        $kelas->teachers()->syncWithoutDetaching([$guru->id]);
        $kelas->students()->syncWithoutDetaching([$murid->id]);

        DB::table('subjects')->updateOrInsert(
            ['code' => 'PPKN'],
            [
                'name' => 'Pendidikan Pancasila',
                'description' => 'Mata pelajaran utama Pendidikan Pancasila pada platform Pusaka Merdeka.',
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );
        $subject = DB::table('subjects')->where('code', 'PPKN')->first();

        $chapter1 = Chapter::firstOrCreate(
            ['slug' => 'pancasila-sebagai-dasar-negara'],
            [
                'subject_id' => $subject->id,
                'title' => 'Pancasila sebagai Dasar Negara',
                'description' => 'Memahami sejarah perumusan dan kedudukan Pancasila sebagai dasar negara Republik Indonesia.',
                'sort_order' => 1,
                'is_published' => true,
            ]
        );

        $chapter2 = Chapter::firstOrCreate(
            ['slug' => 'bhinneka-tunggal-ika'],
            [
                'subject_id' => $subject->id,
                'title' => 'Bhinneka Tunggal Ika',
                'description' => 'Menghargai keberagaman suku, budaya, agama, dan ras dalam bingkai persatuan Indonesia.',
                'sort_order' => 2,
                'is_published' => true,
            ]
        );

        Material::firstOrCreate(
            ['slug' => 'kedudukan-pancasila-dalam-kehidupan-bernegara'],
            [
                'chapter_id' => $chapter1->id,
                'created_by' => $guru->id,
                'title' => 'Kedudukan Pancasila dalam Kehidupan Bernegara',
                'summary' => 'Penjelasan mengenai Pancasila sebagai sumber dari segala sumber hukum negara.',
                'content' => "Pancasila merupakan dasar negara yang tercantum dalam Pembukaan Undang-Undang Dasar Negara Republik Indonesia Tahun 1945 alinea keempat.\n\nSebagai dasar negara, setiap peraturan perundang-undangan dan kebijakan penyelenggaraan negara harus berlandaskan pada nilai-nilai ketuhanan, kemanusiaan, persatuan, kerakyatan, dan keadilan sosial.",
                'sort_order' => 1,
                'is_published' => true,
                'published_at' => now(),
            ]
        );

        Material::firstOrCreate(
            ['slug' => 'keberagaman-dalam-bingkai-persatuan'],
            [
                'chapter_id' => $chapter2->id,
                'created_by' => $guru->id,
                'title' => 'Keberagaman dalam Bingkai Persatuan',
                'summary' => 'Penerapan sikap toleransi dan gotong royong di lingkungan sekolah maupun masyarakat.',
                'content' => "Semboyan Bhinneka Tunggal Ika berasal dari kitab Sutasoma karya Mpu Tantular yang berarti berbeda-beda tetapi tetap satu jua.\n\nDi lingkungan sekolah, penerapan nilai ini tampak saat siswa saling menghormati perbedaan latar belakang, bermusyawarah dalam kegiatan kelas, dan bekerja sama tanpa membeda-bedakan teman.",
                'sort_order' => 1,
                'is_published' => true,
                'published_at' => now(),
            ]
        );

        $quiz = Quiz::firstOrCreate(
            ['title' => 'Kuis Bab 1: Pancasila sebagai Dasar Negara'],
            [
                'chapter_id' => $chapter1->id,
                'class_id' => $kelas->id,
                'created_by' => $guru->id,
                'description' => 'Jawablah pertanyaan berikut berdasarkan materi kedudukan Pancasila.',
                'duration_minutes' => 15,
                'passing_score' => 70,
                'is_published' => true,
            ]
        );

        if ($quiz->questions()->count() === 0) {
            $quizService = app(QuizService::class);
            $quizService->addQuestionWithOptions($quiz, $guru, [
                'question_text' => 'Di manakah rumusan Pancasila sebagai dasar negara tercantum secara resmi?',
                'difficulty' => 'mudah',
                'explanation' => 'Tercantum dalam Pembukaan UUD 1945 alinea keempat.',
                'options' => [
                    'Pembukaan UUD 1945 alinea keempat',
                    'Batang Tubuh UUD 1945 Pasal 1',
                    'Dekrit Presiden 5 Juli 1959',
                    'Piagam Jakarta alinea pertama',
                ],
                'correct_option' => 0,
            ]);
            $quizService->addQuestionWithOptions($quiz, $guru, [
                'question_text' => 'Semboyan Bhinneka Tunggal Ika diambil dari kitab Sutasoma karya siapa?',
                'difficulty' => 'mudah',
                'explanation' => 'Kitab Sutasoma ditulis oleh Mpu Tantular pada masa Kerajaan Majapahit.',
                'options' => [
                    'Mpu Prapanca',
                    'Mpu Tantular',
                    'Mpu Gandring',
                    'Mpu Sedah',
                ],
                'correct_option' => 1,
            ]);
        }

        Assignment::firstOrCreate(
            ['title' => 'Refleksi Penerapan Nilai Toleransi di Sekolah'],
            [
                'chapter_id' => $chapter2->id,
                'class_id' => $kelas->id,
                'created_by' => $guru->id,
                'description' => 'Tuliskan dua contoh nyata sikap saling menghargai keberagaman yang pernah Anda lakukan atau lihat di lingkungan sekolah.',
                'due_at' => now()->addDays(7),
                'is_published' => true,
            ]
        );

        // Seed konfigurasi level gamifikasi
        $levels = [
            ['level_number' => 1, 'name' => 'Beginner', 'min_xp' => 0],
            ['level_number' => 2, 'name' => 'Learner', 'min_xp' => 100],
            ['level_number' => 3, 'name' => 'Explorer', 'min_xp' => 250],
            ['level_number' => 4, 'name' => 'Achiever', 'min_xp' => 500],
            ['level_number' => 5, 'name' => 'Expert', 'min_xp' => 850],
            ['level_number' => 6, 'name' => 'Master', 'min_xp' => 1300],
        ];
        foreach ($levels as $lvl) {
            Level::firstOrCreate(['level_number' => $lvl['level_number']], $lvl);
        }

        // Seed badge & achievement
        $badges = [
            ['code' => 'first_step', 'name' => 'First Step', 'description' => 'Menyelesaikan materi pembelajaran pertama.', 'rule_type' => 'materials_completed', 'rule_threshold' => 1],
            ['code' => 'quiz_master', 'name' => 'Quiz Master', 'description' => 'Meraih nilai minimal 80 pada kuis.', 'rule_type' => 'quiz_high_score', 'rule_threshold' => 1],
            ['code' => 'diligent_learner', 'name' => 'Pelajar Tekun', 'description' => 'Mengumpulkan tugas pembelajaran pertama.', 'rule_type' => 'assignments_submitted', 'rule_threshold' => 1],
            ['code' => 'game_master', 'name' => 'Game Master', 'description' => 'Memenangkan 3 sesi permainan edukatif.', 'rule_type' => 'games_won', 'rule_threshold' => 3],
            ['code' => 'pancasila_expert', 'name' => 'Pancasila Expert', 'description' => 'Mengumpulkan total 500 XP pembelajaran.', 'rule_type' => 'total_xp', 'rule_threshold' => 500],
        ];
        foreach ($badges as $b) {
            Badge::firstOrCreate(['code' => $b['code']], [...$b, 'is_active' => true]);
        }

        // Seed template tantangan harian & mingguan
        $challenges = [
            ['title' => 'Selesaikan 1 Materi Hari Ini', 'description' => 'Baca dan tandai selesai 1 materi pembelajaran.', 'period_type' => 'daily', 'action_type' => 'material_complete', 'target_count' => 1, 'xp_reward' => 100, 'coin_reward' => 20],
            ['title' => 'Raih Nilai Kuis Minimal 80', 'description' => 'Kerjakan kuis dan dapatkan nilai minimal 80.', 'period_type' => 'daily', 'action_type' => 'quiz_high_score', 'target_count' => 1, 'xp_reward' => 100, 'coin_reward' => 25],
            ['title' => 'Selesaikan 3 Materi Minggu Ini', 'description' => 'Tuntaskan 3 materi pembelajaran dalam minggu ini.', 'period_type' => 'weekly', 'action_type' => 'material_complete', 'target_count' => 3, 'xp_reward' => 150, 'coin_reward' => 40],
            ['title' => 'Kumpulkan 1 Tugas Minggu Ini', 'description' => 'Kumpulkan tugas pembelajaran tepat waktu.', 'period_type' => 'weekly', 'action_type' => 'assignment_submit', 'target_count' => 1, 'xp_reward' => 120, 'coin_reward' => 30],
        ];
        foreach ($challenges as $c) {
            ChallengeTemplate::firstOrCreate(['title' => $c['title']], [...$c, 'is_active' => true]);
        }

        // Seed 4 Educational Games Pusaka Merdeka
        $games = [
            [
                'slug' => 'pancasila-puzzle',
                'name' => 'Pancasila Puzzle',
                'category' => 'Puzzle & Brain Training',
                'description' => 'Latih pemahaman urutan sila, simbol Garuda Pancasila, dan kecocokan perilaku sehari-hari.',
                'difficulty' => 'mudah',
                'xp_reward' => 50,
                'coin_reward' => 20,
            ],
            [
                'slug' => 'pancasila-detective',
                'name' => 'Pancasila Detective',
                'category' => 'Mystery & Investigation',
                'description' => 'Kumpulkan bukti, analisis kronologi kasus sosial, dan tentukan solusi berdasarkan nilai Pancasila.',
                'difficulty' => 'sedang',
                'xp_reward' => 50,
                'coin_reward' => 20,
            ],
            [
                'slug' => 'pancasila-quest',
                'name' => 'Pancasila Quest',
                'category' => 'Adventure & Exploration',
                'description' => 'Jelajahi empat wilayah Pancasila (Dasar Negara, Bhinneka Tunggal Ika, Hak & Kewajiban, NKRI) hingga Boss Challenge.',
                'difficulty' => 'sedang',
                'xp_reward' => 60,
                'coin_reward' => 25,
            ],
            [
                'slug' => 'pancasila-challenge',
                'name' => 'Pancasila Challenge',
                'category' => 'Daily & Weekly Missions',
                'description' => 'Selesaikan misi harian dan mingguan yang terhubung langsung dengan materi, kuis, tugas, dan game.',
                'difficulty' => 'sedang',
                'xp_reward' => 100,
                'coin_reward' => 30,
            ],
        ];
        foreach ($games as $g) {
            Game::firstOrCreate(['slug' => $g['slug']], [...$g, 'is_active' => true]);
        }
    }
}
