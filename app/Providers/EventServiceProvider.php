<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use App\Events\LowStockDetected;
use App\Listeners\SendLowStockNotification;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        LowStockDetected::class => [
            SendLowStockNotification::class,
        ],
    ];

    public function boot()
    {
        parent::boot();
    }
}