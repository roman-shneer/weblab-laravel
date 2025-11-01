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
        $uid = $this->uid();
        $id = $request->input('id');        
        $task = $this->ExperimentsService->delete($uid, $id);
        return json_encode(['result' => 'ok']);
    }

}
