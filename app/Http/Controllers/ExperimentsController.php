<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ExperimentsService;
class ExperimentsController extends Controller
{    
    public function __construct(
        protected ExperimentsService $ExperimentsService
    ) {}

    public function getAll(Request $request){      
        $uid = $this->uid();        
        return json_encode([
            "items" => $this->ExperimentsService->getTasksGrouped($uid, $request->all()),
            "max_id" => $this->ExperimentsService->nextExpNumber($uid),
        ]);
    }

    public function getOne(Request $request, $id){
        $uid = $this->uid();    
        $task = $this->ExperimentsService->getTask($uid, $id);        
        return json_encode(['task'=>$task]);
    }

    public function getForExpNumber(Request $request){
        $uid = $this->uid();        
        $exp_number = $request->input('exp_number');
        return json_encode([
            "items" => $this->ExperimentsService->getExpNumberTasks($uid, $exp_number)
        ]);
    }

    public function save(Request $request){
        $uid = $this->uid();
        $all = $request->all();

        if($all['id']>0){
            $this->ExperimentsService->update($uid, $all);
        }else{          
            $this->ExperimentsService->insert($uid, $all);
        }
        
        return json_encode([
            'result' => 'ok',
        ]);
    }

    public function delete(Request $request){   
        $task = $this->ExperimentsService->delete($this->uid(), $request->input('id'));
        return json_encode(['result' => 'ok']);
    }

    public function deleteAll(Request $request){
        $uid = $this->uid();
     
        $task = $this->ExperimentsService->deleteAll($uid);
    }

    public function exportUserData(Request $request ){
         $uid = $this->uid();
         $tasks = $this->ExperimentsService->getUserTasks($uid);
        return json_encode($tasks);
    }

    public function import(Request $request){
        $uid = $this->uid();
        $all = $request->all();
        foreach($all['items'] as $item){
            $input[$item['id']]=$item;
        }
        
        
        $tasks = $this->ExperimentsService->getUserTasks($uid);
        $taskArray=[];
        foreach($tasks as $task){
            $taskArray[$task['id']]=$task;
        }

        foreach(array_keys($input) as $id){
            if(isset($taskArray[$id])){
                //comparing
                $inputMTime=strtotime($input[$id]['updated_at']);
                $taskMTime=strtotime($taskArray[$id]['updated_at']);
                if($inputMTime<$taskMTime){
                    //skip
                    continue;
                }elseif($inputMTime>$taskMTime){
                    //update
                     $this->ExperimentsService->update($uid, $input[$id]);
                }
            }else{
            //insert
            $this->ExperimentsService->insert($uid, $input[$id]);
            }
        }
         return json_encode(['result' => 'ok']);
      
    }

}
