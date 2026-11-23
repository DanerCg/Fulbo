<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Activa la extensión de PostgreSQL para búsqueda por similitud de texto (trigramas)
        DB::statement('CREATE EXTENSION IF NOT EXISTS pg_trgm');

        // Índices GIN para acelerar la búsqueda difusa en jugadores
        DB::statement('CREATE INDEX idx_jugadores_nombre_trgm ON jugadores USING gin (nombre gin_trgm_ops)');
        DB::statement('CREATE INDEX idx_jugadores_apellido_trgm ON jugadores USING gin (apellido gin_trgm_ops)');

        // Índice GIN para búsqueda difusa en equipos (por si lo usas después)
        DB::statement('CREATE INDEX idx_equipos_nombre_trgm ON equipos USING gin (nombre gin_trgm_ops)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('DROP INDEX IF EXISTS idx_jugadores_nombre_trgm');
        DB::statement('DROP INDEX IF EXISTS idx_jugadores_apellido_trgm');
        DB::statement('DROP INDEX IF EXISTS idx_equipos_nombre_trgm');
        DB::statement('DROP EXTENSION IF EXISTS pg_trgm');
    }
};