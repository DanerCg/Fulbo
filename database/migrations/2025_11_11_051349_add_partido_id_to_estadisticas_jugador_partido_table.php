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
    Schema::table('estadisticas_jugador_partido', function (Blueprint $table) {
        $table->foreignId('partido_id')
              ->nullable()
              ->constrained('partidos')
              ->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('estadisticas_jugador_partido', function (Blueprint $table) {
            //
        });
    }
};
