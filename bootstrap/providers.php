<?php

use App\Providers\AppServiceProvider;
use Illuminate\Cache\CacheServiceProvider;
use Illuminate\Foundation\Providers\FoundationServiceProvider;
use Illuminate\Routing\RoutingServiceProvider;
use Illuminate\Events\EventServiceProvider;
use Illuminate\Database\DatabaseServiceProvider;
use Illuminate\Filesystem\FilesystemServiceProvider;
use Illuminate\View\ViewServiceProvider;
use Illuminate\Validation\ValidationServiceProvider;
use Illuminate\Translation\TranslationServiceProvider;
use Illuminate\Broadcasting\BroadcastServiceProvider;

return [
    AppServiceProvider::class,

    // Providers essentiels de Laravel
    FoundationServiceProvider::class,
    RoutingServiceProvider::class,
    EventServiceProvider::class,
    DatabaseServiceProvider::class,
    FilesystemServiceProvider::class,
    ViewServiceProvider::class,
    ValidationServiceProvider::class,
    TranslationServiceProvider::class,
    CacheServiceProvider::class,  // ← C'est celui qui manquait !
    BroadcastServiceProvider::class

    // Autres providers pour votre application
    // Laravel\Sanctum\SanctumServiceProvider::class,
    // App\Providers\RouteServiceProvider::class,
];
