<?php

namespace App\Domain\Image;

interface ImageRepositoryInterface
{
    public function delete(string $imagePath): void;
    public function save(string $imagePath, string $imageData): void;
    public function makeUserDir(string $uid): void;    
}