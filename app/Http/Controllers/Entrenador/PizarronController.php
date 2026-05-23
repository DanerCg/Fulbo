<?php

namespace App\Http\Controllers\Entrenador;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Equipo;

class PizarronController extends Controller
{
    public function index()
    {
        $equipo = Equipo::where('user_id', Auth::id())->first();

        if (!$equipo) {
            return redirect()->route('entrenador.dashboard')
                ->with('error', 'No tienes un equipo asignado.');
        }

        return view('entrenador.pizarron.index', compact('equipo'));
    }
}