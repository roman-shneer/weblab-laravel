<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Prints as EloquentPrint;
use App\Models\User as EloquentUser;
use Carbon\Carbon;
use MongoDB\BSON\ObjectId;
use App\Domain\Image\ImageService;
class PrintsSeeder extends Seeder
{

    public function __construct(protected ImageService $imageService)
    {

    }

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //import from mysql weblab database
        /*
        $conn = new \mysqli('127.0.0.1', 'root', 'root', 'weblab');

        $result = $conn->query("SELECT * FROM prints");
        $idsNewToOld = [];
        $parents = [];
        foreach ($result->fetch_all(MYSQLI_ASSOC) as $row) {
            $user = EloquentUser::where('old_id', $row['user_id'])->first();
            $imageContent = $this->imageService->getImageData($row['photo']);
            $fileName = explode("/", $row['photo']);
            $fileName = $fileName[count($fileName) - 1];
            $imageName = $user->id . "/" . $fileName;
            $this->imageService->saveImage($user->id, $imageName, $imageContent);
            # dd($imageName);
            $print = EloquentPrint::create([
                #'id' => $row['id'],                
                'title' => $row['title'],
                'description' => $row['description'],
                'date' => Carbon::parse($row['date']),
                'photo' => $imageName,
                'parents' => $row['parents'],
                'user_id' => new ObjectId($user->id) ?? 0,
                'task_id' => $row['task_id'],
            ]);
            $idsNewToOld[$row['id']] = $print->id;
            $parents[$row['parents']] = null;
        }

        #$parents = array_map(fn($p) => $p['parent'], array_values($idsNewToOld));
        #$parents = array_unique($parents);
        foreach (array_keys($parents) as $parent) {
            $newParent = $idsNewToOld[$parent] ?? null;
            if ($newParent !== null) {
                EloquentPrint::where('user_id', new ObjectId($user->id))
                    ->where('parents', (string) $parent)
                    ->update(['parents' => new ObjectId($newParent)]);
            } else {
                echo "Something wrong with parent $parent\n";
            }
        }
    */
    }
}
