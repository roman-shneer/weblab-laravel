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
}