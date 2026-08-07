<?php

namespace Database\Factories;

use App\Models\Alerte;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Alerte>
 */
class AlerteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'localisation' => $this->faker->address(),
            'latitude' => $this->faker->latitude(),
            'longitude' => $this->faker->longitude(),
            'description_etat' => $this->faker->sentence(12),
            'premiers_soins' => $this->faker->optional()->sentence(6),
            'niveau_urgence' => $this->faker->randomElement(['normale', 'elevee', 'critique']),
            'statut' => 'envoyee',
            'date_heure' => $this->faker->dateTimeBetween('-1 days', 'now'),
            'telephone_contact' => $this->faker->phoneNumber(),
            'point_rdv' => $this->faker->optional()->streetAddress(),
        ];
    }
}
