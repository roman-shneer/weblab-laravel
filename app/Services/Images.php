<?php

namespace App\Services;
use Illuminate\Support\Facades\Storage; 
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use App\Events\ImageChanged;

class Images
{
    /**
     * Create a new class instance.
     */
    static $name='Images Service';

    public function __construct()
    {
        //
    }


    public static function delete(string $imagePath){
        Log::info(self::$name.__FUNCTION__,['imagePath'=>$imagePath]);
        Storage::disk('public')->delete("images/".$imagePath);
    }

    /* save image data to image path */
    public static function saveData(string $imagePath, string $imageData){
        Log::info(self::$name.__FUNCTION__,['imagePath'=>$imagePath]);
        Storage::disk('public')->put("images/".$imagePath, self::prepareImageData($imageData));
    }

    private static function prepareImageData($imageData):string{
        $ext=explode(';', $imageData)[0];
        $imageData = str_replace($ext.';base64,', '', $imageData); // adjust if other formats are used
        $imageData = str_replace(' ', '+', $imageData);
        return base64_decode($imageData);     
    }

    public static function isBase64Data($imageData){
        $approved=['data:image/jpeg;base64','data:image/jpg;base64','data:image/png;base64'];
        $firstPart=explode(',',$imageData)[0];
        return in_array($firstPart,$approved);
    }

    public function deployRemoveImage(int|null $uid, string|null $imageData, string|null $imageToDelete){
        Log::info(self::$name.__FUNCTION__,['imageToDelete'=>$imageToDelete]);        
        if(!$this->isBase64Data($imageData)){
            //its filename
            $imageURLStarts = env('APP_URL')."storage/images/".$uid."/";
            if(substr($imageData,0,strlen($imageURLStarts)) == $imageURLStarts ){
                return $this->imageUrlToName($imageData);
            }else{
                return null;
            }                        
        }        

        $fileName= `images/`.$this->generateImageName($uid, $imageData);
        File::makeDirectory(storage_path('app/public/images/' . $uid), 0777, true, true);
        event(new ImageChanged($fileName, $imageData, $imageToDelete));
        return $fileName;

    }

    private static function generateImageName(int $uid, string $imageData ){
        $ext=explode(';', $imageData)[0];
        $ext=explode(':', $ext)[1];
        $ext=explode('/', $ext)[1];
        return $uid . "/" . uniqid() . '.'  . $ext;
    }

    private function imageUrlToName($image){
        // Parse the URL to get the path
        $url=$image;
        $parsedUrl = parse_url($url);
        $path = str_replace('/storage/images/', '', $parsedUrl['path']);
        return ltrim($path, '/'); // Remove leading slash, if any       
    }
    

}
