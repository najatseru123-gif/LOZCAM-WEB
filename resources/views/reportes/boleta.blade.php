<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Boleta Electrónica - {{ $empresa['nombre'] }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; color: #333; }
        h2 { color: #004a99; text-align: center; margin-bottom: 10px; }
        .empresa { text-align: center; font-size: 13px; margin-bottom: 20px; }
        .info, .detalle, .totales { width: 100%; margin-top: 20px; border-collapse: collapse; }
        .info td, .detalle th, .detalle td { border: 1px solid #ccc; padding: 8px; }
        .detalle th { background-color: #f2f2f2; }
        .totales td { padding: 6px; }
        .right { text-align: right; }
        .bold { font-weight: bold; }
        .footer { margin-top: 40px; text-align: center; font-size: 13px; color: #555; }
    </style>
</head>
<body>

    <h2>Boleta Electrónica</h2>

    <div class="empresa">
        <strong>{{ $empresa['nombre'] }}</strong><br>
        RUC: {{ $empresa['ruc'] }}<br>
        {{ $empresa['direccion'] }}
    </div>

    <table class="info">
        <tr>
            <td><strong>Cliente:</strong> {{ $cliente }}</td>
            <td><strong>Documento:</strong> {{ $dniRuc }}</td>
        </tr>
        <tr>
            <td><strong>Dirección:</strong> {{ $direccion }}</td>
            <td><strong>Fecha de Emisión:</strong> {{ $fecha }}</td>
        </tr>
        <tr>
            <td><strong>Proyecto:</strong> {{ $reporte->nombre_proyecto ?? 'No especificado' }}</td>
            <td><strong>Comprobante:</strong> B001-{{ str_pad($pago->id, 4, '0', STR_PAD_LEFT) }}</td>
        </tr>
    </table>

    <table class="detalle">
        <thead>
            <tr>
                <th>Cant.</th>
                <th>Descripción</th>
                <th class="right">Valor Unitario</th>
                <th class="right">Subtotal</th>
                <th class="right">IGV (18%)</th>
                <th class="right">Total</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>Pago por servicio de {{ $reporte->tipo_proyecto ?? 'proyecto' }}</td>
                <td class="right">S/ {{ number_format($subtotal, 2) }}</td>
                <td class="right">S/ {{ number_format($subtotal, 2) }}</td>
                <td class="right">S/ {{ number_format($igv, 2) }}</td>
                <td class="right bold">S/ {{ number_format($total, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <table class="totales">
        <tr>
            <td class="right bold">Subtotal:</td>
            <td class="right">S/ {{ number_format($subtotal, 2) }}</td>
        </tr>
        <tr>
            <td class="right bold">IGV (18%):</td>
            <td class="right">S/ {{ number_format($igv, 2) }}</td>
        </tr>
        <tr>
            <td class="right bold">Total:</td>
            <td class="right bold">S/ {{ number_format($total, 2) }}</td>
        </tr>
    </table>

    <div class="footer">
        <p>Gracias por confiar en <strong>{{ $empresa['nombre'] }}</strong></p>
        <p>Documento generado electrónicamente según las normas de la SUNAT</p>
    </div>

</body>
</html>


