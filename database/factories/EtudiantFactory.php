<?php

namespace Database\Factories;

use App\Models\Etudiant;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class EtudiantFactory extends Factory
{
    protected $model = Etudiant::class;

    public function definition()
    {
        return [
            'user_id' => User::factory(['role' => 'etudiant']),
            'nom' => $this->faker->lastName,
            'prenom' => $this->faker->firstName,
            'code_permanent' => 'ETU' . $this->faker->unique()->numberBetween(10000, 99999),
            'telephone' => $this->faker->phoneNumber,
            'email' => $this->faker->unique()->safeEmail,
            'classe' => $this->faker->randomElement(['L1', 'L2', 'L3', 'M1', 'M2']),
            'filiere' => $this->faker->randomElement(['Informatique', 'Mathématiques', 'Physique', 'Chimie']),
            'date_naissance' => $this->faker->dateTimeBetween('-30 years', '-18 years'),
            'lieu_naissance' => $this->faker->city,
            'adresse' => $this->faker->address,
        ];
    }
}
