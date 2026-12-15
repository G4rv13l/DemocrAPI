<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Transforme un ennemi de la base en JSON pour l'API publique.
 */
class EnemyResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            // La faction est un enum : on renvoie son identifiant (ex. "terminids")
            'faction' => $this->faction->slug(),
            'description' => $this->description,
            'health' => $this->health,
        ];
    }
}
