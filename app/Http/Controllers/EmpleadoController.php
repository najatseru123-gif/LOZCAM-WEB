<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EmpleadoController extends Controller
{
    public function nomina()
    {
        $pago = [
            'fecha_pago' => '25 de octubre',
            'estado' => 'Ya efectuado',
            'aumento' => 20,
            'desempeno' => 80, // porcentaje de desempeño mensual
        ];

        return view('empleado.nomina', compact('pago'));
    }

    public function proyectos()
    {
        $proyectos = auth()->user()->tareasAsignadas()
            ->with('proyecto.cliente')
            ->whereNotNull('proyecto_id')
            ->get()
            ->pluck('proyecto')
            ->unique('id')
            ->load(['tareas.asignado']);

        return view('empleado.proyectos.index', compact('proyectos'));
    }

    public function proyecto(Proyecto $proyecto)
    {
        $misTareas = auth()->user()->tareasAsignadas()
            ->where('proyecto_id', $proyecto->id);

        $progresoPersonal = $misTareas->isNotEmpty() ? 
            ($misTareas->where('completada', true)->count() / $misTareas->count()) * 100 : 0;

        $proyecto->load(['tareas.asignado', 'cliente']);

        return view('empleado.proyectos.show', compact('proyecto', 'misTareas', 'progresoPersonal'));
    }
}
