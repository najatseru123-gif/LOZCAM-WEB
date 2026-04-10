@extends('layouts.admin')

@section('content')
<div class="container mt-5">
    <div class="text-center mb-4">
        <img src="{{ asset('imagenes/lozcam.jpg') }}" width="120">
        <h3>Historial de Nómina</h3>
        <p class="text-muted">Visualiza la nómina y desempeño de los empleados</p>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-dark text-center">
                <tr>
                    <th>Nombre del trabajador</th>
                    <th>N° de equipo</th>
                    <th>Observaciones</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                @foreach($empleados as $empleado)
                <tr>
                    <td>{{ $empleado['nombre'] }}</td>
                    <td class="text-center">{{ $empleado['equipo'] }}</td>
                    <td>{{ $empleado['observacion'] }}</td>
                    <td>{{ $empleado['estado'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="text-center mt-3">
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">Volver</a>
    </div>
</div>
@endsection
