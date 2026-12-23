<?php

namespace Tests\Feature;

use App\Domain\Image\ImageService;
use App\Domain\Image\Infrastructure\ImageRepository;
use App\Domain\User\Infrastructure\UserRepository;
use App\Domain\User\UserService;
use App\Models\Setting;
use App\Models\User;
use App\Models\Role;
use Tests\TestCase;

class UsersTest extends TestCase
{
    private UserService $userService;
  
    private array $user;


    protected function setUp(): void
    {
        parent::setUp();
       
        $this->userService = new UserService(new Setting, new ImageService(new ImageRepository), new UserRepository);

        $role = Role::where('name', 'admin')->first();
        if($role==null){
            $roleModel=new Role;
            $role=$roleModel->create(['name'=>'admin']);
        }


        $this->user = User::where('email', 'test1@gmail.com')->first()->toArray();
         if ($this->user == null) {
            $userModel = new User;
            $this->user = $userModel->create([
                'name' => 'Test1',
                'email' => 'test1@gmail.com',
                'password' => bcrypt('123'),
            ])->toArray();

        }
    }

    public function test_users_get_all(): void
    {

        $users = $this->userService->getAll();
        $this->assertNotEmpty($users);
    }

    public function test_get_currect_user(): void
    {

        $userData = $this->userService->getCurrectUser($this->user['id']);
        $this->assertGreaterThan(0, $userData['quota']);

    }

    public function test_update_role(): void
    {

        $this->userService->updateRole($this->user['id'], true);
        $users = $this->userService->getAll();
        $users = array_filter($users, function ($user) {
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

    public function test_update_quota(): void
    {
        $u = $this->userService->getCurrectUser($this->user['id']);
        $oldQuota = $u['quota'];
        $newQuota = $oldQuota + 10;
        $this->userService->updateQuota($this->user['id'], $newQuota);
        $u = $this->userService->getCurrectUser($this->user['id']);

        $this->assertEquals($u['quota'], $newQuota);
        $this->userService->updateQuota($this->user['id'], $oldQuota);
    }
}
