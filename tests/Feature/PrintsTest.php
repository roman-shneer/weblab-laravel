<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Domain\Imprint\ImprintService;
use App\Domain\Imprint\Infrastructure\ImprintRepository;
class PrintsTest extends TestCase
{
    protected ImprintService $printsService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->printsService = new ImprintService(new ImprintRepository);
    }


    public function test_insert_update(): void
    {
        $uid = 1000000;
        $title1 = 'Test Print';
        $print = $this->printsService->save($uid, [
            "id" => 0,
            'title' => $title1,
            'description' => 'This is a test print content.',
            'date' => now(),
            'photo' => 'test_photo.jpg',
            'parents' => 'parent1,parent2',
            'task_id' => 0,
        ]);
       

        $this->assertNotNull($print);
        $this->assertEquals($title1, $print->getTitle());


        $title2 = 'Test Print Updated';
        $print = $this->printsService->save($uid, [
            'id' => $print->getId(),
            'title' => $title2,
            'description' => 'This is a test print content.',
            'date' => now(),
            'photo' => 'test_photo.jpg',
            'parents' => 'parent1,parent2',
            'task_id' => 0,            
        ]);
        $this->assertNotNull($print);
        $this->assertEquals($title2, $print->getTitle());

        $prints = $this->printsService->getUserPrints($uid);

        $this->assertIsArray($prints);
        $this->printsService->delete($print);
        $prints = $this->printsService->getUserPrints(uid: $uid);
        $found = false;
        foreach ($prints as $p) {
            if ($p->getId() == $print->getId()) {
                $found = true;
            }
        }
        $this->assertFalse($found);
    }   
}
