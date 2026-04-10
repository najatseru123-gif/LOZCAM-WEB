<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckEstadoAprobado
{
    /**
     * Maneja la solicitud entrante.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        // Si el usuario está logueado y es encargado (rol_id = 3)
        // pero su estado aún es pendiente, bloquear acceso
        if ($user && $user->rol_id == 3 && $user->estado === 'pendiente') {
            return response()->view('auth.solicitud_pendiente');
        }

        return $next($request);
    }
}
