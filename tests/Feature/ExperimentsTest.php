<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Domain\Task\TaskService;
use App\Domain\Task\Infrastructure\TaskRepository;
use App\Models\User;
class ExperimentsTest extends TestCase
{
    protected TaskService $TaskService;
    private User $userModel;
    protected function setUp(): void
    {
        parent::setUp();
        $TaskRepository = new TaskRepository;
        $this->TaskService = new TaskService($TaskRepository);
        $this->userModel = new User;
    }


    public function test_aggregatedByExpNumber(): void
    {
        $tasks = $this->TaskService->aggregatedByExpNumber(1, []);
        $this->assertIsArray($tasks);
    }

    public function test_aggregatedByExpNumber_title(): void
    {
        $tasks = $this->TaskService->aggregatedByExpNumber(1, ['title' => 'CM']);
        $this->assertTrue($tasks[0]['title'] == 'CM');
    }

    public function test_aggregatedByExpNumber_status_1(): void
    {
        $tasks = $this->TaskService->aggregatedByExpNumber(1, ['status' => 1]);
        $statuses = array_map(fn($t) => $t['status'], $tasks);
        $statuses = array_unique($statuses);
        $this->assertTrue($statuses[0] == 1);
    }

    public function test_nextExpNumber(): void
    {
        $num = $this->TaskService->nextExpNumber(1);
        $this->assertTrue($num >= 0);
    }

    public function test_findByExpNumber(): void
    {
        $tasks = $this->TaskService->findByExpNumber(1, 1);
        $this->assertIsArray($tasks);
    }
    /*
        public function test_find(): void
        {
            $tasks=$this->TaskService->find(1, 1);
            print_r($tasks);
            $this->assertIsArray($tasks);
        }
    */

    public function test_all(): void
    {
        $tasks = $this->TaskService->all(1);
        $this->assertIsArray($tasks);
    }


    public function test_insert(): void
    {
        $new_exp_number = $this->TaskService->nextExpNumber(1);

        $task = $this->TaskService->save(1, [
            'id' => -1,
            'exp_number' => $new_exp_number,
            'title' => 'Test Experiment',
            'description' => 'This is a test experiment',
            'status' => 0,
            'source' => 'unit_test',
            'created_at' => now(),
        ]);



        #$this->assertNotNull($task);
        $this->assertEquals('Test Experiment', $task->getTitle());
    }

    public function test_update(): void
    {
        $taskTest = $this->TaskService->findByTitle(1, 'Test Experiment')[0]->toArray();

        $task = $this->TaskService->save(1, [
            'id' => $taskTest['id'],
            'exp_number' => $taskTest['exp_number'],
            'title' => 'Updated Experiment',
            'status' => 1
        ]);
        $this->assertEquals('Updated Experiment', $task->getTitle());
    }
    public function test_delete(): void
    {
        $taskTest = $this->TaskService->findByTitle(1, 'Updated Experiment')[0]->toArray();
        $this->TaskService->deleteOne(1, $taskTest['id']);
        $task = $this->TaskService->find(1, $taskTest['id']);
        $this->assertNull($task);
    }

    public function test_permissions()
    {
        $user1 = $this->userModel->where('email', "test1@gmail.com")->first();
        if ($user1 == null) {
            $user1 = $this->userModel->create([
                "name" => "Test1",
                "email" => "test1@gmail.com",
                "password" => bcrypt("123"),
            ]);
        }

        $user2 = $this->userModel->where('email', "test2@gmail.com")->first();
        if ($user2 == null) {
            $user2 = $this->userModel->create([
                "name" => "Test2",
                "email" => "test2@gmail.com",
                "password" => bcrypt("123"),
            ]);
        }


        //test here

        $task = $this->TaskService->save($user1->id, [
            'id' => -1,
            'exp_number' => $$this->TaskService->nextExpNumber($user1->id),
            'title' => 'Test Experiment',
            'description' => 'This is a test experiment',
            'status' => 0,
            'source' => 'unit_test',
            'created_at' => now(),
        ]);
        $tasks = $this->TaskService->all($user2->id);
        $this->assertCount(0, $tasks);

        $this->TaskService->deleteOne($user1->id, $task->getId());
        $user1->delete();
        $user2->delete();
    }
}
