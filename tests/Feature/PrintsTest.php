<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Domain\Imprint\ImprintService;
use App\Domain\Imprint\Infrastructure\ImprintRepository;
use App\Models\User;
class PrintsTest extends TestCase
{
    protected ImprintService $printsService;
    private $print;
    private $uid = 0;
    private $title1 = 'Test Print';
    private $title2 = 'Test Print Updated';

    private $userModel;
    protected function setUp(): void
    {
        parent::setUp();
        $this->printsService = new ImprintService(new ImprintRepository);
        $this->userModel = new User;
        $user1 = User::where('email', "test1@gmail.com")->first();
        $this->uid = $user1->id;

        $this->print = $this->printsService->save($this->uid, [
            "id" => 0,
            'title' => $this->title1,
            'description' => 'This is a test print content.',
            'date' => now(),
            'photo' => 'test_photo.jpg',
            'parents' => 'parent1,parent2',
            'task_id' => 0,
            'exp_number' => 1
        ]);
    }


    public function test_insert_update(): void
    {

        $print = $this->print;

        #$this->assertNotNull($print);
        $this->assertEquals($this->title1, $print->getTitle());
    }

    public function test_update(): void
    {
        $print = $this->print;
      
        $print = $this->printsService->save($this->uid, [
            'id' => $print->getId(),
            'title' => $this->title2,
            'description' => 'This is a test print content.',
            'date' => now(),
            'photo' => 'test_photo.jpg',
            'parents' => 'parent1,parent2',
            'task_id' => 0,
            'exp_number' => 1
        ]);
        #$this->assertNotNull($print);
        $this->assertEquals($this->title2, $print->getTitle());
    }

    public function test_user_prints()
    {
      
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

        $print = $this->printsService->save($user1->id, [
            'id' => 0,
            'title' => $this->title1,
            'description' => 'This is a test print content.',
            'date' => now(),
            'photo' => 'test_photo.jpg',
            'parents' => 'parent1,parent2',
            'task_id' => 0,
            'exp_number' => 1
        ]);

        $prints = $this->printsService->getUserPrints(uid: $user2->id);
       
        $this->assertCount(0, $prints);
        $this->printsService->delete($print);
        #$user1->delete();
        #$user2->delete();

    }
}
