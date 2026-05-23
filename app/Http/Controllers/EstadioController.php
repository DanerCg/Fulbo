<?php
// app/Http/Controllers/EstadioController.php

namespace App\Http\Controllers;

use App\Models\Estadio;
use App\Models\Equipo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EstadioController extends Controller
{
    // Listar estadios
    public function index()
    {
        $estadios = Estadio::with('equipo')->latest()->paginate(10);
        $equipos = Equipo::orderBy('nombre')->get(); // Para los selects en modales
        
        return view('estadios.index', compact('estadios', 'equipos'));
    }

    // Mostrar formulario crear (ya no se usa porque todo es en modal)
    public function create()
    {
        // No se usa - todo en modal en index
        return redirect()->route('estadios.index');
    }

    // Guardar nuevo estadio
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'ciudad' => 'required|string|max:255',
            'pais' => 'required|string|max:100',
            'equipo_id' => 'nullable|exists:equipos,id',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048'
        ]);

        $data = $request->only(['nombre', 'ciudad', 'pais', 'equipo_id']);

        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->file('imagen')->store('estadios', 'public');
        }

        Estadio::create($data);

        return redirect()->route('estadios.index')
            ->with('success', 'Estadio creado correctamente');
    }

    // Mostrar estadio (ya no se usa porque todo es en modal)
    public function show(Estadio $estadio)
    {
        // No se usa - todo en modal en index
        return redirect()->route('estadios.index');
    }

    // Formulario editar (ya no se usa porque todo es en modal)
    public function edit(Estadio $estadio)
    {
        // No se usa - todo en modal en index
        return redirect()->route('estadios.index');
    }

    // Actualizar estadio
    public function update(Request $request, Estadio $estadio)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'ciudad' => 'required|string|max:255',
            'pais' => 'required|string|max:100',
            'equipo_id' => 'nullable|exists:equipos,id',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048'
        ]);

        $data = $request->only(['nombre', 'ciudad', 'pais', 'equipo_id']);

        // Manejar eliminación de imagen
        if ($request->has('eliminar_imagen') && $request->eliminar_imagen == '1') {
            if ($estadio->imagen) {
                Storage::disk('public')->delete($estadio->imagen);
            }
            $data['imagen'] = null;
        }
        // Subir nueva imagen
        elseif ($request->hasFile('imagen')) {
            // Eliminar imagen anterior si existe
            if ($estadio->imagen) {
                Storage::disk('public')->delete($estadio->imagen);
            }
            $data['imagen'] = $request->file('imagen')->store('estadios', 'public');
        }

        $estadio->update($data);

        return redirect()->route('estadios.index')
            ->with('success', 'Estadio actualizado correctamente');
    }

    // Eliminar estadio
    public function destroy(Estadio $estadio)
    {
        if ($estadio->imagen) {
            Storage::disk('public')->delete($estadio->imagen);
        }
        
        $estadio->delete();
        
        return redirect()->route('estadios.index')
            ->with('success', 'Estadio eliminado correctamente');
    }
}