<?php

namespace App\Services;
use App\Models\Task;
use Illuminate\Support\Facades\DB;
final class ExperimentsService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function nextExpNumber($uid)
    {        
      
        $max_id = Task::where('user_id', $uid)->max('exp_number');
        
        if ($max_id == null) {
            $max_id = 0;
        }
        $max_id = $max_id + 1;
        
        return $max_id;
    }

    //get_tasks for a specific exp_number
    public function getExpNumberTasks($uid, $exp_number)
    {
        $query=Task::with('prints')->select(
            'id', 'exp_number', 'title', 'description', 'status', 'source', 'user_id',
            DB::raw('CAST(created_at AS DATETIME) as datetime')
            )
            
            ->where('user_id', $uid);
        if  (!empty($exp_number)) {
            $query->where('exp_number', $exp_number);
        }

        $tasks = $query->orderBy('created_at', 'DESC')->get()->toArray();
        return $tasks;
    }


    /**
     * Get tasks grouped by exp_number
     *
     * @param array $args
     * @return array
     */
    public function getTasksGrouped($uid, $args)
    {
        
        $query=Task::select(
        
            'exp_number',
            DB::raw('CAST(max(created_at) AS DATETIME) as datetime'),
            DB::raw('count(id) as amount'),
            DB::raw('SUBSTRING_INDEX(GROUP_CONCAT(title ORDER BY created_at DESC SEPARATOR  "|"),"|",1) as title'),
            DB::raw('SUBSTRING_INDEX(GROUP_CONCAT(status ORDER BY created_at DESC SEPARATOR "|"),"|",1) as status'),
            DB::raw('SUBSTRING_INDEX(GROUP_CONCAT(source ORDER BY created_at DESC SEPARATOR  "|"),"|",1) as source'),
            DB::raw('SUBSTRING_INDEX(GROUP_CONCAT(description ORDER BY created_at DESC SEPARATOR  "|"),"|",1) as description'),
            DB::raw('GROUP_CONCAT(DISTINCT DATE(created_at) ORDER BY created_at DESC) as dates'),
            DB::raw('MAX(created_at) as max_created_at')
            )
            ->where('user_id', $uid);

        if  (!empty($args['exp_number']??'')) {
            $query->where('exp_number', $args['exp_number']);
        }
        if (!empty($args['title']??'')) {
            $query->having('title','LIKE', "%" . $args['title'] . "%");
        }
        #echo "**********\n";
        #print_r($args);
        #echo "**********\n";
        if  (isset($args['status'])) {           
            $query->having('status', $args['status']);
        }
        if  (!empty($args['source']??'')) {
            $query->having('source', $args['source']);
        }
        if (!empty($args['date'] ?? '')) {
            $query->having('dates', 'LIKE', "%" . $args['date'] . "%");
        }
        $tasks = $query->groupBy('exp_number')->orderBy('max_created_at', 'DESC')->get()->toArray();

        return $tasks;
    }


    public function insert($uid, $args)
    {
        $expNumbers = explode(",", $args['exp_number']);
        $expNumbers = array_map('trim', $expNumbers);
        foreach ($expNumbers as $expNumber) {

            $data=[
                'exp_number' => $expNumber,
                'title' => $args['title'],
                'description' => $args['description'] ?? '',
                'status' => $args['status'],
                'source' => $args['source'],
                'user_id' => $uid,
                'created_at' => $args['datetime']??$args['created_at'],
                'updated_at' => $args['datetime']??$args['updated_at']
            ];
            if(isset($args['id'])){
                $data['id']=$args['id'];
            }

            $task = Task::create($data);
        }
        return $task;
    }


    public function update($uid, $args)
    {
        $task = $this->getTask($uid, $args['id']);
        $task->title = $args['title'] ?? $task->title;
        $task->description = $args['description'] ?? $task->description;
        $task->exp_number = $args['exp_number'] ?? $task->exp_number;
        $task->status = $args['status'] ?? $task->status;
        $task->source = $args['source'] ?? $task->source;
        $task->created_at = $args['datetime'] ?? $task->created_at;
        if(isset($args['updated_at'])){
           $task->updated_at = $args['updated_at'];
        }
        $task->save();
        return $task;
    }

    public function delete(int $uid, int $id)
    {
      
        $task = $this->getTask($uid, $id);
        if ($task) {
            $task->delete();
        }
    }

    public function deleteAll(int $uid){
        $tasks = Task::where('user_id', $uid)->get();
        foreach($tasks as $task){
            $task->delete();
        }
    }

    public function getTask(int $uid, int $id)
    {
        $task = Task::where('user_id', $uid)->where('id', $id)->first();
        return $task;
    }

    public function getTaskByName(int $uid, string $title)
    {
        $task = Task::where('user_id', $uid)->where('title', $title)->first();
        return $task;
    }

    public function getUserTasks(int $uid){
        $result=Task::where('user_id', $uid)->get()->toArray();        
        return $result;
    }

   
}
