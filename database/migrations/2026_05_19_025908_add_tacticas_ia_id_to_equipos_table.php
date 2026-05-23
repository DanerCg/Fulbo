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
    Schema::table('equipos', function (Blueprint $table) {
        $table->integer('tacticas_ia_id')->nullable();
    });
}

    public function down()
{
    Schema::table('equipos', function (Blueprint $table) {
        $table->dropColumn('tacticas_ia_id');
    });
}
};
