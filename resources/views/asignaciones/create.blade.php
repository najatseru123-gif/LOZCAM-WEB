@extends('layouts.app')

@section('content')
<div class="container-fluid mt-4 px-5">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Asignar Personal a Obra</h4>
            <a href="{{ route('asignaciones.index') }}" class="btn btn-light btn-sm fw-semibold shadow-sm">
                ← Volver
            </a>
        </div>

        <div class="card-body bg-white">
            {{-- Mensajes de error --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>¡Atención!</strong> Por favor corrige los siguientes errores:<br><br>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Formulario --}}
            <form action="{{ route('asignaciones.store') }}" method="POST">
                @csrf

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Obra</label>
                        <select name="obra_id" class="form-select" required>
                            <option value="">Seleccione una obra</option>
                            @foreach ($obras as $obra)
                                <option value="{{ $obra->id }}">{{ $obra->nombre }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Usuario</label>
                        <select name="usuario_id" class="form-select" required>
                            <option value="">Seleccione un usuario</option>
                            @foreach ($usuarios as $usuario)
                                <option value="{{ $usuario->id }}">{{ $usuario->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Rol Asignado</label>
                        <input type="text" name="rol_asignado" class="form-control" placeholder="Ejemplo: Ingeniero Residente" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Fecha de Asignación</label>
                        <input type="date" name="fecha_asignacion" class="form-control">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Estado</label>
                    <select name="estado" class="form-select" required>
                        <option value="Activo">Activo</option>
                        <option value="Finalizado">Finalizado</option>
                    </select>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary px-4 fw-semibold shadow-sm">
                        Guardar Asignación
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
