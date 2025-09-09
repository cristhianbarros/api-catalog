<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(Request $request): void
    {
        if ($this->app->isLocal()) {
            Model::preventLazyLoading(); // te “grita” si haces N+1 sin querer
        }

        $id = $request->user()?->id;
        RateLimiter::for('checkout', function (Request $request) {
            return Limit::perMinute(5)->by((string) ($id ?? $request->ip()));
        });

    }
}
