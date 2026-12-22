<?php

namespace Database\Seeders;

use App\Domain\Image\ImageService;
use Illuminate\Database\Seeder;

class PrintsSeeder extends Seeder
{
    public function __construct(protected ImageService $imageService) {}

    public function run(): void {}
}
