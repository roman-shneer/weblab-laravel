<?php

namespace App\Domain\Imprint\Infrastructure;
use App\Domain\Imprint\ImprintRepositoryInterface;
use App\Models\Prints as EloquentPrint;
use App\Domain\Imprint\Imprint;
use Illuminate\Support\Facades\DB;
use MongoDB\BSON\ObjectId;
class ImprintRepository implements ImprintRepositoryInterface
{
    public function getUserPrint(string $uid, string $id): Imprint
    {
        echo "Getting print $id for user $uid\n";
        $i = EloquentPrint::select(
            'id',
            'title',
            'description',
            'date',
            'photo',
            'parents',
            'user_id',
            'date',
            'task_id'
        )
            ->where('user_id', new ObjectId($uid))
            ->where('id', new ObjectId($id))
            ->first();

        return new Imprint($i->id, $i, $i->description, $i->photo, $i->date, $i->parents, $i->user_id, $i->task_id );
    }

    public function save(Imprint $print): EloquentPrint
    {
        // Use Eloquent's updateOrCreate method for saving or updating the task  

        $print = $print->toArray();
        $args = [];

        $keys = [
            'title',
            'description',
            'photo',
            'date',
            'parents',
            'task_id',
            'user_id'
        ];
        foreach ($keys as $key) {
            if (isset($print[$key])) {
                $args[$key] = $print[$key];
            }
        }
        $args['user_id'] = new ObjectId($args['user_id']);
        if ($print['id'] != null) {
            $print['id'] = new ObjectId($print['id']);
        }

        return EloquentPrint::updateOrCreate(
            ['id' => $print['id']], // Finds an existing task by ID
            $args
        );
    }

    public function getUserPrints(string $uid): array
    {

        $items = EloquentPrint::with('task')->select(
            'id',
            'title',
            'description',
            'date',
            'photo',
            'parents',
            'user_id',
            'date',
            'task_id'
        )
            ->where('user_id', new ObjectId($uid))
            ->orderBy('id', 'desc')
            ->get()
            ->toArray();
      
        $items = array_map(fn ($i) => new Imprint(
            $i['id'], 
            $i['title'],
            $i['description'], 
            $i['photo'], 
            $i['date'], 
            $i['parents'],             
            $i['user_id'],
            $i['task_id']  
        ), $items);
        return $items;
    }

    public function getUserPrintsWithTasks(string $uid): array
    {
       
        $items = EloquentPrint::with('task')->select(
            'id',
            'title',
            'description',
            'date',
            'photo',
            'parents',
            'user_id',
            'date',
            'task_id'
        )
            ->where('user_id', new ObjectId($uid))
            ->orderBy('id', 'desc')
            ->get()
            ->toArray();
        //TODO
        /*
        $items = array_map(fn($i) => new Imprint(
            $i['id'],
            $i['title'],
            $i['description'],
            $i['photo'],
            $i['date'],
            $i['parents'],
            $i['user_id'],
            $i['task_id'],
            $i['task']
        ), $items);*/
        return $items;
    }


    public function delete(string $uid, string $id): void
    {
        EloquentPrint::where('user_id', new ObjectId($uid))
            ->where('id', $id)
            ->delete();
    }


    public function deleteAll(string $uid): void
    {
        EloquentPrint::where('user_id', new ObjectId($uid))
            ->delete();
    }
}