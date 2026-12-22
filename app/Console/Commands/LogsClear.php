<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
class LogsClear extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected string $signature = 'logs:clear';

    /**
     * The console command description.
     *
     * @var string
     */
    protected string $description = 'Clear logs file';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        //
        print "### Clearing logs ###\n";
        $logPath = storage_path('logs/laravel.log');
        File::put($logPath, '');
    }
}
