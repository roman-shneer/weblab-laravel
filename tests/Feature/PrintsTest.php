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
    private $print;
    private $uid = 1000000;
    private $title1 = 'Test Print';
    private $title2 = 'Test Print Updated';
    protected function setUp(): void
    {
        parent::setUp();
        $this->printsService = new ImprintService(new ImprintRepository);

        $this->print = $this->printsService->save($this->uid, [
            "id" => 0,
            'title' => $this->title1,
            'description' => 'This is a test print content.',
            'date' => now(),
            'photo' => 'test_photo.jpg',
            'parents' => 'parent1,parent2',
            'task_id' => 0,
        ]);
    }


    public function test_insert_update(): void
    {

        $print = $this->print;

        $this->assertNotNull($print);
        $this->assertEquals($this->title1, $print->getTitle());
    }

    public function test_update(): void
    {
        $print = $this->print;
        $title2 = 'Test Print Updated';
        $print = $this->printsService->save($this->uid, [
            'id' => $print->getId(),
            'title' => $this->title2,
            'description' => 'This is a test print content.',
            'date' => now(),
            'photo' => 'test_photo.jpg',
            'parents' => 'parent1,parent2',
            'task_id' => 0,            
        ]);
        $this->assertNotNull($print);
        $this->assertEquals($title2, $print->getTitle());
    }

    public function test_user_prints()
    {
        $print = $this->print;
        $prints = $this->printsService->getUserPrints($this->uid);

        $this->assertIsArray($prints);
    }
    public function test_delete()
    {
        $print = $this->print;
        $this->printsService->delete($print);
        $prints = $this->printsService->getUserPrints(uid: $this->uid);
        $found = false;
        foreach ($prints as $p) {
            if ($p->getId() == $print->getId()) {
                $found = true;
            }
        }
        $this->assertFalse($found);
    }   
}
