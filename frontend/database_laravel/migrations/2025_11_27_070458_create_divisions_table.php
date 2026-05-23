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
        Schema::create('divisiones', function (Blueprint $table) {
            $table->id();

            // FK a federaciones
            $table->foreignId('federacion_id')
                ->constrained('federaciones')
                ->cascadeOnDelete();

            $table->string('nombre');              // Ej: "Primera División", "Sub-20"
            $table->string('categoria')->nullable(); // Opcional: "Profesional", "Juvenil"
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('divisiones');
    }
};
