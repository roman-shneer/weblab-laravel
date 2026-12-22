<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User as EloquentUser;
#use App\Models\Role as EloquentRole;
use MongoDB\BSON\ObjectId;
class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        \App\Models\Role::create([

            'name' => "admin",
            'guard_name' => "admin",
        ]);
       
    }
}
