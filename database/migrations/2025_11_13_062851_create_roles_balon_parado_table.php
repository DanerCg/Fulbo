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
        Schema::create('roles_balon_parado', function (Blueprint $table) {
            $table->id();

            $table->foreignId('tactica_predefinida_id')
                ->constrained('tacticas_predefinidas')
                ->cascadeOnDelete();

            $table->foreignId('jugador_id')
                ->constrained('jugadores')
                ->cascadeOnDelete();

            $table->string('tipo_rol'); // Penales, corners, tiros libres, etc.

            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('roles_balon_parado');
    }
};
