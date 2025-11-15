<?php

namespace App\Services;
use App\Models\User;
use App\Models\Setting;
final class UserService
{
    private $quotaKey="user_quota";
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected Setting $Setting
    )
    {
        
    }

    public function getAll(){
        $users=User::with('settings')->select()->get();
        foreach($users as $user){            
            $user->getRoleNames();            
           # print_r(get_class_methods($user));
            #die();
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

}
?>