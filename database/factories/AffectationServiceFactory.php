<?php

namespace Database\Factories;

use App\Models\AffectationService;
use App\Models\Ambulance;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AffectationService>
 */
class AffectationServiceFactory extends Factory
{
    protected $model =
        AffectationService::class;

    public function definition(): array
    {
        return [
            'ambulance_id' =>
                Ambulance::factory()
                    ->disponible(),

            'ambulancier_user_id' =>
                User::factory()
                    ->ambulancier(),

            'debut_service' =>
                now()->subHour(),

            'fin_service' =>
                now()->addHours(8),

            'statut' =>
                'actif',
        ];
    }

    public function active(): static
    {
        return $this->state(
            fn () => [
                'debut_service' =>
                    now()->subHour(),

                'fin_service' =>
                    now()->addHours(8),

                'statut' =>
                    'actif',
            ]
        );
    }

    public function terminee(): static
    {
        return $this->state(
            fn () => [
                'debut_service' =>
                    now()->subHours(9),

                'fin_service' =>
                    now()->subHour(),

                'statut' =>
                    'termine',
            ]
        );
    }
}