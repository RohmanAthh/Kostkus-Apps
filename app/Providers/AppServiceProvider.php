<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        RateLimiter::for('login', function (Request $request): Limit {
            $rawLogin = trim((string) $request->input('login', ''));
            $key = str_contains($rawLogin, '@')
                ? strtolower($rawLogin)
                : User::normalizePhone($rawLogin);

            return Limit::perMinute(5)->by($request->ip().'|'.$key);
        });

        RateLimiter::for('api', function (Request $request): Limit {
            return Limit::perMinute(60)->by((string) ($request->user()?->id ?: $request->ip()));
        });
    }
}
