<?php

namespace App\Http\Controllers;

use App\Models\Seleccion;
use App\Models\Confederacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class SeleccionController extends Controller
{
    // NUEVO: Vista de Confederaciones (Nivel 1)
    public function confederaciones()
    {
        // Obtener confederaciones con conteo de selecciones
        $confederaciones = Confederacion::withCount('selecciones')->get();

        return view('selecciones.confederaciones', compact('confederaciones'));
    }

    // MODIFICADO: Ahora muestra selecciones de UNA confederación (Nivel 2)
    public function index(Confederacion $confederacion)
    {
        // DEBUG: Verificar qué confederación llega
        Log::info('SeleccionController@index - Confederación:', [
            'id' => $confederacion->id,
            'nombre' => $confederacion->nombre
        ]);

        // Obtener SOLO las selecciones de ESTA confederación
        $selecciones = $confederacion->selecciones()->orderBy('pais')->get();

        // DEBUG: Verificar cuántas selecciones trae
        Log::info('Selecciones encontradas para ' . $confederacion->nombre . ':', [
            'total' => $selecciones->count(),
            'ids' => $selecciones->pluck('id')->toArray()
        ]);

        // Obtener TODAS las confederaciones para el select del modal
        $todasConfederaciones = Confederacion::orderBy('nombre')->get();

        return view('selecciones.index', compact(
            'selecciones',
            'confederacion',
            'todasConfederaciones'
        ));
    }

    // store(), update(), destroy() - MANTENER IGUAL que antes
    // Solo ajustar redirecciones:

    public function store(Request $request)
    {
        // ... tu código de validación y creación ...

        // Después de crear, redirigir a la confederación correspondiente
        if ($request->has('confederacion_id')) {
            $confederacion = Confederacion::find($request->confederacion_id);
            return redirect()->route('selecciones.byConfederacion', $confederacion)
                ->with('success', 'Selección creada correctamente.');
        }

        return redirect()->route('selecciones.confederaciones')
            ->with('success', 'Selección creada correctamente.');
    }

    public function update(Request $request, Seleccion $seleccion)
    {
        // ... tu código de validación y actualización ...

        // Después de actualizar, redirigir a su confederación
        if ($seleccion->confederacion) {
            return redirect()->route('selecciones.byConfederacion', $seleccion->confederacion)
                ->with('success', 'Selección actualizada correctamente.');
        }

        return redirect()->route('selecciones.confederaciones')
            ->with('success', 'Selección actualizada correctamente.');
    }

    public function destroy(Seleccion $seleccion)
    {
        $confederacion = $seleccion->confederacion;

        // ... tu código de eliminación ...

        // Después de eliminar, redirigir a su confederación
        if ($confederacion) {
            return redirect()->route('selecciones.byConfederacion', $confederacion)
                ->with('success', 'Selección eliminada correctamente.');
        }

        return redirect()->route('selecciones.confederaciones')
            ->with('success', 'Selección eliminada correctamente.');
    }
}
