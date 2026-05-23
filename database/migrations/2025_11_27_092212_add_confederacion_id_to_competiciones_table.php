<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('competiciones', function (Blueprint $table) {
            $table->foreignId('confederacion_id')
                  ->nullable()
                  ->after('federacion_id') 
                  ->constrained('confederaciones')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('competiciones', function (Blueprint $table) {
            $table->dropForeign(['confederacion_id']);
            $table->dropColumn('confederacion_id');
        });
    }
};
