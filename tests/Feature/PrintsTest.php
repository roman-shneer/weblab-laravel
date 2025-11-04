<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Services\PrintsService;

class PrintsTest extends TestCase
{
    protected PrintsService $printsService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->printsService = new PrintsService();
    }


    public function test_insert(): void
    {
        $print = $this->printsService->insert(1, [
            'title' => 'Test Print',
            'description' => 'This is a test print content.',
            'date' => now(),
            'photo' => 'test_photo.jpg',
            'parents' => 'parent1,parent2',
            'task_id' => 0,            
        ]);
        $this->assertNotNull($print);
        $this->assertEquals('Test Print', $print->title);
    }

     public function test_update(): void
    {
        $printToChange=$this->printsService->getUserPrintByName(1,'Test Print')->toArray();
        $print = $this->printsService->update(1, [  
            'id' => $printToChange['id'],
            'title' => 'Test Print Updated',
            'description' => 'This is a test print content.',
            'date' => now(),
            'photo' => 'test_photo.jpg',
            'parents' => 'parent1,parent2',
            'task_id' => 0,            
        ]);
        $this->assertNotNull($print);
        $this->assertEquals('Test Print Updated', $print->title);
    }


    /**
     * A basic feature test example.
     */
    public function test_getUserPrints(): void
    {
        $prints = $this->printsService->getUserPrints(1)->toArray();

        $this->assertIsArray($prints);
    }

    public function test_delete(): void
    {
        $printToDelete=$this->printsService->getUserPrintByName(1,'Test Print Updated')->toArray();
        $this->printsService->delete(1, $printToDelete['id']);
        $prints = $this->printsService->getUserPrints(1)->toArray();
        $found = false;
        foreach($prints as $print){
            if($print['id']==$printToDelete['id']){
                $found = true;
            }
        }
        $this->assertFalse($found);
    }   
}
