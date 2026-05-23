<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EntrenadorMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Verificar si el usuario está autenticado
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        
        // Verificar si es entrenador
        $user = Auth::user();
        if (!$user->isEntrenador()) {
            // Si no es entrenador, redirigir a dashboard según su rol
            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard')
                    ->with('error', 'No tienes permiso para acceder al área de entrenadores');
            }
            
            return redirect()->route('dashboard')
                ->with('error', 'Acceso restringido a entrenadores');
        }
        
        return $next($request);
    }
}