<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Events\ImageChanged;
use App\Services\ImageService;
use App\Services\PrintsService;

class PrintsController extends Controller
{
     public function __construct(
        protected ImageService $ImageService,
        protected PrintsService $PrintsService
    ) {}



    public function getQuota(Request $request){
        $user=Auth::user()->with('settings')->first()->toArray();
        $user['quota']=(int)(array_filter($user['settings'], fn($s)=>$s['setting_key']=='user_quota')[0]['setting_value'] ?? 0);
        $discUsage=$this->ImageService->assignDiscUsage($user['id']);
        $size= number_format($discUsage['size']/(1024*1024),2);
        return json_encode([
            'used' => $size,
            'quota'=>$user['quota']
        ]);
    }

    public function save(Request $request){
      
        $all = $request->all();
        
        $user=Auth::user()->with('settings')->first()->toArray();
        $user['quota']=(int)(array_filter($user['settings'], fn($s)=>$s['setting_key']=='user_quota')[0]['setting_value'] ?? 0);
        
        unset($user['settings']);

        $uid=$user['id'];
        #$discUsage=$this->ImageService->assignDiscUsage($uid);
        #$size=$discUsage['size']/(1024*1024);


        if($all['photo']!=null){
            $imageToDelete=null;

            if($this->ImageService->isBase64Data($all['photo'])){
                if($all['id']){
                     $item = $this->PrintsService->getUserPrint($uid, $all['id'])->toArray();
                    $imageToDelete=$item['photo'];
                }

            }

            if($this->ImageService->checkUserFreeSize($user)){
                $all['photo']=$this->ImageService->deployRemoveImage($uid, $all['photo'],$imageToDelete);
            }else{
                return json_encode([
                    'error' => 'Disc quota reached',
                ]);
            }
            
        }
        if($all['id']>0){
            $this->PrintsService->update($uid, $all);
        }else{
            $this->PrintsService->insert($uid, $all);
        }            
        return json_encode([
            'result' => 'ok',
        ]);
        
    }    

    public function delete(Request $request){
        $uid = $this->uid();    
        $all = $request->all();
        if($uid>0){
            $item=$this->PrintsService->getUserPrint($uid, $all['id']);
            $itemArray=$item->toArray();
            if($itemArray['photo']!=null){                
                event(new ImageChanged(null,null,$itemArray['photo']));
            }

            $item->delete();
        }        
    }

    public function getAll(Request $request){
        $uid = $this->uid();        
        $prints=$this->PrintsService->getUserPrints($uid);
        $prints=$prints->map(function($item){
            if($item->photo!=null){                
                $item->photo=asset('storage/images/'.$item->photo);
            }
            return $item;
        });
        return json_encode($prints);
    }

    public function import(Request $request){
        $uid = $this->uid();        
        $all = $request->all();
        
        if($uid>0){
            
            $input=[];
            foreach($all['items'] as $item){
              
                $input[$item['id']]=$item;
            }
            
            $prints=$this->PrintsService->getUserPrints($uid);
            foreach($prints as $print){
                $printArray[$print['id']]=$print;
            }
            foreach(array_keys($input) as $id){
                if(isset($printArray[$id])){
                    $inputMTime=strtotime($input[$id]['date']);
                    $printMTime=strtotime($printArray[$id]['date']);
                    if($inputMTime<$taskMTime){
                        //skip
                        continue;
                    }elseif($inputMTime>$printMTime){
                    //update
                    $input[$id]['photo']=$this->ImageService->deployRemoveImage($uid, $input[$id]['photo'], null);
                     $this->PrintsService->update($uid, $input[$id]);
                    }
                }else{
                //insert
                $input[$id]['photo']=$this->ImageService->deployRemoveImage($uid, $input[$id]['photo'], null);
                $this->PrintsService->insert($uid, $input[$id]);
                }
            }

            /*

            $connections=[];
            $parents=[];
            foreach($all['items'] as $item){
                $oldId=$item['id'];
                unset($item['id']);
                if($item['photo']!=null){
                    $item['photo']=$this->ImageService->deployRemoveImage($uid, $item['photo'], null);
                }
                
                $newPrint=$this->PrintsService->insert($uid, $item);
                $connections[$oldId]=$newPrint->id;
                $parents[]=$item['parents'];
            }

            //update parent ids
            $parents=array_unique($parents);
            foreach($parents as $parentId){
                if($parentId!=null && isset($connections[$parentId])){
                    $this->PrintsService->updateParentId($uid, $parentId, $connections[$parentId]);
                }
            }*/
        }        
    }

    public function deleteAll(Request $request){
        $uid = $this->uid();        
        $all = $request->all();
        if($uid>0){
            $prints=$this->PrintsService->getUserPrints($uid);
            foreach($prints as $item){               
                $item->delete();
            }            

            $excessImages=$this->ImageService->getUserImages($uid,true);
            foreach($excessImages  as $file){                
                $this->ImageService->delete($file);
            }
             return json_encode(['result'=>'ok']);
        }        
    }
}