<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('confederaciones', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');          
            $table->string('codigo', 20);      
            $table->string('region')->nullable(); 
            $table->string('logo')->nullable();   
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('confederaciones');
    }
};
