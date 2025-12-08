<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User as EloquentUser;
use App\Models\RoleUser as EloquentRoleUser;
use MongoDB\BSON\ObjectId;
class RoleUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $conn = new \mysqli('127.0.0.1', 'root', 'root', 'weblab');

        $result = $conn->query("SELECT * FROM role_user");
        foreach ($result->fetch_all(MYSQLI_ASSOC) as $row) {
            $user = EloquentUser::where('old_id', $row['user_id'])->first();
            
            EloquentRoleUser::create([
                'role_id' => (int)$row['role_id'],
                'user_id' => new ObjectId($user->id) ?? 0,
            ]);
            
        }
    }
}
