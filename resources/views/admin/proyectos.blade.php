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
    {{-- Título --}}
    <div class="text-center mb-4">
        <img src="{{ asset('imagenes/lozcam.jpg') }}" width="100" alt="Logo Lozcam">
        <h2 class="mt-3">Todos los Proyectos</h2>
        <p class="text-muted">Lista completa de proyectos de todos los clientes</p>
    </div>

    {{-- Tabla de Proyectos --}}
    <div class="card">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0"><i class="bi bi-folder-fill"></i> Proyectos Registrados</h5>
        </div>
        <div class="card-body">
            @if($proyectos->isEmpty())
                <div class="alert alert-info text-center">
                    <i class="bi bi-info-circle"></i> No hay proyectos registrados aún.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Cliente</th>
                                <th>Nombre del Proyecto</th>
                                <th>Tipo</th>
                                <th>Estado</th>
                                <th>Fecha</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($proyectos as $proyecto)
                            <tr>
                                <td>{{ $proyecto->id }}</td>
                                <td>
                                    <strong>{{ $proyecto->nombre_completo }}</strong><br>
                                    <small class="text-muted">{{ $proyecto->dni_ruc }}</small>
                                </td>
                                <td>{{ $proyecto->nombre_proyecto }}</td>
                                <td>{{ $proyecto->tipo_proyecto }}</td>
                                <td>
                                    @if($proyecto->estado == 'Confirmado')
                                        <span class="badge bg-success">Confirmado</span>
                                    @elseif($proyecto->estado == 'En desarrollo')
                                        <span class="badge bg-info">En desarrollo</span>
                                    @elseif($proyecto->estado == 'Pendiente')
                                        <span class="badge bg-warning">Pendiente</span>
                                    @else
                                        <span class="badge bg-secondary">{{ $proyecto->estado }}</span>
                                    @endif
                                </td>
                                <td>{{ $proyecto->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <a href="{{ route('admin.verSolicitud', $proyecto->id) }}" class="btn btn-sm btn-primary">
                                        <i class="bi bi-eye"></i> Ver Detalles
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    {{-- Botón de regreso --}}
    <div class="mt-3">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver al Dashboard
        </a>
    </div>
</div>
@endsection

