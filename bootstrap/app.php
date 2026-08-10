<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Http\Request;
use App\Http\Middleware\RoleMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        api: __DIR__.'/../routes/api.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
        // ✅ AJOUTER LA CONFIGURATION DES RATE LIMITERS ICI
        then: function () {
            // Définir le rate limiter pour l'API
            \Illuminate\Support\Facades\RateLimiter::for('api', function ($job) {
                return \Illuminate\Cache\RateLimiting\Limit::perMinute(60)->by($job->user()?->id ?: $job->ip());
            });

            // Définir un rate limiter pour les alertes (plus restrictif)
            \Illuminate\Support\Facades\RateLimiter::for('alertes', function ($job) {
                return \Illuminate\Cache\RateLimiting\Limit::perMinute(5)->by($job->user()?->id ?: $job->ip());
            });
        }
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Render (et autres reverse proxies) terminent le TLS en amont.
        // Sans trustProxies, Laravel croit que la requête est en HTTP :
        // cookies Secure / URL HTTPS / sessions cassés → retour sur /login.
        $middleware->trustProxies(
            at: '*',
            headers: Request::HEADER_X_FORWARDED_FOR
                | Request::HEADER_X_FORWARDED_HOST
                | Request::HEADER_X_FORWARDED_PORT
                | Request::HEADER_X_FORWARDED_PROTO
                | Request::HEADER_X_FORWARDED_AWS_ELB
        );

        $middleware->redirectGuestsTo('/login');
        $middleware->redirectUsersTo('/dashboard');

        // ✅ Groupe 'api' - CORRECT
        $middleware->group('api', [
            EnsureFrontendRequestsAreStateful::class,
            'throttle:api',  // ← Ceci fait référence au rate limiter 'api'
            SubstituteBindings::class,
        ]);

        // ✅ Groupe 'web'
        $middleware->group('web', [
            \Illuminate\Cookie\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \App\Http\Middleware\VerifyCsrfToken::class,
            SubstituteBindings::class,
        ]);

        // ✅ ALIAS DES MIDDLEWARES
        $middleware->alias([
            'auth' => \Illuminate\Auth\Middleware\Authenticate::class,
            'auth.basic' => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
            'cache.headers' => \Illuminate\Http\Middleware\SetCacheHeaders::class,
            'can' => \Illuminate\Auth\Middleware\Authorize::class,
            'guest' => \Illuminate\Auth\Middleware\RedirectIfAuthenticated::class,
            'password.confirm' => \Illuminate\Auth\Middleware\RequirePassword::class,
            'signed' => \Illuminate\Routing\Middleware\ValidateSignature::class,
            'throttle' => ThrottleRequests::class,
            'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,
            'role' => RoleMiddleware::class,
            'no.cache' => \App\Http\Middleware\NoCache::class,
        ]);

        // ✅ MIDDLEWARES GLOBAUX
        $middleware->append([
            \Illuminate\Http\Middleware\HandleCors::class,
            \Illuminate\Foundation\Http\Middleware\ValidatePostSize::class,
            \Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::class,
        ]);
    })
    ->withProviders(array_merge(
        require __DIR__.'/providers.php',
        [
            App\Providers\FileServiceProvider::class,
        ]
    ))
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );
    })->create();
