<?php

namespace Tests\Feature;

use App\Enums\Faction;
use App\Models\Enemy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EnemyWebTest extends TestCase
{
    use RefreshDatabase;

    private const KEY = 'test-key';

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.democrapi.api_key' => self::KEY]);
    }

    public function test_the_bestiary_lists_enemies_by_faction(): void
    {
        Enemy::factory()->create(['name' => 'Charger', 'faction' => Faction::Terminids]);

        $this->get('/enemies')
            ->assertOk()
            ->assertSee('Terminids')
            ->assertSee(Faction::Terminids->description())
            ->assertSee('Charger')
            ->assertSee('No Automatons in the bestiary yet.');
    }

    public function test_the_forms_are_displayed(): void
    {
        $enemy = Enemy::factory()->create(['name' => 'Charger']);

        $this->get('/enemies/create')->assertOk()->assertSee('Add an enemy');
        $this->get("/enemies/{$enemy->id}/edit")->assertOk()->assertSee('Edit Charger')->assertSee('Delete');
    }

    public function test_the_form_adds_an_enemy_with_a_valid_key(): void
    {
        $this->post('/enemies', [
            'name' => 'Charger',
            'faction' => 'terminids',
            'api_key' => self::KEY,
        ])->assertRedirect();

        $this->assertDatabaseHas('enemies', ['name' => 'Charger']);
    }

    public function test_the_form_refuses_a_wrong_key(): void
    {
        $this->from('/enemies/create')->post('/enemies', [
            'name' => 'Charger',
            'faction' => 'terminids',
            'api_key' => 'wrong',
        ])->assertRedirect('/enemies/create')->assertSessionHasErrors('api_key');

        $this->assertDatabaseCount('enemies', 0);
    }

    public function test_the_form_updates_an_enemy(): void
    {
        $enemy = Enemy::factory()->create(['name' => 'Charger']);

        $this->put("/enemies/{$enemy->id}", [
            'name' => 'Spore Charger',
            'faction' => 'terminids',
            'api_key' => self::KEY,
        ])->assertRedirect("/enemies/{$enemy->id}");

        $this->assertSame('Spore Charger', $enemy->fresh()->name);
    }

    public function test_the_form_deletes_an_enemy(): void
    {
        $enemy = Enemy::factory()->create();

        $this->delete("/enemies/{$enemy->id}", ['api_key' => self::KEY])->assertRedirect('/enemies');

        $this->assertModelMissing($enemy);
    }
}
