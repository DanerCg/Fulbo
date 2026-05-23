<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('competiciones', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');             // Ej: "Liga Profesional"
            $table->string('temporada')->nullable(); // Ej: "2024"
            $table->string('pais')->nullable();      // Opcional
            $table->string('categoria')->nullable(); // Ej: "Primera División", "Sub-20"
            $table->text('descripcion')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('competiciones');
    }
};
