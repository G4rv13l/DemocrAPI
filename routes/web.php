<?php

use App\Http\Controllers\EnemyController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PlanetController;
use Illuminate\Support\Facades\Route;

// Page d'accueil
Route::get('/', [HomeController::class, 'index'])->name('home');

// Liste des planètes (route nommée : planets.index)
Route::get('/planets', [PlanetController::class, 'index'])->name('planets.index');

// Détail d'une planète, {planet} est le numéro de la planète dans le jeu (game_index)
Route::get('/planets/{planet:game_index}', [PlanetController::class, 'show'])->name('planets.show');

// --- Bestiaire ---
// "create" et "edit" doivent être déclarées avant {enemy},
// sinon Laravel prendrait le mot "create" pour un identifiant d'ennemi.
Route::get('/enemies', [EnemyController::class, 'index'])->name('enemies.index');
Route::get('/enemies/create', [EnemyController::class, 'create'])->name('enemies.create');
Route::get('/enemies/{enemy}/edit', [EnemyController::class, 'edit'])->name('enemies.edit');
Route::get('/enemies/{enemy}', [EnemyController::class, 'show'])->name('enemies.show');

// Ajout (POST), modification (PUT) et suppression (DELETE) : clé d'API obligatoire.
// Un formulaire HTML ne sait envoyer que GET ou POST : pour PUT et DELETE,
// on ajoute @method('PUT') ou @method('DELETE') dans le formulaire.
Route::middleware('api.key')->group(function () {
    Route::post('/enemies', [EnemyController::class, 'store'])->name('enemies.store');
    Route::put('/enemies/{enemy}', [EnemyController::class, 'update'])->name('enemies.update');
    Route::delete('/enemies/{enemy}', [EnemyController::class, 'destroy'])->name('enemies.destroy');
});
