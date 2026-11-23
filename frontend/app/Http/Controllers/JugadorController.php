<?php

namespace App\Http\Controllers;

use App\Models\Jugador;
use App\Models\TipoJugador;
use App\Models\Equipo;
use App\Models\TipoEstadistica;
use App\Models\Seleccion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class JugadorController extends Controller
{
    // 📋 Mostrar vista (ya NO carga todos los jugadores, eso lo hace data())
    public function index()
    {
        $tipos             = TipoJugador::orderBy('nombre')->get();
        $equipos           = Equipo::orderBy('nombre')->get();
        $tiposEstadisticas = TipoEstadistica::pluck('nombre', 'id');
        $selecciones       = Seleccion::orderBy('pais')->get();

        return view('jugadores.index', compact(
            'tiposEstadisticas',
            'tipos',
            'equipos',
            'selecciones'
        ));
    }

    // 🔍 Endpoint para DataTables server-side (con búsqueda heurística)
    public function data(Request $request)
    {
        $draw   = (int) $request->input('draw');
        $start  = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 15);
        $buscar = $request->input('search.value');

        $totalRegistros = Jugador::count();

        if (!empty($buscar)) {
            $query     = Jugador::busquedaHeuristica($buscar)->with(['tipo', 'equipo', 'seleccion']);
            $filtrados = (clone $query)->count();
        } else {
            $query     = Jugador::with(['tipo', 'equipo', 'seleccion'])->orderBy('id', 'desc');
            $filtrados = $totalRegistros;
        }

        $jugadores = $query->skip($start)->take($length)->get();

        $data = $jugadores->map(function ($j) {
            return [
                'id'              => $j->id,
                'foto'            => $j->foto ? asset('storage/' . $j->foto) : null,
                'nombre'          => $j->nombre,
                'apellido'        => $j->apellido,
                'tipo'            => $j->tipo->nombre ?? '-',
                'equipo'          => $j->equipo->nombre ?? '—',
                'nacionalidad'    => $j->nacionalidad ?? '—',
                'seleccion'       => $j->seleccion->nombre ?? $j->seleccion->pais ?? '—',
            ];
        });

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $totalRegistros,
            'recordsFiltered' => $filtrados,
            'data'            => $data,
        ]);
    }

    // 🆕 Guardar jugador nuevo (sin cambios en la lógica)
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

        if (!empty($data['habilidades'])) {
            $decoded = json_decode($data['habilidades'], true);
            $data['habilidades'] = json_last_error() === JSON_ERROR_NONE ? $decoded : null;
        } else {
            $data['habilidades'] = null;
        }

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('jugadores', 'public');
        }

        $jugador = Jugador::create($data);

        if ($request->redirect === 'desde_equipo') {
            return redirect()
                ->back()
                ->with('success_modal', 'Jugador registrado correctamente. Puedes agregar otro.')
                ->with('equipo_creado_id', $data['equipo_id']);
        }

        return redirect()
            ->route('jugadores.index')
            ->with('success', 'Jugador creado correctamente.');
    }

    // 👀 Mostrar un jugador — ahora responde JSON si es AJAX (para el modal "Ver")
    public function show(Request $request, Jugador $jugador)
    {
        $jugador->load(['tipo', 'equipo', 'seleccion']);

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

        // 🔑 Nuevo: si viene del fetch() del modal, devolvemos JSON
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json($jugador);
        }

        return view('jugadores.show', compact('jugador', 'estadisticasPromedio'));
    }

    // ✏️ Editar jugador (vista clásica, ya no se usa desde el nuevo index, pero la dejamos por si acaso)
    public function edit(Jugador $jugador)
    {
        $tipos       = TipoJugador::orderBy('nombre')->get();
        $equipos     = Equipo::orderBy('nombre')->get();
        $selecciones = Seleccion::orderBy('pais')->get();

        return view('jugadores.edit', compact('jugador', 'tipos', 'equipos', 'selecciones'));
    }

    // 🔄 Actualizar jugador — ahora responde JSON si es AJAX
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

        if ($request->hasFile('foto')) {
            if ($jugador->foto && Storage::disk('public')->exists($jugador->foto)) {
                Storage::disk('public')->delete($jugador->foto);
            }
            $data['foto'] = $request->file('foto')->store('jugadores', 'public');
        }

        $jugador->update($data);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'jugador' => $jugador]);
        }

        return redirect()
            ->route('jugadores.index')
            ->with('success', 'Jugador actualizado correctamente.');
    }

    // 🗑️ Eliminar jugador — ahora responde JSON si es AJAX
    public function destroy(Request $request, Jugador $jugador)
    {
        if ($jugador->foto && Storage::disk('public')->exists($jugador->foto)) {
            Storage::disk('public')->delete($jugador->foto);
        }

        $jugador->delete();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => true]);
        }

        return redirect()
            ->route('jugadores.index')
            ->with('success', 'Jugador eliminado correctamente.');
    }
}