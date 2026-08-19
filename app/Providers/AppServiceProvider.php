<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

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
        /*
        |--------------------------------------------------------------------------
        | API
        |--------------------------------------------------------------------------
        */

        RateLimiter::for(
            'api',
            function (
                Request $request
            ) {
                $key =
                    $request->user()
                        ? 'user:'
                            . $request
                                ->user()
                                ->id
                        : 'ip:'
                            . $request->ip();

                return Limit::perMinute(
                    60
                )->by(
                    $key
                );
            }
        );

        /*
        |--------------------------------------------------------------------------
        | CRÉATION D'ALERTES
        |--------------------------------------------------------------------------
        */

        RateLimiter::for(
            'alertes',
            function (
                Request $request
            ) {
                $key =
                    $request->user()
                        ? 'user:'
                            . $request
                                ->user()
                                ->id
                        : 'ip:'
                            . $request->ip();

                return Limit::perMinute(
                    5
                )->by(
                    $key
                );
            }
        );

        /*
        |--------------------------------------------------------------------------
        | MOT DE PASSE OUBLIÉ
        |--------------------------------------------------------------------------
        */

        RateLimiter::for(
            'password-reset',
            function (
                Request $request
            ) {
                $email =
                    Str::lower(
                        trim(
                            (string)
                            $request->input(
                                'email'
                            )
                        )
                    );

                return [
                    /*
                     * Protection d'une IP.
                     */
                    Limit::perMinute(
                        5
                    )
                        ->by(
                            'password-reset-ip:'
                            . $request->ip()
                        ),

                    /*
                     * Protection d'une adresse e-mail
                     * contre le spam de récupération.
                     */
                    Limit::perMinute(
                        2
                    )
                        ->by(
                            'password-reset-email:'
                            . $email
                        ),
                ];
            }
        );
    }
}