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
        Schema::table('estadisticas_jugador_partido', function (Blueprint $table) {
            // 1️⃣ Primero agregar columna permitiendo NULL temporalmente
            $table->unsignedBigInteger('partido_id')->nullable()->after('valor');
        });

        // 2️⃣ Luego agregar la FK en otra instrucción
        Schema::table('estadisticas_jugador_partido', function (Blueprint $table) {
            $table->foreign('partido_id')
                ->references('id')
                ->on('partidos')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('estadisticas_jugador_partido', function (Blueprint $table) {
            $table->dropForeign(['partido_id']);
            $table->dropColumn('partido_id');
        });
    }
};
