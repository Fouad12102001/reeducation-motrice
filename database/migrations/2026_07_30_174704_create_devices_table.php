<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('devices', function (Blueprint $table) {
            $table->id();
            $table->enum('cote', ['droite', 'gauche']);
            $table->enum('type_connexion', ['usb', 'bluetooth']);
            $table->string('identifiant')->nullable();
            $table->enum('statut', ['connecte', 'deconnecte'])->default('deconnecte');
            $table->unsignedTinyInteger('dernier_volume')->nullable();
            $table->timestamp('derniere_activite')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('devices');
    }
};
