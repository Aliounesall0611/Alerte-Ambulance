<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected $model = User::class;

    protected static ?string $password;

    public function definition(): array
    {
        return [
            'name' =>
                fake()->name(),

            'email' =>
                fake()->unique()->safeEmail(),

            'email_verified_at' =>
                now(),

            'password' =>
                static::$password
                ??= Hash::make('password'),

            'remember_token' =>
                Str::random(10),

            'role' =>
                'etudiant',

            'telephone' =>
                fake()->phoneNumber(),

            'photo' =>
                null,

            'is_active' =>
                true,

            'last_login_at' =>
                null,
        ];
    }

    public function administrateur(): static
    {
        return $this->state(
            fn () => [
                'role' =>
                    'administrateur',

                'is_active' =>
                    true,
            ]
        );
    }

    public function ambulancier(): static
    {
        return $this->state(
            fn () => [
                'role' =>
                    'ambulancier',

                'is_active' =>
                    true,
            ]
        );
    }

    public function etudiant(): static
    {
        return $this->state(
            fn () => [
                'role' =>
                    'etudiant',

                'is_active' =>
                    true,
            ]
        );
    }

    public function inactif(): static
    {
        return $this->state(
            fn () => [
                'is_active' =>
                    false,
            ]
        );
    }

    public function unverified(): static
    {
        return $this->state(
            fn () => [
                'email_verified_at' =>
                    null,
            ]
        );
    }
}