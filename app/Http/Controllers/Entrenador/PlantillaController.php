<?php

namespace App\Http\Controllers\Entrenador;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Equipo;
use App\Models\Jugador;

class PlantillaController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Obtener el equipo del entrenador
        $equipo = Equipo::where('user_id', $user->id)->first();
        
        if (!$equipo) {
            return redirect()->route('entrenador.dashboard')
                ->with('error', 'No tienes un equipo asignado.');
        }
        
        // Obtener jugadores del equipo con relaciones
        $jugadores = Jugador::with(['tipoJugador', 'seleccion'])
            ->where('equipo_id', $equipo->id)
            ->orderBy('tipo_jugador_id')
            ->orderBy('apellido')
            ->get();
        
        return view('entrenador.plantilla.index', [
            'equipo' => $equipo,
            'jugadores' => $jugadores
        ]);
    }
    
    public function show($id)
    {
        $jugador = Jugador::with(['tipoJugador', 'seleccion', 'equipo'])
            ->findOrFail($id);
            
        // Verificar que el jugador pertenezca al equipo del entrenador
        if ($jugador->equipo->user_id !== Auth::id()) {
            abort(403, 'No autorizado');
        }
        
        return view('entrenador.plantilla.show', compact('jugador'));
    }
}