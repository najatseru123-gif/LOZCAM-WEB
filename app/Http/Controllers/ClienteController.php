<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reporte;
use App\Models\Pago;
use Illuminate\Support\Facades\Auth;

class ClienteController extends Controller
{
    /**
     * Constructor - verificar que sea cliente
     */
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            // Si es admin (rol_id = 1), redirigir al panel de admin
            if (Auth::user()->rol_id == 1) {
                return redirect('/admin/dashboard');
            }
            return $next($request);
        });
    }

    /**
     * Panel del Cliente - muestra solo sus datos
     */
    public function index()
    {
        $user = Auth::user();
        
        // Solo los reportes del cliente actual
        $misReportes = Reporte::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Solo los pagos del cliente actual
        $misPagos = Pago::where('cliente_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Estadísticas simplificadas
        $stats = [
            'totalProyectos' => $misReportes->count(),
            'proyectosPendientes' => $misReportes->where('estado', 'Pendiente')->count(),
            'proyectosEnDesarrollo' => $misReportes->where('estado', 'En desarrollo')->count(),
            'proyectosConfirmados' => $misReportes->where('estado', 'Confirmado')->count(),
            'totalPagos' => $misPagos->count(),
            'pagosAprobados' => $misPagos->where('estado_sunat', 'Aprobado')->count(),
        ];

        return view('cliente.dashboard', compact('user', 'stats', 'misReportes', 'misPagos'));
    }

    /**
     * Ver mis proyectos
     */
    public function misProyectos()
    {
        $user = Auth::user();
        $reportes = Reporte::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('cliente.proyectos', compact('reportes'));
    }

    /**
     * Ver mis pagos
     */
    public function misPagos()
    {
        $user = Auth::user();
        $pagos = Pago::where('cliente_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('cliente.pagos', compact('pagos'));
    }

    /**
     * Historial de Proyectos - Solo proyectos propios del cliente
     */
    public function historialProyectos($id)
    {
        $user = Auth::user();
        
        // Verificar que el proyecto pertenece al cliente actual
        $reporte = Reporte::where('id', $id)
            ->where('user_id', $user->id)
            ->first();

        // Si no existe o no pertenece al usuario, redirigir con error
        if (!$reporte) {
            return redirect()->route('cliente.dashboard')
                ->with('error', '⚠️ No tienes permiso para ver este proyecto.');
        }

        // Calcular progreso basado en el estado
        $progreso = match($reporte->estado) {
            'Pendiente' => 20,
            'En desarrollo' => 60,
            'Confirmado' => 100,
            default => 10
        };

        // Información del proyecto
        $proyecto = $reporte;

        return view('cliente.historial', compact('proyecto', 'progreso', 'user'));
    }
}

