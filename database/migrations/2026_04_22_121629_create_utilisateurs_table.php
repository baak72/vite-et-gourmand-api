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
        Schema::create('utilisateurs', function (Blueprint $table) {
            $table->id('utilisateur_id');
            $table->string('nom', 100);
            $table->string('prenom', 100);
            $table->string('email', 191)->unique();
            $table->string('password', 255);
            $table->string('telephone', 20);
            $table->string('adresse_postale')->nullable();
            $table->string('ville', 100)->nullable();
            $table->string('pays', 100)->nullable()->default('France');
            $table->boolean('est_actif')->default(true);
            $table->unsignedBigInteger('role_id')->default(3); // 3 pour 'Client'
            $table->foreign('role_id')->references('role_id')->on('roles');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('utilisateurs');
    }
};