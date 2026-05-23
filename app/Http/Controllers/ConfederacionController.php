<?php

namespace App\Http\Controllers;

use App\Models\Confederacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ConfederacionController extends Controller
{
    public function index()
    {
        $confederaciones = Confederacion::orderBy('nombre')->get();

        return view('confederaciones.index', compact('confederaciones'));
    }

    public function create()
    {
        return view('confederaciones.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'codigo' => 'required|string|max:50|unique:confederaciones,codigo',
            'region' => 'nullable|string|max:255',
            'logo'   => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('confederaciones', 'public');
        }

        Confederacion::create($data);

        return redirect()
            ->route('confederaciones.index')
            ->with('success', 'Confederación creada correctamente.');
    }

    public function edit(Confederacion $confederacion)
    {
        return view('confederaciones.edit', compact('confederacion'));
    }

    public function update(Request $request, Confederacion $confederacion)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'codigo' => 'required|string|max:50|unique:confederaciones,codigo,' . $confederacion->id,
            'region' => 'nullable|string|max:255',
            'logo'   => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('logo')) {

            // Borro logo anterior si existe
            if ($confederacion->logo && Storage::disk('public')->exists($confederacion->logo)) {
                Storage::disk('public')->delete($confederacion->logo);
            }

            $data['logo'] = $request->file('logo')->store('confederaciones', 'public');
        }

        $confederacion->update($data);

        return redirect()
            ->route('confederaciones.index')
            ->with('success', 'Confederación actualizada correctamente.');
    }

    public function destroy(Confederacion $confederacion)
{
    $id = $confederacion->id;

    // 1) Log para saber que SÍ entró aquí
    Log::info('Intentando borrar confederación', [
        'id' => $id,
        'nombre' => $confederacion->nombre,
    ]);

    // 2) Eliminar logo si existe
    if ($confederacion->logo && Storage::disk('public')->exists($confederacion->logo)) {
        Storage::disk('public')->delete($confederacion->logo);
    }

    // 3) Forzar delete por ID (por si acaso alguna cosa rara con el binding)
    Confederacion::where('id', $id)->delete();

    // 4) Confirmar en BD si sigue existiendo
    $sigueExistiendo = Confederacion::find($id);

    if ($sigueExistiendo) {
        Log::warning('NO se pudo borrar confederación en BD', ['id' => $id]);

        return redirect()
            ->route('confederaciones.index')
            ->with('error', 'No se pudo eliminar la confederación en la base de datos.');
    }

    Log::info('Confederación borrada correctamente', ['id' => $id]);

    return redirect()
        ->route('confederaciones.index')
        ->with('success', 'Confederación eliminada correctamente.');
}
}
