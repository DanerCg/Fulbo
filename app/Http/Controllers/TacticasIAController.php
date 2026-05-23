<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Services\TacticasIAService;
use Illuminate\Http\Request;

class TacticasIAController extends Controller
{
    private TacticasIAService $tacticasIA;

    public function __construct(TacticasIAService $tacticasIA)
    {
        $this->tacticasIA = $tacticasIA;
    }

    /**
     * Muestra el formulario para pedir recomendaciones
     */
    public function index()
    {
        // Solo equipos que tienen ID en la IA
        $equipos = Equipo::whereNotNull('tacticas_ia_id')->get();

        return view('tacticas_ia.index', compact('equipos'));
    }

    /**
     * Procesa el formulario y muestra las recomendaciones
     */
    public function obtenerRecomendaciones(Request $request)
    {
        $request->validate([
            'mi_equipo_id'  => 'required|exists:equipos,id',
            'rival_id'      => 'required|exists:equipos,id',
            'ultimos_n'     => 'required|integer|min:3|max:15',
        ]);

        $miEquipo = Equipo::findOrFail($request->mi_equipo_id);
        $rival    = Equipo::findOrFail($request->rival_id);

        // Verificar que ambos equipos tienen ID en la IA
        if (!$miEquipo->tacticas_ia_id || !$rival->tacticas_ia_id) {
            return back()->with('error', 'Uno de los equipos no tiene datos en el sistema de IA.');
        }

        $resultado = $this->tacticasIA->obtenerRecomendaciones(
            $miEquipo->tacticas_ia_id,
            $rival->tacticas_ia_id,
            $request->ultimos_n
        );

        if (!$resultado['success']) {
            return back()->with('error', $resultado['error']);
        }

        $recomendaciones = $resultado['data'];

        return view('tacticas_ia.recomendaciones', compact(
            'miEquipo', 'rival', 'recomendaciones'
        ));
    }

    /**
     * Formulario para ingresar un partido nuevo
     */
    public function crearPartido()
    {
        $equipos = Equipo::whereNotNull('tacticas_ia_id')->get();
        return view('tacticas_ia.crear_partido', compact('equipos'));
    }

    /**
     * Guarda el partido en la BD de Python
     */
    public function guardarPartido(Request $request)
    {
        $request->validate([
            'equipo_local_id'     => 'required|exists:equipos,id',
            'equipo_visitante_id' => 'required|exists:equipos,id',
            'goles_local'         => 'required|integer|min:0',
            'goles_visitante'     => 'required|integer|min:0',
            'fecha'               => 'required|date',
            'temporada'           => 'required|integer',
            'jornada'             => 'nullable|integer',
        ]);

        $local     = Equipo::findOrFail($request->equipo_local_id);
        $visitante = Equipo::findOrFail($request->equipo_visitante_id);

        $datos = [
            'equipo_local_id'     => $local->tacticas_ia_id,
            'equipo_visitante_id' => $visitante->tacticas_ia_id,
            'goles_local'         => $request->goles_local,
            'goles_visitante'     => $request->goles_visitante,
            'fecha'               => $request->fecha,
            'temporada'           => $request->temporada,
            'jornada'             => $request->jornada,
            'stats_local' => [
                'formacion'          => $request->formacion_local,
                'tiros_totales'      => $request->tiros_local       ?? 0,
                'tiros_a_puerta'     => $request->tiros_puerta_local ?? 0,
                'posesion_pct'       => $request->posesion_local     ?? 50,
                'faltas'             => $request->faltas_local        ?? 0,
                'tarjetas_amarillas' => $request->amarillas_local     ?? 0,
                'tarjetas_rojas'     => $request->rojas_local         ?? 0,
                'corners'            => $request->corners_local       ?? 0,
                'notas'              => $request->notas_local,
                'goleadores'         => [],
                'cambios'            => [],
            ],
            'stats_visitante' => [
                'formacion'          => $request->formacion_visitante,
                'tiros_totales'      => $request->tiros_visitante       ?? 0,
                'tiros_a_puerta'     => $request->tiros_puerta_visitante ?? 0,
                'posesion_pct'       => $request->posesion_visitante     ?? 50,
                'faltas'             => $request->faltas_visitante        ?? 0,
                'tarjetas_amarillas' => $request->amarillas_visitante     ?? 0,
                'tarjetas_rojas'     => $request->rojas_visitante         ?? 0,
                'corners'            => $request->corners_visitante       ?? 0,
                'notas'              => $request->notas_visitante,
                'goleadores'         => [],
                'cambios'            => [],
            ],
        ];

        $resultado = $this->tacticasIA->guardarPartido($datos);

        if (!$resultado['success']) {
            return back()->with('error', 'Error al guardar el partido: ' . $resultado['error']);
        }

        return redirect()->route('tacticas.index')
            ->with('success', 'Partido guardado correctamente en el sistema de IA.');
    }
}