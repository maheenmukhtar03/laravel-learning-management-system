<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Http\Traits\Configuration\ConfigurationTrait;
use Illuminate\Support\Arr;

class Kernel extends ConsoleKernel
{
    use ConfigurationTrait;
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        $configurations             = $this->getConfigurations();

        $employeesSyncCronInterval  = Arr::get($configurations, 'employees_sync_cron_interval');

        $schedule->command('employees:sync')
                ->withoutOverlapping()
				->cron($employeesSyncCronInterval);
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
