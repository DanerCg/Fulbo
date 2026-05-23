<?php

namespace App\Http\Controllers;

use App\Models\TacticaPredefinida;
use App\Models\Jugador;
use Illuminate\Http\Request;
use App\Models\Alineacion;
use App\Models\Equipo;
use App\Models\RolBalonParado;
use App\Models\EstiloOfensivo;
use App\Models\EstiloDefensivo;


class TacticasPredefinidasController extends Controller
{
    /**
     * Muestra todas las tácticas predefinidas.
     */
    public function index()
    {
        $tacticas = TacticaPredefinida::with([
            'equipo',
            'alineacion',
            'estiloOfensivo',
            'estiloDefensivo',
            'rolesBalonParado.jugador', // 👈 importante
        ])->get();


        return view('tacticas-predefinidas.index', compact('tacticas'));
    }


    /**
     * Formulario para crear una nueva táctica.
     */
    public function create()
    {
        // Cargar datos necesarios
        $equipos = Equipo::orderBy('nombre')->get();
        $alineaciones = Alineacion::all();
        $jugadores = Jugador::with('tipo')->get();

        // Nuevos catálogos
        $estilosOfensivos = EstiloOfensivo::all();
        $estilosDefensivos = EstiloDefensivo::all();

        // Pasar a la vista
        return view('tacticas-predefinidas.create', [
            'equipos'          => $equipos,
            'alineaciones'     => $alineaciones,
            'jugadores'        => $jugadores,
            'estilosOfensivos' => $estilosOfensivos,
            'estilosDefensivos' => $estilosDefensivos,
        ]);
    }


    /**
     * Guarda una nueva táctica en la base de datos.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'formacion' => 'nullable|string',
            'posiciones' => 'required|json',
            'linea_defensiva' => 'required|integer|min:1|max:5',

            'equipo_id' => 'nullable|integer|exists:equipos,id',
            'alineacion_id' => 'nullable|integer|exists:alineaciones,id',

            'estilo_ofensivo_id' => 'nullable|integer|exists:estilos_ofensivos,id',
            'estilo_defensivo_id' => 'nullable|integer|exists:estilos_defensivos,id',

            'rol_faltas' => 'nullable|integer|exists:jugadores,id',
            'rol_penales' => 'nullable|integer|exists:jugadores,id',
            'rol_corner_derecho' => 'nullable|integer|exists:jugadores,id',
            'rol_corner_izquierdo' => 'nullable|integer|exists:jugadores,id',
        ]);


        $validated['user_id'] = auth()->id();
        $validated['creada_por'] = auth()->id();

        // Crear táctica
        $tactica = TacticaPredefinida::create($validated);

        // Guardar cada rol
        $roles = [
            'faltas' => $request->rol_faltas,
            'penales' => $request->rol_penales,
            'corner_derecho' => $request->rol_corner_derecho,
            'corner_izquierdo' => $request->rol_corner_izquierdo,
        ];

        foreach ($roles as $tipo => $jugadorId) {
            if ($jugadorId) {
                RolBalonParado::create([
                    'tactica_predefinida_id' => $tactica->id,
                    'jugador_id'             => $jugadorId,
                    'tipo_rol'               => $tipo,
                ]);
            }
        }

        return redirect()
            ->route('tacticas-predefinidas.index')
            ->with('success', 'Táctica creada con roles de balón parado.');
    }

    /**
     * Muestra los detalles de una táctica específica.
     */
    public function show(TacticaPredefinida $tactica)
    {
        $tactica->load([
            'jugadores' => fn($q) => $q->withPivot('posicion'),
            'rolesBalonParado.jugador',      // 👈 aquí
            'equipo',
            'alineacion',
            'estiloOfensivo',
            'estiloDefensivo',
        ]);

        return view('tacticas-predefinidas.show', compact('tactica'));
    }



    /**
     * Formulario para editar una táctica.
     */
    public function edit(TacticaPredefinida $tactica)
    {
        $equipos = Equipo::orderBy('nombre')->get();
        $alineaciones = Alineacion::all();
        $jugadores = Jugador::with('tipo')->get();

        // Estilos ofensivos y defensivos
        $estilosOfensivos = EstiloOfensivo::all();
        $estilosDefensivos = EstiloDefensivo::all();

        // Roles de balón parado ya guardados
        $roles = RolBalonParado::where('tactica_predefinida_id', $tactica->id)
            ->get()
            ->keyBy('tipo_rol');

        // Convertimos posiciones JSON a array real
        $tactica->posiciones = json_decode($tactica->posiciones, true);

        return view('tacticas-predefinidas.edit', [
            'tactica'           => $tactica,
            'equipos'           => $equipos,
            'alineaciones'      => $alineaciones,
            'jugadores'         => $jugadores,
            'estilosOfensivos'  => $estilosOfensivos,
            'estilosDefensivos' => $estilosDefensivos,
            'roles'             => $roles,
        ]);
    }


    /**
     * Actualiza la táctica en la base de datos.
     */
    public function update(Request $request, TacticaPredefinida $tactica)
    {
        $request->validate([
            'nombre'          => 'required|string|max:255',
            'descripcion'     => 'nullable|string',
            'formacion'       => 'nullable|string',
            'posiciones'      => 'required|json',

            'rol_faltas'         => 'nullable|integer|exists:jugadores,id',
            'rol_penales'        => 'nullable|integer|exists:jugadores,id',
            'rol_corner_derecho' => 'nullable|integer|exists:jugadores,id',
            'rol_corner_izquierdo' => 'nullable|integer|exists:jugadores,id',
        ]);

        // actualizar táctica
        $tactica->update([
            'nombre'      => $request->nombre,
            'descripcion' => $request->descripcion,
            'formacion'   => $request->formacion,
            'posiciones'  => $request->posiciones,
            'creada_por'  => auth()->id(),
        ]);

        // 🔁 actualizar roles de balón parado
        $roles = [
            'faltas'          => $request->rol_faltas,
            'penales'         => $request->rol_penales,
            'corner_derecho'  => $request->rol_corner_derecho,
            'corner_izquierdo' => $request->rol_corner_izquierdo,
        ];

        // Borro los anteriores y vuelvo a crearlos (más simple)
        RolBalonParado::where('tactica_predefinida_id', $tactica->id)->delete();

        foreach ($roles as $tipo => $jugadorId) {
            if ($jugadorId) {
                RolBalonParado::create([
                    'tactica_predefinida_id' => $tactica->id,
                    'jugador_id'             => $jugadorId,
                    'tipo_rol'               => $tipo,
                ]);
            }
        }

        return redirect()
            ->route('tacticas-predefinidas.index')
            ->with('success', 'Táctica actualizada correctamente.');
    }



    /**
     * Elimina una táctica y sus relaciones.
     */
    public function destroy(TacticaPredefinida $tactica)
    {
        $tactica->jugadores()->detach();
        $tactica->delete();

        return redirect()->route('tacticas-predefinidas.index')
            ->with('success', 'Táctica eliminada correctamente.');
    }
}
