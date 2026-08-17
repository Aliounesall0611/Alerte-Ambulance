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
            function (Request $request) {
                return Limit::perMinute(60)
                    ->by(
                        $request->user()?->id
                        ?: $request->ip()
                    );
            }
        );


        /*
        |--------------------------------------------------------------------------
        | CRÉATION D'ALERTES
        |--------------------------------------------------------------------------
        |
        | Empêche un utilisateur ou une adresse IP
        | d'envoyer trop d'alertes dans un intervalle court.
        |
        */

        RateLimiter::for(
            'alertes',
            function (Request $request) {
                return Limit::perMinute(5)
                    ->by(
                        $request->user()?->id
                        ?: $request->ip()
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
            function (Request $request) {
                return [
                    Limit::perMinute(5)
                        ->by(
                            $request->ip()
                        ),

                    Limit::perMinute(2)
                        ->by(
                            Str::lower(
                                (string) $request->input(
                                    'email'
                                )
                            )
                        ),
                ];
            }
        );
    }
}