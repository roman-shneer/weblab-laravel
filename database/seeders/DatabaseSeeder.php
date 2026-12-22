<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            PrintsSeeder::class,
            TaskSeeder::class,
            SettingsSeeder::class,
            RoleUserSeeder::class,
            RolesSeeder::class,
        ]);

    }
}
