<?php

namespace Tests\Feature;

use App\Enums\Faction;
use App\Models\Enemy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_home_page_is_displayed(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('The galactic war, served as JSON.')
            ->assertSee('La guerre galactique, servie en JSON.')
            ->assertSee('/api/factions/{faction}/enemies');
    }

    public function test_it_links_to_the_other_pages(): void
    {
        $this->get('/')
            ->assertSee(route('planets.index'))
            ->assertSee(route('enemies.index').'#terminids');
    }

    public function test_it_counts_the_enemies_of_each_faction(): void
    {
        Enemy::factory()->count(2)->create(['faction' => Faction::Terminids]);

        $this->get('/')->assertSee('2 enemies in the bestiary');
    }

    public function test_the_json_example_uses_a_real_enemy(): void
    {
        $enemy = Enemy::factory()->create(['name' => 'Charger']);

        $this->get('/')
            ->assertSee("/api/enemies/{$enemy->id}")
            ->assertSee('Charger');
    }

    public function test_the_logo_of_other_pages_links_to_home(): void
    {
        $this->get('/planets')->assertSee('class="logo" href="'.route('home').'"', false);
    }
}
