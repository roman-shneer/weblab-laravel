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
        /*
        $conn = new \mysqli('127.0.0.1', 'root', 'root', 'weblab');

        $result = $conn->query("SELECT * FROM roles");
        foreach ($result->fetch_all(MYSQLI_ASSOC) as $row) {


            EloquentRole::create([
                'id'=>(int) $row['id'],
                'name'=> $row['name'],
                'guard_name'=> $row['guard_name'],
                'created_at'=> $row['created_at'],
                'updated_at' => $row['updated_at'],               
            ]);

        }*/
    }
}
