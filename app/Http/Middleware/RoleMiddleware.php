<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $role
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Verificar si el usuario está autenticado
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Debes iniciar sesión para acceder a esta página.');
        }

        $user = Auth::user();
        
        // Verificar si el usuario tiene el rol requerido
        if ($user->role !== $role) {
            // Redirigir según el rol del usuario
            switch ($user->role) {
                case 'admin':
                    return redirect()->route('dashboard')->with('error', 'No tienes permisos para acceder a esta página.');
                case 'mechanic':
                    return redirect()->route('mechanic.dashboard')->with('error', 'No tienes permisos para acceder a esta página.');
                case 'user':
                    return redirect()->route('user.dashboard')->with('error', 'No tienes permisos para acceder a esta página.');
                default:
                    return redirect()->route('login')->with('error', 'Tu cuenta no tiene un rol válido.');
            }
        }

        return $next($request);
    }
}
