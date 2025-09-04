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
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();

            // Assure-toi que "clients", "itineraires" et "vehicules" existent déjà
            $table->unsignedBigInteger('client_id');
            $table->unsignedBigInteger('itineraire_id');
            $table->unsignedBigInteger('vehicule_id')->nullable();

            $table->date('date');
            $table->integer('nb_places');
            $table->timestamps();

            // Contraintes de clés étrangères
            $table->foreign('client_id')
                  ->references('id')->on('clients')
                  ->onDelete('cascade');

            $table->foreign('itineraire_id')
                  ->references('id')->on('itineraires')
                  ->onDelete('cascade');

            $table->foreign('vehicule_id')
                  ->references('id')->on('vehicules')
                  ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
