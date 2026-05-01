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
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->string('nom_menu');
            $table->text('description');
            $table->integer('nombre_personne_minimum')->default(1);
            $table->decimal('prix_par_personne', 8, 2);
            $table->string('image')->nullable();
            $table->text('conditions')->nullable(); 
            $table->unsignedBigInteger('theme_id')->nullable(); 
            $table->unsignedBigInteger('regime_id')->nullable(); 
            $table->integer('quantite_restante')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};