@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary">📋 Listado de Asignaciones</h2>
        <a href="{{ route('asignaciones.create') }}" class="btn btn-success shadow-sm">
            ➕ Nueva Asignación
        </a>
    </div>

    {{-- Mensaje de éxito --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            ✅ {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-lg border-0 rounded-3">
        <div class="card-body">
            <table class="table table-hover table-bordered align-middle text-center">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Obra</th>
                        <th>Usuario</th>
                        <th>Rol Asignado</th>
                        <th>Fecha Asignación</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($asignaciones as $asignacion)
                        <tr>
                            <td>{{ $asignacion->id }}</td>

                            {{-- Validación segura: evitar error si obra o usuario están en null --}}
                            <td>{{ optional($asignacion->obra)->nombre ?? 'Sin obra' }}</td>
                            <td>{{ optional($asignacion->usuario)->nombre ?? 'Sin usuario' }}</td>

                            <td>{{ $asignacion->rol_asignado }}</td>
                            <td>
                                {{ \Carbon\Carbon::parse($asignacion->fecha_asignacion)->format('d/m/Y') }}
                            </td>

                            <td>
                                <span class="badge
                                    @if($asignacion->estado == 'Activo') bg-success
                                    @elseif($asignacion->estado == 'Pendiente') bg-warning text-dark
                                    @elseif($asignacion->estado == 'Finalizado') bg-secondary
                                    @else bg-light text-dark
                                    @endif">
                                    {{ $asignacion->estado }}
                                </span>
                            </td>

                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    {{-- Botón Editar --}}
                                    <a href="{{ route('asignaciones.edit', $asignacion->id) }}" 
                                       class="btn btn-warning btn-sm">
                                        ✏️ Editar
                                    </a>

                                    {{-- Botón Eliminar --}}
                                    <form action="{{ route('asignaciones.destroy', $asignacion->id) }}" 
                                          method="POST" 
                                          onsubmit="return confirm('¿Seguro que deseas eliminar esta asignación?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            🗑 Eliminar
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-muted py-4">
                                ⚠️ No hay asignaciones registradas todavía.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
