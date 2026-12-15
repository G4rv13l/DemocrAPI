<?php

namespace Database\Factories;

use App\Enums\Faction;
use Illuminate\Database\Eloquent\Factories\Factory;

// Fabrique des ennemis aléatoires pour les tests
class EnemyFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(2, true),
            'faction' => fake()->randomElement(Faction::enemies()),
            'description' => fake()->sentence(),
            'health' => fake()->numberBetween(100, 5000),
        ];
    }
}
