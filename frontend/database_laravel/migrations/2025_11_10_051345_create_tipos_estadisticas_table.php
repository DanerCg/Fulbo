<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tipos_estadisticas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre'); // Ej: Pases completados
            $table->enum('tipo', ['simple', 'porcentaje', 'proporcion', 'decimal']);
            $table->string('unidad')->nullable(); // Ej: %, km, min, goles
            $table->text('descripcion')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tipos_estadisticas');
    }
};
