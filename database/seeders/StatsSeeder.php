<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;

class StatsSeeder extends Seeder
{
    /**
     * Run the database seeders.
     *
     * @return void
     */
    public function run()
    {
        $numberOfYears = 1;
        $numberOfMonths = 12;
        $numberOfWeeks = 4;
        $numberOfDays = 7;
        $numberOfHours = 24;

        dump('date-time before: ' . now()->toDateTimeString());
        // year
        for ($i = 0; $i < $numberOfYears; $i++) {

            // month
            for ($j = 0; $j < $numberOfMonths; $j++) {

                // week
                for ($k = 0; $k < $numberOfWeeks; $k++) {

                    // day
                    for ($l = 0; $l < $numberOfDays; $l++) {

                        // hour
                        for ($h = 0; $h < $numberOfHours; $h++) {
                            $this->call(PerMinuteStatisticSeeder::class, true);
                            $this->call(HourlyStatisticsSeeder::class, true);
                        }

                        $this->call(DailyStatisticSeeder::class, true);
                        Carbon::setTestNow(now()->addDay());
                    }

                    $this->call(WeeklyStatisticSeeder::class, true);
                }

                $this->call(MonthlyStatisticSeeder::class);

            }

            $this->call(YearlyStatisticSeeder::class);
        }
        dump('date-time after: ' . now()->toDateTimeString());

    }
}
