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
        Schema::create('selecciones', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');             // Ej: Selección de España
            $table->string('pais');               // Ej: España
            $table->string('codigo_fifa', 3)      // Ej: ESP, ARG, BRA
                ->nullable();
            $table->string('entrenador')->nullable();

            // Relación con confederaciones
            $table->foreignId('confederacion_id')
                ->nullable()
                ->constrained('confederaciones')
                ->nullOnDelete();

            // Bandera / escudo de selección
            $table->string('bandera')->nullable(); // ruta en storage

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('selecciones');
    }
};
