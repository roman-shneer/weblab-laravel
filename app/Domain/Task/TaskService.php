<?php

namespace App\Domain\Task;
use App\Domain\Task\Infrastructure\TaskRepository;
use App\Domain\Task\Task;

class TaskService
{
    private TaskRepository $taskRepository;

    public function __construct(TaskRepository $taskRepository)
    {
        $this->taskRepository = $taskRepository;
              
    }

    public function aggregatedByExpNumber(string $uid, array $args){      
        $exp_number=$args['exp_number']??null;
        $title=$args['title'] ?? null;
        $status=$args['status'] ?? null;
        $source=$args['source'] ?? null;
        $date = $args['date'] ?? null;
        return $this->taskRepository->aggregated(
            $uid,
            $exp_number,
            $title,
            $status,
            $source,
            $date
        );
    }

    public function nextExpNumber(string $uid):int{
        return $this->taskRepository->nextExpNumber($uid);
    }

    public function find(string $uid, string $id): Task|null
    {
        $taskModel = $this->taskRepository->findById($uid, $id);
        return $taskModel;
    }

    public function findByExpNumber(string $uid, int $exp_number){
        $data = $this->taskRepository->findByExpNumber($uid, $exp_number);
        $data = array_map(function ($task) {
            $task = $task->toArray();
            $task['created_at'] = $task['created_at']->toDateTime()->format('Y-m-d H:i:s');
            $task['updated_at'] = $task['updated_at']->toDateTime()->format('Y-m-d H:i:s');
            return $task;
        }, $data);
        return $data;
    }

    public function findByTitle(string $uid, string $title){
         return $this->taskRepository->findByTitle($uid, $title);
    }

    public function all(string $uid){
        return $this->taskRepository->all($uid);
    }

    public function save(string $uid, array $all)
    {
        if($all['id']<1){
            $all['id']=null;
        }
        $expNumbers = explode(",", $all['exp_number']);
        foreach ($expNumbers as $exp_number) {
            $exp_number = trim($exp_number);
            if (!empty($exp_number)) {
                $task = new Task(
                    $all['id'],
                    (int) $exp_number,
                    $all['title'],
                    $all['description'] ?? '',
                    (int) ($all['status'] ?? 0),
                    (string) ($all['source'] ?? ''),
                    $uid,
                    $all['created_at'] ?? now(),
                    $all['updated_at'] ?? now(),
                    $all['prints'] ?? []
                );

                $this->taskRepository->save($task);
            }
        }


        return true;
    }

    public function deleteOne(string $uid, string $id){
        $this->taskRepository->delete($uid, $id);
    }
    
    public function deleteAll(string $uid){
        $this->taskRepository->deleteAll($uid);
    }

    public function import(string $uid, array $inputTasks){
        $inputIds = array_map(fn($task)=>$task['id'], $inputTasks);
        $tasks=$this->taskRepository->allByIds($uid, $inputIds);
        $tasks=array_map(fn($task)=>$task->toArray(), $tasks);
        $taskArray=[];
        foreach($tasks as $task){
            $taskArray[$task['id']]=$task;
        }
        foreach($inputTasks as $it){
            $id=$it['id'];
            if(isset($taskArray[$id])){
                //comparing
                $inputMTime=strtotime($it['updated_at']);
                $taskMTime=strtotime($taskArray[$id]['updated_at']);
                if($inputMTime<$taskMTime){
                    //skip
                    continue;
                }elseif($inputMTime>$taskMTime){
                    //update
                    $this->save($uid, $it);
                }
            }else{
            //insert
            $this->save($uid, $it);
            }
        }
       

    }

}