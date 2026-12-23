<?php

namespace Tests\Feature;

use App\Domain\Task\Infrastructure\TaskRepository;
use App\Domain\Task\TaskService;
use App\Models\User;
use Tests\TestCase;

class ExperimentsTest extends TestCase
{
    protected TaskService $TaskService;

    private User $userModel;

    private $uid = '1';

    protected function setUp(): void
    {
        parent::setUp();
        $TaskRepository = new TaskRepository;
        $this->TaskService = new TaskService($TaskRepository);
        $this->userModel = new User;
        $user1 = User::where('email', 'test1@gmail.com')->first();
        if ($user1 == null) {
            $user1 = $this->userModel->create([
                'name' => 'Test1',
                'email' => 'test1@gmail.com',
                'password' => bcrypt('123'),
            ]);

        }
        $this->uid = $user1->id;

    }

    public function test_insert(): void
    {
        $new_exp_number = $this->TaskService->nextExpNumber($this->uid);
        $this->TaskService->save($this->uid, [
            'id' => null,
            'exp_number' => $new_exp_number,
            'title' => 'Test Experiment',
            'description' => 'This is a test experiment',
            'status' => 1,
            'source' => 'unit_test',
            'created_at' => now(),
        ]);
        $tasks = $this->TaskService->findByExpNumber($this->uid, $new_exp_number);
        $this->assertEquals('Test Experiment', $tasks[0]['title']);
    }

    public function test_aggregated_by_exp_number(): void
    {
        $tasks = $this->TaskService->aggregatedByExpNumber($this->uid, []);
        $this->assertIsArray($tasks);
    }

    public function test_aggregated_by_exp_number_title(): void
    {

        $tasks = $this->TaskService->aggregatedByExpNumber($this->uid, ['title' => 'Test Experiment']);

        $this->assertTrue($tasks[0]['title'] == 'Test Experiment');
    }

    public function test_aggregated_by_exp_number_status_1(): void
    {
        $tasks = $this->TaskService->aggregatedByExpNumber($this->uid, ['status' => 1]);
        $statuses = array_map(fn ($t) => $t['status'], $tasks);
        $statuses = array_unique($statuses);
        $this->assertTrue($statuses[0] == 1);
    }

    public function test_aggregated_by_exp_number_date(): void
    {
        $tasks = $this->TaskService->aggregatedByExpNumber($this->uid, ['date' => date('Y-m-d')]);
        $this->assertTrue($tasks[0]['title'] == 'Test Experiment');
    }

    public function test_aggregated_by_exp_number_source(): void
    {
        $tasks = $this->TaskService->aggregatedByExpNumber($this->uid, ['source' => 'unit_test']);
        $this->assertTrue($tasks[0]['title'] == 'Test Experiment');
    }

    public function test_next_exp_number(): void
    {
        $num = $this->TaskService->nextExpNumber($this->uid);
        $this->assertTrue($num >= 0);
    }

    public function test_find_by_exp_number(): void
    {
        $tasks = $this->TaskService->findByExpNumber($this->uid, 1);
        $this->assertIsArray($tasks);
    }

    public function test_all(): void
    {
        $tasks = $this->TaskService->all($this->uid);
        $this->assertIsArray($tasks);
    }

    public function test_update(): void
    {
        $taskTest = $this->TaskService->findByTitle($this->uid, 'Test Experiment')[0]->toArray();

        $this->TaskService->save($this->uid, [
            'id' => $taskTest['id'],
            'exp_number' => $taskTest['exp_number'],
            'title' => 'Updated Experiment',
            'status' => 1,
        ]);
        $tasks = $this->TaskService->findByExpNumber($this->uid, $taskTest['exp_number']);
        $this->assertEquals('Updated Experiment', $tasks[0]['title']);
    }

    public function test_delete(): void
    {
        $taskTest = $this->TaskService->findByTitle($this->uid, 'Updated Experiment')[0]->toArray();

        $this->TaskService->deleteOne($this->uid, id: $taskTest['id']);
        $task = $this->TaskService->find($this->uid, $taskTest['id']);
        $this->assertNull($task);
    }

    public function test_permissions()
    {

        $user1 = User::where('email', 'test1@gmail.com')->first();

        if ($user1 == null) {
            $user1 = $this->userModel->create([
                'name' => 'Test1',
                'email' => 'test1@gmail.com',
                'password' => bcrypt('123'),
            ]);

        }

        $user2 = $this->userModel->where('email', 'test2@gmail.com')->first();
        if ($user2 == null) {
            $user2 = $this->userModel->create([
                'name' => 'Test2',
                'email' => 'test2@gmail.com',
                'password' => bcrypt('123'),
            ]);
        }

        $task = $this->TaskService->save($user1->id, [
            'id' => -1,
            'exp_number' => $this->TaskService->nextExpNumber($user1->id),
            'title' => 'Test Experiment',
            'description' => 'This is a test experiment',
            'status' => 0,
            'source' => 'unit_test',
            'created_at' => now(),
        ]);
        $tasks = $this->TaskService->all($user2->id);

        $this->assertCount(0, $tasks);
    }

    public function test_delete_all()
    {
        $this->TaskService->deleteAll($this->uid);
        $tasks = $this->TaskService->all($this->uid);
        $this->assertCount(0, $tasks);

    }
}
