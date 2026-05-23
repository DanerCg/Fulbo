<?php

namespace App\Http\Controllers;

use App\Models\RolBalonParado;
use App\Models\Jugador;
use App\Models\TacticaPredefinida;
use Illuminate\Http\Request;

class RolBalonParadoController extends Controller
{
    public function create(TacticaPredefinida $tactica)
    {
        $jugadores = Jugador::all();
        return view('roles-balon-parado.create', compact('tactica', 'jugadores'));
    }

    public function store(Request $request, TacticaPredefinida $tactica)
    {
        $request->validate([
            'jugador_id' => 'required|exists:jugadores,id',
            'tipo_rol' => 'required|string|max:255'
        ]);

        RolBalonParado::create([
            'tactica_predefinida_id' => $tactica->id,
            'jugador_id' => $request->jugador_id,
            'tipo_rol' => $request->tipo_rol
        ]);

        return back()->with('success', 'Rol de balón parado agregado.');
    }

    public function destroy(RolBalonParado $rol)
    {
        $rol->delete();
        return back()->with('success', 'Rol eliminado.');
    }
}
