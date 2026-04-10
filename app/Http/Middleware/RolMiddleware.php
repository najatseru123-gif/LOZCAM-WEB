<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RolMiddleware
{
    /**
     * Maneja la solicitud entrante.
     * 
     * Roles definidos:
     * - rol_id = 1: Administrador
     * - rol_id = 2: Supervisor de Obra
     * - rol_id = 3: Contabilidad
     * - rol_id = 4: Cliente
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = Auth::user();

        // Si no hay usuario autenticado, lo redirige al login
        if (!$user) {
            return redirect('/login');
        }

        // Verificamos si el usuario tiene alguno de los roles permitidos (por ID)
        if (!in_array($user->rol_id, $roles)) {
            // Redirigir según el rol_id del usuario
            switch ($user->rol_id) {
                case 1: // Administrador
                    return redirect('/admin/dashboard')->with('error', '⚠️ No tienes acceso a esta sección.');
                
                case 2: // Supervisor de Obra
                    return redirect('/')->with('error', '⚠️ No tienes acceso a esta sección.');
                
                case 3: // Contabilidad
                    return redirect('/')->with('error', '⚠️ No tienes acceso a esta sección.');
                
                case 4: // Cliente
                default:
                    return redirect('/cliente/dashboard')->with('error', '⚠️ Acceso denegado. No tienes permiso para acceder a esta sección de administración.');
            }
        }

        return $next($request);
    }
}

