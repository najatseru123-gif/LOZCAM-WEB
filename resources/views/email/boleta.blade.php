<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comprobante de Pago - Lozcam</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        h2 { color: #004a99; text-align: center; }
        p { font-size: 14px; line-height: 1.6; }
        .info { margin-top: 30px; }
    </style>
</head>
<body>
    <h2>Comprobante de Pago - Lozcam</h2>

    <div class="info">
        <p><strong>Cliente:</strong> {{ $cliente }}</p>
        <p><strong>Proyecto:</strong> {{ $proyecto }}</p>
        <p><strong>Monto:</strong> S/ {{ number_format($monto, 2) }}</p>
        <p><strong>Estado SUNAT:</strong> {{ $estadoSunat }}</p>
        <p><strong>Fecha:</strong> {{ $fecha }}</p>
    </div>

    <p style="margin-top: 40px;">Gracias por confiar en <strong>Grupo Lozcam S.A.C.</strong></p>
</body>
</html>
