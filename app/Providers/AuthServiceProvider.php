<?php

namespace App\Providers;

use App\Models\Alerte;
use App\Models\Ambulance;
use App\Models\Intervention;
use App\Models\FirstAidSession;
use App\Policies\AlertePolicy;
use App\Policies\AmbulancePolicy;
use App\Policies\InterventionPolicy;
use App\Policies\FirstAidSessionPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::policy(
            Alerte::class,
            AlertePolicy::class
        );

        Gate::policy(
            Intervention::class,
            InterventionPolicy::class
        );

        Gate::policy(
            Ambulance::class,
            AmbulancePolicy::class
        );

        Gate::policy(
            FirstAidSession::class,
            FirstAidSessionPolicy::class
        );
    }
}
