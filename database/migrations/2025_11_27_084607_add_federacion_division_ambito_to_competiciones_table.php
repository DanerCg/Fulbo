<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('competiciones', function (Blueprint $table) {
            // 👇 Federación dueña principal de la competición (RFEF, FBF, etc.)
            $table->foreignId('federacion_id')
                  ->nullable()
                  ->constrained('federaciones')
                  ->nullOnDelete();

            // 👇 División/categoría objetivo principal (Primera, Segunda, etc.)
            $table->foreignId('division_id')
                  ->nullable()
                  ->constrained('divisiones')
                  ->nullOnDelete();

            // 👇 Ámbito: local / nacional / internacional
            $table->string('ambito', 20)
                  ->default('nacional')
                  ->after('temporada');

            // (Opcional) si más adelante quieres dejar de usar pais/categoria
            // puedes cambiarlas a nullable con otra migración usando ->change()
            // pero no es obligatorio para que esto funcione.
        });
    }

    public function down(): void
    {
        Schema::table('competiciones', function (Blueprint $table) {
            $table->dropForeign(['federacion_id']);
            $table->dropForeign(['division_id']);

            $table->dropColumn(['federacion_id', 'division_id', 'ambito']);
        });
    }
};
