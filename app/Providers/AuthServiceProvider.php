<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        // Register your application's authorization policies here.
        // Exemple: Gate::define('update-alerte', fn ($user, $alerte) => $user->id === $alerte->user_id);
    }
}
