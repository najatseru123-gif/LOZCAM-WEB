<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProyectoController extends Controller
{
    public function index()
    {
        $proyectos = Proyecto::with('cliente', 'tareas')->withAvg('tareas', 'completada')->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.proyectos.index', compact('proyectos'));
    }

    public function create()
    {
        $clientes = User::where('rol_id', 2)->get(['id', 'nombre']); // rol_id=2 as per task
        return view('admin.proyectos.create', compact('clientes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'cliente_id' => 'required|exists:usuarios,id',
            'whatsapp_link' => 'nullable|url',
            'latitud' => 'nullable|numeric|between:-90,90',
            'longitud' => 'nullable|numeric|between:-180,180',
        ]);

        Proyecto::create($request->all());

        return redirect()->route('admin.proyectos.index')->with('success', 'Proyecto creado.');
    }

    public function edit(Proyecto $proyecto)
    {
        $clientes = User::where('rol_id', 2)->get(['id', 'nombre']);
        return view('admin.proyectos.edit', compact('proyecto', 'clientes'));
    }

    public function update(Request $request, Proyecto $proyecto)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'cliente_id' => 'required|exists:usuarios,id',
            'whatsapp_link' => 'nullable|url',
            'latitud' => 'nullable|numeric|between:-90,90',
            'longitud' => 'nullable|numeric|between:-180,180',
        ]);

        $proyecto->update($request->all());

        return redirect()->route('admin.proyectos.index')->with('success', 'Proyecto actualizado.');
    }
}
