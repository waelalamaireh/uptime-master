<?php

namespace App\Console;

use App\Models\statistics\PerMinuteStatistic;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [

    ];

    /**
     * Define the application's command schedule.
     *
     * @param Schedule $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $schedule->call(fn() => PerMinuteStatistic::check())->everyMinute();

        $schedule->command('stats:save hourly')->hourly()->runInBackground();
        $schedule->command('stats:save daily')->daily()->runInBackground();
        $schedule->command('stats:save weekly')->weekly()->runInBackground();
        $schedule->command('stats:save monthly')->monthly()->runInBackground();
        $schedule->command('stats:save yearly')->yearly()->runInBackground();

        $schedule->command('cert:check-all')->weekly()->runInBackground();

    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
