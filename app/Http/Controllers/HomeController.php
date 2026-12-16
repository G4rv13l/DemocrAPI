<?php

namespace App\Http\Controllers;

use App\Enums\Faction;
use App\Http\Resources\EnemyResource;
use App\Models\Enemy;
use Illuminate\View\View;

// Page d'accueil du site
class HomeController extends Controller
{
    public function index(): View
    {
        // Nombre d'ennemis par faction, affiché sur les cartes des factions
        $counts = [];
        foreach (Faction::enemies() as $faction) {
            $counts[$faction->value] = Enemy::where('faction', $faction)->count();
        }

        // Exemple de réponse de l'API, construit avec un vrai ennemi de la base
        // (le même format que GET /api/enemies/{id}). null si le bestiaire est vide.
        $enemy = Enemy::orderBy('id')->first();
        $example = $enemy === null ? null : json_encode(
            ['data' => (new EnemyResource($enemy))->resolve()],
            JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE,
        );

        return view('home', [
            'factions' => Faction::enemies(),
            'counts' => $counts,
            'enemy' => $enemy,
            'example' => $example,
        ]);
    }
}
