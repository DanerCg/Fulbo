<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Verificar si el usuario está autenticado
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        
        // Verificar si es admin
        $user = Auth::user();
        if (!$user->isAdmin()) {
            // Si no es admin, redirigir a dashboard según su rol
            if ($user->isEntrenador()) {
                return redirect()->route('entrenador.dashboard')
                    ->with('error', 'No tienes permiso para acceder al área de administración');
            }
            
            return redirect()->route('dashboard')
                ->with('error', 'Acceso restringido a administradores');
        }
        
        return $next($request);
    }
}