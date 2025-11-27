<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
#use App\Services\ExperimentsService;
use App\Domain\Task\TaskService;
use App\Domain\Task\Infrastructure\TaskRepository;

class ExperimentsTest extends TestCase
{
    protected TaskService $TaskService;

    protected function setUp(): void
    {
        parent::setUp();
        $TaskRepository = new TaskRepository;
        $this->TaskService = new TaskService($TaskRepository);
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



        $this->assertNotNull($task);
        $this->assertEquals('Test Experiment', $task->title);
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
        $this->assertEquals('Updated Experiment', $task->title);
    }
    public function test_delete(): void
    {
        $taskTest = $this->TaskService->findByTitle(1, 'Updated Experiment')[0]->toArray();
        $this->TaskService->deleteOne(1, $taskTest['id']);
        $task = $this->TaskService->find(1, $taskTest['id']);
        $this->assertNull($task);
    }
}
