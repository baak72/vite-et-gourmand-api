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
        Schema::create('avis', function (Blueprint $table) {
            $table->id('avis_id');
            $table->integer('note');
            $table->text('description')->nullable();
            $table->string('statut', 50)->default('en attente');

            // Clés étrangères
            $table->unsignedBigInteger('utilisateur_id');
            $table->unsignedBigInteger('numero_commande');

            $table->foreign('utilisateur_id')->references('utilisateur_id')->on('utilisateurs');
            $table->foreign('numero_commande')->references('numero_commande')->on('commandes');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('avis');
    }
};
