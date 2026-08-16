<?php

namespace Database\Factories;

use App\Models\Ambulance;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Ambulance>
 */
class AmbulanceFactory extends Factory
{
    protected $model = Ambulance::class;

    public function definition(): array
    {
        return [
            'immatriculation' =>
                strtoupper(
                    fake()
                        ->unique()
                        ->bothify(
                            'SN-??-####'
                        )
                ),

            'marque' =>
                fake()->randomElement([
                    'Toyota',
                    'Nissan',
                    'Mercedes',
                    'Ford',
                ]),

            'modele' =>
                fake()->word(),

            /*
             * Compatibilité V1.
             */
            'statut' =>
                'disponible',

            'chauffeur_id' =>
                null,

            /*
             * V2.
             */
            'statut_technique' =>
                'operationnelle',

            'statut_disponibilite' =>
                'disponible',

            'annee_fabrication' =>
                fake()->numberBetween(
                    2005,
                    2025
                ),

            'kilometrage' =>
                fake()->numberBetween(
                    10000,
                    200000
                ),

            'capacite' =>
                fake()->numberBetween(
                    2,
                    6
                ),

            'equipements' => [
                'brancard',
                'trousse_de_secours',
                'oxygene',
            ],

            'derniere_maintenance' =>
                now()
                    ->subMonth()
                    ->toDateString(),

            'prochaine_maintenance' =>
                now()
                    ->addMonths(3)
                    ->toDateString(),

            'latitude' =>
                fake()->latitude(),

            'longitude' =>
                fake()->longitude(),

            'position_updated_at' =>
                now(),
        ];
    }

    public function disponible(): static
    {
        return $this->state(
            fn () => [
                'statut' =>
                    'disponible',

                'statut_technique' =>
                    'operationnelle',

                'statut_disponibilite' =>
                    'disponible',

                'position_updated_at' =>
                    now(),
            ]
        );
    }

    public function enIntervention(): static
    {
        return $this->state(
            fn () => [
                'statut' =>
                    'en_service',

                'statut_disponibilite' =>
                    'en_intervention',
            ]
        );
    }

    public function maintenance(): static
    {
        return $this->state(
            fn () => [
                'statut_technique' =>
                    'maintenance',

                'statut_disponibilite' =>
                    'indisponible',
            ]
        );
    }

    public function horsService(): static
    {
        return $this->state(
            fn () => [
                'statut_technique' =>
                    'hors_service',

                'statut_disponibilite' =>
                    'indisponible',
            ]
        );
    }

    public function sansGps(): static
    {
        return $this->state(
            fn () => [
                'latitude' =>
                    null,

                'longitude' =>
                    null,

                'position_updated_at' =>
                    null,
            ]
        );
    }
}