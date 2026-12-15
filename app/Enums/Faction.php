<?php

namespace App\Enums;

// Liste des factions du jeu, définie à un seul endroit.
// En base, la colonne "owner" des planètes et la colonne "faction" des ennemis
// contiennent le numéro (1 à 4) : chaque "case" associe ce numéro à une faction.
enum Faction: int
{
    case Humans = 1;
    case Terminids = 2;
    case Automatons = 3;
    case Illuminate = 4;

    // Identifiant renvoyé par l'API (ex. "terminids")
    public function slug(): string
    {
        return strtolower($this->name);
    }

    // Nom affiché sur le site (ex. "Terminids")
    public function label(): string
    {
        return $this->name;
    }

    // Retrouve une faction à partir de son identifiant (ex. "terminids").
    // Renvoie null si l'identifiant n'existe pas.
    public static function fromSlug(string $slug): ?self
    {
        foreach (self::cases() as $faction) {
            if ($faction->slug() === strtolower($slug)) {
                return $faction;
            }
        }

        return null;
    }

    // Les factions ennemies (toutes sauf les Humains) :
    // ce sont les seules qui peuvent avoir des membres dans le bestiaire
    public static function enemies(): array
    {
        return [self::Terminids, self::Automatons, self::Illuminate];
    }
}
