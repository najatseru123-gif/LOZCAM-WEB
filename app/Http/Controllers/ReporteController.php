<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reporte;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ReporteController extends Controller
{
    public function index()
{
    // Obtener el usuario autenticado
    $user = Auth::user();

    // Consultar solo los reportes de este usuario
    $reportes = Reporte::where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->get();

    // Enviar los datos a la vista
    return view('reportes.index', compact('reportes', 'user'));
}

    public function create()
    {
        return view('reportes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_proyecto' => 'required|string|max:255',
            'tipo_proyecto' => 'required|string',
            'nombre_completo' => 'required|string|max:255',
            'documento' => 'required|digits_between:8,11',
            'direccion' => 'required|string|max:255',
            'telefono' => 'required|string|max:20',
        ]);

        // Guardar los datos del formulario
        $reporte = Reporte::create([
            'nombre_proyecto' => $request->nombre_proyecto,
            'tipo_proyecto' => $request->tipo_proyecto,
            'nombre_completo' => $request->nombre_completo,
            'dni_ruc' => $request->documento,
            'direccion' => $request->direccion,
            'telefono' => $request->telefono,
            'user_id' => Auth::id(),
        ]);

        // Redirigir al paso siguiente
        return redirect()->route('reportes.terreno')->with('reporte_id', $reporte->id);
    }
    public function pago()
{
    return view('reportes.pago');
}
public function confirmarPago(Request $request)
{
    
    $request->validate([
        'comprobante' => 'required|image|mimes:jpg,png,jpeg|max:4096',
    ]);

    $reporte = Reporte::latest()->where('user_id', Auth::id())->first();

    if (!$reporte) {
        return back()->with('error', 'No se encontró el reporte.');
    }
    $documento = $reporte->documento;
if (strlen($documento) == 11) {
    $tipo = 'Factura';
} elseif (strlen($documento) >= 8 && strlen($documento) <= 9) {
    $tipo = 'Boleta';
} else {
    $tipo = 'Comprobante genérico';
}

    // Guarda la imagen del comprobante
    $path = $request->file('comprobante')->store('comprobantes', 'public');
    $reporte->comprobante_pago = $path;
    $reporte->save();

    // Redirige a la vista de confirmación final
    return redirect()->route('reportes.confirmacion')
        ->with('success', 'Comprobante enviado correctamente. Espera la verificación del administrador.');
}


    // 🧾 5. Pantalla de confirmación final
    public function confirmacion()
    {
        return view('reportes.confirmacion');
    }


    public function terreno()
    {
        return view('reportes.terreno');
    }

    public function cita()
    {
        return view('reportes.cita');
    }

    public function topografia()
    {
        return view('reportes.topografia');
    }

    // Guardar si el cliente tiene medidas o no
    public function guardarMedidas(Request $request)
    {
        $reporte = Reporte::find($request->reporte_id);
        $reporte->tiene_medidas = $request->tiene_medidas;
        $reporte->save();

        return $request->tiene_medidas
            ? redirect()->route('reportes.topografia')
            : redirect()->route('reportes.cita');
    }

    // Guardar la fecha de cita
    public function guardarCita(Request $request)
{
$request->validate([
        'fecha_cita' => 'required|date|after_or_equal:today',
        'hora_cita' => 'required'
    ], [
        'fecha_cita.after_or_equal' => 'No puedes agendar citas en fechas pasadas.'
    ]);

    $reporte = Reporte::latest()->where('user_id', Auth::id())->first();

    if (!$reporte) {
        return redirect()->route('reportes.index')->with('error', 'No se encontró el proyecto.');
    }

    $reporte->fecha_cita = $request->fecha_cita;
    $reporte->hora_cita = $request->hora_cita;
    $reporte->save();

    return redirect()->route('reportes.index')->with('success', 'Cita registrada correctamente.');
}


    // Guardar el archivo topográfico
    public function guardarTopografia(Request $request)
{
    $request->validate([
        'archivo_topografico' => 'required|file|mimes:pdf,jpg,png|max:10240'
    ]);

    $reporte = Reporte::latest()->where('user_id', Auth::id())->first();

    $path = $request->file('archivo_topografico')->store('topografia', 'public');
    $reporte->archivo_topografico = $path;
    $reporte->save();

    // ✅ Redirige correctamente al módulo de pago
    return redirect()->route('reportes.pago')
        ->with('success', 'Archivo subido correctamente. Continúa con el pago.');
}
    public function historial($id)
{
    $reporte = Reporte::where('id', $id)
        ->where('user_id', Auth::id()) // Seguridad: solo el dueño puede ver su proyecto
        ->firstOrFail();

    // Simulación de progreso (luego puedes hacerlo dinámico)
    $progreso = 60; // ejemplo: 60% completado

    // Ejemplo de archivos asociados (en futuro vendrán de BD)
    $archivos = [
        ['nombre' => 'Avance estructural.pdf', 'ruta' => '#'],
        ['nombre' => 'Plano actualizado.pdf', 'ruta' => '#'],
        ['nombre' => 'Informe de supervisión.pdf', 'ruta' => '#'],
        ['nombre' => 'Reclamo técnico.pdf', 'ruta' => '#']
    ];

    // Contactos del equipo encargado
    $contactos = [
        ['rol' => 'Cliente', 'nombre' => Auth::user()->name, 'telefono' => '987654321'],
        ['rol' => 'Encargado de obra', 'nombre' => 'Luis Ramírez', 'telefono' => '987111222'],
        ['rol' => 'Gerente General', 'nombre' => 'Jimmy Lozano', 'telefono' => '912345678'],
    ];

    $grupoWhatsapp = 'https://chat.whatsapp.com/grupo-proyecto-cliente'; // ejemplo

    return view('reportes.historial', compact('reporte', 'progreso', 'archivos', 'contactos', 'grupoWhatsapp'));
}

    
}



