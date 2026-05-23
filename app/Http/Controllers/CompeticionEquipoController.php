<?php

namespace App\Http\Controllers;

use App\Models\Competicion;
use App\Models\CompeticionEquipo;
use App\Models\Equipo;
use Illuminate\Http\Request;

class CompeticionEquipoController extends Controller
{
    public function index(Competicion $competicion)
    {
        // equipos ya inscritos
        $inscripciones = CompeticionEquipo::with(['equipo.federacion.confederacion', 'equipo.division'])
            ->where('competicion_id', $competicion->id)
            ->get();

        // IDs ya inscritos para excluirlos
        $yaInscritosIds = $inscripciones->pluck('equipo_id');

        // query base de equipos
        $equiposQuery = Equipo::with(['federacion.confederacion', 'division']);

        // ===== FILTRO SEGÚN LÓGICA =====
        if ($competicion->es_internacional) {
            // internacional → filtra por confederación
            if ($competicion->confederacion_id) {
                $equiposQuery->whereHas('federacion', function ($q) use ($competicion) {
                    $q->where('confederacion_id', $competicion->confederacion_id);
                });
            }
        } else {
            // NO internacional → filtra por federación
            if ($competicion->federacion_id) {
                $equiposQuery->where('federacion_id', $competicion->federacion_id);
            }
        }

        // filtro por nivel (si está definido)
        if ($competicion->nivel_minimo || $competicion->nivel_maximo) {
            $min = $competicion->nivel_minimo ?? 1;
            $max = $competicion->nivel_maximo ?? 99;

            $equiposQuery->whereHas('division', function ($q) use ($min, $max) {
                $q->whereBetween('nivel', [$min, $max]);
            });
        }

        // excluir ya inscritos
        if ($yaInscritosIds->isNotEmpty()) {
            $equiposQuery->whereNotIn('id', $yaInscritosIds);
        }

        $equiposDisponibles = $equiposQuery
            ->orderBy('nombre')
            ->get();

        return view('competiciones.inscripciones', compact(
            'competicion',
            'inscripciones',
            'equiposDisponibles'
        ));
    }

    public function store(Request $request, Competicion $competicion)
    {
        $data = $request->validate([
            'equipo_id' => 'required|exists:equipos,id',
        ]);

        $equipo = Equipo::with(['federacion.confederacion', 'division'])->findOrFail($data['equipo_id']);

        // ===== VALIDACIONES LÓGICA =====

        // regla internacional vs nacional/local
        if ($competicion->es_internacional) {
            if ($competicion->confederacion_id && 
                (! $equipo->federacion || $equipo->federacion->confederacion_id != $competicion->confederacion_id)) {
                return back()->with('error', 'Este equipo no pertenece a la confederación de la competición.');
            }
        } else {
            if ($competicion->federacion_id && $equipo->federacion_id != $competicion->federacion_id) {
                return back()->with('error', 'Este equipo no pertenece a la federación de la competición.');
            }
        }

        // regla de nivel / división
        if ($competicion->nivel_minimo || $competicion->nivel_maximo) {
            if (! $equipo->division) {
                return back()->with('error', 'El equipo no tiene división asignada.');
            }

            $nivel = $equipo->division->nivel ?? null;
            $min   = $competicion->nivel_minimo ?? 1;
            $max   = $competicion->nivel_maximo ?? 99;

            if ($nivel === null || $nivel < $min || $nivel > $max) {
                return back()->with('error', 'El nivel de la división del equipo no está permitido en esta competición.');
            }
        }

        // evitar duplicados
        $yaExiste = CompeticionEquipo::where('competicion_id', $competicion->id)
            ->where('equipo_id', $equipo->id)
            ->exists();

        if ($yaExiste) {
            return back()->with('error', 'Este equipo ya está inscrito en esta competición.');
        }

        CompeticionEquipo::create([
            'competicion_id' => $competicion->id,
            'equipo_id'      => $equipo->id,
            'estado'         => 'inscrito',
        ]);

        return back()->with('success', 'Equipo inscrito correctamente.');
    }

    public function destroy(Competicion $competicion, CompeticionEquipo $inscripcion)
    {
        // seguridad extra: que la inscripción pertenezca a esa competición
        if ($inscripcion->competicion_id !== $competicion->id) {
            abort(404);
        }

        $inscripcion->delete();

        return back()->with('success', 'Equipo eliminado de la competición.');
    }
}
