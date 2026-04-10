@extends('layouts.app')

@section('content')
<div class="container mt-5" style="max-width: 600px;">
    <div class="card shadow p-4">
        <h3 class="text-center mb-4">Registrar los datos de tu proyecto</h3>

        <form method="POST" action="{{ route('reportes.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Nombre del proyecto</label>
                <input type="text" class="form-control" name="nombre_proyecto" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Tipo de proyecto</label>
                <select class="form-select" name="tipo_proyecto" required>
                    <option value="">-- Seleccionar --</option>
                    <option>Solo quiero planos</option>
                    <option>Levantamiento y servicios de construcción</option>
                    <option>Planeo y construcción de mi proyecto</option>
                </select>
            </div>

            <hr>
            <h5>Registre sus datos personales</h5>

            <div class="mb-3">
                <input type="text" class="form-control" name="nombre_completo" placeholder="Ingrese su nombre completo" required>
            </div>

            <div class="mb-3">
                <input type="text" class="form-control" name="documento" placeholder="Ingrese su DNI o RUC" required>

            <div class="mb-3">
                <input type="text" class="form-control" name="direccion" placeholder="Ingrese su dirección" required>
            </div>

            <div class="mb-3">
                <input type="text" class="form-control" name="telefono" placeholder="Ingrese su número de celular" required>
            </div>

            <div class="text-center">
                <button class="btn btn-primary">Siguiente</button>
            </div>
        </form>
    </div>
</div>
@endsection
