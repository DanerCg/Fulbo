<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class TacticasIAService
{
    private string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = env('TACTICAS_API_URL', 'http://127.0.0.1:8001');
    }

    /**
     * Obtiene recomendaciones tácticas para un partido
     */
    public function obtenerRecomendaciones(int $miEquipoIaId, int $rivalIaId, int $ultimosN = 5): array
    {
        try {
            $response = Http::timeout(10)->post("{$this->baseUrl}/api/recomendaciones/", [
                'equipo_mi_id'    => $miEquipoIaId,
                'equipo_rival_id' => $rivalIaId,
                'ultimos_n'       => $ultimosN,
            ]);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data'    => $response->json(),
                ];
            }

            return [
                'success' => false,
                'error'   => 'Error al obtener recomendaciones: ' . $response->status(),
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'error'   => 'No se pudo conectar con el servidor de IA: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Guarda un partido nuevo en la BD de Python
     */
    public function guardarPartido(array $datos): array
    {
        try {
            $response = Http::timeout(10)->post("{$this->baseUrl}/api/partidos/", $datos);

            if ($response->successful()) {
                return ['success' => true, 'data' => $response->json()];
            }

            return ['success' => false, 'error' => $response->status()];

        } catch (\Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Lista los equipos disponibles en la IA
     */
    public function obtenerEquiposIA(): array
    {
        try {
            $response = Http::timeout(10)->get("{$this->baseUrl}/api/equipos/");
            return $response->successful() ? $response->json() : [];
        } catch (\Exception $e) {
            return [];
        }
    }
}