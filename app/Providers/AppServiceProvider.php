<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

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
        ResetPassword::createUrlUsing(function ($user, string $token) {
            return config('app.url') . '/reset-password?'
                . http_build_query([
                    'token' => $token,
                    'email' => $user->getEmailForPasswordReset(),
                ]);
        });

        RateLimiter::for('login', function (Request $request) {

            $limits = [
                // Maximum 5 login attempts per minute per IP.
                Limit::perMinute(5)
                    ->by('login-ip:' . $request->ip()),
            ];

            // Apply an additional limit when an email is provided.
            $email = strtolower(trim($request->input('email', '')));

            if ($email !== '') {
                $limits[] = Limit::perMinute(10)
                    ->by('login-email:' . hash('sha256', $email));
            }

            return $limits;
        });

        RateLimiter::for('register', function (Request $request) {
            return Limit::perMinute(5)
                ->by('register-ip:' . $request->ip());
        });

        RateLimiter::for('forgot-password', function (Request $request) {

            $limits = [
                // Maximum 3 requests per minute per IP.
                Limit::perMinute(3)
                    ->by('forgot-password-ip:' . $request->ip()),
            ];

            $email = strtolower(trim($request->input('email', '')));

            if ($email !== '') {
                $limits[] = Limit::perMinute(5)
                    ->by('forgot-password-email:' . hash('sha256', $email));
            }

            return $limits;
        });

        RateLimiter::for('reset-password', function (Request $request) {

            $limits = [
                Limit::perMinute(5)
                    ->by('reset-password-ip:' . $request->ip()),
            ];

            $email = strtolower(trim($request->input('email', '')));

            if ($email !== '') {
                $limits[] = Limit::perMinute(5)
                    ->by('reset-password-email:' . hash('sha256', $email));
            }

            return $limits;
        });
    }

}
