<?php

namespace App\Services;

use Intervention\Image\ImageManager;
use Illuminate\Support\Facades\Storage;

class ImageService
{
    public static function upload($imageFile, $folderName)
    {
        if(is_array($imageFile)){
            $file = $imageFile['image'];
        } else {
            $file = $imageFile;
        }

        $fileName = uniqid(rand().'_');
        $extension = $file->extension();
        $fileNameToStore = $fileName.'.'.$extension;
        $resizeImage = ImageManager::imagick()->read($file->getRealPath())->resize(1920, 1080)->encode();
        Storage::disk('public')->put($folderName.'/'.$fileNameToStore, $resizeImage);

        return $fileNameToStore;
    }
}
