<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Boleta Electrónica - Grupo Lozcam</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 13px; margin: 40px; }
        .titulo { text-align: center; color: #004aad; margin-bottom: 20px; }
        .empresa { text-align: center; margin-bottom: 10px; }
        .empresa h2 { margin: 0; color: #222; }
        .empresa p { margin: 0; color: #444; }
        .seccion { margin-top: 30px; }
        .seccion h3 { background: #004aad; color: white; padding: 6px; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        td, th { border: 1px solid #ccc; padding: 6px; }
        .total { text-align: right; font-weight: bold; }
        .resaltado { background: #fff7d6; padding: 6px; border: 1px solid #ccc; margin-top: 10px; }
        .footer { text-align: center; margin-top: 40px; font-size: 12px; color: #666; }
    </style>
</head>
<body>

    <div class="titulo">
        <h1>Comprobante Electrónico - SUNAT</h1>
        <p><strong>Boleta de Venta Electrónica</strong></p>
    </div>

    <div class="empresa">
        <h2>{{ $empresa['nombre_comercial'] }}</h2>
        <p><strong>RUC:</strong> {{ $empresa['ruc'] }}</p>
        <p>{{ $empresa['direccion'] }}</p>
    </div>

    <div class="seccion">
        <h3>Datos del Cliente</h3>
        <table>
            <tr><td><strong>Cliente:</strong></td><td>{{ $cliente }}</td></tr>
            <tr><td><strong>DNI / RUC:</strong></td><td>{{ $dniRuc }}</td></tr>
            <tr><td><strong>Dirección:</strong></td><td>{{ $direccion }}</td></tr>
            <tr><td><strong>Proyecto:</strong></td><td>{{ $reporte->nombre_proyecto ?? 'N/A' }}</td></tr>
        </table>
    </div>

    <div class="seccion">
        <h3>Detalle de Pago</h3>
        <table>
            <tr>
                <th>Descripción</th>
                <th>Cantidad</th>
                <th>Valor Unitario</th>
                <th>IGV (18%)</th>
                <th>Total</th>
            </tr>
            <tr>
                <td>Pago por servicio del proyecto: {{ $reporte->nombre_proyecto ?? 'Proyecto' }}</td>
                <td>1</td>
                <td>S/ {{ number_format($subtotal, 2) }}</td>
                <td>S/ {{ number_format($igv, 2) }}</td>
                <td>S/ {{ number_format($total, 2) }}</td>
            </tr>
        </table>

        <div class="total">
            <p>Subtotal: S/ {{ number_format($subtotal, 2) }}</p>
            <p>IGV (18%): S/ {{ number_format($igv, 2) }}</p>
            <p><strong>Total a Pagar: S/ {{ number_format($total, 2) }}</strong></p>
        </div>
    </div>

    <div class="seccion">
        <h3>Validación SUNAT</h3>
        <div class="resaltado">
            <p><strong>Estado SUNAT:</strong> Aprobado ✅</p>
            <p><strong>Hash CDR:</strong> {{ $pago->hash_cdr ?? '---' }}</p>
            <p><strong>Fecha de Emisión:</strong> {{ $fecha }}</p>
        </div>
    </div>

    <div class="footer">
        <p>Gracias por confiar en <strong>Grupo Lozcam S.A.C.</strong></p>
        <p>Comprobante generado automáticamente desde el sistema Lozcam</p>
    </div>

</body>
</html>
