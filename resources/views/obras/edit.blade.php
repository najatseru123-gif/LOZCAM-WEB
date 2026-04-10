@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Editar Obra</h3>
    <a href="{{ route('obras.index') }}" class="btn btn-secondary mb-3">← Volver</a>

    <form action="{{ route('obras.update', $obra->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row mb-3">
            <div class="col-md-6">
                <label>Nombre</label>
                <input type="text" name="nombre" value="{{ $obra->nombre }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label>Supervisor</label>
                <select name="usuario_id" class="form-select" required>
                    <option value="">Seleccione un supervisor</option>
                    @foreach($supervisores as $supervisor)
                        <option value="{{ $supervisor->id }}" 
                            {{ $obra->usuario_id == $supervisor->id ? 'selected' : '' }}>
                            {{ $supervisor->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label>Descripción</label>
            <textarea name="descripcion" class="form-control">{{ $obra->descripcion }}</textarea>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label>Fecha de Inicio</label>
                <input type="date" name="fecha_inicio" value="{{ $obra->fecha_inicio }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label>Fecha de Fin</label>
                <input type="date" name="fecha_fin" value="{{ $obra->fecha_fin }}" class="form-control">
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label>Presupuesto (S/.)</label>
                <input type="number" name="presupuesto" value="{{ $obra->presupuesto }}" class="form-control" step="0.01" required>
            </div>
            <div class="col-md-6">
                <label>Estado</label>
                <select name="estado" class="form-select">
                    <option value="En ejecución" {{ $obra->estado == 'En ejecución' ? 'selected' : '' }}>En ejecución</option>
                    <option value="Finalizado" {{ $obra->estado == 'Finalizado' ? 'selected' : '' }}>Finalizado</option>
                    <option value="Pendiente" {{ $obra->estado == 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                </select>
            </div>
        </div>

        <button type="submit" class="btn btn-warning">Actualizar Obra</button>
    </form>
</div>
@endsection
