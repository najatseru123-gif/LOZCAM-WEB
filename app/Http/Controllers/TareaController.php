<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use App\Models\Tarea;
use App\Models\User;
use Illuminate\Http\Request;

class TareaController extends Controller
{
    public function index(Proyecto $proyecto)
    {
        $tareas = $proyecto->tareas()->with('asignado')->latest()->paginate(10);
        $empleados = User::where('rol_id', 3)->get(['id', 'nombre']); // rol_id=3 Empleados
        return view('admin.proyectos.tareas.index', compact('proyecto', 'tareas', 'empleados'));
    }

    public function create(Proyecto $proyecto)
    {
        $empleados = User::where('rol_id', 3)->get(['id', 'nombre']);
        return view('admin.proyectos.tareas.create', compact('proyecto', 'empleados'));
    }

    public function store(Request $request, Proyecto $proyecto)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'asignado_a' => 'required|exists:usuarios,id',
        ]);

        $proyecto->tareas()->create($request->all());

        return redirect()->route('admin.proyectos.tareas.index', $proyecto)->with('success', 'Tarea creada.');
    }

    public function complete(Tarea $tarea)
    {
        $tarea->update(['completada' => true]);
        return redirect()->back()->with('success', 'Tarea marcada como completada.');
    }
}
