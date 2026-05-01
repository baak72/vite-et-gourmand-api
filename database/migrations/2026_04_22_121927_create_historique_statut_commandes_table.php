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
        Schema::create('historique_statut_commandes', function (Blueprint $table) {
            $table->id('historique_id');
            $table->string('statut', 50);
            $table->dateTime('date_modification');
            $table->text('motif_modification')->nullable();
            $table->string('mode_contact_employe', 100)->nullable();

            // Clé étrangère
            $table->unsignedBigInteger('numero_commande_id');
            $table->foreign('numero_commande_id')->references('numero_commande')->on('commandes');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historique_statut_commandes');
    }
};
