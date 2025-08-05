<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        if (User::count()) return;

        // Super Admin
        User::create([
            'name' => 'مدير الموقع',
            'email' => 'monitor@test.com',
            'email_verified_at' => now(),
            'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // password
            'remember_token' => \Str::random(10),
            'is_super_admin' => true
        ]);

        if (config('app.env') === 'local') {
            $this->call(DumpDataSeeder::class);
        }
    }
}
