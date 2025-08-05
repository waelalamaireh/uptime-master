<?php

namespace App\Providers;

use App\Events\PerMinuteCheckEvent;
use App\Listeners\PerMinuteCheckEventListener;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        PerMinuteCheckEvent::class => [
            PerMinuteCheckEventListener::class,
        ],
    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot();
    }
}
