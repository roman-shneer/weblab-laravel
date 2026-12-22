<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Prints as EloquentPrint;
use App\Models\User as EloquentUser;
use Carbon\Carbon;
use MongoDB\BSON\ObjectId;
use App\Domain\Image\ImageService;
class PrintsSeeder extends Seeder
{

    public function __construct(protected ImageService $imageService)
    {

    }

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
    }
}
