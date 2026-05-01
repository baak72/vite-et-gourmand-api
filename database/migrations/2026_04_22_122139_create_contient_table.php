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
        Schema::create('contient', function (Blueprint $table) {
            $table->unsignedBigInteger('plat_id');
            $table->unsignedBigInteger('allergene_id');

            $table->foreign('plat_id')->references('plat_id')->on('plats')->onDelete('cascade');
            $table->foreign('allergene_id')->references('allergene_id')->on('allergenes')->onDelete('cascade');

            $table->primary(['plat_id', 'allergene_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contient');
    }
};
