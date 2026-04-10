<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('torneos', function (Blueprint $table) {
            
            if (!Schema::hasColumn('torneos', 'immagine')) {
                $table->string('immagine')->nullable();
            }

            if (!Schema::hasColumn('torneos', 'attivo')) {
                $table->boolean('attivo')->default(true);
            }

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
