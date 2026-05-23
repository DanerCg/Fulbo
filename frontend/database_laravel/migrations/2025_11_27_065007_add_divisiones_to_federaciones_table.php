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
        Schema::table('federaciones', function (Blueprint $table) {
            $table->text('divisiones')->nullable()->after('logo'); // o after('sigla') si prefieres
        });
    }

    public function down(): void
    {
        Schema::table('federaciones', function (Blueprint $table) {
            $table->dropColumn('divisiones');
        });
    }
};
