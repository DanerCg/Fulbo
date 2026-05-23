<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of users.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Obtener todos los usuarios
        $items = User::all();

        // Obtener todos los roles (necesario para los modales de crear/editar)
        $roles = Role::all();

        // Obtener todos los equipos (necesario para asignar entrenadores)
        $equipos = Equipo::all();

        return view('user.index', compact('items', 'roles', 'equipos'));
    }

    /**
     * Show the form for creating a new user.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        $roles = Role::all(); // Trae todos los roles
        $equipos = Equipo::all();

        return view('user.create', compact('roles', 'equipos'));
    }

    /**
     * Store a newly created user in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role_id' => 'required|integer',
            'equipo_id' => 'nullable|integer|exists:equipos,id', // Cambié team_name por equipo_id
        ]);

        // Crear usuario
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role_id' => $request->role_id,
            'team_name' => $request->equipo_id
                ? Equipo::find($request->equipo_id)->nombre
                : null, // Guardar nombre del equipo
        ]);

        // Si es entrenador (rol_id = 2) y tiene equipo asignado
        if ($request->role_id == 2 && $request->equipo_id) {
            $equipo = Equipo::find($request->equipo_id);

            // Actualizar el equipo con la relación
            $equipo->user_id = $user->id;
            $equipo->entrenador = $user->name;
            $equipo->save();
        }

        return redirect()->route('user.index')->with('success', 'User created successfully.');
    }

    /**
     * Display the specified user.
     *
     * @param  User  $user
     * @return \Illuminate\View\View
     */
    public function show(User $user)
    {
        return view('user.show', compact('user'));
    }

    /**
     * Show the form for editing the specified user.
     *
     * @param  User  $user
     * @return \Illuminate\View\View
     */
    public function edit(User $user)
    {
        $roles = Role::all(); // Trae todos los roles
        $equipos = Equipo::all();
        return view('user.edit', compact('user', 'roles', 'equipos'));
    }

    /**
     * Update the specified user in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  User  $user
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => "required|email|unique:users,email,{$user->id}",
            'password' => 'nullable|string|min:6',
            'role_id' => 'required|integer',
            'equipo_id' => 'nullable|integer|exists:equipos,id', // Cambié team_name por equipo_id
        ]);

        // Guardar datos actuales antes de cambiar
        $oldRoleId = $user->role_id;
        $oldEquipoId = $user->equipo ? $user->equipo->id : null;

        // Actualizar datos básicos del usuario
        $user->name = $request->name;
        $user->email = $request->email;
        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }
        $user->role_id = $request->role_id;

        // Manejar la asignación de equipo para entrenadores
        if ($request->role_id == 2) {
            // Si se asignó un equipo
            if ($request->equipo_id) {
                $equipo = Equipo::find($request->equipo_id);

                // 1. Limpiar relación anterior (si tenía)
                if ($oldEquipoId && $oldEquipoId != $request->equipo_id) {
                    $oldEquipo = Equipo::find($oldEquipoId);
                    $oldEquipo->user_id = null;
                    $oldEquipo->entrenador = null;
                    $oldEquipo->save();
                }

                // 2. Asignar nuevo equipo
                $equipo->user_id = $user->id;
                $equipo->entrenador = $user->name;
                $equipo->save();

                $user->team_name = $equipo->nombre;
            } else {
                // Si es entrenador pero no tiene equipo, limpiar relación anterior
                if ($oldEquipoId) {
                    $oldEquipo = Equipo::find($oldEquipoId);
                    $oldEquipo->user_id = null;
                    $oldEquipo->entrenador = null;
                    $oldEquipo->save();
                }
                $user->team_name = null;
            }
        } else {
            // Si ya no es entrenador, limpiar todas las relaciones
            if ($oldEquipoId) {
                $oldEquipo = Equipo::find($oldEquipoId);
                $oldEquipo->user_id = null;
                $oldEquipo->entrenador = null;
                $oldEquipo->save();
            }
            $user->team_name = null;
        }

        $user->save();

        return redirect()->route('user.index')->with('success', 'User updated successfully.');
    }

    /**
     * Remove the specified user from storage.
     *
     * @param  User  $user
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('user.index')->with('success', 'User deleted successfully.');
    }
}
