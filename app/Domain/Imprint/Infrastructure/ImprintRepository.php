<?php

namespace App\Domain\Imprint\Infrastructure;
use App\Domain\Imprint\ImprintRepositoryInterface;
use App\Models\Prints as EloquentPrint;
use App\Domain\Imprint\Imprint;
use MongoDB\BSON\ObjectId;
class ImprintRepository implements ImprintRepositoryInterface
{
    private function ObjectId(string $id)
    {
        try {
            $uid = new ObjectId($id);
        } catch (\Exception $e) {
            $uid = false;
        }
        return $uid;
    }

    public function getLastPrintId(string $uid)
    {
        $uid = $this->ObjectId($uid);
        $maxId = EloquentPrint::where('user_id', $uid)->max('exp_number');
        return $maxId;
    }

    public function getUserPrint(string $uid, string $id): Imprint|null
    {
        $uid = $this->ObjectId($uid);
        $id = $this->ObjectId($id);
        if ($uid == false || $id == false) {
            return null;
        }
        $i = EloquentPrint::select(
            'id',
            'title',
            'description',
            'date',
            'photo',
            'parents',
            'user_id',
            'date',
            'task_id',
            'exp_number'
        )
            ->where('user_id', $uid)
            ->where('id', $id)
            ->first();

        return new Imprint($i->id, $i, $i->description, $i->photo, $i->date, $i->parents, $i->user_id, $i->task_id, $i->exp_number);
    }

    public function save(Imprint $print): EloquentPrint|null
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
            'user_id',
            'exp_number',
        ];
        foreach ($keys as $key) {
            if (isset($print[$key])) {
                $args[$key] = $print[$key];
            }
        }


        $args['user_id'] = $this->ObjectId($args['user_id']);
        if ($args['user_id'] == false) {
            return null;
        }
        
        if ($print['id'] != null) {
            $print['id'] = $this->ObjectId($print['id']);
            if ($print['id'] == false) {
                return null;
            }
        }
        return EloquentPrint::updateOrCreate(
            ['id' => $print['id']], // Finds an existing task by ID
            $args
        );
    }

    public function getUserPrints(string $uid): array
    {
        $uid = $this->ObjectId($uid);

        if ($uid === false) {
            return [];
        }
        $items = EloquentPrint::with('task')->select(
            'id',
            'title',
            'description',
            'date',
            'photo',
            'parents',
            'user_id',
            'date',
            'task_id',
            'exp_number'
        )
            ->where('user_id', $uid)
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
            $i['task_id'],
            $i['exp_number']
        ), $items);
        return $items;
    }

    public function getUserPrintsWithTasks(string $uid): array
    {

        
        $uid = $this->ObjectId($uid);
        if ($uid === false) {
            return [];
        }
    
        $items = EloquentPrint::with('task')->select(
            'id',
            'title',
            'description',
            'date',
            'photo',
            'parents',
            'user_id',
            'date',
            'task_id',
            'exp_number'

        )
            ->where('user_id', $uid)
            ->orderBy('id', 'desc')
            ->get()
            ->toArray();
       
        return $items;
    }


    public function delete(string $uid, string $id): void
    {
        $uid = $this->ObjectId($uid);
        if ($uid === false) {
            return;
        }
        EloquentPrint::where('user_id', $uid)
            ->where('id', $id)
            ->delete();
    }


    public function deleteAll(string $uid): void
    {
        $uid = $this->ObjectId($uid);
        if ($uid === false) {
            return;
        }
        EloquentPrint::where('user_id', $uid)
            ->delete();
    }
}