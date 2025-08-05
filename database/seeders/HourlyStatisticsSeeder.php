<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\statistics\HourlyStatistics;

class HourlyStatisticsSeeder extends Seeder
{
    /**
     * Run the database seeders.
     *
     * @return void
     */
    public function run()
    {
        HourlyStatistics::saveLastHourStats();
    }
}
