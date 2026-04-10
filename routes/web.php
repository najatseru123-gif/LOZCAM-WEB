<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

use App\Http\Controllers\PagoController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ObraController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\AsignacionController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ApisPeruController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;

/*
|--------------------------------------------------------------------------
| Web Routes - Sistema Lozcam
|--------------------------------------------------------------------------
*/

/* ============================================================
   🔐 RECUPERACIÓN DE CONTRASEÑA
   ============================================================ */
Route::get('/quienes-somos', [PublicController::class, 'quienesSomos'])->name('public.quienes');

Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])
    ->middleware('guest')->name('password.request');
Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
    ->middleware('guest')->name('password.email');
Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])
    ->middleware('guest')->name('password.reset');
Route::post('/reset-password', [NewPasswordController::class, 'store'])
    ->middleware('guest')->name('password.update');


/* ============================================================
   🔓 RUTAS PÚBLICAS
   ============================================================ */
Route::get('/', [PublicController::class, 'index'])->name('public.index');
Route::get('/proyectos', [PublicController::class, 'proyectos'])->name('public.proyectos');
Route::get('/contacto', [PublicController::class, 'contacto'])->name('public.contacto');
Route::get('/calificaciones', [PublicController::class, 'calificaciones'])->name('public.calificaciones');


/* ============================================================
   🧱 MÓDULO DE REPORTES (cliente autenticado)
   ============================================================ */
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');
    Route::get('/reportes/create', [ReporteController::class, 'create'])->name('reportes.create');
    Route::post('/reportes', [ReporteController::class, 'store'])->name('reportes.store');

    Route::get('/reportes/terreno', [ReporteController::class, 'terreno'])->name('reportes.terreno');
    Route::get('/reportes/cita', [ReporteController::class, 'cita'])->name('reportes.cita');
    Route::post('/reportes/cita/guardar', [ReporteController::class, 'guardarCita'])->name('reportes.cita.guardar');
    Route::get('/reportes/topografia', [ReporteController::class, 'topografia'])->name('reportes.topografia');

    Route::post('/reportes/guardar-medidas', [ReporteController::class, 'guardarMedidas'])->name('reportes.guardarMedidas');
    Route::post('/reportes/guardar-cita', [ReporteController::class, 'guardarCita'])->name('reportes.guardarCita');
    Route::post('/reportes/guardar-topografia', [ReporteController::class, 'guardarTopografia'])->name('reportes.guardarTopografia');

    // 💰 Pagos del cliente
    Route::get('/reportes/pago', [PagoController::class, 'indexCliente'])->name('reportes.pago');
    Route::post('/reportes/pago', [PagoController::class, 'store'])->name('reportes.pago.store');
    Route::get('/reportes/confirmacion', [ReporteController::class, 'confirmacion'])->name('reportes.confirmacion');

    Route::get('/reportes/historial/{id}', [ReporteController::class, 'historial'])->name('reportes.historial');
});


/* ============================================================
   🔐 REGISTRO Y LOGIN PERSONALIZADO
   ============================================================ */
Route::get('/register', [UserController::class, 'create'])->name('register');
Route::post('/register', [UserController::class, 'store'])->name('register.store');
require __DIR__ . '/auth.php';


/* ============================================================
   🔒 RUTAS PROTEGIDAS (auth + verified)
   ============================================================ */
Route::middleware(['auth', 'verified'])->group(function () {
    // Empleado routes rol_id=3
    Route::prefix('empleado')->name('empleado.')->middleware('checkEstadoAprobado')->group(function () {
        Route::get('proyectos', [\App\Http\Controllers\EmpleadoController::class, 'proyectos'])->name('proyectos.index');
        Route::get('proyectos/{proyecto}', [\App\Http\Controllers\EmpleadoController::class, 'proyecto'])->name('proyectos.show');
    });

    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    /* ============================================================
       👤 GRUPO ADMINISTRADOR (rol_id = 1)
       Solo accesible para Administradores
       ============================================================ */
        Route::middleware(['rol:1'])->group(function () {
        
        // Grupo de rutas con prefijo admin y nombres admin.*
        Route::prefix('admin')->name('admin.')->group(function () {
            
            // Proyectos Admin
            Route::middleware('admin')->group(function () {
                Route::resource('proyectos', \App\Http\Controllers\ProyectoController::class);
                Route::prefix('proyectos/{proyecto}')->name('proyectos.')->group(function () {
                    Route::resource('tareas', \App\Http\Controllers\TareaController::class)->shallow()->only(['index', 'create', 'store']);
                    Route::patch('tareas/{tarea}/complete', [\App\Http\Controllers\TareaController::class, 'complete'])->name('tareas.complete');
                });
            });
            
            // Dashboard principal
            Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
            
            // Gestión de empleados
            Route::get('/empleados/pendientes', [AdminController::class, 'empleadosPendientes'])->name('empleados.pendientes');
            Route::post('/empleados/{id}/aprobar', [AdminController::class, 'aprobarEmpleado'])->name('empleados.aprobar');
            Route::post('/empleados/{id}/rechazar', [AdminController::class, 'rechazarEmpleado'])->name('empleados.rechazar');

            // Panel administrativo
            Route::get('/balance', [AdminController::class, 'balance'])->name('balance');
            Route::get('/nomina', [AdminController::class, 'nomina'])->name('nomina');
            Route::get('/clientes', [AdminController::class, 'clientes'])->name('clientes');
            Route::get('/reportes', [AdminController::class, 'reportes'])->name('reportes');
            
            // Proyectos - Lista completa de todos los proyectos
            Route::get('/proyectos', [AdminController::class, 'proyectos'])->name('proyectos');

            // Confirmar proyecto - ruta con nombre correcto para la vista
            Route::post('/confirmar/{id}', [AdminController::class, 'confirmarProyecto'])->name('confirmar');

            // Gestión de reportes
            Route::get('/reportes/solicitudes', [AdminController::class, 'solicitudes'])->name('solicitudes');
            Route::get('/reportes/{id}', [AdminController::class, 'verSolicitud'])->name('verSolicitud');
            Route::post('/reportes/{id}/agendar', [AdminController::class, 'agendarCita'])->name('agendarCita');
            Route::post('/reportes/{id}/confirmar', [AdminController::class, 'confirmarProyecto'])->name('reportes.confirmar');
            Route::get('/reportes/confirmados', [AdminController::class, 'confirmados'])->name('confirmados');

            // Administración de pagos
            Route::get('/pagos', [PagoController::class, 'indexAdmin'])->name('pagos');
            Route::get('/pagos/validar/{id}', [PagoController::class, 'validar'])->name('pagos.validar');
            Route::get('/pagos/boleta/{id}', [PagoController::class, 'verBoleta'])->name('pagos.verBoleta');
        });

        // Gestión de usuarios pendientes (fuera del prefijo admin para mantener nombre original)
        Route::get('/admin/pendientes', [UserController::class, 'pendientes'])->name('usuarios.pendientes');
        Route::post('/usuarios/aprobar/{id}', [UserController::class, 'aprobar'])->name('usuarios.aprobar');

        // Recursos principales
        Route::resource('usuarios', UserController::class)->parameters(['usuarios' => 'user']);
        Route::resource('roles', RolController::class);
        
        // Administración de obras y asignaciones
        Route::middleware(['rol:1,3'])->group(function () {
            Route::resource('obras', ObraController::class);
            Route::resource('asignaciones', AsignacionController::class);
        });
    });

    /* ============================================================
       👥 GRUPO CLIENTE (rol_id = 2, 4)
       Solo accesible para Clientes
       ============================================================ */
    Route::middleware(['rol:2,4'])->group(function () {
        
        // Panel del cliente
        Route::get('/cliente/dashboard', [ClienteController::class, 'index'])->name('cliente.dashboard');
        
        // Mis reportes
        Route::get('/mis-reportes', [ReporteController::class, 'index'])->name('cliente.reportes');
        
        // Mis pagos
        Route::get('/mis-pagos', [PagoController::class, 'indexCliente'])->name('cliente.pagos');
        
        // Mi historial - usando ClienteController
        Route::get('/mis-reportes/historial/{id}', [ClienteController::class, 'historialProyectos'])->name('cliente.historial');
    });

    // Ruta de historial compartida con verificación de propiedad
    Route::get('/reportes/historial/{id}', [ClienteController::class, 'historialProyectos'])->name('reportes.historial')->middleware('auth');
});


/* ============================================================
   🔗 APIS EXTERNAS (RENIEC / SUNAT)
   ============================================================ */
Route::get('/api/dni/{dni}', [ApisPeruController::class, 'consultarDNI'])->name('api.dni');
Route::get('/api/ruc/{ruc}', [ApisPeruController::class, 'consultarRUC'])->name('api.ruc');

// 💡 Ruta de prueba para la API de SUNAT
Route::get('/test-sunat', function () {
    $token = env('APISPERU_FACT_TOKEN');
    $url = 'https://facturacion.apisperu.com/api/v1/invoice/send';

    $data = [
        "ublVersion" => "2.1",
        "tipoOperacion" => "0101",
        "tipoDoc" => "03",
        "serie" => "B001",
        "correlativo" => "0004",
        "fechaEmision" => now()->format('Y-m-d\TH:i:sP'),
        "tipoMoneda" => "PEN",
        "client" => [
            "tipoDoc" => "1",
            "numDoc" => "44444444",
            "rznSocial" => "Cliente de prueba",
            "address" => [
                "direccion" => "Huancayo",
                "provincia" => "Huancayo",
                "departamento" => "Junin",
                "distrito" => "El Tambo"
            ]
        ],
        "company" => [
            "ruc" => "20603588241",
            "razonSocial" => "GRUPO LOZCAM & CAMPOSANO SOCIEDAD ANONIMA CERRADA - GRUPO LOZCAM S.A.C.",
            "nombreComercial" => "GRUPO LOZCAM",
            "address" => [
                "ubigeo" => "120113",
                "direccion" => "Jr. Don Bosco 398, Huancayo, Junín",
                "provincia" => "Huancayo",
                "departamento" => "Junín",
                "distrito" => "El Tambo"
            ]
        ],
        "details" => [
            [
                "unidad" => "NIU",
                "descripcion" => "Prueba de emisión de boleta electrónica",
                "cantidad" => 1,
                "mtoValorUnitario" => 100.00,
                "mtoValorVenta" => 100.00,
                "mtoBaseIgv" => 100.00,
                "porcentajeIgv" => 18.00,
                "igv" => 18.00,
                "tipAfeIgv" => 10,
                "totalImpuestos" => 18.00,
                "mtoPrecioUnitario" => 118.00
            ]
        ],
        "mtoOperGravadas" => 100.00,
        "mtoIGV" => 18.00,
        "valorVenta" => 100.00,
        "totalImpuestos" => 18.00,
        "subTotal" => 118.00,
        "mtoImpVenta" => 118.00,
        "guardarArchivos" => true,
        "generarPDF" => true
    ];

    $response = Http::withToken($token)->post($url, $data);
    return $response->json();
});
