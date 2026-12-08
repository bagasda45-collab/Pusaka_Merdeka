<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Setting;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Database\Seeder;

class SystemManagementSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            ['key' => 'site_name', 'value' => 'Pusaka Merdeka', 'group' => 'general', 'label' => 'Nama Platform'],
            ['key' => 'site_tagline', 'value' => 'Belajar Nilai, Bangun Negeri', 'group' => 'general', 'label' => 'Tagline Platform'],
            ['key' => 'school_name', 'value' => 'SMPN 1 Nusantara', 'group' => 'general', 'label' => 'Nama Sekolah / Instansi'],
            ['key' => 'academic_year', 'value' => '2026/2027', 'group' => 'academic', 'label' => 'Tahun Ajaran Aktif'],
            ['key' => 'allow_self_registration', 'value' => '0', 'group' => 'security', 'label' => 'Izinkan Registrasi Mandiri'],
            ['key' => 'maintenance_notice', 'value' => '', 'group' => 'system', 'label' => 'Pesan Pemeliharaan (Opsional)'],
        ];

        foreach ($defaults as $item) {
            Setting::updateOrCreate(['key' => $item['key']], $item);
        }

        $admin = User::where('email', 'admin@pusakamerdeka.id')->first();
        if ($admin && Announcement::count() === 0) {
            $announcement = Announcement::create([
                'created_by' => $admin->id,
                'class_id' => null,
                'title' => 'Selamat Datang di Pusaka Merdeka Semester Baru',
                'body' => 'Gunakan materi pembelajaran, kuis, tugas, dan keempat game edukatif Pancasila untuk meningkatkan pemahaman sekaligus meraih XP serta lencana.',
                'target_role' => 'all',
                'is_pinned' => true,
                'published_at' => now(),
            ]);

            $murid = User::where('email', 'murid@pusakamerdeka.id')->first();
            if ($murid) {
                UserNotification::create([
                    'user_id' => $murid->id,
                    'type' => 'announcement',
                    'title' => 'Pengumuman: '.$announcement->title,
                    'message' => $announcement->body,
                    'action_url' => '/notifications',
                ]);
            }
        }
    }
}
