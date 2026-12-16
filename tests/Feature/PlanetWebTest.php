<?php

namespace Tests\Feature;

use App\Models\Planet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlanetWebTest extends TestCase
{
    use RefreshDatabase;

    private function createPlanet(array $attributes = []): Planet
    {
        return Planet::create(array_merge([
            'game_index' => 1,
            'name' => 'Klen Dahth II',
            'owner' => 2,
            'health' => 750000,
            'max_health' => 1000000,
            'war_synced_at' => now(),
        ], $attributes));
    }

    public function test_the_detail_page_shows_the_liberation(): void
    {
        // Santé à 75 % : la libération est à 25 %
        $this->createPlanet();

        $this->get('/planets/1')
            ->assertOk()
            ->assertSee('Liberation')
            ->assertSee('25 %')
            ->assertDontSee('Health');
    }

    public function test_a_planet_held_by_humans_is_fully_liberated(): void
    {
        $planet = $this->createPlanet(['owner' => 1, 'health' => 1000000]);

        $this->assertSame(100, $planet->liberation());
    }

    public function test_the_liberation_is_unknown_without_max_health(): void
    {
        $planet = $this->createPlanet(['max_health' => null]);

        $this->assertNull($planet->liberation());
    }
}
