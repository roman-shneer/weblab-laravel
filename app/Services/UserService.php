<?php

namespace App\Services;
use App\Models\User;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use App\Services\ImageService;
final class UserService
{
    private $quotaKey="user_quota";
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected Setting $Setting,
        protected ImageService $ImageService
    )
    {
        
    }

    public function getAll(){
        $users=User::with('settings')->select()->get();
        foreach($users as $user){
            $user->getRoleNames();
        }
        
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
        $uQuota = $this->Setting::select('setting_value')->where('user_id', $uid)->where('setting_key', $this->quotaKey)->first()->toArray();
        return (int) $uQuota['setting_value'] ?? 0;
    }

    public function getCurrectUser($user)
    {
        //$user = Auth::user()->with(relations: 'settings')->where('id', Auth::id())->first()->toArray();

        $user['quota'] = $this->getUserQuota($user['id']);
        #$user['quota'] = (int) (array_filter($user['settings'], fn($s) => $s['setting_key'] == 'user_quota')[0]['setting_value'] ?? 0);
        $discUsage = $this->ImageService->assignDiscUsage($user['id']);
        $user['used'] = $discUsage['size'];
        return $user;
        #$size = number_format($discUsage['size'] / (1024 * 1024), 2);
    }

    static function getRole(): string
    {
        $user = Auth::user()->with(relations: 'role_user.role')->where('id', Auth::id())->first()->toArray();
        $roleName = $user['role_user']['role']['name'] ?? 'Default Role';
        return $roleName;
    }

}
?>