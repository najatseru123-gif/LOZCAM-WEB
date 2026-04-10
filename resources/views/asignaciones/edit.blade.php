@extends('layouts.app')

@section('content')
<div class="container-fluid mt-4 px-5">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Editar Asignación</h4>
            <a href="{{ route('asignaciones.index') }}" class="btn btn-light btn-sm fw-semibold shadow-sm">
                ← Volver
            </a>
        </div>

        <div class="card-body bg-white">
            <form action="{{ route('asignaciones.update', $asignacion->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Obra</label>
                        <select name="obra_id" class="form-select" required>
                            @foreach ($obras as $obra)
                                <option value="{{ $obra->id }}" {{ $obra->id == $asignacion->obra_id ? 'selected' : '' }}>
                                    {{ $obra->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Usuario</label>
                        <select name="usuario_id" class="form-select" required>
                            @foreach ($usuarios as $usuario)
                                <option value="{{ $usuario->id }}" {{ $usuario->id == $asignacion->usuario_id ? 'selected' : '' }}>
                                    {{ $usuario->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Rol Asignado</label>
                        <input type="text" name="rol_asignado" class="form-control" value="{{ $asignacion->rol_asignado }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Fecha de Asignación</label>
                        <input type="date" name="fecha_asignacion" class="form-control" value="{{ $asignacion->fecha_asignacion }}">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Estado</label>
                    <select name="estado" class="form-select" required>
                        <option value="Activo" {{ $asignacion->estado == 'Activo' ? 'selected' : '' }}>Activo</option>
                        <option value="Finalizado" {{ $asignacion->estado == 'Finalizado' ? 'selected' : '' }}>Finalizado</option>
                    </select>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-warning px-4 fw-semibold shadow-sm text-dark">
                        Actualizar Asignación
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
