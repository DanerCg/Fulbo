<?php

namespace App\Http\Controllers\Entrenador;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Equipo;
use App\Models\Partido;

class PartidosController extends Controller
{
    public function index()
    {
        $equipo = Equipo::where('user_id', Auth::id())->first();

        if (!$equipo) {
            return redirect()->route('entrenador.dashboard')
                ->with('error', 'No tienes un equipo asignado.');
        }

        $partidos = Partido::with(['equipoLocal', 'equipoVisitante', 'competicion'])
            ->where(function ($q) use ($equipo) {
                $q->where('equipo_local_id', $equipo->id)
                  ->orWhere('equipo_visitante_id', $equipo->id);
            })
            ->orderBy('fecha', 'desc')
            ->get();

        return view('entrenador.partidos.index', compact('equipo', 'partidos'));
    }
}