<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Proyecto Confirmado - Lozcam</title>
</head>
<body style="font-family: Arial, sans-serif; background: #f4f4f4; padding: 30px;">
    <div style="background: white; padding: 20px; border-radius: 10px;">
        <h2 style="color: #2e6da4;">Proyecto confirmado ✅</h2>
        <p>Estimado/a <strong>{{ $cliente->name }}</strong>,</p>
        <p>Nos complace informarle que su proyecto <strong>{{ $reporte->nombre_proyecto }}</strong> ha sido confirmado por el equipo de Grupo Lozcam S.A.C.</p>
        <p>En breve uno de nuestros encargados se pondrá en contacto para iniciar las coordinaciones correspondientes.</p>
        <p style="margin-top: 20px;">Gracias por confiar en nosotros.</p>
        <p>Atentamente,<br><strong>Equipo Lozcam</strong></p>
    </div>
</body>
</html>
