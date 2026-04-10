<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cuenta aprobada - Sistema Lozcam</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f6f8fa; padding: 20px;">
    <div style="max-width: 600px; margin: auto; background: white; border-radius: 10px; padding: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
        <h2 style="color: #0056b3; text-align: center;">✅ Cuenta Aprobada</h2>

        <p>Hola <strong>{{ $user->nombre }}</strong>,</p>

        <p>Nos complace informarte que tu solicitud para unirte al <strong>Sistema Lozcam</strong> ha sido aprobada por el administrador.</p>

        <p>Ahora puedes acceder a tu cuenta como <strong>Encargado</strong> y comenzar a gestionar tus proyectos asignados.</p>

        <div style="text-align: center; margin-top: 20px;">
            <a href="{{ url('/login') }}" style="background-color: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">
                Iniciar sesión
            </a>
        </div>

        <p style="margin-top: 30px; color: #555;">Atentamente,<br>
        <strong>Grupo Lozcam S.A.C.</strong><br>
        Sistema de Gestión de Obras</p>
    </div>
</body>
</html>

