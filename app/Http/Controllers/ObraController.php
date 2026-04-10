<?php

namespace App\Http\Controllers;

use App\Models\Obra;
use App\Models\User;
use Illuminate\Http\Request;

class ObraController extends Controller
{
    public function index()
    {
        $obras = Obra::with('usuario')->latest()->get();
        return view('obras.index', compact('obras'));
    }

    public function create()
    {
        $supervisores = User::whereHas('rol', function($q) {
            $q->where('nombre', 'like', '%Supervisor%');
        })->get();

        return view('obras.create', compact('supervisores'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'descripcion' => 'nullable|string',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
            'presupuesto' => 'required|numeric|min:0',
            'usuario_id' => 'required|exists:usuarios,id',
            'estado' => 'required|string',
        ]);

        Obra::create($request->all());
        return redirect()->route('obras.index')->with('success', 'Obra registrada correctamente.');
    }

    public function edit(Obra $obra)
    {
        $supervisores = User::whereHas('rol', function($q) {
            $q->where('nombre', 'like', '%Supervisor%');
        })->get();

        return view('obras.edit', compact('obra', 'supervisores'));
    }

    public function update(Request $request, Obra $obra)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'descripcion' => 'nullable|string',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
            'presupuesto' => 'required|numeric|min:0',
            'usuario_id' => 'required|exists:usuarios,id',
            'estado' => 'required|string',
        ]);

        $obra->update($request->all());
        return redirect()->route('obras.index')->with('success', 'Obra actualizada correctamente.');
    }

    public function destroy(Obra $obra)
    {
        $obra->delete();
        return redirect()->route('obras.index')->with('success', 'Obra eliminada correctamente.');
    }
}
