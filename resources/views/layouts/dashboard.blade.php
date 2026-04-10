<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Lozcam</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            background-color: #f4f6f9;
        }
        .sidebar {
            width: 240px;
            background-color: #1e293b;
            color: white;
            position: fixed;
            height: 100%;
            top: 0;
            left: 0;
            padding-top: 20px;
        }
        .sidebar a {
            display: block;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            transition: 0.3s;
        }
        .sidebar a:hover {
            background-color: #334155;
        }
        .content {
            margin-left: 250px;
            padding: 30px;
        }
        .logo {
            text-align: center;
            font-weight: bold;
            font-size: 1.3em;
            color: #38bdf8;
            margin-bottom: 20px;
        }
        footer {
            text-align: center;
            color: #aaa;
            margin-top: 40px;
            font-size: 0.9em;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="logo">🧱 Lozcam</div>
        <a href="{{ route('dashboard') }}">🏠 Inicio</a>
        <a href="{{ route('obras.index') }}">🏗️ Obras</a>
        <a href="{{ route('usuarios.index') }}">👤 Usuarios</a>
        <a href="{{ route('roles.index') }}">🛡️ Roles</a>
        <a href="{{ route('asignaciones.index') }}">🧩 Asignaciones</a>
         <a href="{{ route('admin.empleados.pendientes') }}" class="btn btn-outline-warning w-100">
            <i class="bi bi-person-check"></i> Empleados Pendientes
        </a>
        <a href="{{ route('logout') }}" 
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
           🚪 Cerrar sesión
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>
        
    </div>

    <div class="content">
        
        @yield('content')
        

        <footer>
            © {{ date('Y') }} Sistema Lozcam — Todos los derechos reservados.
        </footer>
        
    </div>
</body>
</html>
