<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Usuarios - Lozcam</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container-fluid mt-4 px-5">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-light border-bottom d-flex justify-content-between align-items-center">
            <h4 class="mb-0 text-dark fw-bold">Gestión de Usuarios</h4>
            <a href="{{ route('usuarios.create') }}" class="btn btn-outline-primary fw-semibold shadow-sm">
                + Nuevo Usuario
            </a>
        </div>

        <div class="card-body bg-white">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="table-responsive mt-3">
                <table class="table table-bordered table-hover text-center align-middle"
                       style="border: 2px solid #dee2e6;">
                    <thead class="table-dark">
                        <tr>
                            <th style="width: 60px;">ID</th>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Rol</th>
                            <th>Fecha de Creación</th>
                            <th style="width: 180px;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($usuarios as $u)
                            <tr>
                                <td>{{ $u->id }}</td>
                                <td class="fw-semibold">{{ $u->nombre }}</td>
                                <td>{{ $u->email }}</td>
                                <td>{{ $u->rol->nombre ?? '—' }}</td>
                                <td>
                                    {{ $u->created_at ? $u->created_at->format('d/m/Y H:i') : '—' }}
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('usuarios.edit', $u->id) }}" 
                                           class="btn btn-sm btn-warning text-white shadow-sm">
                                           ✏️ Editar
                                        </a>
                                        <form action="{{ route('usuarios.destroy', $u->id) }}" method="POST"
                                              onsubmit="return confirm('¿Deseas eliminar este usuario?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger shadow-sm">
                                                🗑️ Eliminar
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-muted py-4">
                                    No hay usuarios registrados todavía.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <footer class="text-center mt-4 text-muted">
        <hr>
        <small>© {{ date('Y') }} Sistema Lozcam — Todos los derechos reservados.</small>
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

