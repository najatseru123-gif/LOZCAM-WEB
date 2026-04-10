@extends('layouts.admin')

{{-- Validación de seguridad: Solo admins pueden acceder --}}
@php
    $user = auth()->user();
    if (!$user || $user->rol_id != 1) {
        header('Location: ' . route('cliente.dashboard'));
        exit();
    }
@endphp

@section('content')
<div class="container mt-5">
    {{-- Mensaje de bienvenida --}}
    <div class="text-center mb-4">
        <img src="{{ asset('imagenes/lozcam.jpg') }}" width="120" alt="Logo Lozcam">
        <h2 class="mt-3">Panel de Administración</h2>
        <p class="text-muted">
            Bienvenido, <strong>{{ $user->nombre }}</strong>
        </p>
        <span class="badge bg-primary">{{ $user->rol->nombre ?? 'Usuario' }}</span>
    </div>

    {{-- Estadísticas del Dashboard --}}
    <div class="row mb-4">
        {{-- Total Usuarios --}}
        <div class="col-md-4">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-people-fill"></i> Total Usuarios</h5>
                    <p class="card-text display-4">{{ $stats['totalUsuarios'] }}</p>
                </div>
            </div>
        </div>

        {{-- Proyectos Activos --}}
        <div class="col-md-3">
            <div class="card text-white bg-info mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-diagram-3"></i> Proyectos Activos</h5>
                    <p class="card-text display-4">{{ $stats['proyectosActivos'] }}</p>
                </div>
            </div>
        </div>

        {{-- Promedio Progreso --}}
        <div class="col-md-3">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-graph-up"></i> Promedio Progreso</h5>
                    <p class="card-text display-4">{{ number_format($stats['promedioProgreso'], 1) }}%</p>
                </div>
            </div>
        </div>

        {{-- Total Reportes --}}
        <div class="col-md-3">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-file-earmark-text-fill"></i> Total Reportes</h5>
                    <p class="card-text display-4">{{ $stats['totalReportes'] }}</p>
                </div>
            </div>
        </div>

        {{-- Reportes Pendientes --}}
        <div class="col-md-3">
            <div class="card text-white bg-danger mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-clock-fill"></i> Pendientes</h5>
                    <p class="card-text display-4">{{ $stats['reportesPendientes'] }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        {{-- Reportes en Desarrollo --}}
        <div class="col-md-4">
            <div class="card text-white bg-info mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-gear-fill"></i> En Desarrollo</h5>
                    <p class="card-text display-4">{{ $stats['reportesEnDesarrollo'] }}</p>
                </div>
            </div>
        </div>

        {{-- Total Pagos --}}
        <div class="col-md-4">
            <div class="card text-white bg-secondary mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-currency-dollar"></i> Total Pagos</h5>
                    <p class="card-text display-4">{{ $stats['totalPagos'] }}</p>
                </div>
            </div>
        </div>

        {{-- Pagos Aprobados --}}
        <div class="col-md-4">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-check-circle-fill"></i> Pagos Aprobados</h5>
                    <p class="card-text display-4">{{ $stats['pagosAprobados'] }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Accesos Rápidos --}}
    {{-- 📊 Tabla de Proyectos Recientes --}}
    <div class="card mt-4">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0"><i class="bi bi-list-task"></i> Proyectos Recientes</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Proyecto</th>
                            <th>Cliente</th>
                            <th>Progreso</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($proyectos as $proyecto)
                            <tr>
                                <td>
                                    <strong>{{ $proyecto->nombre }}</strong>
                                    <br><small class="text-muted">{{ $proyecto->descripcion ? Str::limit($proyecto->descripcion, 50) : '' }}</small>
                                </td>
                                <td>{{ $proyecto->cliente->nombre ?? 'N/A' }}</td>
                                <td>
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar bg-success" style="width: {{ $proyecto->progreso }}%">
                                            {{ number_format($proyecto->progreso, 1) }}%
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <a href="{{ route('admin.proyectos.show', $proyecto) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i> Ver
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox"></i> No hay proyectos aún
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0"><i class="bi bi-lightning-fill"></i> Accesos Rápidos</h5>
        </div>
        <div class="card-body">
            <div class="row text-center">
                <div class="col-md-3 mb-2">
                    <a href="{{ route('admin.solicitudes') }}" class="btn btn-outline-primary w-100">
                        <i class="bi bi-file-earmark-check"></i> Solicitudes
                    </a>
                </div>
                <div class="col-md-3 mb-2">
                    <a href="{{ route('admin.clientes') }}" class="btn btn-outline-success w-100">
                        <i class="bi bi-people"></i> Clientes
                    </a>
                </div>
                <div class="col-md-3 mb-2">
                    <a href="{{ route('admin.pagos') }}" class="btn btn-outline-warning w-100">
                        <i class="bi bi-credit-card"></i> Pagos
                    </a>
                </div>
                <div class="col-md-3 mb-2">
                    <a href="{{ route('admin.reportes') }}" class="btn btn-outline-info w-100">
                        <i class="bi bi-bar-chart"></i> Reportes
                    </a>
                </div>
            </div>
            <div class="row text-center mt-2">
                <div class="col-md-3 mb-2">
                    <a href="{{ route('admin.balance') }}" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-wallet2"></i> Balance
                    </a>
                </div>
                <div class="col-md-3 mb-2">
                    <a href="{{ route('admin.nomina') }}" class="btn btn-outline-dark w-100">
                        <i class="bi bi-person-badge"></i> Nómina
                    </a>
                </div>
                <div class="col-md-3 mb-2">
                    <a href="{{ route('usuarios.index') }}" class="btn btn-outline-primary w-100">
                        <i class="bi bi-person-lines"></i> Gestión Usuarios
                    </a>
                </div>
                <div class="col-md-3 mb-2">
                    <a href="{{ route('obras.index') }}" class="btn btn-outline-success w-100">
                        <i class="bi bi-building"></i> Obras
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Información del usuario autenticado --}}
    <div class="card mt-4">
        <div class="card-header bg-secondary text-white">
            <h5 class="mb-0"><i class="bi bi-person-circle"></i> Información de Cuenta</h5>
        </div>
        <div class="card-body">
            <table class="table table-striped">
                <tr>
                    <th>Nombre:</th>
                    <td>{{ $user->nombre }}</td>
                </tr>
                <tr>
                    <th>Email:</th>
                    <td>{{ $user->email }}</td>
                </tr>
                <tr>
                    <th>Rol:</th>
                    <td>{{ $user->rol->nombre ?? 'Sin rol asignado' }}</td>
                </tr>
                <tr>
                    <th>Estado:</th>
                    <td>
                        <span class="badge bg-{{ $user->estado === 'aprobado' ? 'success' : 'warning' }}">
                            {{ $user->estado ?? 'Pendiente' }}
                        </span>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</div>
@endsection

