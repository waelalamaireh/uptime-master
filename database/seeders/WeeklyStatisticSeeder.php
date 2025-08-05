<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\statistics\WeeklyStatistic;

class WeeklyStatisticSeeder extends Seeder
{
    /**
     * Run the database seeders.
     *
     * @return void
     */
    public function run()
    {
        WeeklyStatistic::saveLastWeekStats();
    }
}
