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
        Schema::table('tacticas_predefinidas', function (Blueprint $table) {

            $table->foreignId('estilo_ofensivo_id')
                ->nullable()
                ->constrained('estilos_ofensivos')
                ->nullOnDelete();

            $table->foreignId('estilo_defensivo_id')
                ->nullable()
                ->constrained('estilos_defensivos')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tacticas_predefinidas', function (Blueprint $table) {
            //
        });
    }
};
