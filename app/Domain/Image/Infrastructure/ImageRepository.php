<?php

namespace App\Domain\Image\Infrastructure;

use App\Domain\Image\ImageRepositoryInterface;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class ImageRepository implements ImageRepositoryInterface
{
    public function delete(string $imagePath): void
    {
        Storage::disk('public')->delete("images/{$imagePath}");
    }

    public function save(string $imagePath, string $imageData): void
    {
        Storage::disk('public')->put("images/{$imagePath}", $imageData);
    }

    public function makeUserDir(string $uid): void
    {

        File::makeDirectory(storage_path("app/public/images/{$uid}"), 0777, true, true);
    }
}
