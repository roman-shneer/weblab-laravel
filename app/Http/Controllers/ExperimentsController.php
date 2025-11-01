<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class ExperimentsController extends Controller
{    
    public function getAll(Request $request){      
        $uid = $this->uid();        
        return json_encode([
            "items" => Task::factory()->get_tasks_grouped($uid, $request->all()),
            "max_id" => Task::factory()->next_exp_number($uid),
        ]);
    }

    public function getOne(Request $request, $id){
        $uid = $this->uid();                 
        $task = Task::where('id', $id)->where('user_id', $uid)->first();   
        return json_encode(['task'=>$task]);
    }

    public function getForExpNumber(Request $request){
        $uid = $this->uid();        
        $exp_number = $request->input('exp_number');
        return json_encode([
            "items" => Task::factory()->get_tasks($uid, $exp_number),
        ]);
    }

    public function save(Request $request){
        $uid = $this->uid();
        $all = $request->all();
        Task::factory()->save($uid, $all);

        return json_encode([
            'result' => 'ok',
        ]);
    }

    public function delete(Request $request){
        $uid = $this->uid();
        $id = $request->input('id');
        $task = Task::where('id', $id)->where('user_id', $uid)->first();
        if ($task) {
            $task->delete();
        }
        return json_encode(['result' => 'ok']);
    }

}
