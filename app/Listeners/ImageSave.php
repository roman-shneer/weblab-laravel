<?php

namespace App\Listeners;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage; 

use App\Events\imageChanged;
use App\Services\Images;

class ImageSave
{
    /**
     * Create the event listener.
     */
    public function __construct(protected Images $Images)
    {    
    }

    /**
     * Handle the event.
     */
    public function handle(imageChanged $event): void
    {        
        if($event->fileName!=null && $event->imageContent!=null){
            $this->Images->saveData($event->fileName, $event->imageContent);  
        }
        if($event->imageToDelete!=null && $event->imageToDelete!=$event->fileName){
            $this->Images->delete($event->imageToDelete);
        }      
    }
    
}
