<?php

use App\Http\Controllers\Api\EnemyController;
use App\Http\Controllers\Api\FactionController;
use App\Http\Controllers\Api\PlanetController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Toutes les routes de ce fichier sont automatiquement préfixées par /api
// (configuré dans bootstrap/app.php)

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/ping', function () {
    return response()->json(['status' => 'ok']);
});

// --- Planètes ---

// Liste de toutes les planètes
Route::get('/planets', [PlanetController::class, 'index']);

// Une seule planète, à partir de son index dans le jeu (ex. /api/planets/1).
// {planet:game_index} demande à Laravel de chercher dans la colonne game_index
// plutôt que dans l'id, puis de passer la planète trouvée au contrôleur.
// Si aucune planète ne correspond, Laravel renvoie une 404.
Route::get('/planets/{planet:game_index}', [PlanetController::class, 'show']);

// --- Factions ---

// Liste des factions ennemies
Route::get('/factions', [FactionController::class, 'index']);

// Ennemis d'une faction (ex. /api/factions/terminids/enemies)
Route::get('/factions/{faction}/enemies', [FactionController::class, 'enemies']);

// --- Ennemis (bestiaire) ---

// Lecture publique
Route::get('/enemies', [EnemyController::class, 'index']);
Route::get('/enemies/{enemy}', [EnemyController::class, 'show']);

// Écriture : clé d'API obligatoire (en-tête X-API-Key)
Route::middleware('api.key')->group(function () {
    Route::post('/enemies', [EnemyController::class, 'store']);
    Route::put('/enemies/{enemy}', [EnemyController::class, 'update']);
    Route::delete('/enemies/{enemy}', [EnemyController::class, 'destroy']);
});
