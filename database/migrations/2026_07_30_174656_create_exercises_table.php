<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exercises', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->enum('type', ['melodie', 'libre'])->default('melodie');
            $table->enum('mode_main', ['droite', 'gauche', 'deux_mains'])->default('droite');
            $table->enum('niveau', ['1_touche', '2_touches', '3_touches', 'multi_touches'])->default('1_touche');
            $table->text('description')->nullable();

            // Séquence : liste ordonnée d'étapes [{"main":"droite","doigts":["index"]}]
            $table->json('sequence')->nullable();

            // Progression automatique entre exercices (moteur adaptatif).
            $table->unsignedInteger('ordre_progression')->default(1);
            $table->unsignedTinyInteger('seuil_reussite_pourcent')->default(80);
            $table->foreignId('exercise_suivant_id')->nullable()->constrained('exercises')->nullOnDelete();

            $table->boolean('actif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exercises');
    }
};
