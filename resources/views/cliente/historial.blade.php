@extends('layouts.app')

@section('content')
<div class="container mt-5">
    {{-- Botón de regreso --}}
    <div class="mb-3">
        <a href="{{ route('cliente.dashboard') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver al Panel
        </a>
    </div>

    {{-- Título del Proyecto --}}
    <div class="text-center mb-4">
        <img src="{{ asset('imagenes/lozcam.jpg') }}" width="100" alt="Logo Lozcam">
        <h2 class="mt-3">Detalle del Proyecto</h2>
        <h4 class="text-primary">{{ $proyecto->nombre_proyecto }}</h4>
    </div>

    {{-- Estado del Proyecto --}}
    <div class="card mb-4">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0"><i class="bi bi-info-circle"></i> Estado del Proyecto</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Estado:</strong> 
                        <span class="badge bg-{{ $proyecto->estado == 'Confirmado' ? 'success' : ($proyecto->estado == 'En desarrollo' ? 'info' : 'warning') }}">
                            {{ $proyecto->estado ?? 'Pendiente' }}
                        </span>
                    </p>
                    <p><strong>Tipo de Proyecto:</strong> {{ $proyecto->tipo_proyecto }}</p>
                    <p><strong>Fecha de Creación:</strong> {{ $proyecto->created_at->format('d/m/Y') }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Cliente:</strong> {{ $proyecto->nombre_completo }}</p>
                    <p><strong>Documento:</strong> {{ $proyecto->dni_ruc }}</p>
                    <p><strong>Teléfono:</strong> {{ $proyecto->telefono }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Progreso del Proyecto --}}
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="bi bi-graph-up"></i> Progreso</h5>
        </div>
        <div class="card-body">
            <div class="progress" style="height: 30px;">
                <div class="progress-bar progress-bar-striped progress-bar-animated" 
                     role="progressbar" 
                     style="width: {{ $progreso }}%">
                    {{ $progreso }}%
                </div>
            </div>
            <p class="text-muted mt-2 text-center">
                @if($progreso < 30)
                    Proyecto en evaluación inicial
                @elseif($progreso < 70)
                    Proyecto en desarrollo
                @else
                    Proyecto completado
                @endif
            </p>
        </div>
    </div>

    {{-- Información de la Cita --}}
    @if($proyecto->fecha_cita)
    <div class="card mb-4">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0"><i class="bi bi-calendar-event"></i> Cita Programada</h5>
        </div>
        <div class="card-body">
            <p><strong>Fecha:</strong> {{ \Carbon\Carbon::parse($proyecto->fecha_cita)->format('d/m/Y') }}</p>
            <p><strong>Hora:</strong> {{ $proyecto->hora_cita }}</p>
            <p><strong>Dirección:</strong> {{ $proyecto->direccion }}</p>
        </div>
    </div>
    @endif

    {{-- Información de Contacto --}}
    <div class="card mb-4">
        <div class="card-header bg-secondary text-white">
            <h5 class="mb-0"><i class="bi bi-person-badge"></i> Contacto</h5>
        </div>
        <div class="card-body">
            <table class="table table-borderless">
                <tr>
                    <td><strong>Cliente:</strong></td>
                    <td>{{ $user->nombre }}</td>
                </tr>
                <tr>
                    <td><strong>Email:</strong></td>
                    <td>{{ $user->email }}</td>
                </tr>
                <tr>
                    <td><strong>Teléfono:</strong></td>
                    <td>{{ $proyecto->telefono }}</td>
                </tr>
            </table>
        </div>
    </div>

    {{-- Acciones del Cliente --}}
    <div class="card">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0"><i class="bi bi-gear"></i> Acciones</h5>
        </div>
        <div class="card-body text-center">
            <a href="{{ route('cliente.dashboard') }}" class="btn btn-primary">
                <i class="bi bi-house"></i> Mi Panel
            </a>
            <a href="{{ route('mis-pagos') }}" class="btn btn-success">
                <i class="bi bi-credit-card"></i> Mis Pagos
            </a>
        </div>
    </div>
</div>
@endsection

