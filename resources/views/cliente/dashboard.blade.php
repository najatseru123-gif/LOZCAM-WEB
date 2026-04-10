@extends('layouts.app')

@section('content')
<div class="container mt-5">
    {{-- Mensaje de bienvenida --}}
    <div class="text-center mb-4">
        <img src="{{ asset('imagenes/lozcam.jpg') }}" width="120" alt="Logo Lozcam">
        <h2 class="mt-3">Panel de Cliente</h2>
        <p class="text-muted">
            Bienvenido, <strong>{{ $user->nombre }}</strong>
        </p>
        @if($user->esCliente())
            <span class="badge bg-primary">Cliente</span>
        @else
            <span class="badge bg-info">{{ $user->rol->nombre ?? 'Cliente' }}</span>
        @endif
    </div>

    {{-- Estadísticas del Cliente --}}
    <div class="row mb-4">
        {{-- Total Proyectos --}}
        <div class="col-md-4">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-folder-fill"></i> Mis Proyectos</h5>
                    <p class="card-text display-4">{{ $stats['totalProyectos'] }}</p>
                </div>
            </div>
        </div>

        {{-- Proyectos Pendientes --}}
        <div class="col-md-4">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-clock-fill"></i> Pendientes</h5>
                    <p class="card-text display-4">{{ $stats['proyectosPendientes'] }}</p>
                </div>
            </div>
        </div>

        {{-- Proyectos en Desarrollo --}}
        <div class="col-md-4">
            <div class="card text-white bg-info mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-gear-fill"></i> En Desarrollo</h5>
                    <p class="card-text display-4">{{ $stats['proyectosEnDesarrollo'] }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        {{-- Proyectos Confirmados --}}
        <div class="col-md-4">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-check-circle-fill"></i> Confirmados</h5>
                    <p class="card-text display-4">{{ $stats['proyectosConfirmados'] }}</p>
                </div>
            </div>
        </div>

        {{-- Total Pagos --}}
        <div class="col-md-4">
            <div class="card text-white bg-secondary mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-currency-dollar"></i> Mis Pagos</h5>
                    <p class="card-text display-4">{{ $stats['totalPagos'] }}</p>
                </div>
            </div>
        </div>

        {{-- Pagos Aprobados --}}
        <div class="col-md-4">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-check2-all"></i> Pagos Aprobados</h5>
                    <p class="card-text display-4">{{ $stats['pagosAprobados'] }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Accesos Rápidos del Cliente --}}
    <div class="card">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0"><i class="bi bi-lightning-fill"></i> Mis Acciones</h5>
        </div>
        <div class="card-body">
            <div class="row text-center">
                <div class="col-md-4 mb-2">
                    <a href="{{ route('reportes.create') }}" class="btn btn-outline-primary w-100">
                        <i class="bi bi-plus-circle"></i> Nuevo Proyecto
                    </a>
                </div>
                <div class="col-md-4 mb-2">
                    <a href="{{ route('cliente.pagos') }}" class="btn btn-outline-success w-100">
                        <i class="bi bi-credit-card"></i> Mis Pagos
                    </a>
                </div>
                <div class="col-md-4 mb-2">
                    <a href="{{ route('reportes.index') }}" class="btn btn-outline-info w-100">
                        <i class="bi bi-folder2-open"></i> Mis Reportes
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Información del usuario autenticado --}}
    <div class="card mt-4">
        <div class="card-header bg-secondary text-white">
            <h5 class="mb-0"><i class="bi bi-person-circle"></i> Mi Información</h5>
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
                    <td>
                        @if($user->esCliente())
                            <span class="badge bg-primary">Cliente</span>
                        @else
                            <span class="badge bg-info">{{ $user->rol->nombre ?? 'Sin rol asignado' }}</span>
                        @endif
                    </td>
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

