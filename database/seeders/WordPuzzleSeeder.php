<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WordPuzzleSeeder extends Seeder
{
    public function run(): void
    {
        $levels = [
            [
                'level_number' => 1, 'name' => 'Pemula', 'difficulty' => 'Mudah', 'duration_seconds' => 45,
                'words' => [
                    ['ADIL', 'Bersikap tidak memihak dan memperlakukan semua orang setara.', 'Adil mencerminkan Sila ke-2 dan Sila ke-5 dalam menjaga hak sesama.'],
                    ['DOA', 'Permohonan kepada Tuhan Yang Maha Esa sebelum dan sesudah beraktivitas.', 'Berdoa sesuai keyakinan masing-masing merupakan wujud Sila ke-1.'],
                    ['HAK', 'Sesuatu yang patut diterima setiap warga negara secara seimbang dengan kewajiban.', 'Setiap warga negara memiliki hak yang dijamin konstitusi berdasarkan nilai Pancasila.'],
                    ['RUKUN', 'Hidup damai, akrab, dan tidak bertengkar dengan sesama.', 'Kerukunan mempererat Persatuan Indonesia (Sila ke-3).'],
                    ['IMAN', 'Keyakinan teguh kepada Tuhan Yang Maha Esa.', 'Keimanan dan ketakwaan merupakan landasan Sila ke-1.'],
                ],
            ],
            [
                'level_number' => 2, 'name' => 'Pengenalan', 'difficulty' => 'Mudah', 'duration_seconds' => 50,
                'words' => [
                    ['SALING', 'Dilakukan secara timbal balik antara dua pihak atau lebih.', 'Sikap saling menghormati menjaga keharmonisan bermasyarakat.'],
                    ['HORMAT', 'Sikap menghargai orang tua, guru, teman, dan perbedaan.', 'Menghormati sesama adalah cerminan manusia beradab (Sila ke-2).'],
                    ['PEDULI', 'Memperhatikan dan peka terhadap kesulitan orang lain di sekitar.', 'Kepedulian sosial mewujudkan nilai kemanusiaan dan keadilan sosial.'],
                    ['TOLONG', 'Membantu meringankan beban teman atau warga yang membutuhkan.', 'Tolong-menolong adalah budaya gotong royong bangsa Indonesia.'],
                    ['DAMAI', 'Suasana tenteram tanpa perselisihan atau permusuhan.', 'Kedamaian lahir dari persatuan dan sikap saling menghargai.'],
                ],
            ],
            [
                'level_number' => 3, 'name' => 'Penjelajah', 'difficulty' => 'Mudah', 'duration_seconds' => 55,
                'words' => [
                    ['BANGSA', 'Kesatuan masyarakat yang memiliki kesamaan sejarah, cita-cita, dan tanah air.', 'Cinta tanah air dan bangsa merupakan semangat utama Sila ke-3.'],
                    ['IBADAH', 'Perbuatan bakti kepada Tuhan sesuai ajaran agama masing-masing.', 'Menghormati kebebasan beribadah adalah pengamalan Sila ke-1.'],
                    ['EMPATI', 'Kemampuan memahami dan merasakan perasaan orang lain.', 'Empati menumbuhkan sikap adil dan beradab kepada sesama (Sila ke-2).'],
                    ['SOPAN', 'Bertutur kata dan berperilaku santun terhadap siapa pun.', 'Kesopanan menunjukkan adab luhur dalam pergaulan sehari-hari.'],
                    ['ADAB', 'Kesopanan dan akhlak mulia dalam memperlakukan manusia lain.', 'Sila ke-2 menekankan kemanusiaan yang adil dan beradab.'],
                ],
            ],
            [
                'level_number' => 4, 'name' => 'Pemikir', 'difficulty' => 'Normal', 'duration_seconds' => 60,
                'words' => [
                    ['ADILUHUNG', 'Nilai budaya bangsa yang luhur dan patut dilestarikan.', 'Pancasila digali dari nilai-nilai adiluhung budaya bangsa Indonesia.'],
                    ['BERBAGI', 'Memberikan sebagian yang dimiliki untuk membantu sesama.', 'Berbagi meringankan beban orang lain sesuai Sila ke-2 dan Sila ke-5.'],
                    ['BERADAB', 'Memiliki budi pekerti halus dan menghargai martabat manusia.', 'Manusia beradab menjunjung tinggi hak asasi sesama (Sila ke-2).'],
                    ['TENGGANG', 'Sikap menjaga perasaan orang lain agar tidak tersinggung.', 'Tenggang rasa memperkuat kerukunan dalam keberagaman.'],
                    ['HARMONI', 'Keselarasan hidup bersama meski berbeda latar belakang.', 'Harmoni sosial tercapai ketika nilai Bhinneka Tunggal Ika diterapkan.'],
                ],
            ],
            [
                'level_number' => 5, 'name' => 'Pejuang Nilai', 'difficulty' => 'Normal', 'duration_seconds' => 65,
                'words' => [
                    ['PANCASILA', 'Lima dasar negara dan pandangan hidup bangsa Indonesia.', 'Pancasila menjadi pedoman berbangsa, bernegara, dan bermasyarakat.'],
                    ['KEADILAN', 'Kondisi ketika hak setiap orang terpenuhi secara seimbang.', 'Keadilan sosial bagi seluruh rakyat Indonesia adalah tujuan Sila ke-5.'],
                    ['BUDAYA', 'Hasil cipta, rasa, dan karsa masyarakat yang beragam di Nusantara.', 'Menghargai budaya daerah lain memperkukuh Persatuan Indonesia (Sila ke-3).'],
                    ['BANTUAN', 'Dukungan tenaga atau materi bagi korban bencana dan sesama.', 'Memberi bantuan kemanusiaan merupakan pengamalan Sila ke-2.'],
                    ['MUFAKAT', 'Kesepakatan bersama yang dicapai melalui musyawarah.', 'Musyawarah untuk mufakat adalah ciri khas demokrasi Pancasila (Sila ke-4).'],
                ],
            ],
            [
                'level_number' => 6, 'name' => 'Penjaga Persatuan', 'difficulty' => 'Normal', 'duration_seconds' => 70,
                'words' => [
                    ['PERSATUAN', 'Tekad bersatu menjaga keutuhan bangsa di atas keberagaman.', 'Persatuan Indonesia adalah pokok Sila ke-3.'],
                    ['TOLERANSI', 'Sikap menghargai perbedaan agama, suku, dan pendapat orang lain.', 'Toleransi mencegah konflik dan menjaga kerukunan nasional.'],
                    ['MUSYAWARAH', 'Pembahasan bersama untuk mengambil keputusan terbaik.', 'Musyawarah mengutamakan kepentingan bersama sesuai Sila ke-4.'],
                    ['KEBERSAMAAN', 'Rasa senasib sepenanggungan dalam kegiatan gotong royong.', 'Kebersamaan membuat pekerjaan berat terasa ringan dan mempererat persatuan.'],
                    ['SOLIDARITAS', 'Kesetiakawanan sosial terhadap sesama warga bangsa.', 'Solidaritas memperkuat rasa kemanusiaan dan persatuan Indonesia.'],
                ],
            ],
            [
                'level_number' => 7, 'name' => 'Ahli Pancasila', 'difficulty' => 'Sulit', 'duration_seconds' => 75,
                'words' => [
                    ['KEMANUSIAAN', 'Pengakuan terhadap persamaan derajat dan martabat setiap manusia.', 'Kemanusiaan yang adil dan beradab merupakan inti Sila ke-2.'],
                    ['KEBERAGAMAN', 'Kekayaan suku, agama, ras, dan budaya yang dimiliki Indonesia.', 'Keberagaman dipersatukan oleh semboyan Bhinneka Tunggal Ika.'],
                    ['DEMOKRASI', 'Sistem pemerintahan dari rakyat, oleh rakyat, dan untuk rakyat.', 'Demokrasi Pancasila dijalankan secara bijaksana dan bertanggung jawab.'],
                    ['KEWAJIBAN', 'Tanggung jawab yang harus dilaksanakan setiap warga negara.', 'Pelaksanaan kewajiban harus berjalan seimbang dengan penuntutan hak.'],
                    ['PERWAKILAN', 'Lembaga atau wakil yang menyalurkan aspirasi rakyat.', 'Sila ke-4 menegaskan permusyawaratan dan perwakilan rakyat.'],
                ],
            ],
            [
                'level_number' => 8, 'name' => 'Master Garuda', 'difficulty' => 'Sulit', 'duration_seconds' => 80,
                'words' => [
                    ['NASIONALISME', 'Semangat cinta tanah air dan kesetiaan terhadap bangsa.', 'Nasionalisme mendorong warga menjaga kedaulatan NKRI (Sila ke-3).'],
                    ['KESETARAAN', 'Kedudukan yang sama di hadapan hukum dan masyarakat.', 'Kesetaraan menolak segala bentuk diskriminasi (Sila ke-2 & ke-5).'],
                    ['KEMAKMURAN', 'Keadaan hidup berkecukupan dan sejahtera bagi seluruh rakyat.', 'Pembangunan nasional bertujuan mewujudkan kemakmuran bersama (Sila ke-5).'],
                    ['KESEJAHTERAAN', 'Kondisi aman, makmur, dan terpenuhinya kebutuhan dasar warga.', 'Kesejahteraan umum adalah salah satu tujuan negara dalam UUD 1945.'],
                    ['KEBIJAKSANAAN', 'Kemampuan mengambil keputusan adil dengan akal sehat dan hati nurani.', 'Hikmat kebijaksanaan menjadi landasan pemimpin dalam Sila ke-4.'],
                ],
            ],
            [
                'level_number' => 9, 'name' => 'Legenda Pancasila', 'difficulty' => 'Sangat Sulit', 'duration_seconds' => 85,
                'words' => [
                    ['KEMANDIRIAN', 'Kemampuan berdiri di atas kekuatan sendiri tanpa bergantung pihak lain.', 'Kemandirian bangsa memperkuat kedaulatan dan daya saing Indonesia.'],
                    ['KEPRIBADIAN', 'Ciri khas karakter bangsa yang berlandaskan nilai-nilai Pancasila.', 'Pancasila adalah kepribadian bangsa Indonesia di tengah pergaulan dunia.'],
                    ['KEBHINNEKAAN', 'Realitas kemajemukan Indonesia yang harus dirawat dalam persatuan.', 'Kebhinnekaan merupakan kekuatan pemersatu bangsa (Sila ke-3).'],
                    ['PERSAUDARAAN', 'Ikatan kekeluargaan antarsesama warga bangsa tanpa memandang asal.', 'Persaudaraan menjaga keutuhan sosial di sekolah maupun masyarakat.'],
                    ['TANGGUNGJAWAB', 'Kesediaan menanggung akibat dan melaksanakan amanah dengan jujur.', 'Setiap keputusan musyawarah harus dijalankan dengan penuh tanggung jawab.'],
                ],
            ],
            [
                'level_number' => 10, 'name' => 'Grandmaster', 'difficulty' => 'Sangat Sulit', 'duration_seconds' => 95,
                'words' => [
                    ['PERMUSYAWARATAN', 'Proses berunding bersama secara hikmat untuk mencapai mufakat.', 'Permusyawaratan merupakan sendi utama Sila ke-4 Pancasila.'],
                    ['KEBANGSAAN', 'Kesadaran sebagai satu bangsa yang bersatu dalam NKRI.', 'Wawasan kebangsaan menjaga kesetiaan terhadap Pancasila dan UUD 1945.'],
                    ['KEMASYARAKATAN', 'Segala hal yang berkaitan dengan kehidupan bersama warga masyarakat.', 'Nilai Pancasila harus diamalkan dalam kehidupan bermasyarakat sehari-hari.'],
                    ['KEADILANSOSIAL', 'Cita-cita pemerataan hak dan kesejahteraan bagi seluruh rakyat.', 'Keadilan sosial bagi seluruh rakyat Indonesia adalah bunyi Sila ke-5.'],
                    ['PERSATUANINDONESIA', 'Bunyi lengkap Sila ke-3 sebagai pemersatu Nusantara.', 'Persatuan Indonesia mengutamakan keselamatan bangsa di atas kepentingan golongan.'],
                ],
            ],
        ];

        $now = now();
        foreach ($levels as $lvlData) {
            DB::table('word_levels')->updateOrInsert(
                ['level_number' => $lvlData['level_number']],
                [
                    'name' => $lvlData['name'],
                    'difficulty' => $lvlData['difficulty'],
                    'duration_seconds' => $lvlData['duration_seconds'],
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );

            $levelId = DB::table('word_levels')->where('level_number', $lvlData['level_number'])->value('id');

            foreach ($lvlData['words'] as $idx => [$word, $clue, $explanation]) {
                DB::table('word_questions')->updateOrInsert(
                    ['level_id' => $levelId, 'sort_order' => $idx + 1],
                    [
                        'word' => strtoupper($word),
                        'clue' => $clue,
                        'explanation' => $explanation,
                        'difficulty' => strtolower($lvlData['difficulty']),
                        'is_active' => true,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]
                );
            }
        }
    }
}
