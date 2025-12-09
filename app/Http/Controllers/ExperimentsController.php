<?php

namespace App\Http\Controllers;
use App\Domain\Task\TaskService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class ExperimentsController extends Controller
{    
    public function __construct(
        protected TaskService $TaskService
    ) {


    }

    public function getAll(Request $request)
    {

        return json_encode([
            'items' => $this->TaskService->aggregatedByExpNumber($request->user()->id, $request->all()),
            "max_id" => $this->TaskService->nextExpNumber(Auth::id())
        ]);
    }

    public function getOne(Request $request, $id)
    {
        $taskModel = $this->TaskService->find(Auth::id(), $id);
        return json_encode([
            'task' => $taskModel->toArray()
        ]);
    }

    public function getForExpNumber(Request $request)
    {
        $tasks = $this->TaskService->findByExpNumber(Auth::id(), $request->input('exp_number'));
        return response()->json([
            'items' => $tasks
        ]);
    }

    public function save(Request $request){
      

        $this->TaskService->save(Auth::id(), $request->all());
        return json_encode([
            'result' => 'ok',
        ]);
    }

    public function delete(Request $request)
    {
        $this->TaskService->deleteOne(Auth::id(), $request->input('id'));
        return json_encode(['result' => 'ok']);
    }

    public function deleteAll(Request $request)
    {
        $this->TaskService->deleteAll(Auth::id());
        return json_encode(['result' => 'ok']);
    }

    public function exportUserData(Request $request)
    {
        $taskModels = $this->TaskService->all(uid: Auth::id());
        $tasks = array_map(function ($task) {
            $task = $task->toArray();
            $task['created_at'] = $task['created_at']->toDateTime()->format('Y-m-d H:i:s');
            $task['updated_at'] = $task['updated_at']->toDateTime()->format('Y-m-d H:i:s');
            return $task;
        }, $taskModels);
        return json_encode($tasks);
    }

    public function import(Request $request){

        $all = $request->all();
        $this->TaskService->import(Auth::id(), $all['items']);
        return json_encode(['result' => 'ok']);
      
    }

}
