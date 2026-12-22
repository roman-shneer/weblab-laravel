<?php
namespace App\Domain\User\Infrastructure;
use App\Domain\User\UserRepositoryInterface;
use App\Models\User;
use App\Models\Role;
use App\Models\RoleUser;
use App\Models\Setting;

class UserRepository implements UserRepositoryInterface
{
    public function getUsersWithRolesAndQuota():array{
        return User::with('role_user.roles', 'settings')->get()->toArray();    
    }

    public function getRoleIdByName(string $roleName): string
    {
        return Role::where('name', $roleName)->first()->id;        
    }

    public function roleCreate(string $uid, string $roleId){
        RoleUser::create(attributes: [
            'user_id' => $uid,
            'role_id' => $roleId
        ]);
    }
    

    public function roleDelete(string $uid, string $roleId)
    {
        RoleUser::where('user_id', $uid)
            ->where('role_id', $roleId)
            ->delete();
    }

    public function settingSave(string $key, string $uid, string $value):array    
    {        
        return Setting::updateOrCreate(
            ['setting_key' => $key, 'user_id'=>$uid], // Finds an existing task by ID
            ['setting_value'=>$value]
        )->toArray();
    }
}