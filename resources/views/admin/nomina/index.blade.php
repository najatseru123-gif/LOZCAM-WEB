@extends('layouts.admin')

@section('content')
<div class="container mt-5">
    {{-- Encabezado --}}
    <div class="text-center mb-4">
        <img src="{{ asset('imagenes/lozcam.jpg') }}" width="120" alt="Logo Lozcam">
        <h3 class="mt-3">Gestión de Nómina</h3>
        <p class="text-muted">Historial de nómina del personal</p>
    </div>

    {{-- Tabla de empleados --}}
    <div class="card">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0"><i class="bi bi-person-badge"></i> Lista de Personal</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>Nombre</th>
                            <th>Cargo</th>
                            <th>Sueldo</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($empleados as $empleado)
                        <tr class="text-center">
                            <td class="text-start">
                                <strong>{{ $empleado->nombre }}</strong>
                                <br>
                                <small class="text-muted">{{ $empleado->email }}</small>
                            </td>
                            <td>
                                @if($empleado->rol)
                                    <span class="badge bg-primary">{{ $empleado->rol->nombre }}</span>
                                @else
                                    <span class="badge bg-secondary">Sin cargo</span>
                                @endif
                            </td>
                            <td>
                                {{-- Sueldo ficticio/por defecto - se puede modificar según necesidad --}}
                                <span class="text-success fw-bold">S/. {{ number_format(1500, 2) }}</span>
                            </td>
                            <td>
                                @if($empleado->estado === 'aprobado')
                                    <span class="badge bg-success">Activo</span>
                                @elseif($empleado->estado === 'pendiente')
                                    <span class="badge bg-warning">Pendiente</span>
                                @else
                                    <span class="badge bg-secondary">{{ $empleado->estado ?? 'Inactivo' }}</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-1"></i>
                                <p class="mt-2">No hay empleados registrados en la nómina.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Botón volver --}}
    <div class="text-center mt-4">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver al Dashboard
        </a>
    </div>
</div>
@endsection

