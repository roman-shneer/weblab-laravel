<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Services\Images;
class ImagesTest extends TestCase
{
    protected Images $imagesService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->imagesService = new Images();
    }

    /**
     * A basic feature test example.
     */
    public function test_deployRemoveImage(): void
    {
        $imageData = file_get_contents('tests/Feature/image_raw.txt');
        $imagePath=$this->imagesService->deployRemoveImage(1,$imageData,null);
        echo "Generated image path: ".$imagePath.PHP_EOL;
       
        $this->assertNotNull($imagePath);
        $this->assertTrue(file_exists(storage_path('app/public/images/'.$imagePath)));       

        
        $imagePath2=$this->imagesService->deployRemoveImage(1,null,$imagePath);
        $this->assertNull($imagePath2);
    }
}