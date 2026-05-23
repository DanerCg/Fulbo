<?php

namespace App\Http\Controllers;

use App\Models\EstadisticaJugadorPartido;
use App\Models\Jugador;
use App\Models\TipoEstadistica;
use App\Models\Partido;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Competicion;

class EstadisticasJugadorPartidoController extends Controller
{
    /**
     * Mostrar todas las estadísticas agrupadas por partido
     */
    public function index()
    {
        // Partidos con sus estadísticas y relaciones
        $partidos = Partido::with(['estadisticas.jugador', 'estadisticas.tipoEstadistica', 'equipoLocal', 'equipoVisitante', 'competicion'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Para los selects del modal
        $jugadores       = Jugador::orderBy('nombre')->orderBy('apellido')->get();
        $tiposEstadisticas = TipoEstadistica::orderBy('nombre')->get();
        $competiciones   = Competicion::orderBy('nombre')->get();

        return view('estadisticas_jugador.index', compact(
            'partidos',
            'jugadores',
            'tiposEstadisticas',
            'competiciones'
        ));
    }



    /**
     * Mostrar formulario de creación
     */
    public function create()
    {
        $jugadores = Jugador::all();
        $tiposEstadisticas = TipoEstadistica::all();
        return view('estadisticas_jugador.create', compact('jugadores', 'tiposEstadisticas'));
    }

    /**
     * Guardar un nuevo grupo de estadísticas bajo un partido
     */
    public function store(Request $request)
    {
        $request->validate([
            'competicion_id' => 'required|exists:competiciones,id',
            'partido_id' => 'required|exists:partidos,id',
            'jugador_id' => 'required|exists:jugadores,id',
            'estadisticas' => 'required|array|min:1',
            'estadisticas.*.tipo_estadistica_id' => 'required|exists:tipos_estadisticas,id',
            'estadisticas.*.valor' => 'required|string',
        ]);

        DB::transaction(function () use ($request) {

            foreach ($request->estadisticas as $item) {
                EstadisticaJugadorPartido::create([
                    'jugador_id' => $request->jugador_id,
                    'tipo_estadistica_id' => $item['tipo_estadistica_id'],
                    'valor' => $item['valor'],
                    'partido_id' => $request->partido_id, // 👈 AHORA SÍ SE ASIGNA EL PARTIDO EXISTENTE
                ]);
            }
        });

        return redirect()->route('estadisticas-jugador.index')
            ->with('success', '✅ Estadísticas registradas correctamente.');
    }


    /**
     * Mostrar formulario de edición de una estadística individual
     */
    public function edit(EstadisticaJugadorPartido $estadisticas_jugador)
    {
        $jugadores = Jugador::all();
        $tiposEstadisticas = TipoEstadistica::all();

        return view('estadisticas_jugador.edit', [
            'estadistica' => $estadisticas_jugador, // ⚠️ renombramos para usarlo fácil en la vista
            'jugadores' => $jugadores,
            'tiposEstadisticas' => $tiposEstadisticas,
        ]);
    }


    /**
     * Actualizar una estadística individual
     */
    public function update(Request $request, EstadisticaJugadorPartido $estadisticas_jugador)
    {
        $request->validate([
            'jugador_id' => 'required|exists:jugadores,id',
            'tipo_estadistica_id' => 'required|exists:tipos_estadisticas,id',
            'valor' => 'required|string',
        ]);

        // 🔹 Actualizamos usando el nombre que Laravel entiende
        $estadisticas_jugador->jugador_id = $request->jugador_id;
        $estadisticas_jugador->tipo_estadistica_id = $request->tipo_estadistica_id;
        $estadisticas_jugador->valor = $request->valor;
        $estadisticas_jugador->save();

        $estadisticas_jugador->refresh();

        if ($estadisticas_jugador->partido_id) {
            return redirect()->route('partidos.show', ['id' => $estadisticas_jugador->partido_id])
                ->with('success', '✅ Estadística actualizada correctamente.');
        }

        return redirect()->route('estadisticas-jugador.index')
            ->with('warning', '⚠️ Estadística actualizada, pero no se encontró el partido asociado.');
    }
    /**
     * Eliminar una estadística o todas las del partido
     */
    public function destroy($id)
    {
        // Buscar el partido con sus estadísticas
        $partido = Partido::with('estadisticas')->find($id);

        if (!$partido) {
            return redirect()->route('estadisticas-jugador.index')
                ->with('error', '⚠️ No se encontró el partido.');
        }

        // Usamos una transacción para garantizar consistencia
        DB::transaction(function () use ($partido) {
            // 1️⃣ Eliminar todas las estadísticas asociadas
            $partido->estadisticas()->delete();

            // 2️⃣ Eliminar el partido
            $partido->delete();
        });

        return redirect()->route('estadisticas-jugador.index')
            ->with('success', '🗑️ Partido y sus estadísticas eliminados correctamente.');
    }

    public function show($id)
    {
        // Buscar el partido y cargar sus estadísticas + relaciones
        $partido = Partido::with(['estadisticas.jugador', 'estadisticas.tipoEstadistica'])
            ->findOrFail($id);

        return view('estadisticas_jugador.show', compact('partido'));
    }
}
