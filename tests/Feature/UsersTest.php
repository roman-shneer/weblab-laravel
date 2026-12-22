<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Domain\User\UserService;
use App\Domain\User\Infrastructure\UserRepository;
use App\Domain\Image\Infrastructure\ImageRepository;
use App\Models\Setting;
use App\Domain\Image\ImageService;

use App\Models\User;
class UsersTest extends TestCase
{
    private UserService $userService;
    private array $user;
    protected function setUp(): void
    {
        parent::setUp();
        $this->userService = new UserService(new Setting, new ImageService(new ImageRepository), new UserRepository);
        $this->user=User::where('email', 'test1@gmail.com')->first()->toArray();
    }
    /**
     * A basic feature test example.
     */
    public function test_users_getAll(): void
    {

        $users=$this->userService->getAll();        
        $this->assertNotEmpty($users);
    }

    public function test_getCurrectUser(): void{


        $userData = $this->userService->getCurrectUser($this->user['id']);
        $this->assertGreaterThan(0, $userData['quota']);
        
    }

    public function test_updateRole(): void
    {
        
        $this->userService->updateRole($this->user['id'], true);
        $users = $this->userService->getAll();
        $users=array_filter($users, function($user){
            return $user['id'] == $this->user['id'];
        });
        sort($users);
        
        $this->assertEquals('admin', $users[0]['role']);
        $this->userService->updateRole($this->user['id'], admin: false);
        $users = $this->userService->getAll();
        $users = array_filter($users, function ($user) {
            return $user['id'] === $this->user['id'];
        });
        sort($users);
        $this->assertEquals('Default role', $users[0]['role']);
        
    }

    public function test_updateQuota(): void
    {
        $u = $this->userService->getCurrectUser($this->user['id']);
        $oldQuota = $u['quota'];
        $newQuota=$oldQuota+10;
        $this->userService->updateQuota($this->user['id'], $newQuota);
        $u = $this->userService->getCurrectUser($this->user['id']);
        
        $this->assertEquals($u['quota'], $newQuota);
        $this->userService->updateQuota($this->user['id'], $oldQuota);
    }
}
