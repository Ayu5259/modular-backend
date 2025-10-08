<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Fortify;
use Illuminate\Http\Request;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;

class FortifyServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // 1) بگو برای GET /login و /register کدوم ویو رو نشون بده
        Fortify::loginView(fn() => view('auth.login'));
        Fortify::registerView(fn() => view('auth.register'));

        // 2) ریت‌لیمیت منطقی برای تلاش‌های لاگین
        RateLimiter::for('login', function (Request $request) {
            $key = ($request->input('email') ?? 'guest') . '|' . $request->ip();
            return [Limit::perMinute(5)->by($key)];
        });

        RateLimiter::for('two-factor', fn() => [Limit::perMinute(5)]);
    }
}
