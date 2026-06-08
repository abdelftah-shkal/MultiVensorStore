<?php

namespace App\Providers;

use App\Events\OrderCreated;
use App\Listeners\DeductProductQuantity;
use App\Listeners\EmptyCart;
use App\Listeners\OrderCreatedNotification;
use App\Repositries\Cart\CartModelRepositry;
use App\Repositries\Contracts\CartRepositryIntrface;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton('currency', \App\Helper\Currency::class);
        $this->app->bind(CartRepositryIntrface::class, CartModelRepositry::class);

    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Vite::prefetch(concurrency: 3);
        Event::listen(OrderCreated::class, DeductProductQuantity::class);
        Event::listen(OrderCreated::class, EmptyCart::class);
        Event::listen(OrderCreated::class, OrderCreatedNotification::class);
    }
}
