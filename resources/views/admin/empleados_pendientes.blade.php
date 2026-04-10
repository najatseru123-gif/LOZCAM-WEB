@extends('layouts.app')

@section('content')
<div class="container mt-5">

    {{-- ✅ Título principal --}}
    <div class="card shadow-sm p-4 mb-4">
        <h3 class="text-center fw-bold text-primary">
            <i class="bi bi-person-check"></i> Empleados Pendientes de Aprobación
        </h3>
        <p class="text-center text-muted mb-0">
            Aquí puedes revisar y aprobar o rechazar los registros de nuevos empleados.
        </p>
    </div>

    {{-- ✅ Mensajes flash --}}
    @if (session('success'))
        <div class="alert alert-success text-center">{{ session('success') }}</div>
    @elseif (session('error'))
        <div class="alert alert-danger text-center">{{ session('error') }}</div>
    @endif

    {{-- ✅ Tabla de empleados --}}
    <div class="card shadow">
        <div class="card-body">
            @if($empleados->isEmpty())
                <div class="alert alert-warning text-center">
                    <i class="bi bi-exclamation-triangle"></i> No hay empleados pendientes por aprobar.
                </div>
            @else
                <table class="table table-striped table-bordered align-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Correo</th>
                            <th>Fecha de Registro</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($empleados as $empleado)
                            <tr>
                                <td>{{ $empleado->id }}</td>
                                <td>{{ $empleado->nombre }}</td>
                                <td>{{ $empleado->email }}</td>
                                <td>{{ $empleado->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <span class="badge bg-warning text-dark">Pendiente</span>
                                </td>
                                <td>
                                    {{-- Botón Aprobar --}}
                                    <form action="{{ route('admin.empleados.aprobar', $empleado->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm">
                                            <i class="bi bi-check2-circle"></i> Aprobar
                                        </button>
                                    </form>

                                    {{-- Botón Rechazar --}}
                                    <form action="{{ route('admin.empleados.rechazar', $empleado->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="bi bi-x-circle"></i> Rechazar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    {{-- 🔙 Botón volver --}}
    <div class="text-center mt-4">
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left-circle"></i> Volver al Panel
        </a>
    </div>
</div>
@endsection
