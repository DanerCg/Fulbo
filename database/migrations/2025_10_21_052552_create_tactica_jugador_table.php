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
        Schema::create('tactica_jugador', function (Blueprint $table) {
            $table->id();
            
            // Foreign key a tácticas predefinidas
            $table->foreignId('tactica_id')
                  ->constrained('tacticas_predefinidas')
                  ->onDelete('cascade');

            // Foreign key a jugadores
            $table->foreignId('jugador_id')
                  ->constrained('jugadores')
                  ->onDelete('cascade');

            $table->string('posicion', 50)->nullable(); // Ej: Portero, Defensa, etc.

            $table->timestamps();

            // Índice único para evitar duplicados de jugador en la misma táctica
            $table->unique(['tactica_id', 'jugador_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tactica_jugador');
    }
};
