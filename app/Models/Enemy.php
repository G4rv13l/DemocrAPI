<?php

namespace App\Models;

use App\Enums\Faction;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name',
    'faction',
    'description',
    'health',
])]
class Enemy extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            // Laravel convertit automatiquement le numéro en base
            // en objet Faction (et inversement à l'enregistrement)
            'faction' => Faction::class,
            'health' => 'integer',
        ];
    }
}
