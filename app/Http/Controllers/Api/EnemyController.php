<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\EnemyRequest;
use App\Http\Resources\EnemyResource;
use App\Models\Enemy;

/**
 * Routes de l'API pour le bestiaire.
 *
 * La lecture (GET) est publique. L'ajout, la modification et la suppression
 * demandent une clé d'API (voir le middleware CheckApiKey).
 */
class EnemyController extends Controller
{
    /**
     * GET /api/enemies
     *
     * Renvoie tous les ennemis, triés par faction puis par nom.
     */
    public function index()
    {
        $enemies = Enemy::orderBy('faction')->orderBy('name')->get();

        return EnemyResource::collection($enemies);
    }

    /**
     * GET /api/enemies/{id}
     */
    public function show(Enemy $enemy)
    {
        return new EnemyResource($enemy);
    }

    /**
     * POST /api/enemies : ajoute un ennemi, répond 201 (Created)
     */
    public function store(EnemyRequest $request)
    {
        $enemy = Enemy::create($request->enemyData());

        return (new EnemyResource($enemy))->response()->setStatusCode(201);
    }

    /**
     * PUT /api/enemies/{id} : remplace toutes les données de l'ennemi
     */
    public function update(EnemyRequest $request, Enemy $enemy)
    {
        $enemy->update($request->enemyData());

        return new EnemyResource($enemy);
    }

    /**
     * DELETE /api/enemies/{id} : supprime l'ennemi, répond 204 (No Content)
     */
    public function destroy(Enemy $enemy)
    {
        $enemy->delete();

        return response()->noContent();
    }
}
