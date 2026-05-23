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
        Schema::create('partidos', function (Blueprint $table) {
            $table->id();

            // FK competencia
            $table->foreignId('competicion_id')
                ->constrained('competiciones')
                ->onDelete('cascade');

            // FK equipos
            $table->foreignId('equipo_local_id')
                ->constrained('equipos')
                ->onDelete('cascade');

            $table->foreignId('equipo_visitante_id')
                ->constrained('equipos')
                ->onDelete('cascade');

            // Información del partido
            $table->dateTime('fecha')->nullable();
            $table->string('estadio')->nullable();

            // Fase del torneo (Cuartos, semifinal, jornada 1, etc)
            $table->string('fase')->nullable();

            // Estado del partido
            $table->enum('estado_partido', ['programado', 'en_juego', 'finalizado'])
                ->default('programado');

            // Marcador
            $table->integer('marcador_local')->nullable();
            $table->integer('marcador_visitante')->nullable();

            // Notas
            $table->text('notas')->nullable();

            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partidos');
    }
};
