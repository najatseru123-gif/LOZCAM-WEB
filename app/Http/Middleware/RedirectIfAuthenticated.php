<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @param  string|null  ...$guards
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, ...$guards)
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                $user = Auth::user();
                
                // Redirigir según el rol del usuario
                if ($user->rol_id == 1) {
                    // Administrador -> Panel de Admin
                    return redirect('/admin/dashboard');
                } elseif (in_array($user->rol_id, [2, 4])) {
                    // Cliente -> Panel de Cliente
                    return redirect('/cliente/dashboard');
                } else {
                    // Otros roles -> Dashboard por defecto
                    return redirect('/dashboard');
                }
            }
        }

        return $next($request);
    }
}
