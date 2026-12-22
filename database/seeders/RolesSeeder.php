<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class RolesSeeder extends Seeder
{
    public function run(): void
    {

        \App\Models\Role::create([

            'name' => 'admin',
            'guard_name' => 'admin',
        ]);

    }
}
