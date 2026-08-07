<?php

namespace Database\Factories;

use App\Models\Ambulance;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Ambulance>
 */
class AmbulanceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'immatriculation' => strtoupper($this->faker->unique()->bothify('SN-??-####')),
            'marque' => $this->faker->randomElement(['Toyota', 'Nissan', 'Mercedes', 'Ford']),
            'modele' => $this->faker->word(),
            'statut' => 'disponible',
            'chauffeur_id' => null,
            'annee_fabrication' => $this->faker->numberBetween(2005, 2022),
            'kilometrage' => $this->faker->numberBetween(10000, 200000),
            'capacite' => $this->faker->numberBetween(2, 6),
            'equipements' => ['brancard', 'trousse_de_secours', 'oxygene'],
            'derniere_maintenance' => $this->faker->dateTimeBetween('-1 years', 'now')->format('Y-m-d'),
            'prochaine_maintenance' => $this->faker->dateTimeBetween('now', '+6 months')->format('Y-m-d'),
            'latitude' => $this->faker->latitude(),
            'longitude' => $this->faker->longitude(),
        ];
    }
}
