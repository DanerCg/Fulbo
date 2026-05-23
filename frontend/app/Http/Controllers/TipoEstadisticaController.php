<?php

namespace App\Http\Controllers;

use App\Models\TipoEstadistica;
use Illuminate\Http\Request;

class TipoEstadisticaController extends Controller
{
    public function index()
    {
        $tipos = TipoEstadistica::all();
        return view('tipos-estadisticas.index', compact('tipos'));
    }

    public function create()
    {
        return view('tipos-estadisticas.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'tipo' => 'required|in:simple,porcentaje,proporcion,decimal',
            'unidad' => 'nullable|string|max:50',
            'descripcion' => 'nullable|string',
        ]);

        TipoEstadistica::create($validated);

        return redirect()->route('tipos-estadisticas.index')->with('success', 'Tipo de estadística creado correctamente.');
    }

    public function edit(TipoEstadistica $tipos_estadistica)
    {
        return view('tipos-estadisticas.edit', compact('tipos_estadistica'));
    }

    public function update(Request $request, TipoEstadistica $tipos_estadistica)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'tipo' => 'required|in:simple,porcentaje,proporcion,decimal',
            'unidad' => 'nullable|string|max:50',
            'descripcion' => 'nullable|string',
        ]);

        $tipos_estadistica->update($validated);

        return redirect()->route('tipos-estadisticas.index')->with('success', 'Tipo de estadística actualizado correctamente.');
    }

    public function destroy(TipoEstadistica $tipos_estadistica)
    {
        $tipos_estadistica->delete();
        return redirect()->route('tipos-estadisticas.index')->with('success', 'Tipo de estadística eliminada.');
    }
}
