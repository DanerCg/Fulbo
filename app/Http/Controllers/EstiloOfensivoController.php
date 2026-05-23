<?php

namespace App\Http\Controllers;

use App\Models\EstiloOfensivo;
use Illuminate\Http\Request;

class EstiloOfensivoController extends Controller
{
    public function index()
    {
        $estilos = EstiloOfensivo::all();
        return view('estilos-ofensivos.index', compact('estilos'));
    }

    public function create()
    {
        return view('estilos-ofensivos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string'
        ]);

        EstiloOfensivo::create($request->all());

        return redirect()->route('estilos-ofensivos.index')
            ->with('success', 'Estilo ofensivo creado correctamente.');
    }

    public function edit(EstiloOfensivo $estilo)
    {
        return view('estilos-ofensivos.edit', compact('estilo'));
    }


    public function update(Request $request, EstiloOfensivo $estilo)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string'
        ]);

        $estilo->update($request->all());

        return redirect()->route('estilos-ofensivos.index')
            ->with('success', 'Estilo ofensivo actualizado correctamente.');
    }

    public function destroy(EstiloOfensivo $estilo)
    {
        $estilo->delete();

        return redirect()->route('estilos-ofensivos.index')
            ->with('success', 'Estilo ofensivo eliminado.');
    }
}
