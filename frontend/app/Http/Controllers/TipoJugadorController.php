<?php

namespace App\Http\Controllers;

use App\Models\TipoJugador;
use Illuminate\Http\Request;

class TipoJugadorController extends Controller
{
    public function index()
    {
        $tipos = TipoJugador::all();
        return view('tipos-jugadores.index', compact('tipos'));
    }

    public function create()
    {
        return view('tipos-jugadores.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
        ]);

        TipoJugador::create($request->all());

        return redirect()->route('tipos-jugadores.index')->with('success', 'Tipo de jugador creado');
    }

    public function edit(TipoJugador $tipo)
    {
        return view('tipos-jugadores.edit', compact('tipo'));
    }

    public function update(Request $request, TipoJugador $tipo)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
        ]);

        $tipo->update($request->all());

        return redirect()->route('tipos-jugadores.index')->with('success', 'Tipo de jugador actualizado');
    }

    public function destroy(TipoJugador $tipo)
    {
        $tipo->delete();

        return redirect()->route('tipos-jugadores.index')->with('success', 'Tipo de jugador eliminado');
    }
}
