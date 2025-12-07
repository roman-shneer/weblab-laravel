<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User as EloquentUser;
use App\Models\Setting as EloquentSetting;
use MongoDB\BSON\ObjectId;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $conn = new \mysqli('127.0.0.1', 'root', 'root', 'weblab');

        $result = $conn->query("SELECT * FROM settings");
        foreach ($result->fetch_all(MYSQLI_ASSOC) as $row) {
            $user = EloquentUser::where('old_id', $row['user_id'])->first();
            
            EloquentSetting::create([   
                'setting_key' => $row['setting_key'],
                'setting_value' => $row['setting_value'],
                'user_id' => $user->id ?? 0,
            ]);
        }
    }
}
