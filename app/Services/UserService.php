<?php

namespace App\Services;
use App\Models\User;
use App\Models\RoleUser;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use App\Services\ImageService;
use MongoDB\BSON\ObjectId;
final class UserService
{
    private $quotaKey="user_quota";
    private $defaultQuota = 10;
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected Setting $Setting,
        protected ImageService $ImageService
    )
    {
        
    }

    public function getAll()
    {
        $users = User::with('settings', 'role_user.roles')->select()->get();
        #dd($users->toArray());
        #foreach($users as $user){
        #    $user->getRoleNames();
        #}
        
        return $users;
    }

    
    public function updateRole($uid, $admin){
        $user=User::where('id', $uid)->first();
        if($admin){
            $user->roles()->attach(2);
        }else{
            $user->removeRole('admin');
        }
        

    }

    public function updateQuota($uid, $quota){
        $uQuota=$this->Setting::select()->where('user_id',$uid)->where('setting_key', $this->quotaKey)->first();
        if($uQuota!=null){
            $uQuota->setting_value=$quota;
            $uQuota->save();
            return $uQuota;
        }
        
        return $this->Setting::create([
            'setting_key'=> $this->quotaKey,
            'setting_value'=>$quota,
            'user_id'=>$uid
        ]);

        
    }

    private function getUserQuota($uid): int
    {
        $record = $this->Setting::select('setting_value')->where('user_id', $uid)->where('setting_key', $this->quotaKey)->first();
        if ($record == null) {
            $this->updateQuota($uid, $this->defaultQuota);
            return $this->defaultQuota;
        }
        $uQuota = $this->Setting::select('setting_value')->where('user_id', $uid)->where('setting_key', $this->quotaKey)->first()->toArray();
        return (int) $uQuota['setting_value'] ?? 0;
    }

    public function getCurrectUser($user)
    {
        $user['quota'] = $this->getUserQuota($user['id']);
        $discUsage = $this->ImageService->assignDiscUsage($user['id']);
        $user['used'] = $discUsage['size'];
        return $user;
    }

    static function getRole(): string
    {
        $roles = RoleUser::with('roles')->where('user_id', operator: new ObjectId(Auth::id()))->get()->toArray(); // Adjust based on your DB structure
        #dd($roles);
        return $roles[0]['roles']['name'] ?? 'Default role';
    }

}
?>