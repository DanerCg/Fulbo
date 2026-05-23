<?php

namespace App\Http\Controllers;

use App\Models\Alineacion;
use Illuminate\Http\Request;
use App\Models\TipoJugador;

class AlineacionesController extends Controller
{
    /**
     * Mostrar todas las alineaciones.
     */
    public function index()
    {
        $alineaciones = Alineacion::all();
        return view('alineaciones.index', compact('alineaciones'));
    }

    /**
     * Mostrar formulario para crear una nueva alineación.
     */
    public function create()
    {
        $tipos = TipoJugador::all(); // ✅ traemos todos los tipos
        return view('alineaciones.create', compact('tipos'));
    }

    /**
     * Guardar una nueva alineación.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'formacion' => 'nullable|string',
            'posiciones' => 'required|json',
        ]);

        // Agregar el user_id automáticamente
        $validated['user_id'] = auth()->id();

        Alineacion::create($validated);

        return redirect()->route('alineaciones.index')
            ->with('success', 'Alineación creada correctamente.');
    }

    /**
     * Mostrar una alineación específica.
     */
    public function show(Alineacion $alineacion)
    {
        return view('alineaciones.show', compact('alineacion'));
    }

    /**
     * Mostrar formulario para editar una alineación existente.
     */
    public function edit(Alineacion $alineacion)
    {
        $tipos = TipoJugador::orderBy('nombre')->get();   // 👈
        return view('alineaciones.edit', compact('alineacion', 'tipos'));
    }

    /**
     * Actualizar la alineación en la base de datos.
     */
    public function update(Request $request, Alineacion $alineacion)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'formacion' => 'nullable|string',
            'posiciones' => 'required|json',
        ]);

        $alineacion->update($validated);

        return redirect()->route('alineaciones.index')
            ->with('success', 'Alineación actualizada correctamente.');
    }

    /**
     * Eliminar una alineación.
     */
    public function destroy(Alineacion $alineacion)
    {
        $alineacion->delete();

        return redirect()->route('alineaciones.index')
            ->with('success', 'Alineación eliminada correctamente.');
    }
}
