<?php

namespace App\Http\Controllers;

use App\Models\Competicion;
use App\Models\Federacion;
use App\Models\Division;
use App\Models\Confederacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CompeticionController extends Controller
{
    public function index()
    {
        $competiciones = Competicion::with(['federacion', 'division', 'confederacion'])
            ->orderBy('temporada', 'desc')
            ->orderBy('nombre')
            ->get();

        // para los selects de los modales
        $federaciones    = Federacion::orderBy('nombre')->get();
        $divisiones      = Division::with('federacion')->orderBy('nombre')->get();
        $confederaciones = Confederacion::orderBy('nombre')->get();

        return view('competiciones.index', compact(
            'competiciones',
            'federaciones',
            'divisiones',
            'confederaciones'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre'           => 'required|string|max:255',
            'temporada'        => 'nullable|string|max:50',
            'formato'          => 'required|string|in:liga,copa,champions,grupos,eliminacion',
            'es_internacional' => 'required|boolean',
            'federacion_id'    => 'nullable|exists:federaciones,id',
            'division_id'      => 'nullable|exists:divisiones,id',
            'confederacion_id' => 'nullable|exists:confederaciones,id',
            'nivel_minimo'     => 'nullable|integer|min:1|max:10',
            'nivel_maximo'     => 'nullable|integer|min:1|max:10',
            'imagen'           => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        // normalizar ámbito legado (opcional)
        if (!isset($data['es_internacional']) && $request->filled('ambito')) {
            $data['es_internacional'] = $request->ambito === 'internacional' ? 1 : 0;
        }

        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->file('imagen')->store('competiciones', 'public');
        }

        Competicion::create($data);

        return redirect()
            ->route('competiciones.index')
            ->with('success', 'Competición creada correctamente.');
    }

    public function update(Request $request, Competicion $competicion)
    {
        $data = $request->validate([
            'nombre'           => 'required|string|max:255',
            'temporada'        => 'nullable|string|max:50',
            'formato'          => 'required|string|in:liga,copa,champions,grupos,eliminacion',
            'es_internacional' => 'required|boolean',
            'federacion_id'    => 'nullable|exists:federaciones,id',
            'division_id'      => 'nullable|exists:divisiones,id',
            'confederacion_id' => 'nullable|exists:confederaciones,id',
            'nivel_minimo'     => 'nullable|integer|min:1|max:10',
            'nivel_maximo'     => 'nullable|integer|min:1|max:10',
            'imagen'           => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        if ($request->hasFile('imagen')) {
            if ($competicion->imagen && Storage::disk('public')->exists($competicion->imagen)) {
                Storage::disk('public')->delete($competicion->imagen);
            }

            $data['imagen'] = $request->file('imagen')->store('competiciones', 'public');
        }

        $competicion->update($data);

        return redirect()
            ->route('competiciones.index')
            ->with('success', 'Competición actualizada correctamente.');
    }

    public function destroy(Competicion $competicion)
    {
        if ($competicion->imagen && Storage::disk('public')->exists($competicion->imagen)) {
            Storage::disk('public')->delete($competicion->imagen);
        }

        $competicion->delete();

        return redirect()
            ->route('competiciones.index')
            ->with('success', 'Competición eliminada correctamente.');
    }
}
