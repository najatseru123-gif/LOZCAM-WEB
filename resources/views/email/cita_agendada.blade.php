<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cita Agendada - Sistema Lozcam</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; border: 1px solid #ddd; padding: 20px; border-radius: 10px;">
        <div style="text-align: center; margin-bottom: 20px;">
            <img src="{{ asset('imagenes/lozcam.jpg') }}" alt="Logo Lozcam" width="120">
            <h2 style="color: #0056b3;">Cita Agendada - Sistema Lozcam</h2>
        </div>

        <p>Estimado/a <strong>{{ $cliente->name }}</strong>,</p>

        <p>
            Le informamos que su cita para el proyecto 
            <strong>{{ $reporte->nombre_proyecto }}</strong> ha sido agendada exitosamente.
        </p>

        <p><strong>📅 Fecha de la cita:</strong> {{ \Carbon\Carbon::parse($reporte->fecha_cita)->format('d/m/Y') }}</p>
        <p><strong>⏰ Hora:</strong> {{ $reporte->hora_cita }}</p>
        <p><strong>📍 Dirección:</strong> {{ $reporte->direccion }}</p>
        <p><strong>🏗️ Tipo de proyecto:</strong> {{ $reporte->tipo_proyecto }}</p>

        <p style="margin-top: 20px;">
            Por favor, asegúrese de estar disponible en la fecha y hora indicadas.  
            Si necesita reprogramar, contáctenos con anticipación.
        </p>

        <hr>
        <p style="font-size: 12px; color: #666;">
            Este mensaje fue enviado automáticamente por el Sistema Lozcam.  
            No responda a este correo.
        </p>

        <p style="text-align: center; color: #555;">© 2025 Lozcam S.A.C. - Todos los derechos reservados.</p>
    </div>
</body>
</html>

