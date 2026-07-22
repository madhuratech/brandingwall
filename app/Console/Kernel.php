<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    
    protected function schedule(Schedule $schedule)
    {
        // For running every minute (testing)
        //$schedule->command('flashsale:reset-slots')->everyMinute();
        $schedule->command('flashsale:reset-slots')->dailyAt('00:00');

        // Process queued WhatsApp notifications every minute
        $schedule->command('queue:work --stop-when-empty --max-time=55')->everyMinute()->withoutOverlapping();

    }

    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
