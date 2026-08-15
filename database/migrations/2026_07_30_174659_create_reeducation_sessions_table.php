<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reeducation_sessions', function (Blueprint $table) {
            $table->id();
            // Nullable : le mode invité/démo n'a pas de patient réel.
            $table->foreignId('patient_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('exercise_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('cree_par_id')->nullable()->constrained('users')->nullOnDelete();

            $table->enum('mode', ['main_droite', 'main_gauche', 'deux_mains'])->default('main_droite');
            $table->enum('niveau', ['1_touche', '2_touches', '3_touches', 'multi_touches'])->default('1_touche');
            $table->enum('type_exercice', ['melodie', 'libre'])->default('melodie');
            $table->enum('type_connexion', ['usb', 'bluetooth'])->nullable();

            // Temps de réponse accordé par étape avant échec automatique (timeout).
            $table->unsignedSmallInteger('delai_reponse_secondes')->default(8);
            // Nombre de tentatives ("refaire l'essai") autorisées avant échec définitif d'une étape.
            $table->unsignedTinyInteger('max_tentatives')->default(3);

            $table->enum('statut', ['en_cours', 'en_pause', 'terminee', 'abandonnee'])->default('en_cours');

            $table->dateTime('date_debut')->useCurrent();
            $table->dateTime('date_fin')->nullable();

            $table->unsignedInteger('nb_reponses_correctes')->default(0);
            $table->unsignedInteger('nb_erreurs')->default(0);
            $table->unsignedInteger('nb_etapes_total')->default(0);
            $table->unsignedInteger('temps_moyen_reaction_ms')->nullable();
            $table->unsignedInteger('temps_total_ms')->nullable();
            $table->decimal('pourcentage_reussite', 5, 2)->nullable();

            $table->timestamps();

            $table->index(['patient_id', 'date_debut']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reeducation_sessions');
    }
};
