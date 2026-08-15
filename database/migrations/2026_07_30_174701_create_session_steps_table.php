<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('session_steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reeducation_session_id')->constrained()->cascadeOnDelete();

            $table->unsignedInteger('ordre');
            $table->json('doigts_attendus');
            $table->json('doigts_presses')->nullable();

            $table->dateTime('affiche_a');
            $table->dateTime('repondu_a')->nullable();

            $table->unsignedInteger('temps_reaction_ms')->nullable();
            $table->unsignedInteger('temps_execution_ms')->nullable();

            $table->boolean('succes')->nullable();
            // Distingue un échec "mauvaise touche" d'un échec "temps écoulé".
            $table->boolean('timeout')->default(false);
            $table->unsignedTinyInteger('nb_tentatives')->default(1);

            $table->timestamps();

            $table->index(['reeducation_session_id', 'ordre']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('session_steps');
    }
};
