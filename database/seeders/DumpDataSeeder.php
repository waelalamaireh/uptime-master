<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DumpDataSeeder extends Seeder
{
    /**
     * Run the database seeders.
     *
     * @return void
     */
    public function run()
    {
        $this->command->info('run "php artisan db:seed --class="StatsSeeder" " in DumpDataSeeder.php to seed fake stats.');
        $this->command->warn('Warning: seeding stats may take several minutes');

        User::factory()->count(5)->create();
        $this->call(WebsiteSeeder::class);
    }
}

