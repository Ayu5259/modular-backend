<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Fortify;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Cache\RateLimiting\Limit;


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
        // به Fortify بگو برای GET /login و GET /register کدوم ویوها رو رندر کنه
        Fortify::loginView(fn() => view('auth.login'));
        Fortify::registerView(fn() => view('auth.register'));

        // محدودیت تلاش‌های ورود (Brute-Force Protection)
        RateLimiter::for('login', function (Request $request) {
            $key = ($request->input('email') ?? 'guest') . '|' . $request->ip();
            return [Limit::perMinute(5)->by($key)];
        });

        RateLimiter::for('two-factor', fn() => [Limit::perMinute(5)]);
    }
}
