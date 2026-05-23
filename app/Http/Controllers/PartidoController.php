<?php

namespace App\Http\Controllers;

use App\Models\Partido;
use App\Models\Equipo;
use App\Models\Competicion;
use App\Models\Estadio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PartidoController extends Controller
{
    // NUEVO: Vista de competiciones
    public function competiciones()
{
    // Obtener TODAS las competiciones con conteo de partidos
    $competiciones = Competicion::withCount('partidos')->get(); // ← QUITA has('partidos')

    $equipos = Equipo::all();
    $competicionesList = Competicion::all(); // Para el modal
    $estadios = Estadio::all();

    // mapa equipo_id => nombre de estadio
    $estadioPorEquipo = Estadio::whereNotNull('equipo_id')
        ->get()
        ->pluck('nombre', 'equipo_id')
        ->toArray();

    $estadioPorEquipoId = Estadio::whereNotNull('equipo_id')
        ->get()
        ->pluck('id', 'equipo_id')
        ->toArray();

    return view('partidos.competiciones', compact(
        'competiciones',      // Todas con conteo
        'equipos',
        'competicionesList',  // Todas para el modal
        'estadios',
        'estadioPorEquipo',
        'estadioPorEquipoId'
    ));
}

    public function fases(Competicion $competicion)
    {
        // Obtener las fases únicas de esta competición con conteo
        $fases = Partido::where('competicion_id', $competicion->id)
            ->select('fase', DB::raw('COUNT(*) as partidos_count'))
            ->groupBy('fase')
            ->orderByRaw("
            CASE 
                WHEN fase LIKE 'Jornada%' THEN 1
                WHEN fase LIKE 'Grupo%' THEN 2
                WHEN fase = 'Octavos' THEN 3
                WHEN fase = 'Cuartos' THEN 4
                WHEN fase = 'Semifinal' THEN 5
                WHEN fase = 'Final' THEN 6
                ELSE 7
            END,
            fase
        ")
            ->get();

        $equipos = Equipo::all();
        $competiciones = Competicion::all(); // Para cambiar de competición en el modal
        $estadios = Estadio::all(); // ← AGREGADO

        // mapa equipo_id => nombre de estadio
        $estadioPorEquipo = Estadio::whereNotNull('equipo_id')
            ->get()
            ->pluck('nombre', 'equipo_id')
            ->toArray();

        $estadioPorEquipoId = Estadio::whereNotNull('equipo_id')
            ->get()
            ->pluck('id', 'equipo_id')
            ->toArray();

        return view('partidos.fases', compact(
            'competicion',
            'fases',
            'equipos',
            'competiciones',      // ← AGREGADO
            'estadios',           // ← AGREGADO
            'estadioPorEquipo',   // ← AGREGADO
            'estadioPorEquipoId'  // ← AGREGADO
        ));
    }

    // MODIFICADO: Ahora recibe competición y fase
    public function index(Request $request, Competicion $competicion = null, $fase = null)
    {
        // Si no hay competición, redirigir a competiciones
        if (!$competicion) {
            return redirect()->route('partidos.competiciones');
        }

        // Obtener partidos filtrados por competición y fase
        $query = Partido::where('competicion_id', $competicion->id);

        if ($fase) {
            $query->where('fase', $fase);
        }

        $partidos = $query->with(['competicion', 'equipoLocal', 'equipoVisitante'])
            ->orderBy('fecha', 'asc')
            ->get();

        $equipos = Equipo::all();
        $competiciones = Competicion::all();
        $estadios = Estadio::all();

        // mapa equipo_id => nombre de estadio
        $estadioPorEquipo = Estadio::whereNotNull('equipo_id')
            ->get()
            ->pluck('nombre', 'equipo_id')
            ->toArray();

        $estadioPorEquipoId = Estadio::whereNotNull('equipo_id')
            ->get()
            ->pluck('id', 'equipo_id')
            ->toArray();

        return view('partidos.index', compact(
            'partidos',
            'equipos',
            'competiciones',
            'estadios',
            'estadioPorEquipo',
            'estadioPorEquipoId',
            'competicion',
            'fase'
        ));
    }

    // MODIFICADO: store para mantener la fase y competición
    public function store(Request $request)
    {
        $data = $request->validate([
            'competicion_id' => 'required|exists:competiciones,id',
            'equipo_local_id' => 'required|exists:equipos,id',
            'equipo_visitante_id' => 'required|exists:equipos,id|different:equipo_local_id',
            'fecha' => 'nullable|date',
            'estadio' => 'nullable|string|max:255',
            'fase' => 'nullable|string|max:255',
            'estado_partido' => 'required|string',
            'marcador_local' => 'nullable|integer|min:0',
            'marcador_visitante' => 'nullable|integer|min:0',
            'notas' => 'nullable|string'
        ]);

        Partido::create($data);

        // Redirigir de vuelta a la vista de partidos de esta fase
        if ($request->has('competicion_id') && $request->has('fase')) {
            $competicion = Competicion::find($request->competicion_id);
            return redirect()->route('partidos.index', [
                'competicion' => $competicion,
                'fase' => $request->fase
            ])->with('success', 'Partido creado correctamente.');
        }

        return redirect()->route('partidos.competiciones')->with('success', 'Partido creado correctamente.');
    }

    // MODIFICADO: update para mantener contexto
    public function update(Request $request, Partido $partido)
    {
        $data = $request->validate([
            'competicion_id' => 'required|exists:competiciones,id',
            'equipo_local_id' => 'required|exists:equipos,id',
            'equipo_visitante_id' => 'required|exists:equipos,id|different:equipo_local_id',
            'fecha' => 'nullable|date',
            'estadio' => 'nullable|string|max:255',
            'fase' => 'nullable|string|max:255',
            'estado_partido' => 'required|string',
            'marcador_local' => 'nullable|integer|min:0',
            'marcador_visitante' => 'nullable|integer|min:0',
            'notas' => 'nullable|string'
        ]);

        $partido->update($data);

        // Redirigir de vuelta a la vista de partidos de esta fase
        if ($request->has('competicion_id') && $request->has('fase')) {
            $competicion = Competicion::find($request->competicion_id);
            return redirect()->route('partidos.index', [
                'competicion' => $competicion,
                'fase' => $request->fase
            ])->with('success', 'Partido actualizado correctamente.');
        }

        return redirect()->route('partidos.competiciones')->with('success', 'Partido actualizado correctamente.');
    }

    // MODIFICADO: destroy para mantener contexto
    public function destroy(Partido $partido)
    {
        $competicion = $partido->competicion;
        $fase = $partido->fase;

        $partido->delete();

        // Redirigir de vuelta a la vista de partidos de esta fase
        if ($competicion && $fase) {
            return redirect()->route('partidos.index', [
                'competicion' => $competicion,
                'fase' => $fase
            ])->with('success', 'Partido eliminado correctamente.');
        }

        return redirect()->route('partidos.competiciones')->with('success', 'Partido eliminado correctamente.');
    }

    public function estadisticas()
    {
        return $this->hasMany(\App\Models\EstadisticaJugadorPartido::class, 'partido_id');
    }
}
