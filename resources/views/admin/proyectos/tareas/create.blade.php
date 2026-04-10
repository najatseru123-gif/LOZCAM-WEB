@extends('layouts.admin')

@section('title', 'Nueva Tarea - ' . $proyecto->nombre)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h3>Nueva Tarea para <strong>{{ $proyecto->nombre }}</strong></h3>
                    <a href="{{ route('admin.proyectos.tareas.index', $proyecto) }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Volver
                    </a>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.proyectos.tareas.store', $proyecto) }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Nombre de la Tarea *</label>
                            <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre') }}" required>
                            @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Empleado Asignado *</label>
                            <select name="asignado_a" class="form-control @error('asignado_a') is-invalid @enderror" required>
                                <option value="">Seleccionar empleado</option>
                                @foreach($empleados as $empleado)
                                    <option value="{{ $empleado->id }}" {{ old('asignado_a') == $empleado->id ? 'selected' : '' }}>
                                        {{ $empleado->nombre }}
                                    </option>
                                @endforeach
                            </select>
                            @error('asignado_a') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Crear Tarea</button>
                            <a href="{{ route('admin.proyectos.tareas.index', $proyecto) }}" class="btn btn-secondary">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
