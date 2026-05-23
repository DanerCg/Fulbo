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
        Schema::create('competicion_equipo', function (Blueprint $table) {
            $table->id();

            $table->foreignId('competicion_id')
                ->constrained('competiciones')
                ->onDelete('cascade');

            $table->foreignId('equipo_id')
                ->constrained('equipos')
                ->onDelete('cascade');

            // por si luego quieres marcar estado de inscripción
            $table->string('estado', 30)->default('inscrito');
            $table->timestamps();

            $table->unique(['competicion_id', 'equipo_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('competicion_equipo');
    }
};
