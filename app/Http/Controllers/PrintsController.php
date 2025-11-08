<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Events\ImageChanged;
use App\Services\Images;
use App\Services\PrintsService;

class PrintsController extends Controller
{
     public function __construct(
        protected Images $Images,
        protected PrintsService $PrintsService
    ) {}

    public function save(Request $request){
        $uid = $this->uid();
        $all = $request->all();
      
        if($uid>0){
            if($all['photo']!=null){
                $imageToDelete=null;
                if($all['id'] && $this->Images->isBase64Data($all['photo'])){
                    $item = $this->PrintsService->getUserPrint($uid, $all['id'])->toArray();
                    $imageToDelete=$item['photo'];
                
                }
                $all['photo']=$this->Images->deployRemoveImage($uid, $all['photo'],$imageToDelete);                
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
           # $data=json_decode($all['items'], true);

            $connections=[];
            $parents=[];
            foreach($all['items'] as $item){
                $oldId=$item['id'];
                unset($item['id']);
                if($item['photo']!=null){
                    $item['photo']=$this->Images->deployRemoveImage($uid, $item['photo'], null);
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
            }
        }        
    }

    public function deleteAll(Request $request){
        $uid = $this->uid();        
        $all = $request->all();
        if($uid>0){
            $prints=$this->PrintsService->getUserPrints($uid);
            foreach($prints as $item){
                if($item->photo!=null){                
                    event(new ImageChanged(null,null,$item->photo));
                }
                $item->delete();
            }            
        }        
    }
}