<?php

namespace App\Providers;

<<<<<<< HEAD
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        RateLimiter::for('login', function (Request $request): Limit {
            $username = Str::lower($request->string('username')->toString());

            return Limit::perMinute(5)->by(
                Str::transliterate($username.'|'.$request->ip()),
            );
        });
    }
=======
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
>>>>>>> origin/main
}
