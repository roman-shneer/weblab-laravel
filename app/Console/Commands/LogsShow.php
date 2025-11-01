<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
class LogsShow extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    #protected $signature = 'app:logs-show';
    #protected $signature = 'logs {number=10}';
    protected $signature = 'logs';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Show last 20 rows of logs';

    /**
     * Execute the console command.
     */
    public function handle()
    {
      
        $number = 20;
        
        echo "### Logs printing ### ".$number;
        $logPath = storage_path('logs/laravel.log');

        if (!File::exists($logPath)) {
            $this->error('Log file does not exist!');
            return;
        }
        
        $logs = array_slice(File::lines($logPath)->toArray(), -$number);

        foreach ($logs as $log) {
            $this->line($log);
        }
        echo "### End logs ###\n";
    }


    public function show()
    {
        //
        echo " Show ";
    }
}
