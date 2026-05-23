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
        Schema::table('jugadores', function (Blueprint $table) {

            // Nacionalidad
            $table->string('nacionalidad', 80)->nullable()->after('equipo_id');

            // Selección nacional
            $table->foreignId('seleccion_id')
                ->nullable()
                ->constrained('selecciones')
                ->nullOnDelete()
                ->after('nacionalidad');

            // Foto del jugador
            $table->string('foto')->nullable()->after('seleccion_id');
        });
    }

    public function down(): void
    {
        Schema::table('jugadores', function (Blueprint $table) {

            // Eliminar columna foto
            $table->dropColumn('foto');

            // Eliminar foreign key y columna seleccion_id
            $table->dropForeign(['seleccion_id']);
            $table->dropColumn('seleccion_id');

            // Eliminar nacionalidad
            $table->dropColumn('nacionalidad');
        });
    }
};
