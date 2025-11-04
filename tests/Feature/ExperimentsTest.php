<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Services\ExperimentsService;

class ExperimentsTest extends TestCase
{
    protected ExperimentsService $experimentsService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->experimentsService = new ExperimentsService();
    }

    /**
     * A basic feature test example.
     */
    public function test_nextExpNumber(): void
    {
        $num=$this->experimentsService->nextExpNumber(1);        
        $this->assertTrue($num>=0);
    }

    public function test_getExpNumberTasks(): void
    {
        $tasks=$this->experimentsService->getExpNumberTasks(1, 1);
        $this->assertIsArray($tasks);
    }

    public function test_getTasksGrouped(): void
    {
        $tasks=$this->experimentsService->getTasksGrouped(1, []);
        $this->assertIsArray($tasks);
    }
    public function test_getTasksGrouped_with_title_filter(): void
    {
        $tasks=$this->experimentsService->getTasksGrouped(1, ['title'=>'CM']);      
        $this->assertTrue($tasks[0]['title']=='CM');
    }

    public function test_getTasksGrouped_with_status_1_filter(): void
    {
        $tasks=$this->experimentsService->getTasksGrouped(1, ['status'=>1]);

        $statuses=array_map(fn($t)=>$t['status'],$tasks);
        $statuses=array_unique($statuses);        
        $this->assertTrue($statuses[0]==1);
    }
    public function test_getTasksGrouped_with_status_2_filter(): void
    {
        $tasks=$this->experimentsService->getTasksGrouped(1, ['status'=>2]);

        $statuses=array_map(fn($t)=>$t['status'],$tasks);
        $statuses=array_unique($statuses);
        $this->assertTrue($statuses[0]==2);
    }
  
    public function test_getTasksGrouped_with_status_4_filter(): void
    {
        $tasks=$this->experimentsService->getTasksGrouped(1, ['status'=>4]);

        $statuses=array_map(fn($t)=>$t['status'],$tasks);
        $statuses=array_unique($statuses);
        $this->assertTrue($statuses[0]==4);
    }
    public function test_getTasksGrouped_with_status_5_filter(): void
    {
        $tasks=$this->experimentsService->getTasksGrouped(1, ['status'=>5]);

        $statuses=array_map(fn($t)=>$t['status'],$tasks);
        $statuses=array_unique($statuses);
        $this->assertTrue($statuses[0]==5);
    }
    public function test_getTasksGrouped_with_status_6_filter(): void
    {
        $tasks=$this->experimentsService->getTasksGrouped(1, ['status'=>6]);

        $statuses=array_map(fn($t)=>$t['status'],$tasks);
        $statuses=array_unique($statuses);
        $this->assertTrue($statuses[0]==6);
    }

    public function test_insert():void
    {
        $new_exp_number=$this->experimentsService->nextExpNumber(1);
        $task=$this->experimentsService->insert(1,[
            'exp_number'=>$new_exp_number,
            'title'=>'Test Experiment',
            'description'=>'This is a test experiment',
            'status'=>0,
            'source'=>'unit_test',            
            'datetime' => now(),            
        ]);        
        $this->assertNotNull($task);
        $this->assertEquals('Test Experiment',$task->title);
    }

    public function test_update():void
    {
        $taskTest= $this->experimentsService->getTaskByName(1, 'Test Experiment')->toArray();
        $task=$this->experimentsService->update(1,[
            'id'=>$taskTest['id'],          
            'title'=>'Updated Experiment',   
            'status'=>1
        ]);     
        $this->assertEquals('Updated Experiment',$task->title);        
    }
    public function test_delete():void
    {
        $taskTest= $this->experimentsService->getTaskByName(1, 'Updated Experiment')->toArray();
        $this->experimentsService->delete(1, $taskTest['id']);
        $task= $this->experimentsService->getTask(1, $taskTest['id']);
        $this->assertNull($task);        
    }
}
