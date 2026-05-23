<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Cargar roles con el conteo de usuarios relacionados
        $items = Role::withCount('users')->get();
        return view('role.index', compact('items'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('role.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255|unique:roles,nombre',
        ]);

        try {
            Role::create([
                'nombre' => $request->nombre,
            ]);

            return redirect()->route('role.index')
                ->with('success', 'Rol creado exitosamente.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al crear el rol: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Role $role)
    {
        return view('role.show', compact('role'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Role $role)
    {
        return view('role.edit', compact('role'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Role $role)
    {
        $request->validate([
            'nombre' => 'required|string|max:255|unique:roles,nombre,' . $role->id,
        ]);

        try {
            $role->update([
                'nombre' => $request->nombre,
            ]);

            return redirect()->route('role.index')
                ->with('success', 'Rol actualizado exitosamente.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al actualizar el rol: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Role $role)
    {
        try {
            // Verificar si hay usuarios con este rol
            if ($role->users()->count() > 0) {
                return redirect()->route('role.index')
                    ->with('error', 'No se puede eliminar el rol "' . $role->nombre . '" porque tiene usuarios asignados.');
            }

            $role->delete();

            return redirect()->route('role.index')
                ->with('success', 'Rol "' . $role->nombre . '" eliminado exitosamente.');

        } catch (\Exception $e) {
            return redirect()->route('role.index')
                ->with('error', 'Error al eliminar el rol: ' . $e->getMessage());
        }
    }
}