<?php

namespace Tests\Feature;

use App\Enums\Faction;
use App\Models\Enemy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EnemyApiTest extends TestCase
{
    use RefreshDatabase;

    private const KEY = 'test-key';

    protected function setUp(): void
    {
        parent::setUp();

        // Clé d'API utilisée pendant les tests, à la place de celle du .env
        config(['services.democrapi.api_key' => self::KEY]);
    }

    private function validData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Stalker',
            'faction' => 'terminids',
            'description' => 'Invisible bug.',
            'health' => 1200,
        ], $overrides);
    }

    public function test_it_lists_enemies(): void
    {
        Enemy::factory()->count(3)->create();

        $this->getJson('/api/enemies')
            ->assertOk()
            ->assertJsonCount(3, 'data')
            ->assertJsonStructure(['data' => [['id', 'name', 'faction', 'description', 'health']]]);
    }

    public function test_it_filters_enemies_by_faction(): void
    {
        Enemy::factory()->create(['faction' => Faction::Terminids]);
        Enemy::factory()->create(['faction' => Faction::Automatons]);

        $this->getJson('/api/enemies?faction=automatons')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.faction', 'automatons');
    }

    public function test_an_unknown_faction_filter_returns_422(): void
    {
        $this->getJson('/api/enemies?faction=cyborgs')->assertStatus(422);
    }

    public function test_it_shows_one_enemy(): void
    {
        $enemy = Enemy::factory()->create(['name' => 'Hulk', 'faction' => Faction::Automatons]);

        $this->getJson("/api/enemies/{$enemy->id}")
            ->assertOk()
            ->assertJsonPath('data.name', 'Hulk')
            ->assertJsonPath('data.faction', 'automatons');
    }

    public function test_an_unknown_enemy_returns_a_clean_404(): void
    {
        $this->getJson('/api/enemies/999')
            ->assertNotFound()
            ->assertExactJson(['message' => 'Sweet liberty! Resource not found!']);
    }

    public function test_post_creates_an_enemy_with_a_valid_key(): void
    {
        $this->postJson('/api/enemies', $this->validData(), ['X-API-Key' => self::KEY])
            ->assertCreated()
            ->assertJsonPath('data.name', 'Stalker')
            ->assertJsonPath('data.faction', 'terminids');

        $this->assertDatabaseHas('enemies', ['name' => 'Stalker', 'faction' => Faction::Terminids->value]);
    }

    public function test_post_without_key_is_refused(): void
    {
        $this->postJson('/api/enemies', $this->validData())->assertUnauthorized();

        $this->assertDatabaseCount('enemies', 0);
    }

    public function test_post_with_a_wrong_key_is_refused(): void
    {
        $this->postJson('/api/enemies', $this->validData(), ['X-API-Key' => 'wrong'])->assertUnauthorized();

        $this->assertDatabaseCount('enemies', 0);
    }

    public function test_writes_are_refused_when_no_key_is_configured(): void
    {
        config(['services.democrapi.api_key' => null]);

        $this->postJson('/api/enemies', $this->validData(), ['X-API-Key' => ''])->assertUnauthorized();
    }

    public function test_post_validates_the_data(): void
    {
        // Les Humains ne sont pas une faction ennemie, le nom est obligatoire
        $this->postJson('/api/enemies', ['faction' => 'humans'], ['X-API-Key' => self::KEY])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'faction']);
    }

    public function test_post_refuses_a_duplicate_name(): void
    {
        Enemy::factory()->create(['name' => 'Stalker']);

        $this->postJson('/api/enemies', $this->validData(), ['X-API-Key' => self::KEY])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name']);
    }

    public function test_put_updates_an_enemy(): void
    {
        $enemy = Enemy::factory()->create(['name' => 'Stalker']);

        // Garder le même nom ne doit pas déclencher l'erreur "nom déjà pris"
        $this->putJson("/api/enemies/{$enemy->id}", $this->validData(['faction' => 'illuminate', 'health' => 50]), ['X-API-Key' => self::KEY])
            ->assertOk()
            ->assertJsonPath('data.faction', 'illuminate')
            ->assertJsonPath('data.health', 50);
    }

    public function test_put_without_key_is_refused(): void
    {
        $enemy = Enemy::factory()->create(['name' => 'Stalker', 'health' => 10]);

        $this->putJson("/api/enemies/{$enemy->id}", $this->validData(['health' => 50]))->assertUnauthorized();

        $this->assertSame(10, $enemy->fresh()->health);
    }

    public function test_delete_removes_an_enemy(): void
    {
        $enemy = Enemy::factory()->create();

        $this->deleteJson("/api/enemies/{$enemy->id}", [], ['X-API-Key' => self::KEY])->assertNoContent();

        $this->assertModelMissing($enemy);
    }

    public function test_delete_without_key_is_refused(): void
    {
        $enemy = Enemy::factory()->create();

        $this->deleteJson("/api/enemies/{$enemy->id}")->assertUnauthorized();

        $this->assertModelExists($enemy);
    }
}
