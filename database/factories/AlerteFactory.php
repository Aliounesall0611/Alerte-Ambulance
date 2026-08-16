<?php

namespace Database\Factories;

use App\Models\Alerte;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Alerte>
 */
class AlerteFactory extends Factory
{
    protected $model = Alerte::class;

    public function definition(): array
    {
        $niveau =
            fake()->randomElement([
                'normale',
                'elevee',
                'critique',
            ]);

        return [
            'reference' =>
                'ALT-'
                . now()->format('Ymd')
                . '-'
                . strtoupper(
                    fake()->unique()->bothify('####??')
                ),

            'demandeur_user_id' =>
                User::factory()->etudiant(),

            'victime_etudiant_id' =>
                null,

            'victime_type' =>
                'etudiant',

            'victime_nom' =>
                fake()->lastName(),

            'victime_prenom' =>
                fake()->firstName(),

            'type_urgence' =>
                fake()->randomElement([
                    'malaise',
                    'traumatisme',
                    'respiratoire',
                    'autre',
                ]),

            'localisation' =>
                fake()->address(),

            'latitude' =>
                fake()->latitude(),

            'longitude' =>
                fake()->longitude(),

            'precision_gps' =>
                fake()->randomFloat(
                    2,
                    3,
                    30
                ),

            'description_etat' =>
                fake()->sentence(12),

            'premiers_soins' =>
                fake()->optional()->sentence(6),

            /*
             * Compatibilité V1.
             */
            'niveau_urgence' =>
                $niveau,

            /*
             * Niveau initial calculé.
             */
            'niveau_signale' =>
                $niveau,

            /*
             * Pas de réévaluation humaine par défaut.
             */
            'niveau_evalue' =>
                null,

            /*
             * Compatibilité V1.
             */
            'statut' =>
                'envoyee',

            /*
             * V2.
             */
            'statut_v2' =>
                'validee',

            'date_heure' =>
                now(),

            'telephone_contact' =>
                fake()->phoneNumber(),

            'point_rdv' =>
                fake()->optional()->streetAddress(),

            'notes' =>
                null,

            'validee_at' =>
                now(),

            'affectee_at' =>
                null,

            'annulee_at' =>
                null,

            'cloturee_at' =>
                null,
        ];
    }

    public function normale(): static
    {
        return $this->state(
            fn () => [
                'niveau_urgence' =>
                    'normale',

                'niveau_signale' =>
                    'normale',

                'niveau_evalue' =>
                    null,
            ]
        );
    }

    public function elevee(): static
    {
        return $this->state(
            fn () => [
                'niveau_urgence' =>
                    'elevee',

                'niveau_signale' =>
                    'elevee',

                'niveau_evalue' =>
                    null,
            ]
        );
    }

    public function critique(): static
    {
        return $this->state(
            fn () => [
                'niveau_urgence' =>
                    'critique',

                'niveau_signale' =>
                    'critique',

                'niveau_evalue' =>
                    null,
            ]
        );
    }

    public function enAttenteRessource(): static
    {
        return $this->state(
            fn () => [
                'statut_v2' =>
                    'en_attente_ressource',
            ]
        );
    }

    public function enDispatch(): static
    {
        return $this->state(
            fn () => [
                'statut_v2' =>
                    'en_dispatch',
            ]
        );
    }

    public function affectee(): static
    {
        return $this->state(
            fn () => [
                'statut_v2' =>
                    'affectee',

                'affectee_at' =>
                    now(),
            ]
        );
    }

    public function cloturee(): static
    {
        return $this->state(
            fn () => [
                'statut' =>
                    'terminee',

                'statut_v2' =>
                    'cloturee',

                'cloturee_at' =>
                    now(),

                'terminee_at' =>
                    now(),
            ]
        );
    }

    public function reevaluee(
        string $niveau
    ): static {
        return $this->state(
            fn () => [
                'niveau_evalue' =>
                    $niveau,
            ]
        );
    }
}