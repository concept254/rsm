<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // The market runs on Johannesburg time, whatever the server is set to.
        config(['app.timezone' => config('rsm.timezone')]);
        date_default_timezone_set(config('rsm.timezone'));

        if ($this->app->isProduction()) {
            URL::forceScheme('https');
        }

        Password::defaults(fn () => Password::min(8)->letters()->numbers());

        ResetPassword::createUrlUsing(fn ($user, string $token) => url("/reset-password/$token?email=".urlencode($user->email)));

        RateLimiter::for('forms', fn (Request $r) => Limit::perMinute(8)->by($r->ip()));
    }
}
