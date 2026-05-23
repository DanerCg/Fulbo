<?php

namespace App\Http\Controllers\Entrenador;  // ¡CAMBIADO!

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Equipo;
use App\Models\Jugador;
use App\Models\TacticaPredefinida;
use App\Models\CompeticionEquipo;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $equipo = Equipo::with(['federacion', 'division'])
            ->where('user_id', $user->id)
            ->first();

        $totalJugadores = 0;
        $totalTacticas = 0;
        $competiciones = 0;
        $competicionesDetalle = []; // Nuevo array

        if ($equipo) {
            $totalJugadores = Jugador::where('equipo_id', $equipo->id)->count();
            $totalTacticas = TacticaPredefinida::where('equipo_id', $equipo->id)->count();
            $competiciones = CompeticionEquipo::where('equipo_id', $equipo->id)
                ->where('estado', 'inscrito')
                ->count();

            // Si quieres detalles de competiciones
            $competicionesDetalle = CompeticionEquipo::with('competicion')
                ->where('equipo_id', $equipo->id)
                ->where('estado', 'inscrito')
                ->get()
                ->pluck('competicion'); // Obtiene solo las competiciones
        }

        return view('entrenador.dashboard', compact(
            'equipo',
            'totalJugadores',
            'totalTacticas',
            'competiciones',
            'competicionesDetalle' // Pasa los detalles
        ));
    }
}
