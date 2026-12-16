<?php

namespace App\Models;

use App\Enums\Faction;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'game_index',
    'name',
    'sector',
    'biome_slug',
    'biome_description',
    'environmentals',
    'owner',
    'health',
    'max_health',
    'regen_per_second',
    'players',
    'position_x',
    'position_y',
    'war_synced_at',
])]
class Planet extends Model
{
    protected function casts(): array
    {
        return [
            'environmentals' => 'array',
            'war_synced_at' => 'datetime',
        ];
    }

    // Renvoie la faction qui contrôle la planète, ou null si elle est inconnue.
    // tryFrom() ne plante pas si le numéro n'existe pas dans l'enum
    // (par exemple si le jeu ajoute une nouvelle faction) : il renvoie null.
    public function faction(): ?Faction
    {
        return $this->owner === null ? null : Faction::tryFrom($this->owner);
    }

    // Avancement de la libération en % (0 à 100), ou null si on ne peut pas le calculer.
    // La "santé" d'une planète, c'est l'emprise de la faction qui la contrôle :
    // libération = 100 - santé en %.
    // Une planète contrôlée par les Humains est déjà libérée : 100 %.
    public function liberation(): ?int
    {
        if ($this->faction() === Faction::Humans) {
            return 100;
        }

        if (! $this->max_health || $this->health === null) {
            return null;
        }

        return (int) round(100 - $this->health / $this->max_health * 100);
    }
}
