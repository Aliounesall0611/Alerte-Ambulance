<?php

namespace Database\Factories;

use App\Models\Alerte;
use App\Models\Ambulance;
use App\Models\Intervention;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Intervention>
 */
class InterventionFactory extends Factory
{
    protected $model =
        Intervention::class;

    public function definition(): array
    {
        return [
            'reference' =>
                'INT-'
                . now()->format('Ymd')
                . '-'
                . strtoupper(
                    fake()
                        ->unique()
                        ->bothify(
                            '########'
                        )
                ),

            'alerte_id' =>
                Alerte::factory()
                    ->affectee(),

            'ambulance_id' =>
                Ambulance::factory()
                    ->enIntervention(),

            'ambulancier_user_id' =>
                User::factory()
                    ->ambulancier(),

            'affectee_par_user_id' =>
                null,

            'mode_affectation' =>
                'automatique',

            'statut' =>
                Intervention::STATUT_AFFECTEE,

            'score_dispatch' =>
                fake()->randomFloat(
                    3,
                    1,
                    100
                ),

            'distance_estimee_km' =>
                fake()->randomFloat(
                    2,
                    0.5,
                    20
                ),

            'duree_estimee_min' =>
                fake()->randomFloat(
                    2,
                    1,
                    60
                ),

            'eta_at' =>
                now()->addMinutes(15),

            'affectee_at' =>
                now(),

            'acceptee_at' =>
                null,

            'depart_at' =>
                null,

            'arrivee_at' =>
                null,

            'prise_en_charge_at' =>
                null,

            'transport_at' =>
                null,

            'terminee_at' =>
                null,

            'refusee_at' =>
                null,

            'annulee_at' =>
                null,

            'destination' =>
                null,

            'motif_refus' =>
                null,

            'motif_annulation' =>
                null,
        ];
    }

    public function affectee(): static
    {
        return $this->state(
            fn () => [
                'statut' =>
                    Intervention::STATUT_AFFECTEE,

                'affectee_at' =>
                    now(),
            ]
        );
    }

    public function acceptee(): static
    {
        return $this->state(
            fn () => [
                'statut' =>
                    'acceptee',

                'acceptee_at' =>
                    now(),
            ]
        );
    }

    public function enRoute(): static
    {
        return $this->state(
            fn () => [
                'statut' =>
                    'en_route',

                'acceptee_at' =>
                    now()->subMinutes(5),

                'depart_at' =>
                    now(),
            ]
        );
    }

    public function terminee(): static
    {
        return $this->state(
            fn () => [
                'statut' =>
                    Intervention::STATUT_TERMINEE,

                'terminee_at' =>
                    now(),
            ]
        );
    }

    public function refusee(): static
    {
        return $this->state(
            fn () => [
                'statut' =>
                    Intervention::STATUT_REFUSEE,

                'refusee_at' =>
                    now(),

                'motif_refus' =>
                    'Refus de test.',
            ]
        );
    }

    public function annulee(): static
    {
        return $this->state(
            fn () => [
                'statut' =>
                    'annulee',

                'annulee_at' =>
                    now(),

                'motif_annulation' =>
                    'Annulation de test.',
            ]
        );
    }
}