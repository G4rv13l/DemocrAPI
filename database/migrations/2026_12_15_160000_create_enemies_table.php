<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enemies', function (Blueprint $table) {
            $table->id();

            // Nom de l'ennemi, unique dans tout le bestiaire
            $table->string('name', 100)->unique();

            // Faction de l'ennemi : même numéro que l'enum Faction
            // (2 Terminides, 3 Automates, 4 Illuminés). Pas de table "factions",
            // c'est l'enum qui sert de référence.
            $table->unsignedTinyInteger('faction');

            $table->text('description')->nullable();

            // Points de vie, facultatifs (toutes les valeurs ne sont pas connues)
            $table->unsignedInteger('health')->nullable();

            $table->timestamps();

            // Accélère le filtre par faction (/api/enemies?faction=terminids)
            $table->index('faction');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enemies');
    }
};
