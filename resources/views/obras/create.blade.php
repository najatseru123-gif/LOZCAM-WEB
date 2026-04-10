@extends('layouts.app')

@section('content')
<div class="container-fluid mt-4 px-5">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Registrar Nueva Obra</h4>
            <a href="{{ route('obras.index') }}" class="btn btn-light btn-sm fw-semibold shadow-sm">
                ← Volver
            </a>
        </div>

        <div class="card-body bg-white">
            {{-- Mostrar errores --}}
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

            {{-- Formulario de creación --}}
            <form action="{{ route('obras.store') }}" method="POST">
                @csrf

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nombre de la Obra</label>
                        <input type="text" name="nombre" class="form-control" placeholder="Ejemplo: Construcción de local comercial" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Supervisor</label>
                        <select name="usuario_id" class="form-select" required>
                            <option value="">Seleccione un supervisor</option>
                            @foreach ($supervisores as $supervisor)
                                <option value="{{ $supervisor->id }}">{{ $supervisor->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Descripción</label>
                    <textarea name="descripcion" class="form-control" placeholder="Describe brevemente la obra" rows="3"></textarea>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Fecha de Inicio</label>
                        <input type="date" name="fecha_inicio" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Fecha de Fin</label>
                        <input type="date" name="fecha_fin" class="form-control">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Presupuesto (S/.)</label>
                        <input type="number" name="presupuesto" step="0.01" class="form-control" placeholder="Ejemplo: 50000.00" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Estado</label>
                        <select name="estado" class="form-select">
                            <option value="Pendiente">Pendiente</option>
                            <option value="En ejecución">En ejecución</option>
                            <option value="Finalizado">Finalizado</option>
                        </select>
                    </div>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary px-4 fw-semibold shadow-sm">
                        Guardar Obra
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

