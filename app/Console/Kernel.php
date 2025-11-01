<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected $commands = [
        Commands\logs::class,
        Commands\LogsShow::class,
    ];

    protected function schedule(Schedule $schedule)
    {
        // Define scheduled commands here
    }

    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        // Other command loading logic can go here
    }
}