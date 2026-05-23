<?php

namespace App\Http\Controllers\Entrenador;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Equipo;
use App\Models\TacticaPredefinida;
use App\Models\Alineacion;
use App\Models\TipoJugador;
use App\Models\EstiloOfensivo;
use App\Models\EstiloDefensivo;
use App\Models\Jugador;
use Illuminate\Http\Request;

class TacticasController extends Controller
{
    private function getEquipo()
    {
        return Equipo::where('user_id', Auth::id())->first();
    }

    public function index()
    {
        $equipo = $this->getEquipo();

        if (!$equipo) {
            return redirect()->route('entrenador.dashboard')
                ->with('error', 'No tienes un equipo asignado.');
        }

        $tacticas = TacticaPredefinida::with([
            'alineacion', 'estiloOfensivo', 'estiloDefensivo', 'rolesBalonParado'
        ])
        ->where('equipo_id', $equipo->id)
        ->get();

        return view('entrenador.tacticas.index', compact('equipo', 'tacticas'));
    }

    public function create()
    {
        $equipo = $this->getEquipo();

        if (!$equipo) {
            return redirect()->route('entrenador.dashboard')
                ->with('error', 'No tienes un equipo asignado.');
        }

        $equipos       = Equipo::where('id', $equipo->id)->get();
        $alineaciones  = Alineacion::all();
        $estilosOfensivos  = EstiloOfensivo::all();
        $estilosDefensivos = EstiloDefensivo::all();
        $jugadores     = Jugador::with('tipo')
                            ->where('equipo_id', $equipo->id)
                            ->get();

        return view('entrenador.tacticas.create', compact(
            'equipo', 'equipos', 'alineaciones',
            'estilosOfensivos', 'estilosDefensivos', 'jugadores'
        ));
    }

    public function store(Request $request)
    {
        $equipo = $this->getEquipo();

        if (!$equipo) abort(403);

        $request->validate([
            'nombre'    => 'required|string|max:100',
            'posiciones'=> 'nullable|string',
        ]);

        TacticaPredefinida::create([
            'nombre'              => $request->nombre,
            'descripcion'         => $request->descripcion,
            'equipo_id'           => $equipo->id,
            'alineacion_id'       => $request->alineacion_id,
            'estilo_ofensivo_id'  => $request->estilo_ofensivo_id,
            'estilo_defensivo_id' => $request->estilo_defensivo_id,
            'linea_defensiva'     => $request->linea_defensiva ?? 3,
            'posiciones'          => $request->posiciones,
        ]);

        return redirect()->route('entrenador.tacticas.index')
            ->with('success', 'Táctica creada correctamente.');
    }

    public function edit($id)
    {
        $equipo  = $this->getEquipo();
        $tactica = TacticaPredefinida::with('rolesBalonParado')->findOrFail($id);

        // Verificar que la táctica pertenece a su equipo
        if ($tactica->equipo_id !== $equipo->id) abort(403);

        $equipos           = Equipo::where('id', $equipo->id)->get();
        $alineaciones      = Alineacion::all();
        $estilosOfensivos  = EstiloOfensivo::all();
        $estilosDefensivos = EstiloDefensivo::all();
        $jugadores         = Jugador::with('tipo')
                                ->where('equipo_id', $equipo->id)
                                ->get();

        return view('entrenador.tacticas.edit', compact(
            'equipo', 'tactica', 'equipos', 'alineaciones',
            'estilosOfensivos', 'estilosDefensivos', 'jugadores'
        ));
    }

    public function update(Request $request, $id)
    {
        $equipo  = $this->getEquipo();
        $tactica = TacticaPredefinida::findOrFail($id);

        if ($tactica->equipo_id !== $equipo->id) abort(403);

        $tactica->update([
            'nombre'              => $request->nombre,
            'descripcion'         => $request->descripcion,
            'alineacion_id'       => $request->alineacion_id,
            'estilo_ofensivo_id'  => $request->estilo_ofensivo_id,
            'estilo_defensivo_id' => $request->estilo_defensivo_id,
            'linea_defensiva'     => $request->linea_defensiva ?? 3,
            'posiciones'          => $request->posiciones,
        ]);

        return redirect()->route('entrenador.tacticas.index')
            ->with('success', 'Táctica actualizada correctamente.');
    }

    public function destroy($id)
    {
        $equipo  = $this->getEquipo();
        $tactica = TacticaPredefinida::findOrFail($id);

        if ($tactica->equipo_id !== $equipo->id) abort(403);

        $tactica->delete();

        return redirect()->route('entrenador.tacticas.index')
            ->with('success', 'Táctica eliminada correctamente.');
    }
}