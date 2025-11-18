<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Auto import processing - runs every 5 minutes
        $schedule->command('auto-import:process')
                 ->everyFiveMinutes()
                 ->withoutOverlapping()
                 ->runInBackground();
        
        // Clean old logs - runs daily at midnight
        $schedule->command('auto-import:clean-logs')
                 ->daily()
                 ->at('00:00');
        
        // Update exchange rates from TCMB - runs daily at 15:30 (after TCMB updates)
        $schedule->command('exchange-rates:update')
                 ->dailyAt('15:30')
                 ->withoutOverlapping();
        
        // Backup exchange rates update at 09:00
        $schedule->command('exchange-rates:update')
                 ->dailyAt('09:00')
                 ->withoutOverlapping();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
