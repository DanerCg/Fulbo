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
        Schema::create('comparaciones', function (Blueprint $table) {
            $table->id();
            $table->string('equipo_a');
            $table->string('equipo_b');
            $table->json(column: 'estadisticas')->nullable(); // para guardar datos en formato JSON
            $table->date('fecha')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comparaciones');
    }
};
