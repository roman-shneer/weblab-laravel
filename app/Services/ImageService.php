<?php

namespace App\Services;
use Illuminate\Support\Facades\Storage; 
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use App\Events\ImageChanged;

final class ImageService
{
    /**
     * Create a new class instance.
     */
    private $name='Images Service';

    public function __construct()
    {
        //
    }


    public function getImageData(string $imagePath): string
    {
        return Storage::disk('public')->get("images/" . $imagePath);
    }


    public function delete(string $imagePath){
        Log::info($this->name.__FUNCTION__,['imagePath'=>$imagePath]);
        Storage::disk('public')->delete("images/".$imagePath);
    }

    /* save image data to image path */
    public function saveData(string $imagePath, string $imageData){
        Log::info($this->name.__FUNCTION__,['imagePath'=>$imagePath]);
        Storage::disk('public')->put("images/".$imagePath, $this->prepareImageData($imageData));
    }

    private function prepareImageData($imageData):string{
        $ext=explode(';', $imageData)[0];
        $imageData = str_replace($ext.';base64,', '', $imageData); // adjust if other formats are used
        $imageData = str_replace(' ', '+', $imageData);
        return base64_decode($imageData);     
    }

    public function isBase64Data($imageData){
        $approved=['data:image/jpeg;base64','data:image/jpg;base64','data:image/png;base64'];
        $firstPart=explode(',',$imageData)[0];
        return in_array($firstPart,$approved);
    }

    public function deployRemoveImage(string|null $uid, string|null $imageData, string|null $imageToDelete)
    {
        Log::info($this->name.__FUNCTION__,['imageToDelete'=>$imageToDelete]);        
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

    public function saveImage($uid, $fileName, $imageData)
    {
        $fileName = `images/` . $fileName;
        File::makeDirectory(storage_path('app/public/images/' . $uid), 0777, true, true);
        Storage::disk(name: 'public')->put("images/" . $fileName, $imageData);

    }
    private function generateImageName(string $uid, string $imageData)
    {
        $ext=explode(';', $imageData)[0];
        $ext=explode(':', $ext)[1];
        $ext=explode('/', $ext)[1];
        return $uid . "/" . uniqid() . '.'  . $ext;
    }

    public function imageUrlToName($image){
        // Parse the URL to get the path
        $url=$image;
        $parsedUrl = parse_url($url);
        $path = str_replace('/storage/images/', '', $parsedUrl['path']);
        return ltrim($path, '/'); // Remove leading slash, if any       
    }

    public function assignDiscUsage(string $userId)
    {
        $userFiles=$this->getUserImages($userId); 
         $size=0;
        foreach($userFiles as $file){
            $size+=filesize($file);
        }          
        return ['size'=>$size, 'count'=>count($userFiles)];      
    }

    public function getFileSize($fileName): int
    {
        $path = storage_path('app/public/images/' . $fileName);
        return filesize($path);
    }

    public function checkUserFreeSize(array $user):bool{
        $discUsage=$this->assignDiscUsage($user['id']);
        $size=$discUsage['size']/(1024*1024);        
        return $user['quota']>$size;
    }

    public function getUserImages(string $userId, $shortFormat = false): array
    {
        $userPath=storage_path('app/public/images/' . $userId);
        $images=[];
        if(File::exists($userPath)){
            $userFiles=glob($userPath."/*");
            if($shortFormat==false){
                return $userFiles;
            }

            foreach($userFiles as $file){
                
                $fileName=explode("/",$file);
                $fileName=$fileName[count($fileName)-1];
                $images[]=$userId."/".$fileName;
            
            }
            return $images;
        }
        return [];
    }

    public function validateQuotaAction($positiveSize, $negativeSize, $usage, $quota): bool
    {
        $futureSize = $usage + $positiveSize - $negativeSize;
        return $futureSize < $quota;
    }

}
