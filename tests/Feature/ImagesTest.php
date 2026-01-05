<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Domain\Image\ImageService;
use App\Domain\Image\Infrastructure\ImageRepository;
class ImagesTest extends TestCase
{
    protected ImageService $ImageService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->ImageService = new ImageService(new ImageRepository);
    }

    /**
     * A basic feature test example.
     */
  
    public function test_deployRemoveImage(): void
    {
        $imageData = file_get_contents('tests/Feature/image_raw.txt');
        $imagePath=$this->ImageService->deployRemoveImage(1,$imageData,null);
        echo "Generated image path: ".$imagePath.PHP_EOL;

        $fileExists = file_exists(storage_path('app/public/images/' . $imagePath));
        $imagePath2 = $this->ImageService->deployRemoveImage(1, null, $imagePath);
        $fileDeleted = $imagePath2 == null;

        $this->assertTrue($fileExists && $fileDeleted);



    }
}