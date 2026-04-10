<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Asignacion;
use App\Models\Obra;
use App\Models\User;

class AsignacionController extends Controller
{
    public function index()
    {
        $asignaciones = Asignacion::with(['obra', 'usuario'])->get();
        return view('asignaciones.index', compact('asignaciones'));
    }

    public function create()
    {
        $obras = Obra::all();
        $empleados = User::whereHas('rol', function($q) {
            $q->where('nombre', 'like', '%Empleado%');
        })->get();

        return view('asignaciones.create', compact('obras', 'empleados'))->with(['usuarios' => $empleados]);

    }

    public function store(Request $request)
    {
        $request->validate([
            'obra_id' => 'required|exists:obras,id',
            'usuario_id' => 'required|exists:users,id',
            'rol_asignado' => 'required|string|max:100',
            'fecha_asignacion' => 'required|date',
            'estado' => 'required|string',
        ]);

        Asignacion::create($request->all());

        return redirect()->route('asignaciones.index')->with('success', 'Asignación registrada correctamente.');
    }

    public function destroy(Asignacion $asignacion)
    {
        $asignacion->delete();
        return redirect()->route('asignaciones.index')->with('success', 'Asignación eliminada correctamente.');
    }
}

