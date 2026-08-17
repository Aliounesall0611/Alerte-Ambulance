<?php

use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\NoCache;
use App\Http\Middleware\RoleMiddleware;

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
            | L'application peut être hébergée derrière un reverse proxy
            | ou un proxy HTTPS.
            |
            | Laravel doit reconnaître correctement :
            |
            | - HTTPS ;
            | - IP d'origine ;
            | - host public ;
            | - port public.
            |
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
            | Le domaine principal vient de APP_URL.
            |
            | localhost et 127.0.0.1 restent autorisés
            | pour le développement local.
            |
            */

            $middleware->trustHosts(
                at: function (): array {

                    $hosts = [
                        '^localhost$',
                        '^127\.0\.0\.1$',
                    ];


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
            |
            | Active le limiter nommé "api"
            | défini plus haut.
            |
            */

            $middleware->throttleApi(
                'api'
            );


            /*
            |--------------------------------------------------------------------------
            | GROUPE WEB
            |--------------------------------------------------------------------------
            |
            | IMPORTANT :
            |
            | On ne redéfinit pas manuellement le groupe "web".
            |
            | Laravel conserve automatiquement :
            |
            | - cookies ;
            | - session ;
            | - CSRF ;
            | - erreurs de validation ;
            | - route model binding.
            |
            */


            /*
            |--------------------------------------------------------------------------
            | ALIASES PERSONNALISÉS
            |--------------------------------------------------------------------------
            */

            $middleware->alias([

                /*
                 * Vérification des rôles :
                 *
                 * role:administrateur
                 * role:ambulancier
                 * role:etudiant,administrateur
                 */
                'role' =>
                    RoleMiddleware::class,


                /*
                 * Désactive le cache navigateur
                 * sur certaines pages authentifiées.
                 */
                'no.cache' =>
                    NoCache::class,


                /*
                 * Vérifie qu'un compte authentifié
                 * est toujours actif.
                 *
                 * Particulièrement important pour Sanctum :
                 * un token ancien ne doit plus permettre
                 * l'accès après désactivation du compte.
                 */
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
             * Toutes les routes API retournent du JSON.
             *
             * Les requêtes AJAX/fetch demandant explicitement
             * du JSON reçoivent également des erreurs JSON.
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