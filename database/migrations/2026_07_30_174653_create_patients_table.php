<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('professionnel_id')->nullable()->constrained('users')->nullOnDelete();
            // Lie ce patient à SON PROPRE compte utilisateur quand il pratique en
            // autonomie (rôle "personnel"), distinct de professionnel_id qui désigne
            // le kiné/médecin qui suit ce patient. Un patient peut avoir les deux,
            // un seul, ou aucun (patient purement administré par un professionnel).
            $table->foreignId('compte_id')->nullable()->constrained('users')->nullOnDelete();

            $table->string('nom');
            $table->string('prenom');
            $table->date('date_naissance')->nullable();
            $table->enum('sexe', ['M', 'F', 'autre'])->nullable();
            $table->string('numero_dossier')->nullable()->unique();

            $table->string('pathologie')->nullable();
            $table->text('antecedents')->nullable();
            $table->enum('main_dominante', ['droite', 'gauche', 'ambidextre'])->nullable();
            $table->enum('main_atteinte', ['droite', 'gauche', 'deux_mains', 'aucune'])->nullable();
            $table->string('phase_reeducation')->nullable();
            $table->text('objectifs_reeducation')->nullable();
            $table->string('telephone')->nullable();
            $table->text('notes_medicales')->nullable();

            $table->boolean('actif')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['nom', 'prenom']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
