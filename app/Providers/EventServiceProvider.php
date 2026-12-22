<?php

namespace App\Providers;

use App\Events\ImageChanged;
use App\Listeners\ImageSave;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;

class EventServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Event::listen(
            ImageChanged::class,
            ImageSave::class,
        );

    }
}
