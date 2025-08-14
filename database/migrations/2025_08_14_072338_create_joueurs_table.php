<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('joueurs', function (Blueprint $table) {
            $table->id();
            $table->string('nom'); // Nom complet du joueur
            $table->date('date_naissance')->nullable(); // Date de naissance
            $table->string('nationalite')->nullable(); // Pays d’origine
            $table->string('poste'); // Gardien, Défenseur, Milieu, Attaquant
            $table->integer('numero_maillot')->nullable(); // Numéro sur le terrain
            $table->float('taille')->nullable(); // En mètres (ex: 1.80)
            $table->float('poids')->nullable(); // En kg
            $table->string('pied_fort')->nullable(); // Gauche, Droit, Ambidextre
            $table->string('photo')->nullable(); // URL ou chemin vers l’image
            $table->unsignedBigInteger('equipe_id')->nullable(); // Clé étrangère vers l’équipe
            $table->foreign('equipe_id')->references('id')->on('equipes')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('joueurs');
    }
};
