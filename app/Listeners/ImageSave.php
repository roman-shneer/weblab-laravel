<?php

namespace App\Listeners;

use App\Domain\Image\ImageService;
use App\Events\imageChanged;

class ImageSave
{
    public function __construct(protected ImageService $ImageService) {}

    public function handle(imageChanged $event): void
    {
        if ($event->fileName != null && $event->imageContent != null) {
            $this->ImageService->saveData($event->fileName, $event->imageContent);
        }
        if ($event->imageToDelete != null && $event->imageToDelete != $event->fileName) {
            $this->ImageService->delete($event->imageToDelete);
        }
    }
}
