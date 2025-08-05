<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\statistics\DailyStatistic;

class DailyStatisticSeeder extends Seeder
{
    /**
     * Run the database seeders.
     *
     * @return void
     */
    public function run()
    {
        DailyStatistic::saveLastDayStats();
    }

}
