<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Events\ImageChanged;
use App\Models\Prints;
use App\Services\Images;

class PrintsController extends Controller
{
     public function __construct(
        protected Images $Images,
    ) {}

    public function save(Request $request){
        $uid = $this->uid();
        $all = $request->all();
      
        if($uid>0){
            if($all['photo']!=null){
                $imageToDelete=null;
                if($all['id'] && $this->Images->isBase64Data($all['photo'])){
                    $item = Prints::factory()->getOne($uid, $all['id'])->toArray();
                    $imageToDelete=$item['photo'];
                
                }
                $all['photo']=$this->Images->deployRemoveImage($uid, $all['photo'],$imageToDelete);                
            }
            
            Prints::factory()->save($uid, $all);
            return json_encode([
                'result' => 'ok',
            ]);
        }

    }    

    public function delete(Request $request){
        $uid = $this->uid();    
        $all = $request->all();
        if($uid>0){
            $item=Prints::factory()->getOne($uid, $all['id']);
            $itemArray=$item->toArray();
            if($itemArray['photo']!=null){                
                event(new ImageChanged(null,null,$itemArray['photo']));
            }

            $item->delete();
        }        
    }

    public function getAll(Request $request){
        $uid = $this->uid();        
        $prints=Prints::factory()->get_prints($uid);
        $prints=$prints->map(function($item){
            if($item->photo!=null){                
                $item->photo=asset('storage/images/'.$item->photo);
            }
            return $item;
        });
        return json_encode($prints);
    }
}