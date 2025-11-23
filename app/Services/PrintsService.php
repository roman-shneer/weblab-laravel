<?php

namespace App\Services;
use App\Models\Prints;
final class PrintsService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function insert(int $uid,array $args){

        $data=[            
            'title' => $args['title'],
            'description' => $args['description'] ?? '',
            'date' => $args['date'],
            'photo' => $args['photo'],
            'parents' => (int)$args['parents']??0,
            'user_id' => $uid,
            'task_id'=>$args['task_id']??0
        ];
        if(isset($args['id'])){
            $data['id']=$args['id'];
        }
        return Prints::create($data);
    }

    public function update(int $uid, array $args){
        $task = Prints::where('id',$args['id'])->where('user_id', $uid)->first();            
        $task->title = $args['title'] ?? $task->title;
        $task->description = $args['description'] ?? $task->description;
        $task->date = $args['date'] ?? $task->date;
        $task->photo = $args['photo'] ?? $task->photo;
        $task->parents = $args['parents'] ?? $task->parents;
        $task->task_id = $args['task_id'] ?? $task->task_id;
        $task->save();
        return $task;
    }
    
    public function delete(int $uid, int $id)
    {
      
        $task = Prints::where('id', $id)->where('user_id', $uid)->first();
        if ($task) {
            $task->delete();
        }
    }

    public function getUserPrints(int $uid)
    {
        $items = Prints::with('task')->select(
            'id', 'title', 'description', 'date', 'photo', 'parents', 'user_id','date','task_id'
        )
            ->where('user_id', $uid)
            ->orderBy('id', 'desc')
            ->get();

        return $items;
    }

    public function getUserPrint(int $uid, int $id)
    {
        $item = Prints::select(
            'id', 'title', 'description', 'date', 'photo', 'parents', 'user_id','date','task_id'
        )
            ->where('user_id', $uid)
            ->where('id',$id)            
            ->first();

        return $item;
    }

    public function getUserPrintByName(int $uid, string $name)
    {
        $item = Prints::select(
            'id', 'title', 'description', 'date', 'photo', 'parents', 'user_id','date','task_id'
        )
            ->where('user_id', $uid)
            ->where('title',$name)            
            ->first();

        return $item;
    }

    public function updateParentId(int $uid, int $oldParentId, int $newParentId){           
        Prints::where('user_id', $uid)
            ->where('parents',$oldParentId)
            ->get()
            ->each(function ($item) use ($oldParentId, $newParentId) {
                $item->parents = $newParentId;                
                $item->save();
            });
    }
}
