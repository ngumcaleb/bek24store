<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Http\Middleware\TrustProxies;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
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
    public function boot(): void
    {
        $trustedProxies = config('app.trusted_proxies');
        if (filled($trustedProxies)) {
            TrustProxies::at(array_map('trim', explode(',', $trustedProxies)));
        }

        RateLimiter::for('admin-login', function (Request $request) {
            $email = Str::lower((string) $request->input('email'));

            return Limit::perMinute(5)->by($email.'|'.$request->ip());
        });

        RateLimiter::for('storefront-suggestions', fn (Request $request) => Limit::perMinute(90)->by($request->ip()));
        RateLimiter::for('storefront-related', fn (Request $request) => Limit::perMinute(120)->by($request->ip()));
    }
}
