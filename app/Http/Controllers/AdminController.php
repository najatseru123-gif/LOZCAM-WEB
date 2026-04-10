<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reporte;
use App\Models\User;
use App\Models\Pago;
use App\Models\Obra;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Mail\CitaAgendadaMail;
use App\Mail\ComprobantePagoGeneradoMail;

class AdminController extends Controller
{
    /* =========================================================
       📊 Panel de Administración (Dashboard)
       ========================================================= */
    public function dashboard()
    {
        // Obtener el usuario autenticado
        $user = Auth::user();

        // Estadísticas básicas para el dashboard - con manejo de errores por columna 'estado'
$stats = [
            'totalUsuarios' => \App\Models\User::count(),
        ];

        try {
            $hasEstadoReportes = Schema::hasColumn('reportes', 'estado');
            $hasEstadoPagos = Schema::hasColumn('pagos', 'estado');

            $stats['totalReportes'] = \App\Models\Reporte::count();
            $stats['totalPagos'] = \App\Models\Pago::count();
            $stats['proyectosActivos'] = \App\Models\Proyecto::count();
            $stats['promedioProgreso'] = \App\Models\Proyecto::avg('progreso') ?? 0;

            if ($hasEstadoReportes) {
                $stats['reportesPendientes'] = \App\Models\Reporte::where('estado', 'Pendiente')->count();
                $stats['reportesEnDesarrollo'] = \App\Models\Reporte::where('estado', 'En desarrollo')->count();
            } else {
                $stats['reportesPendientes'] = '0';
                $stats['reportesEnDesarrollo'] = '0';
            }

            if ($hasEstadoPagos) {
                $stats['pagosAprobados'] = \App\Models\Pago::where('estado', 'aprobado')->count();
            } else {
                $stats['pagosAprobados'] = '0';
            }
        } catch (\Exception $e) {
            $stats['totalReportes'] = '0';
            $stats['reportesPendientes'] = '0';
            $stats['reportesEnDesarrollo'] = '0';
            $stats['totalPagos'] = '0';
            $stats['pagosAprobados'] = '0';
            $stats['proyectosActivos'] = '0';
            $stats['promedioProgreso'] = 0;
            \Log::warning('Dashboard stats fallback: ' . $e->getMessage());
        }

        $proyectos = \App\Models\Proyecto::with('cliente')->orderBy('created_at', 'desc')->take(5);
        
        return view('admin.dashboard', compact('user', 'stats', 'proyectos'));
    }

    /* =========================================================
       📋 Listar TODOS los proyectos (sin filtro)
       ========================================================= */
    public function proyectos()
    {
        // Obtener todos los reportes/proyectos sin filtro de usuario
        $proyectos = Reporte::with('usuario')->orderBy('created_at', 'desc')->get();

        return view('admin.proyectos', compact('proyectos'));
    }

    /* =========================================================
       📋 Listar solicitudes de proyectos (con pagos)
       ========================================================= */
    public function solicitudes()
    {
        // Cargar relaciones usuario y pago para evitar errores N+1
        $solicitudes = Reporte::with('usuario', 'pago')->get();

        return view('admin.solicitudes', compact('solicitudes'));
    }

    /* =========================================================
       📄 Ver detalle de una solicitud
       ========================================================= */
    public function verSolicitud($id)
    {
        $reporte = Reporte::findOrFail($id);
        $pagos = Pago::where('reporte_id', $reporte->id)
            ->orderByDesc('created_at')
            ->get();

        return view('admin.detalle_solicitud', compact('reporte', 'pagos'));
    }

    /* =========================================================
       ✅ Confirmar Proyecto y generar boleta SUNAT
       ========================================================= */
    public function confirmarProyecto($id)
    {
        try {
            $reporte = Reporte::findOrFail($id);
            $cliente = User::find($reporte->user_id);

            // Cambiar estado del proyecto
            $reporte->estado = 'En desarrollo';
            $reporte->save();

            // Obtener el último pago asociado al reporte
            $pago = Pago::where('reporte_id', $reporte->id)->latest()->first();

            if (!$pago) {
                return back()->with('error', '⚠️ No hay pago asociado a este proyecto.');
            }

            /* =========================================================
               🌐 Enviar boleta electrónica a APIsPeru (SUNAT)
               ========================================================= */
            $token = env('APISPERU_TOKEN');
            $url = 'https://facturacion.apisperu.com/api/v1/invoice/send';

            $data = [
                "ublVersion" => "2.1",
                "tipoOperacion" => "0101",
                "tipoDoc" => "03", // Boleta
                "serie" => "B001",
                "correlativo" => str_pad($pago->id, 4, '0', STR_PAD_LEFT),
                "fechaEmision" => now()->toIso8601String(),
                "tipoMoneda" => "PEN",
                "client" => [
                    "tipoDoc" => "1",
                    "numDoc" => $reporte->dni_ruc ?? '00000000',
                    "rznSocial" => $reporte->nombre_completo ?? 'Cliente no registrado',
                    "address" => [
                        "direccion" => $reporte->direccion ?? 'Huancayo',
                        "provincia" => "Huancayo",
                        "departamento" => "Junín",
                        "distrito" => "El Tambo",
                    ],
                ],
                "company" => [
                    "ruc" => "20603588241",
                    "razonSocial" => "GRUPO LOZCAM & CAMPOSANO SOCIEDAD ANONIMA CERRADA",
                    "nombreComercial" => "GRUPO LOZCAM S.A.C.",
                    "address" => [
                        "ubigeo" => "120113",
                        "direccion" => "Jr. Don Bosco 398, Huancayo, Junín",
                        "provincia" => "Huancayo",
                        "departamento" => "Junín",
                        "distrito" => "El Tambo",
                    ],
                ],
                "details" => [[
                    "unidad" => "NIU",
                    "descripcion" => "Pago por servicio del proyecto: " . ($reporte->nombre_proyecto ?? 'Proyecto'),
                    "cantidad" => 1,
                    "mtoValorUnitario" => round($pago->monto / 1.18, 2),
                    "mtoValorVenta" => round($pago->monto / 1.18, 2),
                    "mtoBaseIgv" => round($pago->monto / 1.18, 2),
                    "porcentajeIgv" => 18.0,
                    "igv" => round($pago->monto - ($pago->monto / 1.18), 2),
                    "tipAfeIgv" => 10,
                    "totalImpuestos" => round($pago->monto - ($pago->monto / 1.18), 2),
                    "mtoPrecioUnitario" => round($pago->monto, 2),
                ]],
                "mtoOperGravadas" => round($pago->monto / 1.18, 2),
                "mtoIGV" => round($pago->monto - ($pago->monto / 1.18), 2),
                "valorVenta" => round($pago->monto / 1.18, 2),
                "totalImpuestos" => round($pago->monto - ($pago->monto / 1.18), 2),
                "subTotal" => round($pago->monto, 2),
                "mtoImpVenta" => round($pago->monto, 2),
                "guardarArchivos" => true,
                "generarPDF" => true,
            ];

            $response = Http::withToken($token)
                ->timeout(60)
                ->post($url, $data);

            if ($response->successful()) {
                $json = $response->json();

                $pago->update([
                    'estado_sunat' => $json['sunatResponse']['success'] ? 'Aprobado' : 'Error',
                    'hash_cdr' => $json['hash'] ?? null,
                    'boleta_pdf' => $json['links']['pdf'] ?? null,
                ]);

                // Notificar éxito
                return back()->with('success', '✅ Proyecto confirmado y boleta generada correctamente. Puede ver el comprobante en "Ver Boleta".');
            } else {
                $pago->update(['estado_sunat' => 'Error']);
                return back()->with('error', '❌ Error al enviar boleta a SUNAT (respuesta no exitosa).');
            }

        } catch (\Exception $e) {
            \Log::error('❌ Error al confirmar proyecto: ' . $e->getMessage());
            return back()->with('error', 'Error al confirmar proyecto: ' . $e->getMessage());
        }
    }

    /* =========================================================
       👥 Listar clientes (rol_id = 4)
       ========================================================= */
    public function clientes()
    {
        // Obtener todos los usuarios con rol de cliente (rol_id = 4)
        $clientes = User::where('rol_id', 4)->orderBy('created_at', 'desc')->get();

        return view('admin.clientes', compact('clientes'));
    }

    /* =========================================================
       💰 Ver todos los pagos registrados (reportes)
       ========================================================= */
    public function reportes()
    {
        // Consultar todos los registros de la tabla pagos
        // Usar Eager Loading para cargar la información del cliente
        $pagos = Pago::with('cliente')->orderBy('created_at', 'desc')->get();

        // Retornar la vista con los pagos
        return view('admin.reportes.index', compact('pagos'));
    }

    /* =========================================================
       📊 Resumen financiero - Balance de pagos
       ========================================================= */
    public function balance()
    {
        // Sumar el total de monto donde estado_sunat sea 'Aprobado' o 'Aceptado'
        $totalIngresos = Pago::whereIn('estado_sunat', ['Aprobado', 'Aceptado'])
            ->sum('monto');

        // Contar cuántos pagos están pendientes (estado_sunat null o 'pendiente')
        $pagosPendientes = Pago::where(function($query) {
                $query->whereNull('estado_sunat')
                      ->orWhere('estado_sunat', 'pendiente')
                      ->orWhere('estado', 'pendiente');
            })->count();

        // También podemos obtener otros datos útiles
        $totalPagos = Pago::count();
        $pagosAprobados = Pago::where('estado', 'aprobado')->count();

        // Retornar la vista con las cifras
        return view('admin.balance.index', compact(
            'totalIngresos',
            'pagosPendientes',
            'totalPagos',
            'pagosAprobados'
        ));
    }

    /* =========================================================
       💼 Gestión de Nómina - Lista de pagos de personal
       ========================================================= */
    public function nomina()
    {
        // Consultar usuarios con rol de empleado (Supervisor de Obra rol_id=2, Contabilidad rol_id=3)
        $empleados = User::whereIn('rol_id', [2, 3])
            ->with('rol') // Cargar relación con rol
            ->orderBy('nombre', 'asc')
            ->get();

        // Retornar la vista con los empleados
        return view('admin.nomina.index', compact('empleados'));
    }
}

