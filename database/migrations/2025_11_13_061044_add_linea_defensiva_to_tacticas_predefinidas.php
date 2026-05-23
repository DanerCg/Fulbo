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
            $table->tinyInteger('linea_defensiva')->default(3)->after('formacion');
            // 1 = muy retrasada, 5 = muy adelantada
        });
    }

    public function down()
    {
        Schema::table('tacticas_predefinidas', function (Blueprint $table) {
            $table->dropColumn('linea_defensiva');
        });
    }
};
