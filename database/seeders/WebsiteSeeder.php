<?php

namespace Database\Seeders;

use App\Models\Website;
use App\Models\WebsiteEvent;
use Illuminate\Database\Seeder;

class WebsiteSeeder extends Seeder
{
    /**
     * Run the database seeders.
     *
     * @return void
     */
    public function run()
    {
        collect([
            'https://qu.edu.sa',
            'https://alrasscac.qu.edu.sa',
            'https://asac.qu.edu.sa',
            'https://asbc.qu.edu.sa',
            'https://asc.qu.edu.sa',
            'https://asoj.qu.edu.sa',
            'https://asrk.qu.edu.sa',
            'https://bcc.qu.edu.sa',
            'https://cams1.qu.edu.sa',
            'https://cap.qu.edu.sa',
            'https://cavm.qu.edu.sa',
            'https://cba.qu.edu.sa',
            'https://chr.qu.edu.sa',
            'https://coc.qu.edu.sa',
            'https://coe.qu.edu.sa',
            'https://cos.qu.edu.sa',
            'https://cosab.qu.edu.sa',
            'https://cosao.qu.edu.sa',
            'https://csi.qu.edu.sa',
            'https://daryahcas.qu.edu.sa',
            'https://dent.qu.edu.sa',
            'https://dentr.qu.edu.sa',
            'https://dhe.qu.edu.sa',
            'https://enuc.qu.edu.sa',
            'https://fcohsb.qu.edu.sa',
            'https://mcs.qu.edu.sa',
            'https://mduc.qu.edu.sa',
            'https://nursing.qu.edu.sa',
            'https://phhi.qu.edu.sa',
            'https://phuc.qu.edu.sa',
            'https://qec.qu.edu.sa',
            'https://uasc.qu.edu.sa',
            'https://ucc.qu.edu.sa',
            'https://pharmacy.qu.edu.sa',
            'https://asnc.qu.edu.sa',
            'https://cosabu.qu.edu.sa',
            'https://med.qu.edu.sa',
            'https://cbe.qu.edu.sa'
        ])->each(function($domain) {
            $website = Website::updateOrCreate([
                'name' => parse_url($domain)['host'],
                'url' => $domain,
            ]);

            $website->websiteEvents()->create([
                'type' => WebsiteEvent::SUCCESS,
                'start_date' => now(),
                'status' => 'أول حدث',
            ]);

            $website->check();
        });
    }
}
