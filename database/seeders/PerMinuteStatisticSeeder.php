<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Faker\Factory;
use App\Models\Website;
use Illuminate\Database\Seeder;
use App\Models\statistics\PerMinuteStatistic;

class PerMinuteStatisticSeeder extends Seeder
{
    /**
     * Run the database seeders.
     *
     * @return void
     */
    public function run()
    {
        $faker = Factory::create();
        for ($i = 0; $i < 3; $i++) {

            Website::all()->each(function(Website $website) use ($faker) {
                $status = $faker->randomElement([Website::UP, Website::DOWN]);
                PerMinuteStatistic::insert([
                    'status' => $status,
                    'response_time' => $faker->randomFloat(3, 1, 5),
                    'response_status' => $status === Website::UP ? '200 OK' : '500 ERROR',
                    'created_at' => now(),
                    'updated_at' => now(),
                    'website_id' => $website->id,
                ]);
            });

            Carbon::setTestNow(now()->addMinute());
        }
    }
}
