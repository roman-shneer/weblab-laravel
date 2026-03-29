<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Task as EloquentTask;
use App\Models\User as EloquentUser;
use Carbon\Carbon;
use MongoDB\BSON\ObjectId;
class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //import from mysql weblab database
        /*
        $conn = new \mysqli('127.0.0.1', 'root', 'root', 'weblab');
        $result = $conn->query("SELECT * FROM tasks");
        foreach ($result->fetch_all(MYSQLI_ASSOC) as $row) {

            $user = EloquentUser::where('old_id', $row['user_id'])->first();


            EloquentTask::create([
                #                'id' => $row['id'],
                'exp_number' => (int) $row['exp_number'],
                'title' => $row['title'],
                'description' => $row['description'],
                'status' => (int) $row['status'],
                'source' => $row['source'],
                'user_id' => isset($user->_id) ? new ObjectId($user->_id) : null,
                'created_at' => Carbon::parse($row['created_at']),
                'updated_at' => Carbon::parse($row['updated_at']),
            ]);

        }*/
    }
}
