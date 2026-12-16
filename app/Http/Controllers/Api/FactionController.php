<?php

namespace App\Http\Controllers\Api;

use App\Enums\Faction;
use App\Http\Controllers\Controller;
use App\Http\Resources\EnemyResource;
use App\Models\Enemy;

/**
 * Routes de l'API pour les factions ennemies.
 *
 * Les factions ne sont pas en base : elles viennent de l'enum Faction.
 */
class FactionController extends Controller
{
    /**
     * GET /api/factions
     *
     * Renvoie les trois factions ennemies.
     */
    public function index()
    {
        $factions = array_map(fn (Faction $faction) => [
            'slug' => $faction->slug(),
            'name' => $faction->label(),
            'description' => $faction->description(),
        ], Faction::enemies());

        return response()->json(['data' => $factions]);
    }

    /**
     * GET /api/factions/{faction}/enemies (ex. /api/factions/terminids/enemies)
     *
     * Renvoie les ennemis d'une faction, triés par nom.
     * Répond 404 si la faction n'existe pas ou n'est pas une faction ennemie.
     */
    public function enemies(string $faction)
    {
        $found = Faction::fromSlug($faction);

        if (! in_array($found, Faction::enemies(), true)) {
            abort(404);
        }

        $enemies = Enemy::where('faction', $found)->orderBy('name')->get();

        return EnemyResource::collection($enemies);
    }
}
