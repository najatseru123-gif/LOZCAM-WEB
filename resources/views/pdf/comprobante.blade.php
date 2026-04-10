<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comprobante de Pago - Lozcam</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 14px; }
        h2 { color: #0a4d8c; text-align: center; }
        .data { margin: 20px; }
        .data table { width: 100%; border-collapse: collapse; }
        .data th, .data td { border: 1px solid #ccc; padding: 8px; text-align: left; }
    </style>
</head>
<body>
    <h2>Comprobante de Pago - Lozcam</h2>

    <div class="data">
        <p><strong>Cliente:</strong> {{ $cliente->name ?? 'No registrado' }}</p>
        <p><strong>Proyecto:</strong> {{ $reporte->nombre ?? 'N/A' }}</p>
        <p><strong>Monto:</strong> S/ {{ number_format($pago->monto ?? 0, 2) }}</p>
        <p><strong>Estado SUNAT:</strong> {{ $pago->estado_sunat ?? 'Pendiente' }}</p>
        <p><strong>Fecha:</strong> {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <p style="text-align:center;">Gracias por confiar en Lozcam S.A.C.</p>
</body>
</html>

