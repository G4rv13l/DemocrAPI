<?php

namespace App\Http\Controllers;

use App\Enums\Faction;
use App\Http\Requests\EnemyRequest;
use App\Models\Enemy;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

// Pages du bestiaire sur le site : liste, fiche, et formulaires
// d'ajout, de modification et de suppression (protégés par la clé d'API).
class EnemyController extends Controller
{
    // Liste des ennemis, regroupés par faction
    public function index(): View
    {
        // groupBy range les ennemis dans un tableau par numéro de faction
        $enemies = Enemy::orderBy('name')->get()->groupBy(fn (Enemy $enemy) => $enemy->faction->value);

        return view('enemies.index', [
            'factions' => Faction::enemies(),
            'enemies' => $enemies,
        ]);
    }

    public function show(Enemy $enemy): View
    {
        return view('enemies.show', ['enemy' => $enemy]);
    }

    // Formulaire vide pour un nouvel ennemi
    public function create(): View
    {
        return view('enemies.form', [
            'enemy' => new Enemy,
            'factions' => Faction::enemies(),
        ]);
    }

    // Reçoit le formulaire d'ajout (POST)
    public function store(EnemyRequest $request): RedirectResponse
    {
        $enemy = Enemy::create($request->enemyData());

        return redirect()->route('enemies.show', $enemy)->with('status', 'Enemy added.');
    }

    // Formulaire pré-rempli pour modifier un ennemi
    public function edit(Enemy $enemy): View
    {
        return view('enemies.form', [
            'enemy' => $enemy,
            'factions' => Faction::enemies(),
        ]);
    }

    // Reçoit le formulaire de modification (PUT)
    public function update(EnemyRequest $request, Enemy $enemy): RedirectResponse
    {
        $enemy->update($request->enemyData());

        return redirect()->route('enemies.show', $enemy)->with('status', 'Enemy updated.');
    }

    // Reçoit le formulaire de suppression (DELETE)
    public function destroy(Enemy $enemy): RedirectResponse
    {
        $enemy->delete();

        return redirect()->route('enemies.index')->with('status', "{$enemy->name} deleted.");
    }
}
