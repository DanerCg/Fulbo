<?php

// app/Http/Controllers/DivisionController.php

namespace App\Http\Controllers;

use App\Models\Division;
use App\Models\Federacion;
use Illuminate\Http\Request;

class DivisionController extends Controller
{
    public function index()
    {
        $divisiones = Division::with('federacion')->orderBy('nombre')->get();
        $federaciones = Federacion::orderBy('nombre')->get();

        return view('divisiones.index', compact('divisiones', 'federaciones'));
    }

    public function create()
    {
        $federaciones = Federacion::orderBy('nombre')->get();
        return view('divisiones.create', compact('federaciones'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'federacion_id' => 'required|exists:federaciones,id',
            'nombre'        => 'required|string|max:255',
            'categoria'     => 'nullable|string|max:255',
            'nivel'         => 'required|integer|min:1|max:10',
            'descripcion'   => 'nullable|string',
        ]);

        Division::create($data);

        return redirect()->route('divisiones.index')
            ->with('success', 'División creada correctamente.');
    }

    public function edit(Division $division)
    {
        $federaciones = Federacion::orderBy('nombre')->get();
        return view('divisiones.edit', compact('division', 'federaciones'));
    }

    public function update(Request $request, Division $division)
    {
        $data = $request->validate([
            'federacion_id' => 'required|exists:federaciones,id',
            'nombre'        => 'required|string|max:255',
            'categoria'     => 'nullable|string|max:255',
            'nivel'         => 'required|integer|min:1|max:10',
            'descripcion'   => 'nullable|string',
        ]);

        $division->update($data);

        return redirect()->route('divisiones.index')
            ->with('success', 'División actualizada correctamente.');
    }

    public function destroy(Division $division)
    {
        $division->delete();

        return redirect()->route('divisiones.index')
            ->with('success', 'División eliminada correctamente.');
    }
}
