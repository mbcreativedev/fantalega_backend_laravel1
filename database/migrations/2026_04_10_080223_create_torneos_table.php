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
        Schema::create('torneos', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->text('descrizione')->nullable();

            $table->integer('quota_iscrizione')->default(0);
            $table->integer('montepremi')->default(0);
            $table->integer('posti_max')->default(10);

            $table->string('immagine')->nullable();

            $table->date('data_inizio')->nullable();
            $table->date('data_fine')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('torneos');
    }
};
