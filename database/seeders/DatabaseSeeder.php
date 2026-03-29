<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        /*
        $oldMysql = new \mysqli('127.0.0.1', 'root', 'root', 'weblab');


        $migrateTable = function ($table) use ($oldMysql) {
            echo "Migrating table: $table\n";

            #$collection = $clientMongo->weblab->$table;
            $collection = DB::connection("mongodb")->table($table);


            #$collection->deleteMany([]); // This deletes all documents
            $sql = "SELECT * FROM $table";
            $result = $oldMysql->query($sql);
            foreach ($result->fetch_all(MYSQLI_ASSOC) as $row) {

                $collection->insert($row);

            }
            echo "Migrated " . $result->num_rows . " records to $table collection.\n";

        };*/
        $this->call([
            UserSeeder::class,
            PrintsSeeder::class,
            TaskSeeder::class,
            SettingsSeeder::class,
            RoleUserSeeder::class,
            RolesSeeder::class
            // You can add other seeders here if necessary
        ]);
        /*
        $result = $oldMysql->query("SHOW TABLES");
        if ($result->num_rows > 0) {

            while ($row = $result->fetch_assoc()) {
                if (in_array($row['Tables_in_weblab'], ['users', 'prints', 'tasks', 'settings', 'role_user', 'roles'])) {
                    continue;
                }
                $migrateTable($row['Tables_in_weblab']);
            }
        }*/
    }
}
