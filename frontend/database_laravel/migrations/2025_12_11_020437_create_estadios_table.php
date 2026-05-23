<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('estadios', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 255);
            $table->string('ciudad', 255);
            $table->string('pais', 100);
            $table->string('imagen')->nullable();
            
            // Relación con equipo (opcional)
            $table->foreignId('equipo_id')
                  ->nullable()
                  ->constrained('equipos')
                  ->onDelete('set null');
                  
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estadios');
    }
};