<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            WordPuzzleSeeder::class,
            DetectiveCaseSeeder::class,
            PancasilaQuestSeeder::class,
            SystemManagementSeeder::class,
        ]);
    }
}
