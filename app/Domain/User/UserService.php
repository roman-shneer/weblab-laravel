<?php
namespace App\Domain\User;
#use App\Models\User;
use App\Models\RoleUser;
#use App\Models\Role;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use App\Domain\Image\ImageService;
use App\Domain\User\Infrastructure\UserRepository;
#use MongoDB\BSON\ObjectId;
final class UserService
{
    private $quotaKey = "user_quota";
    private $defaultQuota = 10;

    private static $defaultRole = 'Default role';
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected Setting $Setting,
        protected ImageService $ImageService,
        protected UserRepository $userRepository
    ) {

    }

    public function getAll()
    {
        $users = $this->userRepository->getUsersWithRolesAndQuota();
        
        $users = array_map(function ($user) {
            $setting = [];
            foreach ($user['settings'] as $s) {
                $setting[$s['setting_key']] = (int) $s['setting_value'];
            }
            $user['role'] = $user['role_user'][0]['roles']['name'] ?? 'Default role';
            unset($user['role_user']);
            $user['settings'] = $setting;
            return $user;
        }, $users);
        return $users;
    }

    

    public function updateRole($uid, $admin)
    {    
        $roleId=$this->userRepository->getRoleIdByName('admin');
        #$user = User::where('id', new ObjectId($uid))->first();
       
        if ($admin) {
            $this->userRepository->roleCreate($uid, $roleId);                      
        } else {
            $this->userRepository->roleDelete($uid, $roleId);           
        }
    }

    public function updateQuota($uid, $quota)
    {
        return $this->userRepository->settingSave($this->quotaKey, $uid, $quota);
        /*
        $uQuota = $this->Setting::select()->where('user_id', $uid)->where('setting_key', $this->quotaKey)->first();
        if ($uQuota != null) {
            $uQuota->setting_value = $quota;
            $uQuota->save();
            return $uQuota;
        }

        return $this->Setting::create([
            'setting_key' => $this->quotaKey,
            'setting_value' => $quota,
            'user_id' => $uid
        ]);
*/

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

    public function getCurrectUser($uid)
    {
        return [
            'quota' => $this->getUserQuota($uid),
            'used' => $this->ImageService->assignDiscUsage($uid)['size']
        ];
    }

    static function getRole(): string
    {
        $ur = $roles = RoleUser::with('roles')->where('user_id', operator: Auth::id())->first();

        if ($ur == null) {
            return self::$defaultRole;
        }
        $roles = $ur->toArray(); // Adjust based on your DB structure

        return $roles['roles']['name'] ?? self::$defaultRole;
    }

}
?>