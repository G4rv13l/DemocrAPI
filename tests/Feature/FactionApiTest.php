<?php

namespace Tests\Feature;

use App\Enums\Faction;
use App\Models\Enemy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FactionApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_lists_the_enemy_factions(): void
    {
        $this->getJson('/api/factions')
            ->assertOk()
            ->assertJsonCount(3, 'data')
            ->assertJsonStructure(['data' => [['slug', 'name', 'description']]])
            ->assertJsonPath('data.0.slug', 'terminids')
            ->assertJsonMissing(['slug' => 'humans']);
    }

    public function test_it_lists_the_enemies_of_one_faction(): void
    {
        Enemy::factory()->create(['name' => 'Charger', 'faction' => Faction::Terminids]);
        Enemy::factory()->create(['name' => 'Bile Spewer', 'faction' => Faction::Terminids]);
        Enemy::factory()->create(['name' => 'Hulk', 'faction' => Faction::Automatons]);

        // Seuls les Terminids, triés par nom
        $this->getJson('/api/factions/terminids/enemies')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.name', 'Bile Spewer')
            ->assertJsonPath('data.1.name', 'Charger');
    }

    public function test_a_faction_without_enemies_returns_an_empty_list(): void
    {
        $this->getJson('/api/factions/illuminate/enemies')
            ->assertOk()
            ->assertJsonCount(0, 'data');
    }

    public function test_an_unknown_faction_returns_a_404(): void
    {
        $this->getJson('/api/factions/martians/enemies')
            ->assertNotFound()
            ->assertExactJson(['message' => 'Sweet liberty! Resource not found!']);
    }

    public function test_humans_are_not_an_enemy_faction(): void
    {
        $this->getJson('/api/factions/humans/enemies')->assertNotFound();
    }
}
