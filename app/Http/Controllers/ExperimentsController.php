<?php

namespace App\Http\Controllers;
use App\Domain\Task\TaskService;
use Illuminate\Http\Request;
use App\Domain\User\UserService;
use Illuminate\Support\Facades\Auth;
class ExperimentsController extends Controller
{    
    public function __construct(
        protected TaskService $TaskService,
        protected UserService $userService
    ) {


    }

    public function getAll(Request $request)
    {
        $uid = $this->uid();
        return json_encode([
            'items' => $this->TaskService->aggregatedByExpNumber($uid, $request->all()),
            "max_id" => $this->TaskService->nextExpNumber($uid)
        ]);
    }

    public function getOne(Request $request, string $id)
    {
        $uid = $this->uid();
        $taskModel = $this->TaskService->find($uid, $id);
        return json_encode([
            'task' => $taskModel->toArray()
        ]);
    }

    public function getForExpNumber(Request $request)
    {
        $uid = $this->uid();
        $tasks = $this->TaskService->findByExpNumber($uid, $request->input('exp_number'));
        return response()->json([
            'items' => $tasks
        ]);
    }

    public function save(Request $request)
    {

        $uid = $this->uid();
        $this->TaskService->save($uid, $request->all());
        return json_encode([
            'result' => 'ok',
        ]);
    }

    public function delete(Request $request)
    {
        $uid = $this->uid();
        $this->TaskService->deleteOne($uid, $request->input('id'));
        return json_encode(['result' => 'ok']);
    }

    public function deleteAll(Request $request)
    {
        $uid = $this->uid();
        $this->TaskService->deleteAll($uid);
        return json_encode(['result' => 'ok']);
    }

    public function exportUserData(Request $request)
    {
        $uid = $this->uid();
        $taskModels = $this->TaskService->all($uid);
        $tasks = array_map(function ($task) {
            $task = $task->toArray();
            $task['created_at'] = $task['created_at']->toDateTime()->format('Y-m-d H:i:s');
            $task['updated_at'] = $task['updated_at']->toDateTime()->format('Y-m-d H:i:s');
            return $task;
        }, $taskModels);
        return json_encode($tasks);
    }

    public function import(Request $request){
        $uid = $this->uid();
        $all = $request->all();
        $this->TaskService->import($uid, $all['items']);
        return json_encode(['result' => 'ok']);
      
    }

}
