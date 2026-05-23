<?php

namespace App\Http\Controllers;

use App\Models\EstiloDefensivo;
use Illuminate\Http\Request;

class EstiloDefensivoController extends Controller
{
    public function index()
    {
        $estilos = EstiloDefensivo::all();
        return view('estilos-defensivos.index', compact('estilos'));
    }

    public function create()
    {
        return view('estilos-defensivos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string'
        ]);

        EstiloDefensivo::create($request->all());

        return redirect()->route('estilos-defensivos.index')
            ->with('success', 'Estilo defensivo creado correctamente.');
    }

    public function edit(EstiloDefensivo $estilos_defensivo)
    {
        return view('estilos-defensivos.edit', compact('estilos_defensivo'));
    }


    public function update(Request $request, EstiloDefensivo $estilos_defensivo)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string'
        ]);

        $estilos_defensivo->update($request->all());

        return redirect()
            ->route('estilos-defensivos.index')
            ->with('success', 'Estilo defensivo actualizado correctamente.');
    }


    public function destroy(EstiloDefensivo $estilos_defensivo)
    {
        $estilos_defensivo->delete();

        return redirect()->route('estilos-defensivos.index')
            ->with('success', 'Estilo defensivo eliminado.');
    }
}
