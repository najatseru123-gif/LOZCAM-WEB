<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class PublicController extends Controller
{
    public function index()
    {
        // Si el usuario está logueado, redirigirlo a su panel según su rol
        if (Auth::check()) {
            $rolId = Auth::user()->rol_id;

            switch ($rolId) {
                case 1:
                    return redirect()->route('dashboard'); // Administrador
                case 2:
                    return redirect()->route('reportes.index'); // Cliente
                case 3:
                    return redirect()->route('obras.index'); // Encargado
            }
        }

        // Si no está logueado, mostrar página pública
        return view('public.index');
    }

    public function proyectos()
    {
        return view('public.proyectos');
    }

    public function contacto()
    {
        return view('public.contacto');
    }
    public function quienesSomos()
{
    return view('public.quienes');
}
public function calificaciones()
{
    return view('public.calificaciones');
}

}
