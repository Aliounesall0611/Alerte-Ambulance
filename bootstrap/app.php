<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use App\Http\Middleware\RoleMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        api: __DIR__.'/../routes/api.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
        then: function () {
            \Illuminate\Support\Facades\RateLimiter::for('api', function ($job) {
                return \Illuminate\Cache\RateLimiting\Limit::perMinute(60)->by($job->user()?->id ?: $job->ip());
            });

            \Illuminate\Support\Facades\RateLimiter::for('alertes', function ($job) {
                return \Illuminate\Cache\RateLimiting\Limit::perMinute(5)->by($job->user()?->id ?: $job->ip());
            });
        }
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Indispensable derrière Render (TLS terminé au proxy)
        $middleware->trustProxies(
            at: '*',
            headers: Request::HEADER_X_FORWARDED_FOR
                | Request::HEADER_X_FORWARDED_HOST
                | Request::HEADER_X_FORWARDED_PORT
                | Request::HEADER_X_FORWARDED_PROTO
                | Request::HEADER_X_FORWARDED_AWS_ELB
        );

        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(fn () => route('dashboard'));

        // Garder le groupe "web" Laravel par défaut (sessions + cookies + CSRF).
        // Ne pas le remplacer entièrement — c'était une cause de sessions cassées.

        $middleware->alias([
            'role' => RoleMiddleware::class,
            'no.cache' => \App\Http\Middleware\NoCache::class,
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
