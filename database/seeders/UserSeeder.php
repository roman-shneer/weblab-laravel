<?php

namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use MongoDB\BSON\ObjectId;
use Illuminate\Support\Str;
class UserSeeder extends Seeder
{
    public function __construct(protected User $userModel) {
        
    }
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $conn = new \mysqli('127.0.0.1', 'root', 'root', 'weblab');

        $result = $conn->query("SELECT * FROM users");
        foreach ($result->fetch_all(MYSQLI_ASSOC) as $row) {
            $this->userModel->create([
                "name" => $row['name'],
                "email" => $row['email'],
                "password" => $row['password'],
                'old_id' => $row['id'],
            ]);
        }
        
    }
}
