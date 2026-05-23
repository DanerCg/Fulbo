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
            $table->unsignedBigInteger('equipo_id')->nullable()->after('nombre');
            $table->unsignedBigInteger('alineacion_id')->nullable()->after('equipo_id');

            $table->foreign('equipo_id')->references('id')->on('equipos')->onDelete('set null');
            $table->foreign('alineacion_id')->references('id')->on('alineaciones')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('tacticas_predefinidas', function (Blueprint $table) {
            $table->dropForeign(['equipo_id']);
            $table->dropForeign(['alineacion_id']);
            $table->dropColumn(['equipo_id', 'alineacion_id']);
        });
    }
};
