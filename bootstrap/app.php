<?php

use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\NoCache;
use App\Http\Middleware\RoleMiddleware;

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
            |
            | Limite générale appliquée au groupe API.
            |
            | - utilisateur authentifié : clé basée sur son id ;
            | - invité : clé basée sur son adresse IP.
            |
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
            |
            | Limiteur dédié aux opérations sensibles liées aux alertes.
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
            |
            | Deux limites :
            |
            | - limite globale par IP ;
            | - limite plus stricte par adresse e-mail.
            |
            */

            RateLimiter::for(
                'password-reset',
                function (Request $request) {

                    $email =
                        strtolower(
                            trim(
                                (string) $request->input(
                                    'email',
                                    ''
                                )
                            )
                        );


                    return [

                        /*
                         * Protection globale par IP.
                         */
                        Limit::perMinute(5)
                            ->by(
                                'password-reset-ip:'
                                . $request->ip()
                            ),


                        /*
                         * Protection par adresse e-mail.
                         *
                         * On utilise un hash pour éviter de stocker
                         * directement l'adresse dans la clé du cache.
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
        array_merge(
            require __DIR__ . '/providers.php',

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