<?php

namespace App\Providers;

use App\Models\TrackingEvent;
use App\Observers\TrackingEventObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        TrackingEvent::observe(TrackingEventObserver::class);
    }
}
