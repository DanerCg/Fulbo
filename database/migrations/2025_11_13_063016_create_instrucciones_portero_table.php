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
    Schema::create('instrucciones_portero', function (Blueprint $table) {
        $table->id();

        $table->foreignId('tactica_predefinida_id')
              ->constrained('tacticas_predefinidas')
              ->cascadeOnDelete();

        $table->string('tipo_instruccion'); // Salidas, juego de pies, etc
        $table->string('valor'); // Ej: "Agresivo", "Normal", "Pasivo"

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('instrucciones_portero');
    }
};
