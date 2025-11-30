<?php
namespace App\Domain\Task\Infrastructure;
use App\Domain\Task\TaskRepositoryInterface;
use App\Models\Task as EloquentTask;
use App\Domain\Task\Task;
use Illuminate\Support\Facades\DB;

class TaskRepository implements TaskRepositoryInterface {

    public function findById(int $uid, int $id):Task|null{
        $taskModel=EloquentTask::with('prints')
        ->where('user_id', $uid)
        ->where('id', $id)
        ->first();
        if($taskModel==null){
            return null;
        }

        return new Task(
            $taskModel->id,
            $taskModel->exp_number,
            $taskModel->title,
            $taskModel->description,
            $taskModel->status,
            $taskModel->source,
            $taskModel->user_id,
            $taskModel->created_at,
            $taskModel->updated_at,
            $taskModel->prints
        );
    }


    private function tasksToModels($tasks){
         $taskModels=[];
        foreach($tasks as $t){
            $taskModels[]=new Task(
                $t->id,
                $t->exp_number,
                $t->title,
                $t->description,
                $t->status,
                $t->source,
                $t->user_id,
                $t->created_at,
                $t->updated_at,
                $t->prints
            );
        }
      
        return $taskModels;
    }


    public function findByExpNumber(int $uid, int $expNumber):array{
        $tasks=EloquentTask::with('prints')
            ->where('user_id', $uid)
            ->where('exp_number', $expNumber)
            ->orderBy('created_at', 'DESC')->get();
       
        $taskModels=$this->tasksToModels($tasks);        
        return $taskModels;
    }

    public function findByTitle(int $uid, string $title):array{
        $tasks=EloquentTask::with('prints')
            ->where('user_id', $uid)
            ->where('title', $title)
            ->orderBy('created_at', 'DESC')->get();
        
        $taskModels=$this->tasksToModels($tasks);        
        return $taskModels;
    }

    public function all(int $uid):array{
        $tasks=EloquentTask::with('prints')->where('user_id', $uid)->get();
        $taskModels=$this->tasksToModels($tasks);    
        return $taskModels;
    }

    public function allByIds(int $uid ,array $ids):array{
        $tasks=EloquentTask::with('prints')->where('user_id', $uid)->whereIn('id',$ids)->get();
        $taskModels=$this->tasksToModels($tasks);    
        return $taskModels;
    }

    public function aggregated($uid, $exp_number=null, $title=null, $status=null, $source=null, $date=null):array{
       
      
        $query=EloquentTask::select(
        
            'exp_number',
            DB::raw('CAST(max(created_at) AS DATETIME) as datetime'),
            DB::raw('count(id) as amount'),
            DB::raw('SUBSTRING_INDEX(GROUP_CONCAT(title ORDER BY created_at DESC SEPARATOR  "|"),"|",1) as title'),
            DB::raw('SUBSTRING_INDEX(GROUP_CONCAT(status ORDER BY created_at DESC SEPARATOR "|"),"|",1) as status'),
            DB::raw('SUBSTRING_INDEX(GROUP_CONCAT(source ORDER BY created_at DESC SEPARATOR  "|"),"|",1) as source'),
            DB::raw('SUBSTRING_INDEX(GROUP_CONCAT(description ORDER BY created_at DESC SEPARATOR  "|"),"|",1) as description'),
            DB::raw('GROUP_CONCAT(DISTINCT DATE(created_at) ORDER BY created_at DESC) as dates')
           # DB::raw('MAX(created_at) as max_created_at')
            )
            ->where('user_id', $uid);

        if  ($exp_number!=null) {
            $query->where('exp_number', $exp_number);
        }
        if ($title!=null) {
            $query->having('title','LIKE', "%" .$title . "%");
        }       
        if  ($status!=null) {           
            $query->having('status', $status);
        }
        if  ($source!=null) {
            $query->having('source', $source);
        }
        if ($date!=null) {
            $query->having('dates', 'LIKE', "%" . $date . "%");
        }
        $tasks = $query->groupBy('exp_number')->orderBy('datetime', 'DESC')->get()->toArray();        
        return $tasks;
    }

    public function nextExpNumber($uid):int{
        $max_id = EloquentTask::where('user_id', $uid)->max('exp_number');
        
        if ($max_id == null) {
            $max_id = 0;
        }
        $max_id = $max_id + 1;
        
        return $max_id;
    }

    public function save(Task $task):mixed
    {
        // Use Eloquent's updateOrCreate method for saving or updating the task  
        
        $task=$task->toArray();
        $args=[];

        $keys=[
            'exp_number','title','description','status','source','user_id','created_at','updated_at'
        ];
        foreach($keys as $key){
            if(isset($task[$key])){
                $args[$key]=$task[$key];
            }
        }
        $t = EloquentTask::updateOrCreate(
            ['id' => $task['id']], // Finds an existing task by ID
            $args
        );
        return new Task(
            $t->id,
            $t->exp_number,
            $t->title,
            $t->description,
            $t->status,
            $t->source,
            $t->user_id,
            $t->created_at,
            $t->updated_at,
            $t->prints
        );
    }

    public function delete($uid, $id):void{
        EloquentTask::where('user_id', $uid)->where('id', $id)->delete();        
    }

    public function deleteAll($uid):void{
        EloquentTask::where('user_id', $uid)->delete();
    }  
}