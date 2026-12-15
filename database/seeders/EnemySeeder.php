<?php

namespace Database\Seeders;

use App\Enums\Faction;
use App\Models\Enemy;
use Illuminate\Database\Seeder;

// Remplit le bestiaire avec quelques ennemis de chaque faction.
// Les points de vie sont laissés vides : on ne met que des valeurs vérifiées.
// Lancement : php artisan db:seed --class=EnemySeeder
class EnemySeeder extends Seeder
{
    public function run(): void
    {
        $enemies = [
            Faction::Terminids->value => [
                'Scavenger' => 'Small and fast bug that usually comes in groups.',
                'Hunter' => 'Agile bug that leaps at its target from a distance.',
                'Warrior' => 'Standard melee bug, often escorting larger ones.',
                'Bile Spewer' => 'Spits corrosive bile over a short range.',
                'Charger' => 'Heavily armored bug that charges in a straight line.',
                'Bile Titan' => 'Giant bug that sprays bile and crushes anything under it.',
            ],
            Faction::Automatons->value => [
                'Trooper' => 'Basic infantry robot armed with a rifle.',
                'Berserker' => 'Robot with chainsaw arms that rushes into melee.',
                'Devastator' => 'Armored robot with a shielded front.',
                'Hulk' => 'Large walking robot, weak spot on the back.',
                'Tank' => 'Armored vehicle with a heavy turret.',
                'Factory Strider' => 'Huge walker that deploys more robots.',
            ],
            Faction::Illuminate->value => [
                'Voteless' => 'Former colonists turned into mindless attackers.',
                'Overseer' => 'Armored Illuminate soldier with an energy weapon.',
                'Watcher' => 'Flying scout that calls reinforcements when it spots you.',
                'Harvester' => 'Tall tripod walker protected by an energy shield.',
            ],
        ];

        foreach ($enemies as $faction => $members) {
            foreach ($members as $name => $description) {
                // updateOrCreate : relancer le seeder ne crée pas de doublons
                Enemy::updateOrCreate(
                    ['name' => $name],
                    ['faction' => $faction, 'description' => $description],
                );
            }
        }
    }
}
