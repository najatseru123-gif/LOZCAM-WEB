<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel del Trabajador - Lozcam</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    {{-- 🔷 Barra superior --}}
    <nav class="navbar navbar-light bg-light shadow-sm">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <span class="text-xl font-bold uppercase tracking-wide text-primary">GRUPO LOZCAM S.A.C.</span>
            </div>
            <div>
                <i class="bi bi-person-circle"></i>
                <span class="fw-semibold">{{ Auth::user()->name ?? 'Trabajador 1' }}</span>
            </div>
        </div>
    </nav>

    {{-- 🧭 Menú interno --}}
    <div class="text-center mt-4 mb-3">
        <a href="{{ route('empleado.nomina') }}" class="btn btn-outline-primary {{ request()->routeIs('empleado.nomina') ? 'active' : '' }}">
            <i class="bi bi-cash-stack"></i> Pago de Nómina
        </a>
        <a href="{{ route('empleado.proyectos.index') }}" class="btn btn-outline-primary {{ request()->routeIs('empleado.proyectos.*') ? 'active' : '' }}">
            <i class="bi bi-list-task"></i> Mis Proyectos
        </a>
    </div>

    <main class="container py-4">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
