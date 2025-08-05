<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\statistics\MonthlyStatistic;

class MonthlyStatisticSeeder extends Seeder
{
    /**
     * Run the database seeders.
     *
     * @return void
     */
    public function run()
    {
        MonthlyStatistic::saveLastMonthStats();
    }
}
