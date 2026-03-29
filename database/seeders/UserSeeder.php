<?php

namespace Database\Seeders;
#use App\Models\User as EloquentUser;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use MongoDB\BSON\ObjectId;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::create([
            'name' => "Test User1",
            'email' => "test1@gmail.com"
        ]);

        \App\Models\User::create([
            'name' => "Test User2",
            'email' => "test2@gmail.com"
        ]);
       
        
    }
}
