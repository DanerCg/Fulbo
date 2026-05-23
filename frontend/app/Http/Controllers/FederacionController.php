<?php

namespace App\Http\Controllers;

use App\Models\Confederacion;
use App\Models\Federacion;
use Illuminate\Http\Request;

class FederacionController extends Controller
{
    public function index()
{
    // Federaciones con su confederación cargada
    $federaciones = Federacion::with('confederacion')
        ->orderBy('nombre')
        ->paginate(10);

    // Lista de confederaciones para los selects de crear / editar
    $confederaciones = Confederacion::orderBy('nombre')->get();

    return view('federaciones.index', compact('federaciones', 'confederaciones'));
}

    public function create()
    {
        return view('federaciones.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'pais'   => 'nullable|string|max:255',
            'sigla'  => 'nullable|string|max:50',
            'logo'   => 'nullable|image|max:2048', 
            'divisiones' => 'nullable|string|max:1000',
            'confederacion_id' => 'nullable|exists:confederaciones,id',
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('federaciones', 'public');
        }

        Federacion::create($validated);

        return redirect()->route('federaciones.index')
            ->with('success', 'Federación creada correctamente.');
    }

    public function edit(Federacion $federacion)
    {
        return view('federaciones.edit', compact('federacion'));
    }

    public function update(Request $request, Federacion $federacion)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'pais'   => 'nullable|string|max:255',
            'sigla'  => 'nullable|string|max:50',
            'logo'   => 'nullable|image|max:2048',
            'divisiones' => 'nullable|string|max:1000',
            'confederacion_id' => 'nullable|exists:confederaciones,id',
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('federaciones', 'public');
        }

        $federacion->update($validated);

        return redirect()->route('federaciones.index')
            ->with('success', 'Federación actualizada correctamente.');
    }

    public function destroy(Federacion $federacion)
    {
        $federacion->delete();

        return redirect()->route('federaciones.index')
            ->with('success', 'Federación eliminada correctamente.');
    }
}
