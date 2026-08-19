<?php

use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\NoCache;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Middleware\SecurityHeaders;

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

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
            | Render termine HTTPS devant l'application.
            |
            | On fait confiance aux informations nécessaires :
            |
            | - IP d'origine ;
            | - protocole HTTPS ;
            | - port public.
            |
            | X-Forwarded-Host n'est volontairement pas accepté.
            |
            */

            $middleware->trustProxies(
                at: '*',

                headers:
                    Request::HEADER_X_FORWARDED_FOR
                    | Request::HEADER_X_FORWARDED_PORT
                    | Request::HEADER_X_FORWARDED_PROTO
            );

            /*
            |--------------------------------------------------------------------------
            | TRUSTED HOSTS
            |--------------------------------------------------------------------------
            |
            | Protection contre les Host header attacks.
            |
            */

            $middleware->trustHosts(
                at: function (): array {

                    $hosts = [
                        '^localhost$',
                        '^127\.0\.0\.1$',
                    ];

                    /*
                     * Domaine principal configuré
                     * dans APP_URL.
                     */
                    $appHost =
                        parse_url(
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

                    /*
                     * Domaine public Render.
                     *
                     * Utile notamment si APP_URL
                     * utilise un domaine personnalisé
                     * mais que Render utilise encore
                     * l'adresse *.onrender.com pour
                     * certains accès / contrôles.
                     */
                    $renderHost =
                        getenv(
                            'RENDER_EXTERNAL_HOSTNAME'
                        );

                    if (
                        is_string($renderHost)
                        &&
                        $renderHost !== ''
                    ) {
                        $hosts[] =
                            '^'
                            . preg_quote(
                                $renderHost,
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
            | REDIRECTIONS AUTH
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
            */

            $middleware->throttleApi(
                'api'
            );

            /*
            |--------------------------------------------------------------------------
            | HEADERS DE SÉCURITÉ
            |--------------------------------------------------------------------------
            |
            | Ajoutés globalement à toutes les réponses.
            |
            */

            $middleware->append(
                SecurityHeaders::class
            );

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

                'active.user' =>
                    EnsureUserIsActive::class,
            ]);
        }
    )

    /*
    |--------------------------------------------------------------------------
    | SERVICE PROVIDERS
    |--------------------------------------------------------------------------
    */

    ->withProviders(
        require __DIR__ . '/providers.php',
    )

    /*
    |--------------------------------------------------------------------------
    | EXCEPTIONS
    |--------------------------------------------------------------------------
    */

    ->withExceptions(
        function (Exceptions $exceptions): void {

            /*
             * Toutes les routes /api/... doivent
             * retourner leurs erreurs en JSON.
             */
            $exceptions->shouldRenderJsonWhen(
                fn (
                    Request $request,
                    \Throwable $exception
                ): bool =>
                    $request->is('api/*')
                    ||
                    $request->expectsJson()
            );
        }
    )

    ->create();