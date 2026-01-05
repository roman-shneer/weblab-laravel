<?php

namespace App\Listeners;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage; 

use App\Events\imageChanged;
use App\Domain\Image\ImageService;

class ImageSave
{
    /**
     * Create the event listener.
     */
    public function __construct(protected ImageService $ImageService)
    {    
    }

    /**
     * Handle the event.
     */
    public function handle(imageChanged $event): void
    {        
        if($event->fileName!=null && $event->imageContent!=null){
            $this->ImageService->saveData($event->fileName, $event->imageContent);  
        }
        if($event->imageToDelete!=null && $event->imageToDelete!=$event->fileName){
            $this->ImageService->delete($event->imageToDelete);
        }      
    }
    
}
