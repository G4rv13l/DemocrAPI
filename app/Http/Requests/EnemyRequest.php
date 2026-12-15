<?php

namespace App\Http\Requests;

use App\Enums\Faction;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// Règles de validation communes à l'API et au formulaire du site,
// pour l'ajout (POST) comme pour la modification (PUT).
class EnemyRequest extends FormRequest
{
    public function authorize(): bool
    {
        // L'autorisation est déjà gérée par la clé d'API (middleware CheckApiKey)
        return true;
    }

    public function rules(): array
    {
        // Liste des identifiants acceptés : terminids, automatons, illuminate
        $factions = array_map(fn (Faction $faction) => $faction->slug(), Faction::enemies());

        // Lors d'une modification, l'ennemi modifié ne doit pas bloquer
        // la règle "nom unique" avec son propre nom
        $enemy = $this->route('enemy');

        return [
            'name' => ['required', 'string', 'max:100', Rule::unique('enemies', 'name')->ignore($enemy)],
            'faction' => ['required', 'string', Rule::in($factions)],
            'description' => ['nullable', 'string', 'max:2000'],
            'health' => ['nullable', 'integer', 'min:1', 'max:1000000'],
        ];
    }

    // Données prêtes à être enregistrées : l'identifiant de faction
    // ("terminids") est remplacé par l'enum correspondant
    public function enemyData(): array
    {
        $data = $this->safe()->only(['name', 'description', 'health']);
        $data['faction'] = Faction::fromSlug($this->input('faction'));

        return $data;
    }
}
