<?php

namespace App\Listeners;

use App\Events\PerMinuteCheckEvent;

class PerMinuteCheckEventListener
{

    public function handle(PerMinuteCheckEvent $event)
    {

        $result = $event->result;
        $website = $result->get('website');

        $website->updateAfterCheck($result);

        $website->perMinuteStatistics()->create([
            'status' => $result->get('status'),
            'response_time' => $result->get('response_time'),
            'response_status' => $result->get('response_status')
        ]);
    }
}
