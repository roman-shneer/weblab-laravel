<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\User::create([
            'name' => 'Test User1',
            'email' => 'test1@gmail.com',
        ]);

        \App\Models\User::create([
            'name' => 'Test User2',
            'email' => 'test2@gmail.com',
        ]);

    }
}
