<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Services\ImageService;
class ImagesTest extends TestCase
{
    protected ImageService $ImageService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->ImageService = new ImageService();
    }

    /**
     * A basic feature test example.
     */
    /*
    public function test_deployRemoveImage(): void
    {
        $imageData = file_get_contents('tests/Feature/image_raw.txt');
        $imagePath=$this->ImageService->deployRemoveImage(1,$imageData,null);
        echo "Generated image path: ".$imagePath.PHP_EOL;
       
        $this->assertNotNull($imagePath);
        $this->assertTrue(file_exists(storage_path('app/public/images/'.$imagePath)));       

        
        $imagePath2=$this->ImageService->deployRemoveImage(1,null,$imagePath);
        $this->assertNull($imagePath2);
    }*/
}