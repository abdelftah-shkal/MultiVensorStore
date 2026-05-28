<?php

namespace App\Providers;

use App\Repositries\Cart\CartModelRepositry;
use App\Repositries\Contracts\CartRepositryIntrface;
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
    }
}
