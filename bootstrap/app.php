<?php

use App\Http\Middleware\NoCache;
use App\Http\Middleware\RoleMiddleware;
use App\Providers\FileServiceProvider;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

return Application::configure(
    basePath: dirname(__DIR__)
)

    /*
    |--------------------------------------------------------------------------
    | ROUTING
    |--------------------------------------------------------------------------
    */

    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        api: __DIR__ . '/../routes/api.php',
        channels: __DIR__ . '/../routes/channels.php',

        health: '/up',

        then: function (): void {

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
            | CRÉATION / ACTIONS ALERTES
            |--------------------------------------------------------------------------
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
            |
            | Deux limites :
            |
            | - limite globale par IP ;
            | - limite plus stricte par adresse e-mail.
            |
            | Cela réduit les abus tout en conservant le throttle interne
            | du PasswordBroker.
            |--------------------------------------------------------------------------
            */

            RateLimiter::for(
                'password-reset',
                function (Request $request) {

                    $email = strtolower(
                        trim(
                            (string) $request->input(
                                'email',
                                ''
                            )
                        )
                    );

                    return [
                        /*
                         * Une IP ne peut pas spammer massivement
                         * l'endpoint.
                         */
                        Limit::perMinute(5)
                            ->by(
                                'password-reset-ip:'
                                . $request->ip()
                            ),

                        /*
                         * Une même adresse ne peut pas recevoir
                         * une succession rapide de demandes.
                         *
                         * On évite de mettre directement l'adresse
                         * e-mail dans la clé du cache.
                         */
                        Limit::perMinute(2)
                            ->by(
                                'password-reset-email:'
                                . hash(
                                    'sha256',
                                    $email
                                    ?: $request->ip()
                                )
                            ),
                    ];
                }
            );
        }
    )


    /*
    |--------------------------------------------------------------------------
    | MIDDLEWARE
    |--------------------------------------------------------------------------
    */

    ->withMiddleware(
        function (Middleware $middleware): void {

            /*
            |--------------------------------------------------------------------------
            | TRUSTED PROXIES
            |--------------------------------------------------------------------------
            |
            | L'application est derrière le proxy HTTPS de l'hébergeur.
            |
            | Cela permet notamment à Laravel de reconnaître :
            |
            | - HTTPS ;
            | - l'adresse IP d'origine ;
            | - le host ;
            | - le port public.
            |--------------------------------------------------------------------------
            */

            $middleware->trustProxies(
                at: '*',

                headers:
                    Request::HEADER_X_FORWARDED_FOR
                    | Request::HEADER_X_FORWARDED_HOST
                    | Request::HEADER_X_FORWARDED_PORT
                    | Request::HEADER_X_FORWARDED_PROTO
                    | Request::HEADER_X_FORWARDED_AWS_ELB
            );


            /*
            |--------------------------------------------------------------------------
            | TRUSTED HOSTS
            |--------------------------------------------------------------------------
            |
            | Important notamment pour les URL absolues générées
            | par Laravel, dont les liens de récupération de mot de passe.
            |
            | Le domaine principal vient automatiquement de APP_URL.
            |
            | localhost / 127.0.0.1 restent autorisés pour les tests locaux.
            |--------------------------------------------------------------------------
            */

            $middleware->trustHosts(
                at: function (): array {

                    $hosts = [
                        '^localhost$',
                        '^127\.0\.0\.1$',
                    ];

                    $appHost = parse_url(
                        (string) config(
                            'app.url'
                        ),
                        PHP_URL_HOST
                    );

                    if ($appHost) {
                        $hosts[] =
                            '^'
                            . preg_quote(
                                $appHost,
                                '/'
                            )
                            . '$';
                    }

                    return array_values(
                        array_unique(
                            $hosts
                        )
                    );
                },

                subdomains: false
            );


            /*
            |--------------------------------------------------------------------------
            | AUTH REDIRECTS
            |--------------------------------------------------------------------------
            */

            $middleware->redirectGuestsTo(
                fn () =>
                    route('login')
            );

            $middleware->redirectUsersTo(
                fn () =>
                    route('dashboard')
            );


            /*
            |--------------------------------------------------------------------------
            | API THROTTLING
            |--------------------------------------------------------------------------
            |
            | Active réellement le limiter nommé "api"
            | sur le groupe middleware API.
            |--------------------------------------------------------------------------
            */

            $middleware->throttleApi(
                'api'
            );


            /*
            |--------------------------------------------------------------------------
            | WEB
            |--------------------------------------------------------------------------
            |
            | IMPORTANT :
            |
            | On ne redéfinit pas le groupe "web".
            |
            | Laravel conserve donc automatiquement :
            |
            | - cookies ;
            | - session ;
            | - erreurs de validation ;
            | - CSRF ;
            | - route model binding.
            |--------------------------------------------------------------------------
            */


            /*
            |--------------------------------------------------------------------------
            | ALIASES
            |--------------------------------------------------------------------------
            */

            $middleware->alias([
                'role' =>
                    RoleMiddleware::class,

                'no.cache' =>
                    NoCache::class,
            ]);
        }
    )


    /*
    |--------------------------------------------------------------------------
    | SERVICE PROVIDERS
    |--------------------------------------------------------------------------
    */

    ->withProviders(
        array_merge(
            require __DIR__ . '/providers.php',

            [
                FileServiceProvider::class,
            ]
        )
    )


    /*
    |--------------------------------------------------------------------------
    | EXCEPTIONS
    |--------------------------------------------------------------------------
    */

    ->withExceptions(
        function (Exceptions $exceptions): void {

            /*
             * Toutes les routes API retournent du JSON.
             *
             * Les requêtes AJAX / fetch demandant explicitement
             * du JSON doivent également recevoir des erreurs JSON.
             */
            $exceptions->shouldRenderJsonWhen(
                fn (
                    Request $request,
                    \Throwable $exception
                ): bool =>
                    $request->is('api/*')
                    || $request->expectsJson()
            );
        }
    )

    ->create();