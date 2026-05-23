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
        Schema::table('divisiones', function (Blueprint $table) {
            $table->unsignedTinyInteger('nivel')->default(1)->after('categoria');
            // 1 = Primera, 2 = Segunda, etc.
        });
    }

    public function down(): void
    {
        Schema::table('divisiones', function (Blueprint $table) {
            $table->dropColumn('nivel');
        });
    }
};
