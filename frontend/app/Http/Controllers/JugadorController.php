<?php

namespace App\Http\Controllers;

use App\Models\Jugador;
use App\Models\TipoJugador;
use App\Models\Equipo;
use App\Models\TipoEstadistica;
use App\Models\Seleccion;              // ✅ NUEVO
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage; // ✅ NUEVO

class JugadorController extends Controller
{
    // 📋 Mostrar lista de jugadores
    public function index()
    {
        $jugadores = Jugador::with(['tipo', 'equipo', 'seleccion'])->get(); // ✅ incluye selección

        $estadisticasPromedio = DB::table('estadisticas_jugador_partido')
            ->select(
                'jugador_id',
                'tipo_estadistica_id',
                DB::raw("
                    AVG(
                        CASE
                            WHEN valor ~ E'^\\d+\\/\\d+$' THEN
                                (CAST(split_part(valor, '/', 1) AS DECIMAL)
                                / NULLIF(CAST(split_part(valor, '/', 2) AS DECIMAL), 0)) * 100
                            WHEN valor ~ E'^\\d+(\\.\\d+)?$' THEN CAST(valor AS DECIMAL)
                            ELSE NULL
                        END
                    ) AS promedio
                "),
                DB::raw('COUNT(DISTINCT partido_id) AS partidos')
            )
            ->groupBy('jugador_id', 'tipo_estadistica_id')
            ->get()
            ->groupBy('jugador_id');

        $tipos            = TipoJugador::orderBy('nombre')->get();
        $equipos          = Equipo::orderBy('nombre')->get();
        $tiposEstadisticas = TipoEstadistica::pluck('nombre', 'id');
        $selecciones      = Seleccion::orderBy('pais')->get(); // ✅ para selects (crear/editar)

        return view('jugadores.index', compact(
            'jugadores',
            'estadisticasPromedio',
            'tiposEstadisticas',
            'tipos',
            'equipos',
            'selecciones'  // ✅
        ));
    }

    // 🆕 Guardar jugador nuevo
    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre'          => 'required|string|max:255',
            'apellido'        => 'required|string|max:255',
            'tipo_jugador_id' => 'required|exists:tipos_jugadores,id',
            'equipo_id'       => 'nullable|exists:equipos,id',
            'habilidades'     => 'nullable|string',
            'redirect'        => 'nullable|string',
            'nacionalidad'    => 'nullable|string|max:80',
            'seleccion_id'    => 'nullable|exists:selecciones,id',
            'foto'            => 'nullable|image|max:2048',
        ]);

        // decode habilidades si viene en json
        if (!empty($data['habilidades'])) {
            $decoded = json_decode($data['habilidades'], true);
            $data['habilidades'] = json_last_error() === JSON_ERROR_NONE ? $decoded : null;
        } else {
            $data['habilidades'] = null;
        }

        // ✅ manejar foto
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('jugadores', 'public');
        }

        // Crear jugador
        $jugador = Jugador::create($data);

        // 🔥 SI EL JUGADOR SE CREA DESDE EL MODAL DEL EQUIPO
        if ($request->redirect === 'desde_equipo') {

            return redirect()
                ->back()
                ->with('success_modal', 'Jugador registrado correctamente. Puedes agregar otro.')
                ->with('equipo_creado_id', $data['equipo_id']);
        }

        // 🔥 FLUJO NORMAL
        return redirect()
            ->route('jugadores.index')
            ->with('success', 'Jugador creado correctamente.');
    }


    // 👀 Mostrar un jugador con estadísticas
    public function show(Jugador $jugador)
    {
        $jugador->load(['tipo', 'equipo', 'seleccion']); // ✅ incluye selección

        $rawStats = DB::table('estadisticas_jugador_partido')
            ->join('tipos_estadisticas', 'estadisticas_jugador_partido.tipo_estadistica_id', '=', 'tipos_estadisticas.id')
            ->select(
                'estadisticas_jugador_partido.*',
                'tipos_estadisticas.nombre as tipo_nombre',
                'tipos_estadisticas.tipo as tipo_categoria'
            )
            ->where('jugador_id', $jugador->id)
            ->get();

        $procesadas = $rawStats->map(function ($item) {
            $valor = trim($item->valor);
            $resultado = null;

            if (preg_match('/^(\d+)\s*\/\s*(\d+)$/', $valor, $m)) {
                $numerador   = floatval($m[1]);
                $denominador = floatval($m[2]);
                $resultado   = ($denominador > 0) ? ($numerador / $denominador) * 100 : 0;
                $item->unidad = '%';
            } elseif (is_numeric($valor)) {
                $resultado   = floatval($valor);
                $item->unidad = '';
            }

            $item->valor_numerico = $resultado;
            return $item;
        })->filter(fn($i) => $i->valor_numerico !== null);

        $estadisticasPromedio = $procesadas
            ->groupBy('tipo_estadistica_id')
            ->map(function ($grupo) {
                $prom     = round($grupo->avg('valor_numerico'), 2);
                $partidos = $grupo->unique('partido_id')->count();

                return (object)[
                    'tipo_estadistica_id' => $grupo->first()->tipo_estadistica_id,
                    'tipo_nombre'         => $grupo->first()->tipo_nombre,
                    'promedio'            => $prom,
                    'unidad'              => $grupo->first()->unidad,
                    'partidos'            => $partidos,
                ];
            });

        return view('jugadores.show', compact('jugador', 'estadisticasPromedio'));
    }

    // ✏️ Editar jugador
    public function edit(Jugador $jugador)
    {
        $tipos       = TipoJugador::orderBy('nombre')->get();
        $equipos     = Equipo::orderBy('nombre')->get();
        $selecciones = Seleccion::orderBy('pais')->get(); // ✅ para select de selección

        return view('jugadores.edit', compact('jugador', 'tipos', 'equipos', 'selecciones'));
    }

    // 🔄 Actualizar jugador
    public function update(Request $request, Jugador $jugador)
    {
        $data = $request->validate([
            'nombre'          => 'required|string|max:255',
            'apellido'        => 'required|string|max:255',
            'tipo_jugador_id' => 'required|exists:tipos_jugadores,id',
            'equipo_id'       => 'nullable|exists:equipos,id',
            'habilidades'     => 'nullable|array',
            'habilidades.*'   => 'integer|min:1|max:10',
            'nacionalidad'    => 'nullable|string|max:80',
            'seleccion_id'    => 'nullable|exists:selecciones,id',
            'foto'            => 'nullable|image|max:2048',
        ]);

        // ✅ manejar foto (reemplazo)
        if ($request->hasFile('foto')) {

            if ($jugador->foto && Storage::disk('public')->exists($jugador->foto)) {
                Storage::disk('public')->delete($jugador->foto);
            }

            $data['foto'] = $request->file('foto')->store('jugadores', 'public');
        }

        $jugador->update($data);

        return redirect()
            ->route('jugadores.index')
            ->with('success', 'Jugador actualizado correctamente.');
    }

    // 🗑️ Eliminar jugador
    public function destroy(Jugador $jugador)
    {
        // ✅ borrar foto si existe
        if ($jugador->foto && Storage::disk('public')->exists($jugador->foto)) {
            Storage::disk('public')->delete($jugador->foto);
        }

        $jugador->delete();

        return redirect()
            ->route('jugadores.index')
            ->with('success', 'Jugador eliminado correctamente.');
    }
}
