<?php

namespace App\Http\Controllers\Entrenador;

use App\Http\Controllers\Controller;
use App\Services\TacticasIAService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Equipo;

class IAController extends Controller
{
    private TacticasIAService $tacticasIA;

    public function __construct(TacticasIAService $tacticasIA)
    {
        $this->tacticasIA = $tacticasIA;
    }

    public function index()
    {
        // Todos los equipos vinculados a la IA para elegir rival
        $equipos = Equipo::whereNotNull('tacticas_ia_id')->get();

        // Equipo del entrenador
        $miEquipo = Equipo::where('user_id', Auth::id())->first();

        return view('entrenador.ia.index', compact('equipos', 'miEquipo'));
    }

    public function obtenerRecomendaciones(Request $request)
    {
        $request->validate([
            'mi_equipo_id'  => 'required|exists:equipos,id',
            'rival_id'      => 'required|exists:equipos,id',
            'ultimos_n'     => 'required|integer|min:3|max:15',
        ]);

        $miEquipo = Equipo::findOrFail($request->mi_equipo_id);
        $rival    = Equipo::findOrFail($request->rival_id);

        // Verificar que el equipo pertenece al entrenador
        if ($miEquipo->user_id !== Auth::id()) abort(403);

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

        return view('entrenador.ia.recomendaciones', compact(
            'miEquipo', 'rival', 'recomendaciones'
        ));
    }
}