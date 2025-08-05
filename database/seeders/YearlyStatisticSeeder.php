<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\statistics\YearlyStatistic;

class YearlyStatisticSeeder extends Seeder
{
    /**
     * Run the database seeders.
     *
     * @return void
     */
    public function run()
    {
        YearlyStatistic::saveLastYearStats();
    }
}
