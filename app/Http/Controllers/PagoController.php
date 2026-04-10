<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pago;
use App\Models\Reporte;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class PagoController extends Controller
{
    /**
     * Vista del cliente: muestra los pagos enviados
     */
    public function indexCliente()
    {
        $pagos = Pago::where('cliente_id', Auth::id())->get();
        return view('reportes.pago', compact('pagos'));
    }

    /**
     * Registrar un nuevo pago (voucher subido por el cliente)
     */
    public function store(Request $request)
    {
        $request->validate([
            'nro_operacion' => 'required|string|max:50',
            'monto' => 'required|numeric|min:0',
            'metodo_pago' => 'required|string',
            'archivo_voucher' => 'required|file|mimes:jpg,png,pdf|max:4096',
        ]);

        // 📂 Guardar el archivo
        $archivoPath = $request->file('archivo_voucher')->store('vouchers', 'public');

        // 💾 Crear el pago (sin proyecto aún)
        $ultimoReporte = \App\Models\Reporte::where('user_id', Auth::id())
    ->latest('id')
    ->first();

        Pago::create([
    'reporte_id' => $ultimoReporte ? $ultimoReporte->id : null,
    'user_id' => Auth::id(),
    'cliente_id' => Auth::id(),
    'nro_operacion' => $request->nro_operacion,
    'monto' => $request->monto,
    'metodo_pago' => $request->metodo_pago,
    'archivo_voucher' => $archivoPath,
    'estado_sunat' => 'Pendiente',
    'fecha_pago' => now()->format('Y-m-d'),
        ]);

        return redirect()->route('reportes.confirmacion')
            ->with('success', 'Pago registrado correctamente. Espera validación del administrador.');
    }

    /**
     * Vista del administrador: lista de solicitudes con pagos
     */
    public function indexAdmin()
    {
        $solicitudes = Reporte::all();
        $pagos = Pago::with(['cliente', 'proyecto'])->orderBy('id', 'desc')->get();

        return view('admin.solicitudes', compact('solicitudes', 'pagos'));
    }

    /**
     * Valida un pago y genera el comprobante electrónico (SUNAT)
     */
    public function validar($id)
{
    $pago = Pago::with(['cliente', 'proyecto'])->findOrFail($id);

    try {
        // Datos del cliente (reporte vinculado)
        $reporte = $pago->proyecto;
        $cliente = $pago->cliente;

        $dniRuc = $reporte->dni_ruc ?? '00000000';
        $nombreCliente = $reporte->nombre_completo ?? ($cliente->nombre ?? 'Cliente Lozcam');

        // ===============================
        // 📄 DATOS DEL COMPROBANTE
        // ===============================
        $data = [
            "ublVersion" => "2.1",
            "tipoOperacion" => "0101",
            "tipoDoc" => "03", // Boleta
            "serie" => "B001",
            "correlativo" => str_pad($pago->id, 4, '0', STR_PAD_LEFT),
            "fechaEmision" => now()->format('Y-m-d\TH:i:sP'),
            "formaPago" => ["moneda" => "PEN", "tipo" => "Contado"],
            "tipoMoneda" => "PEN",

            "client" => [
                "tipoDoc" => strlen($dniRuc) == 8 ? "1" : "6",
                "numDoc" => $dniRuc,
                "rznSocial" => $nombreCliente,
                "address" => ["direccion" => $reporte->direccion ?? "Huancayo - Perú"],
            ],

            "company" => [
                "ruc" => env("APISPERU_RUC"),
                "razonSocial" => env("APISPERU_RAZON"),
                "nombreComercial" => env("APISPERU_NOMBRE_COMERCIAL"),
                "address" => [
                    "ubigeo" => env("APISPERU_UBIGEO"),
                    "departamento" => env("APISPERU_DEPARTAMENTO"),
                    "provincia" => env("APISPERU_PROVINCIA"),
                    "distrito" => env("APISPERU_DISTRITO"),
                    "direccion" => env("APISPERU_DIRECCION"),
                ],
            ],

            "details" => [[
                "unidad" => "NIU",
                "descripcion" => "Pago por servicio del proyecto: " . ($reporte->nombre_proyecto ?? 'Proyecto'),
                "cantidad" => 1,
                "mtoValorUnitario" => round($pago->monto / 1.18, 2),
                "mtoValorVenta" => round($pago->monto / 1.18, 2),
                "mtoBaseIgv" => round($pago->monto / 1.18, 2),
                "porcentajeIgv" => 18,
                "igv" => round($pago->monto * 0.18, 2),
                "tipAfeIgv" => 10,
                "totalImpuestos" => round($pago->monto * 0.18, 2),
                "mtoPrecioUnitario" => round($pago->monto, 2),
            ]],

            "mtoOperGravadas" => round($pago->monto / 1.18, 2),
            "mtoIGV" => round($pago->monto * 0.18, 2),
            "valorVenta" => round($pago->monto / 1.18, 2),
            "totalImpuestos" => round($pago->monto * 0.18, 2),
            "subTotal" => round($pago->monto, 2),
            "mtoImpVenta" => round($pago->monto, 2),

            "guardarArchivos" => true,
            "generarPDF" => true,
        ];

        // ===============================
        // 🚀 ENVIAR A APISPERU
        // ===============================
        $url = env('APISPERU_FACT_URL') . '/invoice/send';
        $token = env('APISPERU_FACT_TOKEN');

        $response = Http::withToken($token)->post($url, $data)->json();

        // ===============================
        // 🧾 PROCESAR RESPUESTA
        // ===============================
        if (!empty($response['success'])) {
            $pago->update([
                'estado_sunat' => 'Aprobado',
                'hash_cdr' => $response['hash'] ?? null,
                'mensaje_sunat' => $response['message'] ?? 'Comprobante validado correctamente',
                'boleta_pdf' => $response['links']['pdf'] ?? null,
                'boleta_xml' => $response['links']['xml'] ?? null,
                'boleta_cdr' => $response['links']['cdr'] ?? null,
            ]);

            // Guardar PDF local
            if (!empty($response['links']['pdf'])) {
                $pdfContent = file_get_contents($response['links']['pdf']);
                $pdfName = 'comprobantes/boleta_' . $pago->id . '.pdf';
                Storage::disk('public')->put($pdfName, $pdfContent);
                $pago->update(['boleta_pdf' => $pdfName]);
            }

            return redirect()->back()->with('success', '✅ Boleta emitida y guardada correctamente.');
        }

        return redirect()->back()->with('error', '❌ Error en emisión: ' . json_encode($response));

    } catch (\Exception $e) {
        return redirect()->back()->with('error', '⚠️ Error interno: ' . $e->getMessage());
    }
    
}
    /**
 * Generar boleta interna (PDF visual desde el sistema admin)
 */
public function verBoleta($id)
{
    $pago = \App\Models\Pago::with(['cliente', 'proyecto'])->findOrFail($id);
    $reporte = $pago->proyecto;

    // Datos del cliente
    $clienteNombre = $reporte->nombre_completo ?? $pago->cliente->name ?? 'Cliente no registrado';
    $dniRuc = $reporte->dni_ruc ?? $pago->cliente->dni ?? '00000000';
    $direccion = $reporte->direccion ?? 'Huancayo - Perú';

    // Calcular IGV y subtotal
    $subtotal = round($pago->monto / 1.18, 2);
    $igv = round($pago->monto - $subtotal, 2);
    $total = round($pago->monto, 2);

    // ✅ Cambia la vista: de "reportes.boleta" a "pdf.boleta_sunat"
    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.boleta_sunat', [
        'pago' => $pago,
        'cliente' => $clienteNombre,
        'dniRuc' => $dniRuc,
        'direccion' => $direccion,
        'reporte' => $reporte,
        'subtotal' => $subtotal,
        'igv' => $igv,
        'total' => $total,
        'fecha' => now()->format('d/m/Y H:i'),
        'empresa' => [
            'nombre_comercial' => 'GRUPO LOZCAM S.A.C.',
            'ruc' => '20603588241',
            'direccion' => 'Jr. Don Bosco 398, Huancayo, Junín',
        ]
    ]);

    return $pdf->stream('boleta_' . $pago->id . '.pdf');
}




}
