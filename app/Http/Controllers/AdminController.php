<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\UserService;
use App\Services\ImageService;
use App\Services\PrintsService;
class AdminController extends Controller
{    
    public function __construct(
        protected UserService $UserService,
        protected ImageService $ImageService,
        protected PrintsService $PrintsService
    ) {}

    public function getUsers(Request $request){      
        $users=$this->UserService->getAll()->toArray();               
        
        #$this->ImageService->assignDiscUsage($users);
    
        $users=array_map(fn($u)=>[
                'id'=>$u['id'],
                'email'=>$u['email'],
                'name'=>$u['name'],
                'created_at'=>$u['created_at'],
                'updated_at'=>$u['updated_at'],
                'images'=>$this->ImageService->assignDiscUsage($u['id']),
                'roles'=>array_map(fn($r)=>$r['name'],$u['roles']),
                'quota'=>(int)(array_filter($u['settings'], fn($s)=>$s['setting_key']=='user_quota')[0]['setting_value']??0)
            ]
        ,$users);
        return json_encode([
            'users'=>$users     
        ]);
    }

    public function saveUser(Request $request){
        $input=$request->all();


        $this->UserService->updateRole($input['id'], $input['admin']);
        $this->UserService->updateQuota($input['id'], $input['quota']);
        return json_encode([
            'result'=>'ok'     
        ]);
    }


    public function showUserImages(Request $request){
        $userId=$request->post('id');
        $prints=$this->PrintsService->getUserPrints($userId)->toArray();
        $printsImages=array_map(fn($p)=>$p['photo'],$prints);

        $discImages=$this->ImageService->getUserImages($userId, true);
        $unregistered=array_diff($discImages, $printsImages);
        return json_encode([
            'images'=>array_map(fn($image)=>asset('storage/images/'.$image), $unregistered)
        ]);
    }

    public function deleteUserImage(Request $request){
        $userId=$request->post('userId');
        $image=$request->post('image');
        $imageName=$this->ImageService->imageUrlToName($image);
        $this->ImageService->delete($imageName);
        return json_encode([
            'result'=>'ok'
        ]);
    }


}
