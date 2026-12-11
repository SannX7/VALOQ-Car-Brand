<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        // Jumlah item keranjang untuk badge di navbar
        View::composer('layouts.app', function ($view) {
            $count = collect(session('cart', []))->sum('qty');
            $view->with('cartCount', $count);
        });
    }
}
