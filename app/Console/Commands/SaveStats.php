<?php

namespace App\Console\Commands;

use App\Models\statistics\DailyStatistic;
use App\Models\statistics\HourlyStatistics;
use App\Models\statistics\MonthlyStatistic;
use App\Models\statistics\WeeklyStatistic;
use App\Models\statistics\YearlyStatistic;
use Exception;
use Illuminate\Console\Command;

class SaveStats extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'stats:save {statsType}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'calculate and save stats';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle()
    {
        try {
            switch ($this->argument('statsType')) {
                case 'hourly':
                    HourlyStatistics::saveLastHourStats();
                    break;
                case 'daily':
                    DailyStatistic::saveLastDayStats();
                    break;
                case 'weekly':
                    WeeklyStatistic::saveLastWeekStats();
                    break;
                case 'monthly':
                    MonthlyStatistic::saveLastMonthStats();
                    break;
                case 'yearly':
                    YearlyStatistic::saveLastYearStats();
                    break;
            }

            $this->info('The ' . $this->argument('statsType') . ' stats has been saved successfully');
        } catch (Exception $exception) {
            $this->error('Error occurred when saving ' . $this->argument('statsType') . ' stats');
            $this->error('Error Message : ' . $exception->getMessage());
        }
    }
}
