<?php

namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function __construct(protected User $userModel) {
        
    }
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $this->userModel->create([
            "name"=> "Test1",
            "email"=> "test1@gmail.com",
            "password"=> bcrypt("123"),
        ]);


        $this->userModel->create([
            "name" => "Test2",
            "email" => "test2@gmail.com",
            "password" => bcrypt("123"),
        ]);
    }
}
