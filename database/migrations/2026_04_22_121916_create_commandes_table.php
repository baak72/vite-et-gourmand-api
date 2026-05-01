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
        Schema::create('commandes', function (Blueprint $table) {
            $table->id('numero_commande');
            $table->date('date_commande');
            $table->date('date_prestation');
            $table->string('heure_livraison', 50);
            $table->string('lieu_livraison', 255);
            $table->decimal('prix_menu', 10, 2);
            $table->integer('nombre_personne');
            $table->decimal('prix_livraison', 10, 2)->default(0.00);
            $table->string('statut', 50)->default('en attente');
            $table->boolean('pret_materiel')->default(false);
            $table->boolean('restitution_materiel')->default(false);

            // Clés étrangères
            $table->unsignedBigInteger('utilisateur_id');
            $table->unsignedBigInteger('menu_id');

            $table->foreign('utilisateur_id')->references('utilisateur_id')->on('utilisateurs');
            $table->foreign('menu_id')->references('menu_id')->on('menus');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commandes');
    }
};
