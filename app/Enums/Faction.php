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

    // Présentation courte de la faction (deux lignes), affichée en tête
    // de chaque groupe du bestiaire et renvoyée par GET /api/factions
    public function description(): string
    {
        return match ($this) {
            self::Humans => 'The citizens of Super Earth, defended by the Helldivers.',
            self::Terminids => 'Bug-like creatures that swarm in huge numbers and spread across planets. Weak alone, dangerous in packs: never let them call reinforcements.',
            self::Automatons => 'Ruthless war machines, armed with rockets, lasers and heavy armour. They fight like an army: take cover and destroy their factories.',
            self::Illuminate => 'An ancient alien civilization using advanced technology and mind control. Their shields and psychic powers make them unpredictable opponents.',
        };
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
