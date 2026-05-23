<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('federaciones', function (Blueprint $table) {
            $table->foreignId('confederacion_id')
                  ->nullable()
                  ->after('sigla')
                  ->constrained('confederaciones')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('federaciones', function (Blueprint $table) {
            $table->dropForeign(['confederacion_id']);
            $table->dropColumn('confederacion_id');
        });
    }
};
