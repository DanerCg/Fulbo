<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('competiciones', function (Blueprint $table) {
            // Si ya no quieres estos campos, los eliminamos
            $table->dropColumn(['pais', 'categoria', 'descripcion', 'ambito']);

            // === NUEVOS CAMPOS DE CONFIGURACIÓN ===
            $table->string('formato', 20)->default('liga'); // liga, copa, liguilla, mixto, etc.
            $table->string('formato_extra', 50)->nullable(); // “todos-contra-todos”, “ida-vuelta”, etc.

            // qué niveles de división pueden participar
            $table->unsignedTinyInteger('nivel_minimo')->nullable(); // 1 = primera, 2 = segunda...
            $table->unsignedTinyInteger('nivel_maximo')->nullable();

            // banderas extra
            $table->boolean('es_oficial')->default(true);
            $table->boolean('es_internacional')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('competiciones', function (Blueprint $table) {
            // Quitamos los nuevos campos
            $table->dropColumn([
                'formato',
                'formato_extra',
                'nivel_minimo',
                'nivel_maximo',
                'es_oficial',
                'es_internacional',
            ]);

            // Volvemos a crear los antiguos por si haces rollback
            $table->string('pais', 100)->nullable();
            $table->string('categoria', 100)->nullable();
            $table->text('descripcion')->nullable();
            $table->string('ambito', 50)->nullable(); // nacional / internacional
        });
    }
};
